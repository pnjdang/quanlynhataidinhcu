<?php

namespace app\modules\quanly\controllers;

use app\modules\auth\models\AuthUser;
use app\modules\quanly\services\SysConfigService;
use hcmgis\user\models\AuthGroup;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Trang Tài khoản cá nhân hợp nhất (Thông tin cá nhân & Đổi mật khẩu).
 * Mọi tài khoản đã đăng nhập đều được phép truy cập mà không cần cấp quyền RBAC riêng.
 */
class TaiKhoanController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        if (Yii::$app->user->isGuest) {
            Yii::$app->user->loginRequired();
            return false;
        }
        return true;
    }

    /**
     * Xem/cập nhật Thông tin cá nhân và Đổi mật khẩu trên cùng 1 giao diện tab.
     */
    public function actionIndex($tab = 'profile')
    {
        $userId = (int) Yii::$app->user->id;
        $model = AuthUser::find()
            ->with(['loaitaikhoan', 'phuongxa', 'chudautu', 'donviQuanly'])
            ->where(['id' => $userId, 'status' => 1])
            ->one();
        if (!$model) {
            throw new NotFoundHttpException('Không tìm thấy thông tin tài khoản.');
        }

        $activeTab = $tab === 'password' ? 'password' : 'profile';
        $errors = [];
        $request = Yii::$app->request;

        if ($request->isPost) {
            $formAction = (string) $request->post('form_action', 'profile');
            if ($formAction === 'password') {
                $activeTab = 'password';
                $currentPass = (string) $request->post('current_password', '');
                $newPass = (string) $request->post('new_password', '');
                $confirmPass = (string) $request->post('confirm_password', '');

                if ($currentPass === '') {
                    $errors[] = 'Vui lòng nhập mật khẩu hiện tại.';
                } elseif (!$model->validatePassword($currentPass)) {
                    $errors[] = 'Mật khẩu hiện tại không chính xác.';
                }
                if (strlen($newPass) < 6) {
                    $errors[] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
                }
                if ($newPass !== $confirmPass) {
                    $errors[] = 'Xác nhận mật khẩu mới không khớp.';
                }

                if (empty($errors)) {
                    $model->password = Yii::$app->getSecurity()->generatePasswordHash($newPass);
                    $model->updated_at = date('Y-m-d H:i:s');
                    $model->save(false);
                    Yii::$app->session->setFlash('success', 'Đã đổi mật khẩu thành công.');
                    return $this->redirect(['index', 'tab' => 'password']);
                }
            } else {
                $activeTab = 'profile';
                $fullname = trim((string) $request->post('fullname', ''));
                $email = trim((string) $request->post('email', ''));

                if ($fullname === '') {
                    $errors[] = 'Vui lòng nhập họ và tên.';
                } elseif (mb_strlen($fullname) > 255) {
                    $errors[] = 'Họ và tên không vượt quá 255 ký tự.';
                }
                if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Địa chỉ email không hợp lệ.';
                }

                if (empty($errors)) {
                    $model->fullname = $fullname;
                    $model->email = $email !== '' ? $email : null;
                    $model->updated_at = date('Y-m-d H:i:s');
                    $model->save(false);
                    Yii::$app->session->setFlash('success', 'Đã cập nhật thông tin cá nhân thành công.');
                    return $this->redirect(['index', 'tab' => 'profile']);
                }

                $model->fullname = $fullname;
                $model->email = $email;
            }
        }

        $groups = AuthGroup::find()
            ->alias('g')
            ->innerJoin('auth_assignment aa', 'aa.group_id = g.id AND aa.user_id = :uid', [':uid' => $userId])
            ->where(['g.status' => 1])
            ->orderBy(['g.id' => SORT_ASC])
            ->all();

        return $this->render('index', [
            'model' => $model,
            'activeTab' => $activeTab,
            'groups' => $groups,
            'isAdmin' => SysConfigService::isAdmin($userId),
            'errors' => $errors,
        ]);
    }

    /**
     * Alias mở thẳng tab Đổi mật khẩu (hỗ trợ cả URL cũ /auth/user/change-pass, /user/auth-user/change-pass).
     */
    public function actionChangePass()
    {
        return $this->actionIndex('password');
    }
}
