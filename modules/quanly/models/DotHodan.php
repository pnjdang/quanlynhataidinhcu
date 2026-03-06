<?php

namespace app\modules\quanly\models;

use Yii;

/**
 * This is the model class for table "dot_hodan".
 *
 * @property int $id
 * @property int|null $hodan_id Hộ dân
 * @property int|null $dot_id Đợt đăng ký
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class DotHodan extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dot_hodan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['hodan_id', 'dot_id', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['hodan_id', 'dot_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['hodan_id', 'dot_id', 'status', 'created_by', 'updated_by'], 'integer'],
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
            'hodan_id' => 'Hộ dân',
            'dot_id' => 'Đợt đăng ký',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Relation to HoDan
     * @return \yii\db\ActiveQuery
     */
    public function getHoDan()
    {
        return $this->hasOne(HoDan::class, ['id' => 'hodan_id']);
    }

    /**
     * Relation to DotDangky
     * @return \yii\db\ActiveQuery
     */
    public function getDotDangky()
    {
        return $this->hasOne(DotDangky::class, ['id' => 'dot_id']);
    }
}
