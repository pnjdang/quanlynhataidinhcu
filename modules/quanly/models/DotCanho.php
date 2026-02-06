<?php

namespace app\modules\quanly\models;

use Yii;

/**
 * This is the model class for table "dot_canho".
 *
 * @property int $id
 * @property int|null $dot_dangky_id Đợt đăng ký
 * @property int|null $canho_id Căn hộ
 * @property int|null $status
 * @property int|null $created_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class DotCanho extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dot_canho';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dot_dangky_id', 'canho_id', 'status', 'created_by', 'created_at', 'updated_at', 'updated_by'], 'default', 'value' => null],
            [['dot_dangky_id', 'canho_id', 'status', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['dot_dangky_id', 'canho_id', 'status', 'created_by', 'updated_by'], 'integer'],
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
            'canho_id' => 'Căn hộ',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'updated_by' => 'Updated By',
        ];
    }

}
