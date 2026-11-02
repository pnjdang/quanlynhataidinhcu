<?php

/**
 * Created by PhpStorm.
 * User: Duc
 * Date: 7/5/2021
 * Time: 11:28 PM
 */

namespace app\modules\base;

use app\modules\danhmuc\models\ChatluongVesinh;
use app\modules\danhmuc\models\TinhtrangThugom;
use app\modules\tainguyenmoitruong\moitruong\models\DonViThuGom;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class BaseModel extends ActiveRecord
{
    public static $STATUS = ['ACTIVE' => 1, 'INACTIVE' => 0, 'DRAFT' => 2];

    public static function createMultiple($modelClass, $multipleModels = [])
    {
        $model = new $modelClass;
        $formName = $model->formName();
        $post = \Yii::$app->request->post($formName);
        $models = [];

        if (!empty($multipleModels)) {
            $keys = array_keys(ArrayHelper::map($multipleModels, 'id', 'id'));
            $multipleModels = array_combine($keys, $multipleModels);
        }

        if ($post && is_array($post)) {
            foreach ($post as $i => $item) {
                if (isset($item['id']) && !empty($item['id']) && isset($multipleModels[$item['id']])) {
                    $models[] = $multipleModels[$item['id']];
                } else {
                    $models[] = new $modelClass;
                }
            }
        }

        unset($model, $formName, $post);

        return $models;
    }


    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($this->hasAttribute('geom') && !empty($this->long) && !empty($this->lat)) {
            $tableName = $this->tableName();
            \Yii::$app->db->createCommand("UPDATE $tableName SET geom = ST_GeomFromText('POINT($this->long $this->lat)',4326) WHERE id=:id")
                ->bindValue(':id', $this->id)
                ->execute();
        }

        try {
            if (class_exists('gitc\version\models\Version')) {
                // Kiểm tra Soft Delete (status chuyển từ khác 0 về 0 / INACTIVE)
                $isSoftDelete = (!$insert 
                    && isset($changedAttributes['status']) 
                    && $this->hasAttribute('status') 
                    && (int)$this->status === 0 
                    && (int)$changedAttributes['status'] !== 0);

                if ($isSoftDelete) {
                    $attrs = $this->getAttributes();
                    if (isset($attrs['geom'])) {
                        unset($attrs['geom']);
                    }
                    $version = new \gitc\version\models\Version([
                        'object_type' => $this->tableName(),
                        'object_id' => $this->getPrimaryKey(),
                        'action' => \gitc\version\models\Version::ACTION_DELETE,
                        'data' => json_encode($attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'username' => (\Yii::$app->has('user') && !\Yii::$app->user->isGuest && \Yii::$app->user->identity && isset(\Yii::$app->user->identity->username)) ? (string)\Yii::$app->user->identity->username : 'Guest',
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                    $version->save(false);
                } else {
                    $action = $insert ? \gitc\version\models\Version::ACTION_CREATE : \gitc\version\models\Version::ACTION_UPDATE;
                    \gitc\version\services\VersionService::saveVersion($this, $action, $changedAttributes);
                }
            }
        } catch (\Throwable $e) {
            \Yii::error("Lỗi lưu version: " . $e->getMessage(), __METHOD__);
        }
    }

    public function afterDelete()
    {
        parent::afterDelete();

        try {
            if (class_exists('gitc\version\models\Version')) {
                $attrs = $this->getAttributes();
                if (isset($attrs['geom'])) {
                    unset($attrs['geom']);
                }
                $version = new \gitc\version\models\Version([
                    'object_type' => $this->tableName(),
                    'object_id' => $this->getPrimaryKey(),
                    'action' => \gitc\version\models\Version::ACTION_DELETE,
                    'data' => json_encode($attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'username' => (\Yii::$app->has('user') && !\Yii::$app->user->isGuest && \Yii::$app->user->identity && isset(\Yii::$app->user->identity->username)) ? (string)\Yii::$app->user->identity->username : 'Guest',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
                $version->save(false);
            }
        } catch (\Throwable $e) {
            \Yii::error("Lỗi lưu version delete: " . $e->getMessage(), __METHOD__);
        }
    }

    public function beforeSave($insert)
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        if ($this->isNewRecord) {
            $this->status = self::$STATUS['ACTIVE'];
            $this->created_at = date('Y-m-d H:i:s');
            $this->created_by = (\Yii::$app->has('user', true) && \Yii::$app->user->id != null) ? \Yii::$app->user->id : 0;
        }
        else
        {
            $this->updated_at = date('Y-m-d H:i:s');
            $this->updated_by = (\Yii::$app->has('user', true) && \Yii::$app->user->id != null) ? \Yii::$app->user->id : 0;
        }
        return parent::beforeSave($insert); // TODO: Change the autogenerated stub
    }
}
