<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\HoDan;
use app\modules\quanly\models\HoDanSearch;
use app\modules\base\BaseController;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;
use app\modules\services\DanhmucServices;

/**
 * HoDanController implements the CRUD actions for HoDan model.
 */
class HoDanController extends BaseController
{

    public $title = "Hộ dân";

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
                        'actions' => ['create', 'update', 'delete', 'create-modal'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            // Chỉ Admin và Sở Xây Dựng có quyền ghi dữ liệu
                            return AuthService::isAdmin() || 
                            AuthService::isDonviquanly() || 
                            AuthService::isPhuongxa() || 
                            AuthService::isSoxaydung();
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
     * Lists all HoDan models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new HoDanSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    /**
     * Displays a single HoDan model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                    'title'=> "Hộ dân #".$id,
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
     * Creates a new HoDan model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new HoDan();
        $danhmuc = DanhmucServices::getDanhmuc();

        if($request->isAjax){
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Thêm mới Hộ dân",
                    'content'=>$this->renderAjax('create', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else if($model->load($request->post()) && $model->save()){
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Thêm mới Hộ dân",
                    'content'=>'<span class="text-success">Thêm mới Hộ dân thành công</span>',
                    'footer'=> Html::a('Tiếp tục thêm mới',['create'],['class'=>'btn btn-primary float-start','role'=>'modal-remote']).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else{
                return [
                    'title'=> "Thêm mới Hộ dân",
                    'content'=>$this->renderAjax('create', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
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
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                    'danhmuc' => $danhmuc,
                ]);
            }
        }

    }

    /**
     * Updates an existing HoDan model.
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
        dd($danhmuc['loaigiaitoa']);

        if($request->isAjax){
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if($request->isGet){
                return [
                    'title'=> "Cập nhật Hộ dân #".$id,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
                    ]),
                    'footer'=> Html::button('Lưu',['class'=>'btn btn-primary float-start','type'=>"submit"]).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
            }else if($model->load($request->post()) && $model->save()){
                return [
                    'forceReload'=>'#crud-datatable-pjax',
                    'title'=> "Hộ dân #".$id,
                    'content'=>$this->renderAjax('view', [
                        'model' => $model,
                    ]),
                    'footer'=> Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"]).
                            Html::a('Cập nhật',['update','id'=>$id],['class'=>'btn btn-primary float-start','role'=>'modal-remote'])
                ];
            }else{
                 return [
                    'title'=> "Cập nhật Hộ dân #".$id,
                    'content'=>$this->renderAjax('update', [
                        'model' => $model,
                        'danhmuc' => $danhmuc,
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
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'danhmuc' => $danhmuc,
                ]);
            }
        }
    }

    /**
     * Delete an existing HoDan model.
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
                    'title' => "Xoá Hộ dân #" . $id,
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
     * Create ho dan for dot dangky from modal
     */
    public function actionCreateModal()
    {
        $request = Yii::$app->request;
        $dot_id = $request->get('dot_id') ?? $request->post('dot_id');
        $model = new HoDan();
        $danhmuc = DanhmucServices::getDanhmuc();

        if ($request->isPost && $model->load($request->post())) {
            if ($model->save()) {
                // Create relationship in dot_hodan
                try {
                    Yii::$app->db->createCommand()->insert('dot_hodan', [
                        'dot_id' => $dot_id,
                        'hodan_id' => $model->id,
                    ])->execute();
                } catch (\Exception $e) {
                    // Ignore if already exists
                }
                
                return 'SUCCESS';
            } else {
                // Return form with errors
                return $this->renderAjax('/ho-dan/create', [
                    'model' => $model,
                    'danhmuc' => $danhmuc,
                ]);
            }
        }

        return $this->renderAjax('/ho-dan/create', [
            'model' => $model,
            'danhmuc' => $danhmuc,
        ]);
    }

    
    /**
     * Finds the HoDan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return HoDan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = HoDan::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
