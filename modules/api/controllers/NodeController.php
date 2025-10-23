<?php

namespace app\modules\api\controllers;

use app\modules\api\services\ApiService;
use app\modules\lopdulieu\models\Lopdulieu;
use Yii;
use yii\filters\VerbFilter;
use yii\rest\Controller;
use yii\web\Response;

class NodeController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        $behaviors['verbs'] = [
            'class' => VerbFilter::class,
            'actions' => [
                'get-records' => ['GET'],
                'get-record'  => ['GET'],
                'add' => ['POST'],
                'update' => ['PUT', 'PATCH'],
                'delete'  => ['DELETE'],
                'deletes' => ['DELETE'],
                'move' => ['POST'],
            ],
        ];

        return $behaviors;
    }


    private function getTable($id)
    {
        $lopdulieu = Lopdulieu::findOne($id);
        if (!$lopdulieu) {
            return ApiService::checkNotFound("Không tìm thấy lớp dữ liệu");
        }

        $tableName = $lopdulieu->ten_bang;
        $schema = Yii::$app->db->schema;
        $tableSchema = $schema->getTableSchema($tableName, true);

        if (!$tableSchema) {
            return [
                'success' => false,
                'message' => "Bảng dữ liệu $tableName không tồn tại",
                'tableName' => null,
                'schema' => $schema,
                'tableSchema' => null,
            ];
        }

        return [
            'success' => true,
            'message' => null,
            'tableName' => $tableName,
            'schema' => $schema,
            'tableSchema' => $tableSchema,
        ];
    }

    /**
     * GET all records
     */
    public function actionGetRecords($id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $table = $this->getTable($id);
        if (!$table['success']) {
            return $table;
        }
        $rows = (new \yii\db\Query())
            ->from($table['tableName'])
            ->all();
        return [
            'success' => true,
            'records' => $rows
        ];
    }

    /**
     * GET record by id
     */
    public function actionGetRecord($lopdulieu_id, $doituong_id, $fields = null)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $table = $this->getTable($lopdulieu_id);
        if (!$table['success']) {
            return $table;
        }
        $select = '*';
        $invalid = [];

        if ($fields) {
            $attrs = array_map('trim', explode(',', $fields));
            $validCols = array_keys($table['tableSchema']->columns);

            $valid = [];
            foreach ($attrs as $attr) {
                if (in_array($attr, $validCols)) {
                    $valid[] = $attr;
                } else {
                    $invalid[] = $attr;
                }
            }

            if (!empty($invalid)) {
                return [
                    'success' => false,
                    'message' => 'Có thuộc tính không hợp lệ',
                    'invalid_fields' => $invalid
                ];
            }

            if (!empty($valid)) {
                $select = $valid;
            } else {
                return [
                    'success' => false,
                    'message' => 'Không có thuộc tính hợp lệ'
                ];
            }
        }

        $row = (new \yii\db\Query())
            ->select($select)
            ->from($table['tableName'])
            ->where(['id' => $doituong_id])
            ->one();

        if (!$row) {
            return ApiService::checkNotFound("Không tìm thấy dữ liệu #$doituong_id trong bảng {$table['tableName']}");
        }

        return [
            'success' => true,
            'object' => $row,
        ];
    }

    /**
     * POST: add new record
     * 
     */
    public function actionAdd($id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $table = $this->getTable($id);
        if (!$table['success']) {
            return $table;
        }
        $tableName   = $table['tableName'];
        $tableSchema = $table['tableSchema'];
        $requestData = Yii::$app->request->post();
        if (empty($requestData)) {
            return [
                'success' => false,
                'message' => 'Dữ liệu gửi lên rỗng',
            ];
        }

        $validCols = array_keys($tableSchema->columns);
        $insertData = [];
        $invalid = [];

        foreach ($requestData as $col => $val) {
            if (in_array($col, $validCols)) {
                $insertData[$col] = $val;
            } else {
                $invalid[] = $col;
            }
        }

        if (!empty($invalid)) {
            return [
                'success' => false,
                'message' => 'Có trường không hợp lệ',
                'invalid_fields' => $invalid,
            ];
        }

        try {
            Yii::$app->db->createCommand()
                ->insert($tableName, $insertData)
                ->execute();

            $lastId = Yii::$app->db->getLastInsertID();

            $row = (new \yii\db\Query())
                ->from($tableName)
                ->where(['id' => $lastId])
                ->one();

            return [
                'success' => true,
                'message' => "Thêm mới thành công vào bảng $tableName",
                'data'  => $row,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Lỗi khi thêm dữ liệu: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * PUT/PATCH: update record by lopdulieu id
     */
    public function actionUpdate($id, $record_id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $table = $this->getTable($id);
        if (!$table['success']) {
            return $table;
        }

        $tableName   = $table['tableName'];
        $tableSchema = $table['tableSchema'];

        $requestData = Yii::$app->request->post();
        if (empty($requestData)) {
            return [
                'success' => false,
                'message' => 'Dữ liệu gửi lên rỗng',
            ];
        }

        $validCols = array_keys($tableSchema->columns);
        $updateData = [];
        $invalid = [];

        foreach ($requestData as $col => $val) {
            if (in_array($col, $validCols)) {
                if ($col === 'id') continue;
                $updateData[$col] = $val;
            } else {
                $invalid[] = $col;
            }
        }

        if (!empty($invalid)) {
            return [
                'success' => false,
                'message' => 'Trường dữ liệu không hợp lệ',
                'invalid_fields' => $invalid,
            ];
        }

        if (empty($updateData)) {
            return [
                'success' => false,
                'message' => 'Không có trường hợp lệ để cập nhật',
            ];
        }

        try {
            $updated = Yii::$app->db->createCommand()
                ->update($tableName, $updateData, ['id' => $record_id])
                ->execute();

            if ($updated === 0) {
                return ApiService::checkNotFound("Không tìm thấy dữ liệu #$record_id trong bảng $tableName.");
            }

            $row = (new \yii\db\Query())
                ->from($tableName)
                ->where(['id' => $record_id])
                ->one();

            return [
                'success' => true,
                'message' => "Cập nhật thành công dữ liệu #$record_id trong bảng $tableName",
                'data'  => $row,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Lỗi khi cập nhật dữ liệu: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * DELETE: delete record by lopdulieu id + record id
     */
    public function actionDelete($id, $record_id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $table = $this->getTable($id);
        if (!$table['success']) {
            return $table;
        }

        $tableName = $table['tableName'];

        try {
            $deleted = Yii::$app->db->createCommand()
                ->delete($tableName, ['id' => $record_id])
                ->execute();

            if ($deleted === 0) {
                return ApiService::checkNotFound("Không tìm thấy dữ liệu #$record_id trong bảng $tableName.");
            }

            return [
                'success' => true,
                'message' => "Đã xóa dữ liệu #$record_id trong bảng $tableName"
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Lỗi khi xóa dữ liệu: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * DELETE: delete multiple records by lopdulieu id + list of record ids
     */
    public function actionDeletes($id, $record_id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $info = $this->getTable($id);
        if (!$info['success']) {
            return $info;
        }

        $tableName = $info['tableName'];
        $ids = array_filter(array_map('trim', explode(',', $record_id)));

        if (empty($ids)) {
            return [
                'success' => false,
                'message' => 'Danh sách dữ liệu rỗng hoặc không hợp lệ'
            ];
        }
        try {
            $deleted = Yii::$app->db->createCommand()
                ->delete($tableName, ['id' => $ids])
                ->execute();

            if ($deleted === 0) {
                return ApiService::checkNotFound("Không tìm thấy dữ liệu nào trong bảng $tableName có id: " . implode(',', $ids));
            }

            return [
                'success' => true,
                'message' => "Đã xóa $deleted dữ liệu trong bảng $tableName",
                'deleted_ids' => $ids
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Lỗi khi xóa dữ liệu: ' . $e->getMessage(),
            ];
        }
    }

    public function actionMove($lopdulieu_id, $doituong_id)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return ['success' => true, 'message' => 'Thành công'];
    }
}
