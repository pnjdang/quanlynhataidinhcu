<?php

namespace app\modules\quanly\controllers;

use Yii;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\DuanDtcSearch;
use app\modules\base\BaseController;
use app\modules\services\DanhmucServices;
use app\modules\services\AuthService;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * DuanDtcController implements the CRUD actions for DuanDtc model.
 */
class DuanDtcController extends BaseController
{

    public $title = "Dự án đầu tư công";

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
                            // Cho phép nếu là Admin hoặc các vai trò liên quan
                            return AuthService::isSoxaydung() || AuthService::isPhuongxa() || AuthService::isDonviquanly() || AuthService::isChudautu();
                        }
                    ],
                    [
                        'actions' => ['create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return AuthService::isPhuongxa() || AuthService::isDonviquanly() || AuthService::isChudautu();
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
     * Lists all DuanDtc models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DuanDtcSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Nếu là Chủ đầu tư, lọc dữ liệu theo chudautu_id
        if ($chudautuId = AuthService::getChudautuId()) {
            $dataProvider->query->andWhere(['chudautu_id' => $chudautuId]);
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    /**
     * Displays a single DuanDtc model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                    'title'=> "Dự án đầu tư công #".$id,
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
     * Creates a new DuanDtc model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new DuanDtc();
        
        // Tự động gán chudautu_id nếu tài khoản thuộc chủ đầu tư
        if ($chudautuId = AuthService::getChudautuId()) {
            $model->chudautu_id = $chudautuId;
        }

        if ($model->load($request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
                'danhmuc' => DanhmucServices::getDanhmuc(),
            ]);
        }

    }

    /**
     * Updates an existing DuanDtc model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($model->load($request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
                'danhmuc' => DanhmucServices::getDanhmuc(),
            ]);
        }
    }

    /**
     * Delete an existing DuanDtc model.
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
                    'title' => "Xoá Dự án đầu tư công #" . $id,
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
     * Finds the DuanDtc model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return DuanDtc the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = DuanDtc::findOne($id)) !== null) {
            // Kiểm tra quyền truy cập dữ liệu (nếu không phải admin và có chudautu_id)
            $chudautuId = AuthService::getChudautuId();
            if (!AuthService::isAdmin() && $chudautuId && $model->chudautu_id != $chudautuId) {
                Yii::$app->session->setFlash('danger', 'Bạn không được phép truy cập dự án này.');
                Yii::$app->response->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl)->send();
                exit;
            }
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
