<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\KhuTdcSearch;
use app\modules\base\BaseController;
use app\modules\commons\models\SysFiles;
use app\modules\quanly\models\NenDat;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;
use app\modules\services\DanhmucServices;
use yii\web\UploadedFile;

/**
 * KhuTdcController implements the CRUD actions for KhuTdc model.
 */
class KhuTdcController extends BaseController
{

    public $title = "Khu hạ tầng kỹ thuật";

    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view', 'list'],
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
                            // Chỉ Admin và Sở Xây Dựng có quyền ghi dữ liệu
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
     * Lists all KhuTdc models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new KhuTdcSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Phân quyền: Nếu là Phường/Xã thì chỉ thấy Khu hạ tầng kỹ thuật trong địa bàn của mình
        if (!AuthService::isAdmin() && AuthService::isPhuongxa()) {
            $phuongxaId = AuthService::getPhuongxaId();
            if ($phuongxaId) {
                $dataProvider->query->andWhere(['phuongxa_id' => $phuongxaId]);
            }
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Provides JSON list of matching KhuTdc for select2 ajax requests.
     * @param string|null $q search term
     * @return array
     */
    public function actionList($q = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $out = ['results' => []];
        if (!is_null($q)) {
            // include phường/xã name in parentheses for easier identification
            $data = KhuTdc::find()
                ->alias('k')
                ->joinWith('phuongxa px')
                ->select(["k.id", "concat(k.ten_khu, ' (', px.ten, ')') as text"])
                ->where(['ilike', 'k.ten_khu', $q])
                ->andWhere(['k.status' => 1])
                ->limit(20)
                ->asArray()
                ->all();
            $out['results'] = $data;
        }
        return $out;
    }


    /**
     * Displays a single KhuTdc model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        $nenDatQuery = NenDat::find()->where(['status' => 1, 'khu_tdc_id' => $id]);
        $countNenDat = (clone $nenDatQuery)->count();
        $countNenDatDaBanGiao = (clone $nenDatQuery)->andWhere(['tiendo_id' => 2])->count();
        $countNenDatChuaBoTri = (clone $nenDatQuery)->andWhere(['tiendo_id' => [1,4]])->count();
        $countNenDatDaBoTri = (clone $nenDatQuery)->andWhere(['tiendo_id' => 3])->count();

        $searchModel = new \app\modules\quanly\models\NenDatSearch();
        $queryParams = $request->queryParams;
        // Xóa tham số 'id' trên URL để NenDatSearch không hiểu nhầm là id của nền đất
        if (isset($queryParams['id'])) {
            unset($queryParams['id']);
        }
        $dataProvider = $searchModel->search($queryParams);
        $dataProvider->query->andWhere(['nen_dat.khu_tdc_id' => $model->id]);
        $dataProvider->pagination->pageSize = 10;

        if($request->isAjax && !$request->isPjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                    'title'=> "Khu hạ tầng kỹ thuật #".$id,
                    'content'=>$this->renderAjax('view', [
                        'model' => $model,
                        'searchModel' => $searchModel,
                        'dataProvider' => $dataProvider,
                        'countNenDat' => $countNenDat,
                        'countNenDatDaBanGiao' => $countNenDatDaBanGiao,
                        'countNenDatChuaBoTri' => $countNenDatChuaBoTri,
                        'countNenDatDaBoTri' => $countNenDatDaBoTri,
                    ]),
                    'footer'=> Html::a('Cập nhật',['update','id'=>$id],['class'=>'btn btn-primary float-start','role'=>'modal-remote']).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
        }else{
            return $this->render('view', [
                'model' => $model,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'countNenDat' => $countNenDat,
                'countNenDatDaBanGiao' => $countNenDatDaBanGiao,
                'countNenDatChuaBoTri' => $countNenDatChuaBoTri,
                'countNenDatDaBoTri' => $countNenDatDaBoTri,
            ]);
        }
    }

    /**
     * Creates a new KhuTdc model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($duan_id = null)
    {
        $request = Yii::$app->request;
        $model = new KhuTdc();

        if ($duan_id) {
            $model->duan_id = $duan_id;
        }

       if ($model->load($request->post()) && $model->save()) {
            $this->handleUpload($model);
            return $this->redirect(['index']);
        } else {
            return $this->render('create', [
                'model' => $model,
                'danhmuc' => DanhmucServices::getDanhmuc(),
                'existingFiles' => [],
            ]);
        }

    }

    /**
     * Updates an existing KhuTdc model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        $existingFiles = SysFiles::find()->where([
            'object_id' => $model->id,
            'object_type' => KhuTdc::class,
            'group_code' => 'KHU_TDC_HINHANH'
        ])->all();

        if ($model->load($request->post()) && $model->save()) {
            $this->handleUpload($model);
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
                'danhmuc' => DanhmucServices::getDanhmuc(),
                'existingFiles' => $existingFiles,
            ]);
        }
    }

    /**
     * Delete an existing KhuTdc model.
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
                    'title' => "Xoá Khu hạ tầng kỹ thuật #" . $id,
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

    private function handleUpload($model)
    {
        $files = UploadedFile::getInstances($model, 'file_attach');
        if (!empty($files)) {
            $path = 'uploads/khu-tdc/' . $model->id . '/';
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            
            foreach ($files as $file) {
                $fileName = time() . '_' . $file->baseName . '.' . $file->extension;
                if ($file->saveAs($path . $fileName)) {
                    $sysFile = new SysFiles();
                    $sysFile->object_id = $model->id;
                    $sysFile->object_type = KhuTdc::class;
                    $sysFile->group_code = 'KHU_TDC_HINHANH';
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
        if ($file && $file->delete()) {
            if (file_exists($file->file_path)) unlink($file->file_path);
            return ['success' => true];
        }
        return ['success' => false, 'message' => 'Lỗi khi xóa file.'];
    }
    
    /**
     * Finds the KhuTdc model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return KhuTdc the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = KhuTdc::findOne($id)) !== null) {
            // Kiểm tra phân quyền: Phường xã chỉ được truy cập Khu TĐC thuộc địa bàn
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
