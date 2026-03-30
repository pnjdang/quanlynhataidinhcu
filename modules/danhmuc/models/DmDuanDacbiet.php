<?php

namespace app\modules\danhmuc\models;

use app\modules\quanly\models\CanHo;
use Yii;

/**
 * This is the model class for table "dm_duan_dacbiet".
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
 * @property CanHo[] $canHos
 */
class DmDuanDacbiet extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dm_duan_dacbiet';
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
            'ten' => 'Tên',
            'ghi_chu' => 'Ghi chú',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[CanHos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCanHos()
    {
        return $this->hasMany(CanHo::class, ['dacbiet_id' => 'id']);
    }

}
