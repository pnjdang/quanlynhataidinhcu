<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\NenDatSearch;
use app\modules\base\BaseController;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use yii\web\UploadedFile;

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
                        'actions' => ['index', 'view'],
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
                $this->uploadFiles($model);
                return $this->redirect(['view', 'id' => $model->id]);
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
        
        $existingFiles = SysFiles::find()->where([
            'object_id' => $id,
            'object_type' => NenDat::class,
            'group_code' => 'NEN_DAT_HINHANH'
        ])->all();

        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Cập nhật Nền đất #".$id,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                        'existingFiles' => $existingFiles,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else if($model->load($request->post()) && $model->save()){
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
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }
        }else{
            if ($model->load($request->post()) && $model->save()) {
                $this->uploadFiles($model);
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'existingFiles' => $existingFiles,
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
                $model->save();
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

        if (!empty($files)) {
            $path = 'uploads/nen-dat/' . $model->id . '/';
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            
            foreach ($files as $file) {
                $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                if ($file->saveAs($path . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = NenDat::class;
                    $sysFile->group_code = 'NEN_DAT_HINHANH';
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