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
use yii\web\UploadedFile;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\commons\models\SysFiles;

/**
 * DuanDtcController implements the CRUD actions for DuanDtc model.
 */
class DuanDtcController extends BaseController
{

    public $title = "Dự án có nhu cầu tái định cư";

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

        // Lọc dữ liệu nếu là tài khoản Phường/Xã (và không phải Admin)
        if (!AuthService::isAdmin() && ($phuongxaId = AuthService::getPhuongxaId())) {
            $dataProvider->query->andWhere([
                'duan_dtc.id' => (new \yii\db\Query())
                    ->select('duan_id')
                    ->from('duantdc_px')
                    ->where(['phuongxa_id' => $phuongxaId])
            ]);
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
        $model = $this->findModel($id);
        $files = SysFiles::find()->where([
            'object_id' => $model->id,
            'object_type' => DuanDtc::class,
        ])->all();

        if($request->isAjax){
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                    'title'=> "Dự án có nhu cầu tái định cư #".$id,
                    'content'=>$this->renderAjax('view', [
                        'model' => $model,
                        'files' => $files,
                    ]),
                    'footer'=> Html::a('Cập nhật',['update','id'=>$id],['class'=>'btn btn-primary float-start','role'=>'modal-remote']).
                            Html::button('Đóng',['class'=>'btn btn-light float-end','data-bs-dismiss'=>"modal"])
                ];
        }else{
            return $this->render('view', [
                'model' => $model,
                'files' => $files,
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

        $existingFiles = SysFiles::find()->where([
            'object_id' => $model->id,
            'object_type' => DuanDtc::class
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
                $db = Yii::$app->db;
                $tx = $db->beginTransaction();
                try {
                    $userId = Yii::$app->user->id ?? null;
                    // Tra cứu toàn bộ các Đợt đăng ký thuộc dự án để gỡ căn hộ/nền đất và xóa mềm từng đợt trước
                    $dots = \app\modules\quanly\models\DotDangky::find()
                        ->where(['duan_id' => $model->id])
                        ->all();
                    foreach ($dots as $dot) {
                        \app\modules\quanly\models\DotDangky::softDeleteWithCascade($dot, $userId);
                    }

                    $model->status = 0;
                    $model->updated_at = date('Y-m-d H:i:s');
                    if ($userId !== null) {
                        $model->updated_by = (int) $userId;
                    }
                    $model->save(false);
                    $tx->commit();
                } catch (\Throwable $e) {
                    if ($tx->getIsActive()) {
                        $tx->rollBack();
                    }
                    return [
                        'title' => "Lỗi xóa Dự án #" . $id,
                        'content' => '<div class="alert alert-danger mb-0">Không thể xóa dự án: ' . Html::encode($e->getMessage()) . '</div>',
                        'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"]),
                    ];
                }

                return [
                    'forcedClose' => true,
                    'redirect' => Url::to(['index'])
                ];
            } else {
                $dotIds = (new \yii\db\Query())
                    ->select('id')
                    ->from('dot_dangky')
                    ->where(['duan_id' => $model->id, 'status' => 1])
                    ->column();
                $canhoCount = empty($dotIds) ? 0 : (int) (new \yii\db\Query())->from('dot_canho')->where(['dot_id' => $dotIds])->count();
                $nendatCount = empty($dotIds) ? 0 : (int) (new \yii\db\Query())->from('dot_nendat')->where(['dot_id' => $dotIds])->count();

                return [
                    'title' => "Xoá Dự án có nhu cầu tái định cư #" . $id,
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                        'dotCount' => count($dotIds),
                        'canhoCount' => $canhoCount,
                        'nendatCount' => $nendatCount,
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
     * AJAX select2 search for Dự án (duan_dtc)
     * @param string|null $q
     * @return array
     */
    public function actionList($q = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $out = ['results' => []];
        if (!is_null($q)) {
            $out['results'] = DuanDtc::find()
                ->select(["id", "concat(ten, CASE WHEN ma IS NOT NULL AND ma <> '' THEN concat(' (', ma, ')') ELSE '' END) AS text"])
                ->where(['or', ['ilike', 'ten', $q], ['ilike', 'ma', $q]])
                ->andWhere(['status' => 1])
                ->orderBy(['ten' => SORT_ASC])
                ->limit(20)
                ->asArray()
                ->all();
        }
        return $out;
    }

    private function handleUpload($model)
    {
        $files = UploadedFile::getInstances($model, 'file_tailieu');
        $files_bando = UploadedFile::getInstancesByName('file_bando');
        if (empty($files) && empty($files_bando)) {
            return;
        }

        $path = 'uploads/duan-dtc/' . $model->id . '/';
        if (!is_dir($path)) {
            \yii\helpers\FileHelper::createDirectory($path, 0775, true);
        }

        $saveUploadedFile = function (UploadedFile $file, $groupCode) use ($model, $path) {
            // Làm sạch tên file an toàn cho Windows NTFS (loại ký tự cấm và dấu chấm cuối khi file không có đuôi)
            $safeBase = preg_replace('/[\\\\\/:*?"<>|\r\n\t]+/', '_', (string) $file->baseName);
            $safeBase = trim($safeBase, " .\t\n\r\0\x0B");
            if ($safeBase === '') {
                $safeBase = 'file';
            }
            $ext = preg_replace('/[^a-zA-Z0-9]/', '', (string) $file->extension);
            $fileName = time() . '_' . uniqid() . '_' . $safeBase . ($ext !== '' ? '.' . $ext : '');
            if ($file->saveAs($path . $fileName)) {
                $sysFile = new SysFiles();
                $sysFile->object_id = $model->id;
                $sysFile->object_type = DuanDtc::class;
                $sysFile->group_code = $groupCode;
                $sysFile->file_name = $file->name;
                $sysFile->file_path = $path . $fileName;
                $sysFile->file_ext = $ext;
                $sysFile->file_mime = $file->type;
                $sysFile->file_size = $file->size;
                $sysFile->created_at = date('Y-m-d H:i:s');
                $sysFile->created_by = Yii::$app->user->id ?? null;
                $sysFile->save();
            }
        };

        // Handle legal documents (multiple)
        foreach ($files as $file) {
            $saveUploadedFile($file, 'DUAN_DTC_TAILIEU');
        }

        // Handle map files (multiple)
        foreach ($files_bando as $file_bando) {
            $saveUploadedFile($file_bando, 'DUAN_DTC_BANDO');
        }
    }

    public function actionDownloadFile($id)
    {
        $file = SysFiles::findOne($id);
        $absoluteFilePath = Yii::getAlias('@webroot') . '/' . $file->file_path; // Sử dụng đường dẫn tuyệt đối
        if ($file && file_exists($absoluteFilePath)) {
            return Yii::$app->response->sendFile($absoluteFilePath, $file->file_name);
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
        if ($file->delete()) {
            return ['success' => true];
        }
        return ['success' => false, 'message' => 'Lỗi khi xóa file khỏi cơ sở dữ liệu.'];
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
