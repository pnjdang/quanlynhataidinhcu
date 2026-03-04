<?php

namespace app\modules\commons\models;

use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\DotDangky;
use app\modules\quanly\models\HoDan;
use app\modules\quanly\models\NenDat;
use Yii;

/**
 * This is the model class for table "resettlement_process".
 *
 * @property int $id
 * @property string $process_id
 * @property int $dot_id
 * @property int $ho_dan_id
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 * @property int|null $canho_id
 * @property int|null $nendat_id
 *
 * @property CanHo $canho
 * @property DotDangky $dot
 * @property HoDan $hoDan
 * @property NenDat $nendat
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
            [['canho_id', 'nendat_id'], 'default', 'value' => null],
            [['process_id', 'dot_id', 'ho_dan_id', 'status', 'updated_at'], 'required'],
            [['dot_id', 'ho_dan_id', 'canho_id', 'nendat_id'], 'default', 'value' => null],
            [['dot_id', 'ho_dan_id', 'canho_id', 'nendat_id'], 'integer'],
            [['status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['process_id'], 'string', 'max' => 32],
            [['process_id'], 'unique'],
            [['canho_id'], 'exist', 'skipOnError' => true, 'targetClass' => CanHo::class, 'targetAttribute' => ['canho_id' => 'id']],
            [['dot_id'], 'exist', 'skipOnError' => true, 'targetClass' => DotDangky::class, 'targetAttribute' => ['dot_id' => 'id']],
            [['ho_dan_id'], 'exist', 'skipOnError' => true, 'targetClass' => HoDan::class, 'targetAttribute' => ['ho_dan_id' => 'id']],
            [['nendat_id'], 'exist', 'skipOnError' => true, 'targetClass' => NenDat::class, 'targetAttribute' => ['nendat_id' => 'id']],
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
            'dot_id' => 'Dot ID',
            'ho_dan_id' => 'Ho Dan ID',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'canho_id' => 'Canho ID',
            'nendat_id' => 'Nendat ID',
        ];
    }

    /**
     * Gets query for [[Canho]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCanho()
    {
        return $this->hasOne(CanHo::class, ['id' => 'canho_id']);
    }

    /**
     * Gets query for [[Dot]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDot()
    {
        return $this->hasOne(DotDangky::class, ['id' => 'dot_id']);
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

    /**
     * Gets query for [[Nendat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNendat()
    {
        return $this->hasOne(NenDat::class, ['id' => 'nendat_id']);
    }

}
