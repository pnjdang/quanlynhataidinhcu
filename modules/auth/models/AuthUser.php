<?php

namespace app\modules\auth\models;

use Yii;
use app\modules\danhmuc\models\DmPhuongxa;
use app\modules\danhmuc\models\DmChudautu;
use app\modules\danhmuc\models\DonviQuanly;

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
 * @property int|null $loaitaikhoan_id
 * @property int|null $phuongxa_id
 * @property int|null $chudautu_id
 * @property int|null $donvi_quanly_id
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
            [['username', 'fullname'], 'required', 'message' => '{attribute} không được để trống'],
            [['password'], 'required','message' => 'Mật khẩu không được để trống'],
            [['username'], 'unique', 'message' => 'Tên đăng nhập đã tồn tại. Vui lòng chọn tên khác.'],
            [['created_at', 'updated_at'], 'safe'],
            [['status', 'active', 'confirmed', 'phuongxa_id', 'chudautu_id', 'donvi_quanly_id'], 'default', 'value' => null],
            [['status', 'active', 'confirmed', 'phuongxa_id', 'chudautu_id', 'donvi_quanly_id'], 'integer'],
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
            'username' => 'Tên đăng nhập',
            'password' => 'Mật khẩu',
            'auth_key' => 'Auth Key',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'status' => 'Trạng thái',
            'password_reset_token' => 'Password Reset Token',
            'access_token' => 'Access Token',
            'active' => 'Active',
            'avatar' => 'Ảnh đại diện',
            'fullname' => 'Họ và tên',
            'confirmed' => 'Confirmed',
            'email' => 'Email',
            'is_admin' => 'Tài khoản Admin',
            'loaitaikhoan_id' => 'Loại tài khoản',
            'phuongxa_id' => 'Phường / Xã',
            'chudautu_id' => 'Chủ đầu tư',
            'donvi_quanly_id' => 'Đơn vị quản lý',
        ];
    }

    public function getLoaitaikhoan()
    {
        return $this->hasOne(AuthLoaitaikhoan::class, ['id' => 'loaitaikhoan_id']);
    }

    public function getPhuongxa()
    {
        return $this->hasOne(DmPhuongxa::class, ['id' => 'phuongxa_id']);
    }

    public function getChudautu()
    {
        return $this->hasOne(DmChudautu::class, ['id' => 'chudautu_id']);
    }

    public function getDonviQuanly()
    {
        return $this->hasOne(DonviQuanly::class, ['id' => 'donvi_quanly_id']);
    }
}
