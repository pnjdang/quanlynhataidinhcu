<?php

namespace app\modules\api\controllers;

use app\modules\api\services\ApiService;
use app\modules\Constant;
use app\modules\lopdulieu\models\Lopdulieu;
use app\modules\lopdulieu\models\Style;
use Yii;
use yii\rest\Controller;
use yii\web\Response;

class LopdulieuController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        $behaviors['verbs'] = [
            'class' => \yii\filters\VerbFilter::class,
            'actions' => [
                'index' => ['GET'],
                'style' => ['GET'],
                'search' => ['GET'],
            ],
        ];

        return $behaviors;
    }

    /**
     * GET /lopdulieu
     */
    public function actionIndex($id = null)
    {
        if ($id !== null) {
            $model = Lopdulieu::find()
                ->where([
                    'id' => $id,
                    'status' => Constant::STATUS_ACTIVE
                ])
                ->one();
            if (!$model) {
                return ApiService::checkNotFound("Lớp dữ liệu '{$id}' không tồn tại.");
            }

            return [
                'success' => true,
                'ten' => $model->ten,
                'kieudulieu' => $model->kieudulieu,
                'ten_bang' => $model->ten_bang
            ];
        }

        $all = Lopdulieu::find()
            ->where(['status' => Constant::STATUS_ACTIVE])
            ->all();

        return array_map(function ($m) {
            return [
                'id' => $m->id,
                'ten' => $m->ten,
                'kieudulieu' => $m->kieudulieu,
                'ten_bang' => $m->ten_bang
            ];
        }, $all);
    }

    public function actionStyle($id)
    {
        $lopdulieu = Lopdulieu::find()
            ->where([
                'id' => $id,
                'status' => Constant::STATUS_ACTIVE
            ])
            ->one();
        if (!$lopdulieu) {
            return ApiService::checkNotFound("Lớp dữ liệu '{$id}' không tồn tại.");
        }
        $model = Style::find()
            ->where(['table' => $lopdulieu->ten_bang, 'status' => Constant::STATUS_ACTIVE])
            ->one();

        if (!$model) {
            return ApiService::checkNotFound("Kiểu dáng lớp dữ liệu '{$id}' không tồn tại.");
        }

        return [
            'success' => true,
            'table' => $model->table,
            'zoom' => $model->zoom,
            'avatar' => $model->avatar,
            'color_line' => $model->color_line,
            'width_line' => $model->width_line,
            'type_line' => $model->type_line,
            'color' => $model->color,
            'opacity_color' => $model->opacity_color
        ];
    }

    public function actionSearch($id = null)
    {
        $params = Yii::$app->request->getQueryParams();
        $results = [];

        if ($id !== null) {
            $lopdulieu = Lopdulieu::findOne($id);
            if (!$lopdulieu) {
                return ApiService::checkNotFound("Lớp dữ liệu không tồn tại.");
            }
            $res = $this->search($lopdulieu, $params, true);
            if ($res) {
                $results[$lopdulieu->id] = $res;
            }
        } else {
            $all = Lopdulieu::find()->where(['status' => Constant::STATUS_ACTIVE])->all();
            foreach ($all as $lopdulieu) {
                $res = $this->search($lopdulieu, $params, false);
                if ($res) {
                    $results[$lopdulieu->id] = $res;
                }
            }
        }

        return [
            'success' => true,
            'results' => $results
        ];
    }

    /**
     * @param bool $strict 
     */
    protected function search($lopdulieu, $params, $strict = true)
    {
        $table = $lopdulieu->ten_bang;
        $query = (new \yii\db\Query())->from($table);

        $schema = Yii::$app->db->schema->getTableSchema($table);
        if (!$schema) {
            return null;
        }

        $validColumns = array_keys($schema->columns);

        $filter = false;

        foreach ($params as $field => $value) {
            if ($field === 'id') continue;
            if (in_array($field, $validColumns)) {
                $filter = true;
                $colType = $schema->columns[$field]->type;
                if (in_array($colType, ['string', 'text', 'varchar', 'char'])) {
                    $query->andWhere(['ilike', $field, $value]);
                } else {
                    $query->andWhere([$field => $value]);
                }
            } else {
                if ($strict) {
                    ApiService::checkNotFound("Trường '{$field}' không tồn tại trong bảng '{$table}'.");
                }
            }
        }

        if (!$filter) {
            return null;
        }
        $rows = $query->all();
        if (count($rows) === 0) {
            return null;
        }

        return [
            'success' => true,
            'lopdulieu_id' => $lopdulieu->id,
            'table' => $table,
            'count' => count($rows),
            'data' => $rows
        ];
    }
}
