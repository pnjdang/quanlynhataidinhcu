<?php

namespace app\modules\danhmuc\models;

use app\modules\quanly\models\DuandtcTiendo;
use Yii;

/**
 * This is the model class for table "dm_tiendo_dtc".
 *
 * @property int $id
 * @property string|null $ten
 * @property string|null $ghi_chu
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property DuandtcTiendo[] $duandtcTiendos
 */
class DmTiendoDtc extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dm_tiendo_dtc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ten', 'ghi_chu', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'default', 'value' => null],
            [['ten', 'ghi_chu'], 'string'],
            [['status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ten' => 'Ten',
            'ghi_chu' => 'Ghi Chu',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[DuandtcTiendos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuandtcTiendos()
    {
        return $this->hasMany(DuandtcTiendo::class, ['tiendo_id' => 'id']);
    }

}
