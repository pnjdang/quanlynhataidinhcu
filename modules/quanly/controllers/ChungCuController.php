<?php

namespace app\modules\quanly\controllers;

use app\modules\services\DanhmucServices;
use Yii;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\ChungCuSearch;
use app\modules\base\BaseController;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\services\AuthService;
use app\modules\commons\models\SysFiles;
use app\modules\Constant;
use app\modules\danhmuc\models\DmNguonvon;
use app\modules\quanly\models\CanHo;
use yii\web\UploadedFile;

/**
 * ChungCuController implements the CRUD actions for ChungCu model.
 */
class ChungCuController extends BaseController
{

    public $title = "Chung cư";
    public $url = 'index';

    /**
     * Lists all ChungCu models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ChungCuSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'danhmuc' => DanhmucServices::getDanhmuc(),
        ]);
    }


    /**
     * Displays a single ChungCu model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        $canHoQuery = CanHo::find()->where(['status' => 1, 'chungcu_id' => $id]);
        $countCanHo = (clone $canHoQuery)->count();
        $countCanHoDaBanGiao = (clone $canHoQuery)->andWhere(['tiendo_id' => 2])->count();
        $countCanHoChuaBoTri = (clone $canHoQuery)->andWhere(['tiendo_id' => [1,4]])->count();
        $countCanHoDaBoTri = (clone $canHoQuery)->andWhere(['tiendo_id' => 3])->count();

        $searchModel = new \app\modules\quanly\models\CanHoSearch();
        $queryParams = $request->queryParams;
        if (isset($queryParams['id'])) {
            unset($queryParams['id']);
        }
        $dataProvider = $searchModel->search($queryParams);
        $dataProvider->query->andWhere(['can_ho.chungcu_id' => $model->id]);
        $dataProvider->pagination->pageSize = 10;

        if($request->isAjax && !$request->isPjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            $footer = AuthService::canEditChungCu($model)
                ? Html::a('Cập nhật',['update','id'=>$id],['class'=>'btn btn-primary float-start','role'=>'modal-remote'])
                : '';
            $footer .= Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"]);
            return [
                    'title'=> "Chung cư #".$id,
                    'content'=>$this->renderAjax('view', [
                        'model' => $model,
                        'searchModel' => $searchModel,
                        'dataProvider' => $dataProvider,
                        'countCanHo' => $countCanHo,
                        'countCanHoDaBanGiao' => $countCanHoDaBanGiao,
                        'countCanHoChuaBoTri' => $countCanHoChuaBoTri,
                        'countCanHoDaBoTri' => $countCanHoDaBoTri,
                    ]),
                    'footer'=> $footer
                ];
        }else{
            return $this->render('view', [
                'model' => $model,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'countCanHo' => $countCanHo,
                'countCanHoDaBanGiao' => $countCanHoDaBanGiao,
                'countCanHoChuaBoTri' => $countCanHoChuaBoTri,
                'countCanHoDaBoTri' => $countCanHoDaBoTri,
            ]);
        }
    }

    /**
     * Creates a new ChungCu model.
     * @return mixed
     */
    public function actionCreate($duan_id = null)
    {
        if (!AuthService::canEditChungCu()) {
            throw new ForbiddenHttpException('Bạn không có quyền thêm mới Chung cư.');
        }
        $request = Yii::$app->request;
        $model = new ChungCu();

        if ($duan_id) {
            $model->duan_id = $duan_id;
        }

        if ($model->load($request->post()) && $model->save()) {
            $this->uploadFiles($model);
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
     * Updates an existing ChungCu model.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if (!AuthService::canEditChungCu($model)) {
            throw new ForbiddenHttpException('Bạn không có quyền chỉnh sửa thông tin Chung cư.');
        }

        $existingFiles = SysFiles::find()->where([
            'object_id' => $model->id,
            'object_type' => ChungCu::class,
            'group_code' => 'CHUNG_CU_HINHANH'
        ])->all();

        if ($model->load($request->post()) && $model->save()) {
            $this->uploadFiles($model);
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
     * Delete an existing ChungCu model.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        if (!AuthService::canEditChungCu($model)) {
            throw new ForbiddenHttpException('Bạn không có quyền xóa Chung cư.');
        }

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
                    'title' => "Xoá Chung cư #" . $id,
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

    protected function uploadFiles($model)
    {
        $files = UploadedFile::getInstancesByName('file_attach');
        if (empty($files)) {
            $files = UploadedFile::getInstances($model, 'file_attach');
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        $rejectedFiles = [];

        if (!empty($files)) {
            $path = 'uploads/chung-cu/' . $model->id . '/';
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
                    $sysFile->object_type = ChungCu::class;
                    $sysFile->group_code = 'CHUNG_CU_HINHANH';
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
    }

    public function actionDeleteFile($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (!AuthService::canEditChungCu()) {
            return ['success' => false, 'message' => 'Bạn không có quyền xóa tệp.'];
        }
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
     * AJAX select2 search for chung cư
     * @param string|null $q
     * @return array
     */
    public function actionList($q = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $out = ['results' => []];
        if (!is_null($q)) {
            $data = ChungCu::find()
                ->alias('c')
                ->joinWith('phuongxa px')
                ->select(["c.id", "concat(c.ten_chungcu, ' (', px.ten, ')') as text"])
                ->where(['ilike', 'c.ten_chungcu', $q])
                ->andWhere(['c.status' => 1])
                ->limit(20)
                ->asArray()
                ->all();
            $out['results'] = $data;
        }
        return $out;
    }

    /**
     * Finds the ChungCu model based on its primary key value.
     */
    protected function findModel($id)
    {
        if (($model = ChungCu::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
