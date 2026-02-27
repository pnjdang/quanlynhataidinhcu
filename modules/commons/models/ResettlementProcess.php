<?php

namespace app\modules\commons\models;

use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\DotDangky;
use app\modules\quanly\models\HoDan;
use Yii;

/**
 * This is the model class for table "resettlement_process".
 *
 * @property int $id
 * @property string|null $process_id
 * @property int|null $dot_dangky_id
 * @property int|null $ho_dan_id
 * @property int|null $apartment_id
 * @property string|null $floor
 * @property string|null $unit
 * @property string $status
 * @property string|null $user_info
 * @property string $created_at
 * @property string $updated_at
 *
 * @property CanHo $apartment
 * @property DotDangky $dotDangky
 * @property HoDan $hoDan
 */
class ResettlementProcess extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resettlement_process';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['process_id', 'dot_dangky_id', 'ho_dan_id', 'apartment_id', 'floor', 'unit', 'user_info'], 'default', 'value' => null],
            [['process_id', 'floor', 'unit', 'status'], 'string'],
            [['dot_dangky_id', 'ho_dan_id', 'apartment_id'], 'default', 'value' => null],
            [['dot_dangky_id', 'ho_dan_id', 'apartment_id'], 'integer'],
            [['status', 'updated_at'], 'required'],
            [['user_info', 'created_at', 'updated_at'], 'safe'],
            [['process_id'], 'unique'],
            [['apartment_id'], 'exist', 'skipOnError' => true, 'targetClass' => CanHo::class, 'targetAttribute' => ['apartment_id' => 'id']],
            [['dot_dangky_id'], 'exist', 'skipOnError' => true, 'targetClass' => DotDangky::class, 'targetAttribute' => ['dot_dangky_id' => 'id']],
            [['ho_dan_id'], 'exist', 'skipOnError' => true, 'targetClass' => HoDan::class, 'targetAttribute' => ['ho_dan_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'process_id' => 'Process ID',
            'dot_dangky_id' => 'Dot Dangky ID',
            'ho_dan_id' => 'Ho Dan ID',
            'apartment_id' => 'Apartment ID',
            'floor' => 'Floor',
            'unit' => 'Unit',
            'status' => 'Status',
            'user_info' => 'User Info',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Apartment]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApartment()
    {
        return $this->hasOne(CanHo::class, ['id' => 'apartment_id']);
    }

    /**
     * Gets query for [[DotDangky]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDotDangky()
    {
        return $this->hasOne(DotDangky::class, ['id' => 'dot_dangky_id']);
    }

    /**
     * Gets query for [[HoDan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHoDan()
    {
        return $this->hasOne(HoDan::class, ['id' => 'ho_dan_id']);
    }

}
