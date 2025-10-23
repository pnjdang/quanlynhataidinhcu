<?php

namespace app\modules\api\controllers;

use app\modules\api\services\ApiService;
use app\modules\base\Constant;
use app\modules\history\models\VersionData;
use app\modules\lopdulieu\models\Lopdulieu;
use app\modules\lopdulieu\services\CaythumucService;
use app\services\UtilityService;
use Yii;
use yii\rest\Controller;
use yii\web\Response;

class HistoryController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        $behaviors['verbs'] = [
            'class' => \yii\filters\VerbFilter::class,
            'actions' => [
                'index'   => ['GET'],
                'recover' => ['POST']
            ],
        ];

        return $behaviors;
    }


    /**
     * GET /history?id
     */
    public function actionIndex($id, $record_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $lopdulieu = Lopdulieu::findOne(['id' => $id]);
        if (!$lopdulieu) {
            return ApiService::checkNotFound("Lớp dữ liệu không tồn tại.");
        }

        $record = (new \yii\db\Query())
            ->from($lopdulieu->ten_bang)
            ->where(['id' => $record_id])
            ->one();
        if (!$record) {
            return ApiService::checkNotFound("Không tìm thấy đối tượng.");
        }
        $versions = VersionData::find()
            ->where(['object_type' => $lopdulieu->ten_bang, 'object_id' => $record_id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        if (!$versions) {
            return ApiService::checkNotFound("Không tìm thấy lịch sử dữ liệu.");
        }

        $history = [];
        foreach ($versions as $version) {
            $decodedData = json_decode($version->data, true);
            $history[] = [
                'id' => $version->id,
                'action' => $version->action,
                'username' => $version->username,
                'created_at' => $version->created_at,
                'data' => $decodedData
            ];
        }

        return [
            'success' => true,
            'object_type' => $lopdulieu->ten_bang,
            'object_id' => $record_id,
            'history' => $history
        ];
    }

    public function actionRecover($id, $record_id, $version_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $lopdulieu = Lopdulieu::findOne($id);
        if (!$lopdulieu) {
            Yii::$app->response->statusCode = 404;
            return ApiService::checkNotFound("Lớp dữ liệu không tồn tại.");
        }
        $record = (new \yii\db\Query())
            ->from($lopdulieu->ten_bang)
            ->where(['id' => $record_id])
            ->one();
        if (!$record) {
            return ApiService::checkNotFound("Không tìm thấy đối tượng.");
        }
        $version = VersionData::findOne([
            'id' => $version_id,
            'object_type' => $lopdulieu->ten_bang,
            'object_id' => $record_id
        ]);

        if (!$version) {
            return ApiService::checkNotFound("Lịch sử lớp dữ liệu không tồn tại.");
        }

        $data = json_decode($version->data, true);
        try {
            $updated = Yii::$app->db->createCommand()
                ->update($lopdulieu->ten_bang, $data, ['id' => $record_id])
                ->execute();
            if ($updated) {
                // UtilityService::logVersionData(
                //     Constant::ACTION_CHANGE,
                //     $lopdulieu->ten_bang,
                //     $record_id,
                //     json_encode($data, JSON_UNESCAPED_UNICODE)
                // );
                return [
                    'success' => true,
                    'message' => "Dữ liệu #$record_id đã được phục hồi về #$version_id",
                    'object_type' => $lopdulieu->ten_bang,
                    'object_id' => $record_id,
                    'restored_data' => $data
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Không thể phục hồi đối tượng về phiên bản cũ.'
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Lỗi trong khi phục hồi đối tượng: ' . $e->getMessage()
            ];
        }
    }
}
