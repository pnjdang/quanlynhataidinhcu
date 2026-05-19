<?php

namespace app\modules\danhmuc\models;

use app\modules\quanly\models\HoDan;
use Yii;

/**
 * This is the model class for table "dm_vitridat".
 *
 * @property int $id
 * @property string|null $ten Vị trí đất
 * @property string|null $ghi_chu Ghi chú
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property HoDan[] $hoDans
 */
class DmVitridat extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dm_vitridat';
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
            'ten' => 'Vị trí đất',
            'ghi_chu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[HoDans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHoDans()
    {
        return $this->hasMany(HoDan::class, ['vitridat_id' => 'id']);
    }

}
