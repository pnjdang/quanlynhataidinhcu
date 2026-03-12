<?php

namespace app\modules\quanlynha\controllers;

use Yii;
use app\modules\base\BaseController;
use app\modules\commons\models\ResettlementProcess;
use app\modules\commons\models\SysFiles;
use app\modules\services\AuthService;
use app\modules\services\QuytrinhService;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\helpers\Html;

class HopDongController extends BaseController
{

    public $title = "Quản lý Hợp đồng & Bàn giao";

    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Yêu cầu người dùng phải đăng nhập
                        'matchCallback' => function ($rule, $action) {
                            // Cho phép nếu là Admin hoặc tài khoản có donvi_quanly_id
                            return AuthService::isAdmin() || AuthService::getDonviQuanlyId();
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    Yii::$app->session->setFlash('danger', 'Bạn không có quyền truy cập vào chức năng này.');
                    // Chuyển hướng về trang trước đó hoặc trang chủ
                    return $action->controller->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
                }
            ],
        ];
    }


    public function actionIndex()
    {
        $this->view->title = 'Quản lý Hợp đồng & Bàn giao';

        // Lấy danh sách trạng thái bước 5
        $step5Statuses = QuytrinhService::getStatusStep5();

        // Query lấy tất cả hồ sơ thuộc bước 5 (không giới hạn dot_dangky_id)
        $query = ResettlementProcess::find()
            ->where(['in', 'resettlement_process.status', $step5Statuses]);
        
        // relation names are case-sensitive; model defines getCanho()
        $query->joinWith(['hoDan', 'canho.chungcu']);

        // Bộ lọc tìm kiếm
        $request = Yii::$app->request;
        if ($name = $request->get('search_name')) {
            $query->andFilterWhere(['like', 'ho_dan.ten', $name]);
        }
        if ($cccd = $request->get('search_cccd')) {
            $query->andFilterWhere(['like', 'ho_dan.cccd', $cccd]);
        }
        if ($apt = $request->get('search_apartment')) {
            // use lowercase relation name as defined in ResettlementProcess
            $query->andFilterWhere(['like', 'canho.sohieu_can', $apt]);
        }
        if ($status = $request->get('search_status')) {
            $query->andFilterWhere(['resettlement_process.status' => $status]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        // Tạo biểu thức sắp xếp theo thứ tự trạng thái trong bước 5
        $expression = "CASE resettlement_process.status ";
        foreach ($step5Statuses as $idx => $status) {
            $expression .= "WHEN '$status' THEN $idx ";
        }
        $expression .= "ELSE " . count($step5Statuses) . " END";

        $dataProvider->sort->attributes['status_priority'] = [
            'asc' => new \yii\db\Expression($expression),
            'desc' => new \yii\db\Expression($expression . ' DESC'),
        ];
        $dataProvider->sort->defaultOrder = [
            'status_priority' => SORT_ASC,
            'updated_at' => SORT_DESC
        ];

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = ResettlementProcess::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ.');
        }

        if ($model->load($request->post())) {
            // Lưu thông tin tài sản (Căn hộ/Nền đất)
            $assetData = $request->post('Asset');
            if (!empty($assetData)) {
                $asset = $model->canho ?? $model->nendat;
                if ($asset) {
                    $asset->d_hinhthuc_hd = $assetData['d_hinhthuc_hd'] ?? null;
                    $asset->d_giatri_hd = $assetData['d_giatri_hd'] ?? null;
                    $asset->d_sotien_thu = $assetData['d_sotien_thu'] ?? null;
                    $asset->d_sotien_conlai = $assetData['d_sotien_conlai'] ?? null;
                    $asset->d_bangiao = $assetData['d_bangiao'] ?? 0;
                    $asset->save(false);
                }
            }

            // Xử lý file đính kèm
            $files = UploadedFile::getInstancesByName('file_attach');
            if (!empty($files)) {
                $path = 'uploads/contracts/' . $model->id . '/';
                if (!is_dir($path)) mkdir($path, 0777, true);
                
                foreach ($files as $file) {
                    $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                    if ($file->saveAs($path . $fileName)) {
                        $sysFile = new SysFiles();
                        $sysFile->object_id = $model->id;
                        $sysFile->object_type = ResettlementProcess::class;
                        $sysFile->group_code = 'KY_HOP_DONG';
                        $sysFile->file_name = $file->name;
                        $sysFile->file_path = $path . $fileName;
                        $sysFile->file_ext = $file->extension;
                        $sysFile->file_mime = $file->type;
                        $sysFile->file_size = $file->size;
                        $sysFile->created_at = date('Y-m-d H:i:s');
                        $sysFile->created_by = Yii::$app->user->id ?? null;
                        $sysFile->save();
                    }
                }
            }

            if ($model->save()) {
                if ($request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'forceClose' => true,
                        'forceReload' => '#pjax-hopdong'
                    ];
                }
                return $this->redirect(['index']);
            }
        }

        $existingFiles = SysFiles::find()->where([
            'object_id' => $id,
            'object_type' => ResettlementProcess::class,
            'group_code' => 'KY_HOP_DONG'
        ])->all();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Cập nhật trạng thái hợp đồng",
                'content' => $this->renderAjax('_form', [
                    'model' => $model,
                    'existingFiles' => $existingFiles,
                ]),
                'footer' => '' // Footer xử lý trong view _form
            ];
        }

        return $this->render('_form', [
            'model' => $model,
            'existingFiles' => $existingFiles,
        ]);
    }

    public function actionAllocate($id)
    {
        $request = Yii::$app->request;
        $model = ResettlementProcess::findOne($id);
        
        if (!$model) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ.');
        }

        if ($request->isPost) {
            $model->status = 'allocated';
            if ($model->save()) {
                if ($request->isAjax) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'forceClose' => true,
                        'forceReload' => '#pjax-hopdong'
                    ];
                }
                return $this->redirect(['index']);
            }
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Xác nhận phân bổ",
                'content' => $this->renderAjax('allocate-confirm', ['model' => $model]),
                'footer' => Html::button('Đóng', ['class' => 'btn btn-secondary', 'data-bs-dismiss' => 'modal']) .
                            Html::button('Xác nhận', ['class' => 'btn btn-success', 'type' => 'submit'])
            ];
        }

        return $this->render('allocate-confirm', ['model' => $model]);
    }

    public function actionUpload($id)
    {
        $request = Yii::$app->request;
        $model = ResettlementProcess::findOne($id);
        
        if (!$model) {
            throw new NotFoundHttpException('Không tìm thấy hồ sơ.');
        }

        $existingFiles = SysFiles::find()->where([
            'object_id' => $id,
            'object_type' => ResettlementProcess::class,
            'group_code' => 'KY_HOP_DONG'
        ])->all();

        if ($request->isPost) {
            $files = UploadedFile::getInstancesByName('file_attach');
            if (!empty($files)) {
                $path = 'uploads/contracts/' . $model->id . '/';
                if (!is_dir($path)) mkdir($path, 0777, true);
                
                foreach ($files as $file) {
                    $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                    if ($file->saveAs($path . $fileName)) {
                        $sysFile = new SysFiles();
                        $sysFile->object_id = $model->id;
                        $sysFile->object_type = ResettlementProcess::class;
                        $sysFile->group_code = 'KY_HOP_DONG';
                        $sysFile->file_name = $file->name;
                        $sysFile->file_path = $path . $fileName;
                        $sysFile->file_ext = $file->extension;
                        $sysFile->file_mime = $file->type;
                        $sysFile->file_size = $file->size;
                        $sysFile->created_at = date('Y-m-d H:i:s');
                        $sysFile->created_by = Yii::$app->user->id ?? null;
                        $sysFile->save();
                    }
                }
            }
            
            if ($request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'forceClose' => true,
                    'forceReload' => '#pjax-hopdong'
                ];
            }
            return $this->redirect(['index']);
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Quản lý tài liệu",
                'content' => $this->renderAjax('upload-form', [
                    'model' => $model,
            'existingFiles' => $existingFiles,
                ]),
                'footer' => ''
            ];
        }

        return $this->render('upload-form', [
            'model' => $model,
            'existingFiles' => $existingFiles,
        ]);
    }

    public function actionDownloadFile($id)
    {
        $file = SysFiles::findOne($id);
        if ($file && file_exists($file->file_path)) {
            return Yii::$app->response->sendFile($file->file_path, $file->file_name);
        }
        throw new NotFoundHttpException('File không tồn tại hoặc đã bị xóa.');
    }

    public function actionDeleteFile($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $file = SysFiles::findOne($id);
        if ($file) {
            if (file_exists($file->file_path)) {
                unlink($file->file_path);
            }
            $file->delete();
            return ['success' => true];
        }
        return ['success' => false, 'message' => 'File không tồn tại.'];
    }
}
