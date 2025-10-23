<?php

namespace app\modules\danhmuc\controllers;

use Yii;
use app\modules\base\BaseController;
use app\modules\base\BaseModel;
use app\modules\base\Constant;
use app\modules\danhmuc\models\Giatri;
use app\modules\danhmuc\models\KieudulieuDanhsach;
use app\modules\danhmuc\models\KieudulieuDanhsachSearch;
use app\modules\danhmuc\models\Nguonphatsinh;
use app\services\UtilityService;
use Exception;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\UploadedFile;
use yii\web\View;

/**
 * KieudulieuDanhsachController implements the CRUD actions for KieudulieuDanhsach model.
 */
class KieudulieuDanhsachController extends BaseController
{

    public $const;

    public function init()
    {
        parent::init();
        $this->const = [
            'title' => 'Kiểu dữ liệu danh sách',
            'label' => [
                'index' => 'Tìm kiếm',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
                'giatri' => 'Giá trị',
            ],
            'url' => [
                'index' => 'Thêm mới',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
                'giatri' => 'Nguồn phát sinh',
            ],
        ];
    }

    /**
     * Lists all KieudulieuDanhsach models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new KieudulieuDanhsachSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'const' => $this->const,
        ]);
    }


    /**
     * Displays a single KieudulieuDanhsach model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $this->render('view', [
            'model' => $model,
            'const' => $this->const,
        ]);
    }

    /**
     * Creates a new KieudulieuDanhsach model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new KieudulieuDanhsach();

        if ($model->load($request->post()) && $model->validate()) {
            $ten_giatri = $request->post('ten_giatri', []);
            $flg_default = $request->post('flg_default', []);

            $gia_tri = [];
            foreach ($ten_giatri as $index => $ten) {
                $gia_tri[] = [
                    'ma_giatri' => $index + 1,
                    'ten_giatri' => $ten,
                    'flg_default' => isset($flg_default[$index]) ? true : false, // Set true/false based on the checkbox
                ];
            }

            $model->gia_tri = json_encode($gia_tri, JSON_UNESCAPED_UNICODE);
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'const' => $this->const,
        ]);
    }


    /**
     * Updates an existing KieudulieuDanhsach model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = KieudulieuDanhsach::findOne($id);

        $gia_tri = json_decode($model->gia_tri, true);

        if ($model->load($request->post()) && $model->validate()) {
            $ten_giatri = $request->post('ten_giatri', []);
            $flg_default = $request->post('flg_default', []);
            $gia_tri = [];
            foreach ($ten_giatri as $index => $ten) {
                $gia_tri[] = [
                    'ma_giatri' => $index + 1,
                    'ten_giatri' => $ten,
                    'flg_default' => isset($flg_default[$index]) ? true : false
                ];
            }

            $model->gia_tri = json_encode($gia_tri, JSON_UNESCAPED_UNICODE);
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        // Render the form with existing data for editing
        return $this->render('update', [
            'model' => $model,
            'const' => $this->const,
            'gia_tri' => $gia_tri,
        ]);
    }

    /**
     * Delete an existing KieudulieuDanhsach model.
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
                    'title' => "Xoá #" . $id,
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                        'const' => $this->const,
                    ]),
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-right', 'data-bs-dismiss' => "modal"]) .
                        Html::submitButton('Xóa', ['class' => 'btn btn-danger'])
                ];
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Finds the KieudulieuDanhsach model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return KieudulieuDanhsach the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = KieudulieuDanhsach::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
