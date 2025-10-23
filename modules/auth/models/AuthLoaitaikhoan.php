<?php

namespace app\modules\auth\models;

use Yii;

/**
 * This is the model class for table "auth_loaitaikhoan".
 *
 * @property int $id
 * @property string|null $code
 * @property int|null $status
 * @property string|null $ten
 */
class AuthLoaitaikhoan extends \app\modules\base\BaseModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'auth_loaitaikhoan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'status', 'ten'], 'default', 'value' => null],
            [['code'], 'string'],
            [['status'], 'default', 'value' => null],
            [['status'], 'integer'],
            [['ten'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Code',
            'status' => 'Status',
            'ten' => 'Ten',
        ];
    }

}
