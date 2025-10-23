<?php

namespace app\modules\danhmuc\controllers;

use Yii;
use app\modules\base\BaseController;
use app\modules\danhmuc\models\CautrucLopdulieu;
use app\modules\danhmuc\models\CautrucLopdulieuSearch;
use app\modules\danhmuc\models\Type;
use yii\web\NotFoundHttpException;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * CautrucLopdulieuController implements the CRUD actions for CautrucLopdulieu model.
 */
class CautrucLopdulieuController extends BaseController
{

    public $const;

    public function init()
    {
        parent::init();
        $this->const = [
            'title' => 'Cấu trúc của lớp dữ liệu',
            'label' => [
                'index' => 'Tìm kiếm',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
            ],
            'url' => [
                'index' => 'Thêm mới',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
            ],
        ];
    }

    /**
     * Lists all CautrucLopdulieu models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CautrucLopdulieuSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'const' => $this->const
        ]);
    }


    /**
     * Displays a single CautrucLopdulieu model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
            'const' => $this->const,
        ]);
    }

    /**
     * Creates a new CautrucLopdulieu model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new CautrucLopdulieu();

        if (!empty($model->lop_du_lieu)) {
            $tableSchema = Yii::$app->db->schema->getTableSchema($model->lop_du_lieu);
            if ($tableSchema !== null) {
                foreach ($tableSchema->columns as $column) {
                    $columns[] = ['name' => $column->name];
                }
            } else {
                $columns = [
                    ['name' => 'Mã số'],
                    ['name' => 'Địa chỉ'],
                    ['name' => 'Thông tin chi tiết'],
                    ['name' => 'Ngày tạo'],
                ];
            }
        } else {
            $columns = [
                ['name' => 'Mã số'],
                ['name' => 'Địa chỉ'],
                ['name' => 'Thông tin chi tiết'],
                ['name' => 'Ngày tạo'],
            ];
        }
        if ($model->load($request->post()) && $model->validate()) {
            $model->save();
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
                'const' => $this->const,
                'type' => Type::find()->orderBy('id')->all(),
                'columns' => $columns
            ]);
        }
    }

    /**
     * Updates an existing CautrucLopdulieu model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
         if (!empty($model->lop_du_lieu)) {
            $tableSchema = Yii::$app->db->schema->getTableSchema($model->lop_du_lieu);
            if ($tableSchema !== null) {
                foreach ($tableSchema->columns as $column) {
                    $columns[] = ['name' => $column->name];
                }
            } else {
                $columns = [
                    ['name' => 'Mã số'],
                    ['name' => 'Địa chỉ'],
                    ['name' => 'Thông tin chi tiết'],
                    ['name' => 'Ngày tạo'],
                ];
            }
        } else {
            $columns = [
                ['name' => 'Mã số'],
                ['name' => 'Địa chỉ'],
                ['name' => 'Thông tin chi tiết'],
                ['name' => 'Ngày tạo'],
            ];
        }
        if ($model->load($request->post()) && $model->validate()) {
            $model->save();
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
                'const' => $this->const,
                'type' => Type::find()->orderBy('id')->all(),
                'columns' => $columns
            ]);
        }
    }

    /**
     * Delete an existing CautrucLopdulieu model.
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
     * Finds the CautrucLopdulieu model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CautrucLopdulieu the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = CautrucLopdulieu::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
