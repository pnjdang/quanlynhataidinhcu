<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\NenDatSearch;
use app\modules\quanly\models\ChuHo;
use app\modules\base\BaseController;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use yii\web\UploadedFile;

use app\modules\services\ExportService;

/**
 * NenDatController implements the CRUD actions for NenDat model.
 */
class NenDatController extends BaseController
{
    public $title = "Nền đất";
    public $const = [
        'title' => 'Nền đất',
    ];

    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view', 'download-file', 'export'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return AuthService::isAdmin() || 
                            AuthService::isSoxaydung() || 
                            AuthService::isPhuongxa() || 
                            AuthService::isDonviquanly() || 
                            AuthService::isPhuongxaNendat() || 
                            AuthService::isQuanlyNendat() || AuthService::isKhach();
                        }
                    ],
                    [
                        'actions' => ['create', 'update', 'delete', 'delete-file'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            // Chỉ Admin, phuongxaNendat, quanlyNendat, và Sở Xây Dựng có quyền ghi dữ liệu
                            return AuthService::isAdmin() || 
                            AuthService::isDonviquanly() ||
                            AuthService::isSoxaydung() || 
                            AuthService::isPhuongxaNendat() || AuthService::isQuanlyNendat();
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
     * Lists all NenDat models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new NenDatSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Phân quyền: Nếu là Phường/Xã thì chỉ thấy Nền đất thuộc địa bàn của mình
        if (!AuthService::isAdmin() && AuthService::isPhuongxa()) {
            $phuongxaId = AuthService::getPhuongxaId();
            if ($phuongxaId) {
                // Specify table name to avoid ambiguous column error
                $dataProvider->query->andWhere(['nen_dat.phuongxa_id' => $phuongxaId]);
            }
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'const' => $this->const,
        ]);
    }

    /**
     * Xuất dữ liệu Nền đất ra file Excel (.xlsx) hoặc CSV (.csv)
     */
    public function actionExport()
    {
        $searchModel = new NenDatSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if (!AuthService::isAdmin() && AuthService::isPhuongxa()) {
            $phuongxaId = AuthService::getPhuongxaId();
            if ($phuongxaId) {
                $dataProvider->query->andWhere(['nen_dat.phuongxa_id' => $phuongxaId]);
            }
        }

        $type = Yii::$app->request->get('type', 'excel');
        if ($type === 'csv') {
            return ExportService::streamExportCsv(
                $dataProvider->query,
                $searchModel->getExportColumns(),
                'Danh_sach_nen_dat'
            );
        }

        return ExportService::streamExportExcel(
            $dataProvider->query,
            $searchModel->getExportColumns(),
            'Danh_sach_nen_dat'
        );
    }

    /**
     * Displays a single NenDat model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                    'title'=> "Nền đất #".$id,
                    'content'=>$this->renderAjax('view', [
                        'model' => $this->findModel($id),
                    ]),
                    'footer'=> Html::a('Cập nhật',['update','id'=>$id],['class'=>'btn btn-primary float-start','role'=>'modal-remote']).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
        }else{
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        }
    }

    /**
     * Creates a new NenDat model.
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new NenDat();
        
        if ($request->get('khu_tdc_id')) {
            $model->khu_tdc_id = $request->get('khu_tdc_id');
        }

        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Thêm mới Nền đất",
                    'content'=>$this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else if($model->load($request->post()) && $model->save()){
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForNenDat($model->id, $request->post('ChuHo', []));
                }
                $this->uploadFiles($model);
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Thêm mới Nền đất",
                    'content'=>'<span class="text-success">Thêm mới Nền đất thành công</span>',
                    'footer'=> Html::a('Tiếp tục thêm mới',['create'],['class'=>'btn btn-primary float-start','role'=>'modal-remote']).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else{
                return [
                    'title'=> "Thêm mới Nền đất",
                    'content'=>$this->renderAjax('create', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])

                ];
            }
        }else{
            if ($model->load($request->post()) && $model->save()) {
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForNenDat($model->id, $request->post('ChuHo', []));
                }
                $this->uploadFiles($model);
                return $this->redirect(['index']);
            } else {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }
    }

    /**
     * Updates an existing NenDat model.
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        
        $existingFiles = SysFiles::find()
            ->where(['object_id' => $id])
            ->andWhere(['object_type' => [NenDat::class, 'app\modules\quanly\models\NenDat', 'NenDat']])
            ->andWhere(['or', ['group_code' => 'NEN_DAT_HINHANH'], ['group_code' => null], ['group_code' => '']])
            ->all();

        $existingDocFiles = SysFiles::find()
            ->where(['object_id' => $id])
            ->andWhere(['object_type' => [NenDat::class, 'app\modules\quanly\models\NenDat', 'NenDat']])
            ->andWhere(['group_code' => 'NEN_DAT_TAILIEU'])
            ->all();

        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Cập nhật Nền đất #".$id,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                        'existingFiles' => $existingFiles,
                        'existingDocFiles' => $existingDocFiles,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else if($model->load($request->post()) && $model->save()){
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForNenDat($model->id, $request->post('ChuHo', []));
                }
                $this->uploadFiles($model);
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Nền đất #".$id,
                    'content'=>$this->renderAjax('view', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"]).
                            Html::a('Cập nhật',['update','id'=>$id],['class'=>'btn btn-primary float-start','role'=>'modal-remote'])
                ];
            }else{
                 return [
                    'title'=> "Cập nhật Nền đất #".$id,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                        'existingFiles' => $existingFiles,
                        'existingDocFiles' => $existingDocFiles,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }
        }else{
            if ($model->load($request->post()) && $model->save()) {
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForNenDat($model->id, $request->post('ChuHo', []));
                }
                $this->uploadFiles($model);
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'existingFiles' => $existingFiles,
                    'existingDocFiles' => $existingDocFiles,
                ]);
            }
        }
    }

    /**
     * Deletes an existing NenDat model.
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isPost) {
                $model->status = 0;
                $model->save(false);
                return ['forceReload'=>'#crud-datatable-pjax'];
            } else {
                return [
                    'title' => "Xoá Nền đất #" . $id,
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
     * Xử lý tải lên các file hình ảnh
     */
    protected function uploadFiles($model)
    {
        $files = UploadedFile::getInstancesByName('file_attach');
        if (empty($files)) {
            $files = UploadedFile::getInstances($model, 'file_attach');
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        $rejectedFiles = [];

        if (!empty($files)) {
            $path = 'uploads/nen-dat/' . $model->id . '/';
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            
            foreach ($files as $file) {
                $ext = strtolower($file->extension);
                $isImageMime = empty($file->type) || strpos(strtolower($file->type), 'image/') === 0;

                if (!in_array($ext, $allowedExtensions) || !$isImageMime) {
                    $rejectedFiles[] = $file->name;
                    continue;
                }

                $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
                if ($file->saveAs($path . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = NenDat::class;
                    $sysFile->group_code = 'NEN_DAT_HINHANH';
                    $sysFile->file_name = $file->name;
                    $sysFile->file_path = $path . $fileName;
                    $sysFile->file_ext = $ext;
                    $sysFile->file_mime = $file->type;
                    $sysFile->file_size = $file->size;
                    $sysFile->created_at = date('Y-m-d H:i:s');
                    $sysFile->created_by = Yii::$app->user->id ?? null;
                    $sysFile->save();
                }
            }

            if (!empty($rejectedFiles)) {
                Yii::$app->session->setFlash('warning', 'Các file không đúng định dạng hình ảnh đã bị từ chối: ' . implode(', ', $rejectedFiles));
            }
        }

        // Upload tài liệu đính kèm (pdf, doc, docx, xls, xlsx, zip...)
        $docFiles = UploadedFile::getInstances($model, 'doc_file_attach');
        if (empty($docFiles)) {
            $docFiles = UploadedFile::getInstancesByName('doc_file_attach');
        }

        if (!empty($docFiles)) {
            $docPath = 'uploads/nen-dat/' . $model->id . '/docs/';
            if (!is_dir($docPath)) {
                mkdir($docPath, 0777, true);
            }

            foreach ($docFiles as $file) {
                $ext = strtolower($file->extension);
                $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
                if ($file->saveAs($docPath . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = NenDat::class;
                    $sysFile->group_code = 'NEN_DAT_TAILIEU';
                    $sysFile->file_name = $file->name;
                    $sysFile->file_path = $docPath . $fileName;
                    $sysFile->file_ext = $ext;
                    $sysFile->file_mime = $file->type;
                    $sysFile->file_size = $file->size;
                    $sysFile->created_at = date('Y-m-d H:i:s');
                    $sysFile->created_by = Yii::$app->user->id ?? null;
                    $sysFile->save();
                }
            }
        }
    }

    public function actionDownloadFile($id)
    {
        $file = SysFiles::findOne($id);
        if ($file) {
            $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path;
            if (file_exists($absoluteFilePath)) {
                return Yii::$app->response->sendFile($absoluteFilePath, $file->file_name);
            }
            if (file_exists($file->file_path)) {
                return Yii::$app->response->sendFile($file->file_path, $file->file_name);
            }
        }
        throw new NotFoundHttpException('File không tồn tại hoặc đã bị xóa.');
    }

    public function actionDeleteFile($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $file = SysFiles::findOne($id);
        if (!$file) {
            return ['success' => false, 'message' => 'File không tồn tại.'];
        }

        $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path;
        if (file_exists($absoluteFilePath)) {
            if (!unlink($absoluteFilePath)) {
                return ['success' => false, 'message' => 'Không thể xóa file vật lý.'];
            }
        }
        return ['success' => $file->delete(), 'message' => 'Lỗi khi xóa file khỏi cơ sở dữ liệu.'];
    }

    /**
     * Finds the NenDat model based on its primary key value.
     */
    protected function findModel($id)
    {
        if (($model = NenDat::findOne($id)) !== null) {
            if (!AuthService::isAdmin() && AuthService::isPhuongxa()) {
                $phuongxaId = AuthService::getPhuongxaId();
                if ($phuongxaId && $model->phuongxa_id != $phuongxaId) {
                    Yii::$app->session->setFlash('danger', 'Bạn không có quyền truy cập dữ liệu này.');
                    Yii::$app->response->redirect(Yii::$app->request->referrer ?: ['index'])->send();
                    exit;
                }
            }
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}