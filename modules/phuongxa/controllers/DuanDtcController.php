<?php

namespace app\modules\phuongxa\controllers;

use Yii;
use app\modules\base\BaseController;
use app\modules\quanly\models\DotDangky;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\HoDan;
use app\modules\quanly\models\DuanDtcSearch;
use yii\data\ArrayDataProvider;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use app\modules\services\QuytrinhService;
use app\modules\commons\models\ResettlementProcess;
use yii\web\UploadedFile;
use app\modules\quanly\models\DotHodan;
use app\modules\quanly\models\DotCanho;
/**
 * DuanDtcController implements the CRUD actions for DuanDtc model.
 */
class DuanDtcController extends BaseController
{

    public $const;

    public function init()
    {
        parent::init();
        $this->const = [
            'title' => 'Phường xã',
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
     * Lists all DuanDtc models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new DuanDtcSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $data2 = DotDangky::find()->where(['status' => 1])->all();
        $dataProvider2 = new ArrayDataProvider([
            'allModels' => $data2,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'dataProvider2' => $dataProvider2,
            'const' => $this->const,
        ]);
    }


    /**
     * Detail all Duan models.
     * @return mixed
     */
    public function actionView($id)
    {
        $model = DotDangky::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $query = HoDan::find()
            ->innerJoin('dot_hodan', 'dot_hodan.hodan_id = ho_dan.id')
            ->where(['dot_hodan.dot_id' => $id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
        return $this->render('view', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Detail HoDan model.
     * @return mixed
     */
    public function actionHodan($id)
    {
        $model = HoDan::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        return $this->render('hodan', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        // $request = Yii::$app->request;
        // $model = new DuAn();

        // if ($model->load($request->post()) && $model->save()) {
        //     return $this->redirect(['view', 'id' => $model->id]);
        // } else {
            return $this->render('create');
        // }
    }

    public function actionTest()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $request = Yii::$app->request;
        $dotdangkyId = $request->post('id');

        if (!$dotdangkyId) {
            return ['success' => false, 'message' => 'Không tìm thấy ID đợt đăng ký.'];
        }
        try {
            $result = QuytrinhService::capMadinhdanh($dotdangkyId);
            //dd($result);
            return ['success' => true];
        } catch (\Throwable $th) {
            return ['success' => false, 'message' => $th->getMessage()];
        }
    }

    public function actionPheduyet($id)
    {
        $model = DotDangky::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Không tìm thấy đợt đăng ký.');
        }

        $query = ResettlementProcess::find()->where(['dot_dangky_id' => $id]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $request = Yii::$app->request;
        if ($request->isPost) {
            $btnAction = $request->post('btn_action');
            if ($btnAction) {
                list($action, $processId) = explode('_', $btnAction);
                if ($processId) {
                    $process = ResettlementProcess::findOne($processId);
                    if ($process) {
                        // Xử lý file đính kèm riêng cho từng dòng
                        $file = UploadedFile::getInstanceByName('file_' . $processId);
                        if ($file) {
                            $path = 'uploads/approval/';
                            if (!is_dir($path)) mkdir($path, 0777, true);
                            $fileName = time() . '_' . $processId . '_' . $file->baseName . '.' . $file->extension;
                            $file->saveAs($path . $fileName);
                            // Có thể lưu đường dẫn file vào DB nếu cần
                        }

                        $status = ($action === 'approve') ? 'approved' : 'rejected';
                        $process->status = $status;
                        if ($process->save()) {
                            Yii::$app->session->setFlash('success', "Đã " . ($action == 'approve' ? 'phê duyệt' : 'từ chối') . " hồ sơ thành công.");
                        }
                    }
                }
                return $this->refresh();
            }
        }

        return $this->render('pheduyet', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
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
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
