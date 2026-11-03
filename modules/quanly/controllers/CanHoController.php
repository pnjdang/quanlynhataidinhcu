<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\CanHoSearch;
use app\modules\quanly\models\ChuHo;
use app\modules\base\BaseController;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\base\ExcelTemp;
use yii\web\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use app\modules\services\DanhmucServices;
use app\modules\services\ExportService;

/**
 * CanHoController implements the CRUD actions for CanHo model.
 */
class CanHoController extends BaseController
{

    public $title = "Căn hộ";
    public $url = 'index';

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
                        'actions' => ['create', 'update', 'delete', 'import', 'delete-file'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            // Chỉ Admin và Sở Xây Dựng có quyền ghi dữ liệu
                            return AuthService::isAdmin() || 
                            AuthService::isSoxaydung() || 
                            AuthService::isDonviquanly();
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
     * Lists all CanHo models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CanHoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Phân quyền: Nếu là Phường/Xã thì chỉ thấy Căn hộ thuộc Chung cư trong địa bàn của mình
        if (!AuthService::isAdmin() && AuthService::isPhuongxa()) {
            $phuongxaId = AuthService::getPhuongxaId();
            if ($phuongxaId) {
                $dataProvider->query->joinWith(['chungcu']);
                $dataProvider->query->andWhere(['chung_cu.phuongxa_id' => $phuongxaId]);
            }
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Xuất dữ liệu Căn hộ ra file Excel (.xlsx) hoặc CSV (.csv)
     */
    public function actionExport()
    {
        $searchModel = new CanHoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if (!AuthService::isAdmin() && AuthService::isPhuongxa()) {
            $phuongxaId = AuthService::getPhuongxaId();
            if ($phuongxaId) {
                $dataProvider->query->joinWith(['chungcu']);
                $dataProvider->query->andWhere(['chung_cu.phuongxa_id' => $phuongxaId]);
            }
        }

        $type = Yii::$app->request->get('type', 'excel');
        if ($type === 'csv') {
            return ExportService::streamExportCsv(
                $dataProvider->query,
                $searchModel->getExportColumns(),
                'Danh_sach_can_ho'
            );
        }

        return ExportService::streamExportExcel(
            $dataProvider->query,
            $searchModel->getExportColumns(),
            'Danh_sach_can_ho'
        );
    }

    /**
     * Displays a single CanHo model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                    'title'=> "Căn hộ #".$id,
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
     * Creates a new CanHo model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new CanHo();
        // preset chungcu_id if supplied (e.g. from chung-cu view link)
        if ($request->get('chungcu_id')) {
            $model->chungcu_id = $request->get('chungcu_id');
        }
        $danhmuc = DanhmucServices::getDanhmuc();

        if($request->isAjax){
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Thêm mới Căn hộ",
                    'content'=>$this->renderAjax('create', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => [],
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else if($model->load($request->post()) && $model->save()){
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                }
                $this->handleUpload($model);
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Thêm mới Căn hộ",
                    'content'=>'<span class="text-success">Thêm mới Căn hộ thành công</span>',
                    'footer'=> Html::a('Tiếp tục thêm mới',['create'],['class'=>'btn btn-primary float-start','role'=>'modal-remote']).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else{
                return [
                    'title'=> "Thêm mới Căn hộ",
                    'content'=>$this->renderAjax('create', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => [],
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])

                ];
            }
        }else{
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                }
                $this->handleUpload($model);
                return $this->redirect(['index']);
            } else {
                return $this->render('create', [
                    'model' => $model,
                    'danhmuc' => $danhmuc,
                    'existingFiles' => [],
                ]);
            }
        }

    }

    /**
     * Updates an existing CanHo model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $danhmuc = DanhmucServices::getDanhmuc();

        $existingFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [CanHo::class, 'app\modules\quanly\models\CanHo', 'CanHo']])
            ->andWhere(['or', ['group_code' => 'CAN_HO_HINHANH'], ['group_code' => null], ['group_code' => '']])
            ->all();

        $existingDocFiles = SysFiles::find()
            ->where(['object_id' => $model->id])
            ->andWhere(['object_type' => [CanHo::class, 'app\modules\quanly\models\CanHo', 'CanHo']])
            ->andWhere(['group_code' => 'CAN_HO_TAILIEU'])
            ->all();

        if($request->isAjax){
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Cập nhật Căn hộ #".$id,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => $existingFiles,
                        'existingDocFiles' => $existingDocFiles,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else if($model->load($request->post()) && $model->save()){
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                }
                $this->handleUpload($model);
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Căn hộ #".$id,
                    'content'=>$this->renderAjax('view', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"]).
                            Html::a('Cập nhật',['update','id'=>$id],['class'=>'btn btn-primary float-start','role'=>'modal-remote'])
                ];
            }else{
                 return [
                    'title'=> "Cập nhật Căn hộ #".$id,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                        'existingFiles' => $existingFiles,
                        'existingDocFiles' => $existingDocFiles,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }
        }else{
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                if ($request->post('chuho_submitted') !== null || $request->post('ChuHo') !== null) {
                    ChuHo::saveForCanHo($model->id, $request->post('ChuHo', []));
                }
                $this->handleUpload($model);
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'danhmuc' => $danhmuc,
                    'existingFiles' => $existingFiles,
                    'existingDocFiles' => $existingDocFiles,
                ]);
            }
        }
    }

    /**
     * Delete an existing CanHo model.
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
                $model->save(false);
                return [
                    'forcedClose' => true,
                    'redirect' => Url::to(['index'])
                ];
            } else {
                return [
                    'title' => "Xoá Căn hộ #" . $id,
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

    public function actionImport()
    {
        $excelTemp = new ExcelTemp();
        $request = Yii::$app->request;
        $results = [];
        $summary = [
            'new' => 0,
            'updated' => 0,
            'error' => 0,
        ];

        if ($request->isPost) {
            $excelTemp->fileupload = UploadedFile::getInstance($excelTemp, 'fileupload');
            if ($excelTemp->validate()) {
                $path = 'uploads/temp/';
                if (!is_dir($path)) {
                    mkdir($path, 0777, true);
                }
                $fileName = time() . '.' . $excelTemp->fileupload->extension;
                $filePath = $path . $fileName;

                if ($excelTemp->fileupload->saveAs($filePath)) {
                    $rows = [];
                    try {
                        $spreadsheet = IOFactory::load($filePath);
                        $sheet = $spreadsheet->getActiveSheet();
                        $rows = $sheet->toArray();
                        // Remove header
                        array_shift($rows);
                    } catch (\Exception $e) {
                        Yii::$app->session->setFlash('uploadError', 'Lỗi đọc file: ' . $e->getMessage());
                    }

                    if (!empty($rows)) {
                        foreach ($rows as $index => $row) {
                            if (empty($row[0])) continue;

                            $sohieu_can = (string)$row[0];
                            $model = CanHo::findOne(['sohieu_can' => $sohieu_can]);
                            $isNew = false;

                            if (!$model) {
                                $model = new CanHo();
                                $model->sohieu_can = $sohieu_can;
                                $isNew = true;
                            }

                            try {
                                $model->tang = (string)$row[1];
                                $model->khoi = (string)$row[2];
                                $model->dientich = (float)$row[3];
                                $model->dai = (float)$row[4];
                                $model->rong = (float)$row[5];
                                
                                if (!empty($row[6])) {
                                    $dateStr = (string)$row[6];
                                    $timestamp = strtotime(str_replace('/', '-', $dateStr));
                                    if ($timestamp) {
                                        $model->ngay_tiepnhan = date('Y-m-d', $timestamp);
                                    } else {
                                        $model->ngay_tiepnhan = $dateStr;
                                    }
                                } else {
                                    $model->ngay_tiepnhan = null;
                                }
                                
                                if (!empty($row[7])) {
                                    $model->bienban_bangiao = (string)$row[7];
                                }

                                $model->dvci = (string)$row[8];//Đơn vị bàn giao
                                $model->quyetdinh = (string)$row[9];

                                if (isset($row[10])) {
                                    $status = mb_strtolower(trim($row[10]), 'UTF-8');
                                    if (strpos($status, 'Đã phân bổ') !== false) {
                                        $model->trangthaisudung_id = 2; 
                                    } elseif (strpos($status, 'Còn trống') !== false) {
                                        $model->trangthaisudung_id = 1; 
                                    }
                                }

                                $ghichu = [];
                                if (!empty($row[2])) $ghichu[] = "Block: " . $row[2];
                                if (!empty($row[6])) $ghichu[] = "Ngày tiếp nhận: " . $row[6];
                                if (!empty($row[8])) $ghichu[] = "Đơn vị BG: " . $row[8];
                                if (!empty($row[9])) $ghichu[] = "Pháp lý: " . $row[9];

                                if (!empty($ghichu)) {
                                    $model->ghichu = implode(', ', $ghichu);
                                }

                                if ($model->save()) {
                                    if ($isNew) {
                                        $summary['new']++;
                                        $actionStatus = 'Thêm mới';
                                    } else {
                                        $summary['updated']++;
                                        $actionStatus = 'Cập nhật';
                                    }
                                    $results[] = [
                                        'data' => $model,
                                        'action' => $actionStatus,
                                        'status' => true,
                                        'message' => ''
                                    ];
                                } else {
                                    $summary['error']++;
                                    $results[] = [
                                        'data' => $model,
                                        'action' => $isNew ? 'Thêm mới' : 'Cập nhật',
                                        'status' => false,
                                        'message' => implode(', ', $model->getFirstErrors())
                                    ];
                                }
                            } catch (\Exception $e) {
                                $summary['error']++;
                                $results[] = [
                                    'data' => $model,
                                    'action' => $isNew ? 'Thêm mới' : 'Cập nhật',
                                    'status' => false,
                                    'message' => 'Lỗi dữ liệu: ' . $e->getMessage()
                                ];
                            }
                        }
                    }
                    if (file_exists($filePath)) unlink($filePath);
                }
            } else {
                Yii::$app->session->setFlash('uploadError', 'Lỗi tải file: ' . implode(', ', $excelTemp->getFirstErrors()));
            }
        }

        return $this->render('import', [
            'excelTemp' => $excelTemp,
            'results' => $results,
            'summary' => $summary,
        ]);
    }

    private function handleUpload($model)
    {
        $files = UploadedFile::getInstances($model, 'file_attach');
        if (empty($files)) {
            $files = UploadedFile::getInstancesByName('file_attach');
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        $rejectedFiles = [];

        if (!empty($files)) {
            $path = 'uploads/can-ho/' . $model->id . '/';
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
                    $sysFile->object_type = CanHo::class;
                    $sysFile->group_code = 'CAN_HO_HINHANH';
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
            $docPath = 'uploads/can-ho/' . $model->id . '/docs/';
            if (!is_dir($docPath)) {
                mkdir($docPath, 0777, true);
            }

            foreach ($docFiles as $file) {
                $ext = strtolower($file->extension);
                $fileName = time() . '_' . rand(100, 999) . '_' . $file->baseName . '.' . $ext;
                if ($file->saveAs($docPath . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = CanHo::class;
                    $sysFile->group_code = 'CAN_HO_TAILIEU';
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
        if ($file && $file->delete()) {
            if (file_exists($file->file_path)) unlink($file->file_path);
            return ['success' => true];
        }
        return ['success' => false, 'message' => 'Lỗi khi xóa file.'];
    }
    
    /**
     * Finds the CanHo model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CanHo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = CanHo::findOne($id)) !== null) {
            // Kiểm tra phân quyền: Phường xã chỉ được truy cập Căn hộ thuộc địa bàn
            if (!AuthService::isAdmin() && AuthService::isPhuongxa()) {
                $phuongxaId = AuthService::getPhuongxaId();
                if ($phuongxaId && $model->chungcu && $model->chungcu->phuongxa_id != $phuongxaId) {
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
