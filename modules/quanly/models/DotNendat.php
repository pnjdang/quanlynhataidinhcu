<?php

namespace app\modules\quanly\models;

use Yii;

/**
 * This is the model class for table "dot_nendat".
 *
 * @property int $id
 * @property int|null $dot_dangky_id Đợt đăng ký
 * @property int|null $nendat_id Nền đất
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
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
            [['dot_dangky_id', 'nendat_id', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['dot_dangky_id', 'nendat_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['dot_dangky_id', 'nendat_id', 'status', 'created_by', 'updated_by'], 'integer'],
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
            'dot_dangky_id' => 'Đợt đăng ký',
            'nendat_id' => 'Nền đất',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

}
