<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\DuAn;
use app\modules\quanly\models\DuAnSearch;
use app\modules\base\BaseController;
use app\modules\commons\models\SysFiles;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\NenDat;
use app\modules\services\DanhmucServices;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;
use yii\web\UploadedFile;

/**
 * DuAnController implements the CRUD actions for DuAn model.
 */
class DuAnController extends BaseController
{

    public $title = "Dự án TĐC";
    public $url = 'index';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['create', 'update', 'delete', 'delete-file'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            // Chỉ Admin và Sở Xây Dựng có quyền ghi dữ liệu
                            return AuthService::isAdmin() || 
                            AuthService::isDonviquanly() ||
                            AuthService::isSoxaydung() ||
                            AuthService::isPhuongxa() ||
                            AuthService::isPhuongxaNendat() || AuthService::isQuanlyNendat();
                        }
                    ],
                    [
                        'actions' => ['index', 'view', 'list', 'download-file'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            // Các vai trò khác có quyền xem
                            return AuthService::isAdmin() || 
                            AuthService::isSoxaydung() || 
                            AuthService::isDonviquanly() || 
                            AuthService::isPhuongxa() ||
                            AuthService::isPhuongxaNendat() || 
                            AuthService::isQuanlyNendat() || AuthService::isKhach();
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    Yii::$app->session->setFlash('danger', 'Bạn không có quyền truy cập vào chức năng này.');
                    return $action->controller->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
                }
            ],
        ];
    }

    /**
     * Lists all DuAn models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DuAnSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'danhmuc' => DanhmucServices::getDanhmuc(),
        ]);
    }


    /**
     * Displays a single DuAn model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;

        $countChungCu = ChungCu::find()->where(['status' => 1, 'duan_id' => $id])->count();
        
        $canHoQuery = CanHo::find()
            ->innerJoin('chung_cu', 'chung_cu.id = can_ho.chungcu_id')
            ->where(['can_ho.status' => 1, 'chung_cu.duan_id' => $id]);
        $countCanHo = (clone $canHoQuery)->count();
        $countCanHoDaBanGiao = (clone $canHoQuery)->andWhere(['can_ho.tiendo_id' => 2])->count();
        $countCanHoChuaBoTri = (clone $canHoQuery)->andWhere(['can_ho.tiendo_id' => [1,4]])->count();
        $countCanHoDaBoTri = (clone $canHoQuery)->andWhere(['can_ho.tiendo_id' => 3])->count();

        $countKhuTdc = KhuTdc::find()->where(['status' => 1, 'duan_id' => $id])->count();
        
        $nenDatQuery = NenDat::find()
            ->innerJoin('khu_tdc', 'khu_tdc.id = nen_dat.khu_tdc_id')
            ->where(['nen_dat.status' => 1, 'khu_tdc.duan_id' => $id]);
        $countNenDat = (clone $nenDatQuery)->count();
        $countNenDatDaBanGiao = (clone $nenDatQuery)->andWhere(['nen_dat.tiendo_id' => 2])->count();
        $countNenDatChuaBoTri = (clone $nenDatQuery)->andWhere(['nen_dat.tiendo_id' => [1,4]])->count();
        $countNenDatDaBoTri = (clone $nenDatQuery)->andWhere(['nen_dat.tiendo_id' => 3])->count();

         $existingFiles = SysFiles::find()->where(['object_id' => $id, 'object_type' => DuAn::class, 'group_code' => 'DU_AN_PHAP_LY'])->all();

         return $this->render('view', [
            'model' => $this->findModel($id),
            'countChungCu' => $countChungCu,
            'countCanHo' => $countCanHo,
            'countCanHoDaBanGiao' => $countCanHoDaBanGiao,
            'countCanHoChuaBoTri' => $countCanHoChuaBoTri,
            'countCanHoDaBoTri' => $countCanHoDaBoTri,
            'countKhuTdc' => $countKhuTdc,
            'countNenDat' => $countNenDat,
            'countNenDatDaBanGiao' => $countNenDatDaBanGiao,
            'countNenDatChuaBoTri' => $countNenDatChuaBoTri,
            'countNenDatDaBoTri' => $countNenDatDaBoTri,
            'existingFiles' => $existingFiles,
        ]);
    }

    /**
     * Creates a new DuAn model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new DuAn();

            if ($model->load($request->post()) && $model->save()) {
                $this->handleUpload($model); // Gọi hàm xử lý upload file
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                    'danhmuc' => DanhmucServices::getDanhmuc(),
                ]);
            }
 
    }

    /**
     * Updates an existing DuAn model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

       
            if ($model->load($request->post()) && $model->save()) { // Sửa lỗi cú pháp: thiếu dấu ngoặc nhọn
                $this->handleUpload($model); // Gọi hàm xử lý upload file
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'danhmuc' => DanhmucServices::getDanhmuc(),
                ]);
            }
    }

    /**
     * Delete an existing DuAn model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isPost) {
                $model->status = 0;
                $model->save();
                return [
                    'forcedClose' => true,
                    'redirect' => Url::to(['index'])
                ];
            } else {
                return [
                    'title' => "Xoá Dự án #" . $id,
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Xóa',['class'=>'btn btn-danger float-start','type'=>"submit"]).
                        Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * AJAX select2 search for Dự án
     * @param string|null $q
     * @return array
     */
    public function actionList($q = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $out = ['results' => []];
        if (!is_null($q)) {
            $data = DuAn::find()
                ->select(["id", "ten AS text"])
                ->where(['ilike', 'ten', $q])
                ->andWhere(['status' => 1])
                ->limit(20)
                ->asArray()
                ->all();
            $out['results'] = $data;
        }
        return $out;
    }

    private function handleUpload($model)
    {
        $files = UploadedFile::getInstances($model, 'file_phaply'); // Đổi 'file_attach' thành 'file_phaply'
        if (!empty($files)) {
            $path = 'uploads/du-an/' . $model->id . '/';
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            
            foreach ($files as $file) {
                $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                if ($file->saveAs($path . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = DuAn::class;
                    $sysFile->group_code = 'DU_AN_PHAP_LY';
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
    }

    /**
     * Download file đính kèm
     */
    public function actionDownloadFile($id)
    {
        $file = SysFiles::findOne($id);
        $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path; // Sử dụng đường dẫn tuyệt đối
        if ($file && file_exists($absoluteFilePath)) {
            return Yii::$app->response->sendFile($absoluteFilePath, $file->file_name);
        }
        throw new NotFoundHttpException('File không tồn tại hoặc đã bị xóa.');
    }

    public function actionDeleteFile($id)
    {
        $file = SysFiles::findOne($id);
        if (!$file) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'File không tồn tại hoặc đã bị xóa.'];
            } else {
                Yii::$app->session->setFlash('error', 'File không tồn tại hoặc đã bị xóa.');
                return $this->redirect(Yii::$app->request->referrer ?: ['index']);
            }
        }

        $duAnId = $file->object_id; // Lấy ID của dự án cha từ file

        $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path;
        $fileDeletedFromDisk = true;
        if (file_exists($absoluteFilePath)) {
            if (!unlink($absoluteFilePath)) {
                $fileDeletedFromDisk = false;
                Yii::error("Failed to delete file from disk: " . $absoluteFilePath); // Ghi log lỗi
            }
        }
        
        if ($file->delete()) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => 'File đã được xóa thành công.',
                    'redirectUrl' => Url::to(['update', 'id' => $duAnId]) // Gợi ý URL để client redirect
                ];
            } else {
                Yii::$app->session->setFlash('success', 'File đã được xóa thành công.');
                return $this->redirect(['update', 'id' => $duAnId]);
            }
        } else {
            $message = 'Lỗi khi xóa file khỏi cơ sở dữ liệu.';
            if (!$fileDeletedFromDisk) {
                $message .= ' (Không thể xóa file vật lý.)'; // Thêm thông tin nếu xóa file vật lý cũng thất bại
            }
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => $message];
            } else {
                Yii::$app->session->setFlash('error', $message);
                return $this->redirect(['update', 'id' => $duAnId]);
            }
        }
    }

    
    /**
     * Finds the DuAn model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return DuAn the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = DuAn::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
