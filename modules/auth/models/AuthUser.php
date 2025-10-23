<?php

namespace app\modules\auth\models;

use Yii;

/**
 * This is the model class for table "auth_user".
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string|null $auth_key
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $status
 * @property string|null $password_reset_token
 * @property string|null $access_token
 * @property int|null $active
 * @property string|null $avatar
 * @property string|null $fullname
 * @property int|null $confirmed
 * @property string|null $email
 * @property bool|null $is_admin
 */
class AuthUser extends \hcmgis\user\models\AuthUser
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'auth_user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['auth_key', 'created_at', 'updated_at', 'status', 'password_reset_token', 'access_token', 'active', 'avatar', 'fullname', 'confirmed', 'email', 'is_admin'], 'default', 'value' => null],
            [['username'], 'required','message' => 'Tên đăng nhập không được để trống'],
            [['password'], 'required','message' => 'Mật khẩu không được để trống'],
            [['username'], 'unique', 'message' => 'Tên đăng nhập đã tồn tại. Vui lòng chọn tên khác.'],
            [['email'], 'unique', 'message' => 'Email đã tồn tại. Vui lòng chọn email khác.'],
            [['created_at', 'updated_at'], 'safe'],
            [['status', 'active', 'confirmed'], 'default', 'value' => null],
            [['status', 'active', 'confirmed'], 'integer'],
            [['is_admin'], 'boolean'],
            [['username', 'password', 'auth_key', 'password_reset_token', 'access_token', 'avatar', 'fullname', 'email'], 'string', 'max' => 255],
            [['loaitaikhoan_id'], 'required','message' => 'Thông tin loại tài khoản không được để trống.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'password' => 'Password',
            'auth_key' => 'Auth Key',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'status' => 'Status',
            'password_reset_token' => 'Password Reset Token',
            'access_token' => 'Access Token',
            'active' => 'Active',
            'avatar' => 'Avatar',
            'fullname' => 'Tên',
            'confirmed' => 'Confirmed',
            'email' => 'Email',
            'is_admin' => 'Is Admin',
            'loaitaikhoan_id' => 'Loại tài khoản',
        ];
    }

    public function getLoaitaikhoan()
    {
        return $this->hasOne(AuthLoaitaikhoan::class, ['id' => 'loaitaikhoan_id']);
    }

}
