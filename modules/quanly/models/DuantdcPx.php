<?php

namespace app\modules\quanly\models;

use app\modules\commons\models\Phuongxa;
use Yii;

/**
 * This is the model class for table "duantdc_px".
 *
 * @property int $id
 * @property int|null $duan_id Dự án TĐC
 * @property int|null $phuongxa_id Phường/Xã
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 * @property float|null $nhucau_canho Nhu cầu căn hộ
 * @property string|null $nhucau_nendat Nhu cầu nền đất
 *
 * @property DuanDtc $duan
 * @property Phuongxa $phuongxa
 */
class DuantdcPx extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'duantdc_px';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['duan_id', 'phuongxa_id', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by', 'nhucau_canho', 'nhucau_nendat'], 'default', 'value' => null],
            [['duan_id', 'phuongxa_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['duan_id', 'phuongxa_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['nhucau_canho'], 'number'],
            [['nhucau_nendat'], 'string'],
            [['duan_id'], 'exist', 'skipOnError' => true, 'targetClass' => DuanDtc::class, 'targetAttribute' => ['duan_id' => 'id']],
            [['phuongxa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Phuongxa::class, 'targetAttribute' => ['phuongxa_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'duan_id' => 'Dự án TĐC',
            'phuongxa_id' => 'Phường/Xã',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
            'nhucau_canho' => 'Nhu cầu căn hộ',
            'nhucau_nendat' => 'Nhu cầu nền đất',
        ];
    }

    /**
     * Gets query for [[Duan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuan()
    {
        return $this->hasOne(DuanDtc::class, ['id' => 'duan_id']);
    }

    /**
     * Gets query for [[Phuongxa]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPhuongxa()
    {
        return $this->hasOne(Phuongxa::class, ['id' => 'phuongxa_id']);
    }

}
