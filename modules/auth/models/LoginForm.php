<?php
namespace app\modules\auth\models;

use yii\base\Model;
use Yii;

class LoginForm extends Model
{
    public $username;
    public $password;
    private $_user = false;

    public function rules()
    {
        return [
            [['username'],'required','message' => 'Tên đăng nhập không được để trống!'],
            [['password'],'required','message' => 'Mật khẩu không được để trống!'],
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Tên đăng nhập',
            'password' => 'Mật khẩu',
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user) {
                $this->addError($attribute, 'Sai tên đăng nhập hoặc mật khẩu');
                return;
            }
            if (!$user->validatePassword($this->password)) {
                // Login failed
                if (!isset($_SESSION["so_lan_sai"])) {
                    $_SESSION["so_lan_sai"] = 1;
                    //dd($_SESSION["so_lan_sai"]);
                    $this->addError($attribute, 'Bạn nhập sai mật khẩu ' . $_SESSION["so_lan_sai"] . ' lần');
                    // Yii::$app->session->setFlash('success', '1 Bạn nhập sai mật khẩu '.$_SESSION["so_lan_sai"].' lần');
                } else {
                    $_SESSION["so_lan_sai"]++;
                    if (!isset($_SESSION["blocked_until"]) && $_SESSION["so_lan_sai"] >= 5) {
                        // Block user from logging in for 5 minutes
                        $_SESSION["blocked_until"] = time() + 10; // 300 seconds = 5 minutes
                    }
                    if (isset($_SESSION["blocked_until"]) && time() < $_SESSION["blocked_until"]) {
                        // User is blocked from logging in
                        $this->addError($attribute, 'Bạn nhập sai mật khẩu quá nhiều lần. Vui lòng thử lại sau ' . date('i:s', $_SESSION["blocked_until"] - time()) . '!');
                    } else {
                        $this->addError($attribute, 'Bạn nhập sai mật khẩu ' . $_SESSION["so_lan_sai"] . ' lần');
                    }
                }
            } else {
                $_SESSION["so_lan_sai"] = 0;
            }
        }
    }

    public function login()
    {
        $user = $this->getUser();
        if ($this->validate() && $user->isActive()) {
            return Yii::$app->user->login($user, 3600 * 24 * 30);
        }
        return false;
    }

    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = AuthUser::findByUsername($this->username);
        }

        return $this->_user;
    }
}