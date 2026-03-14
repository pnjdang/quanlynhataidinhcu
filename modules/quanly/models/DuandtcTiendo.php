<?php

namespace app\modules\quanly\models;

use app\modules\danhmuc\models\DmTiendoDtc;
use Yii;

/**
 * This is the model class for table "duandtc_tiendo".
 *
 * @property int $id
 * @property int|null $duandtc_id Dự án ĐTC
 * @property int|null $tiendo_id tiến độ dự án ĐTC
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 *
 * @property DuanDtc $duandtc
 * @property DmTiendoDtc $tiendo
 */
class DuandtcTiendo extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'duandtc_tiendo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['duandtc_id', 'tiendo_id', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['duandtc_id', 'tiendo_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['duandtc_id', 'tiendo_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['tiendo_id'], 'exist', 'skipOnError' => true, 'targetClass' => DmTiendoDtc::class, 'targetAttribute' => ['tiendo_id' => 'id']],
            [['duandtc_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['duandtc_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'duandtc_id' => 'Dự án ĐTC',
            'tiendo_id' => 'tiến độ dự án ĐTC',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[Duandtc]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuandtc()
    {
        return $this->hasOne(DuanDtc::class, ['id' => 'duandtc_id']);
    }

    /**
     * Gets query for [[Tiendo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTiendo()
    {
        return $this->hasOne(DmTiendoDtc::class, ['id' => 'tiendo_id']);
    }

}
