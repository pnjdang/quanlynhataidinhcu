<?php

namespace app\modules\quanly\models;

use Yii;

/**
 * This is the model class for table "dot_nendat".
 *
 * @property int $id
 * @property int|null $dot_id Đợt đăng ký
 * @property int|null $nendat_id Nền đất
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 *
 * @property DotDangky $dot
 * @property NenDat $nendat
 */
class DotNendat extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dot_nendat';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dot_id', 'nendat_id', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['dot_id', 'nendat_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['dot_id', 'nendat_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['dot_id'], 'exist', 'skipOnError' => true, 'targetClass' => DotDangky::class, 'targetAttribute' => ['dot_id' => 'id']],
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
            'dot_id' => 'Đợt đăng ký',
            'nendat_id' => 'Nền đất',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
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
     * Gets query for [[Nendat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNendat()
    {
        return $this->hasOne(NenDat::class, ['id' => 'nendat_id']);
    }

}
