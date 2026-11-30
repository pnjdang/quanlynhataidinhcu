<?php

/**
 * Created by PhpStorm.
 * User: Duc
 * Date: 9/24/2021
 * Time: 9:55 PM
 */

namespace app\modules\base;

use app\modules\services\AuthService;
use Yii;
use yii\web\Controller;
use yii\web\Response;

class BaseController extends Controller
{
    public $code;

    public $title;

    public $url;

    public $label = [
        'index' => 'Danh sách',
        'search' => 'Tìm kiếm',
        'create' => 'Thêm mới',
        'update' => 'Cập nhật',
        'view' => 'Thông tin chi tiết',
        'delete' => 'Xóa',
        'import' => 'Nhập liệu',
    ];

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $requireLogin = isset(Yii::$app->params['require_login']) ? Yii::$app->params['require_login'] : false;
        if (class_exists(\app\modules\quanly\services\SysConfigService::class)) {
            $requireLogin = \app\modules\quanly\services\SysConfigService::getBool('site.require_login', (bool) $requireLogin);
        }

        $user = AuthService::getUser();

        if ($requireLogin && !$user && Yii::$app->user->isGuest) {
            return $this->denyAccess(Yii::$app->user, true);
        }

        if ($user || !Yii::$app->user->isGuest) {
            $moduleId = ($this->module && $this->module->id !== Yii::$app->id) ? ($this->module->id . '.') : '';
            $actionKey = $moduleId . $this->id . '.' . $action->id;
            $userId = $user ? (int) ($user->id ?? 0) : (int) Yii::$app->user->id;

            if (!AuthService::can($userId, $actionKey)) {
                return $this->denyAccess(Yii::$app->user, false);
            }
        }

        return true;
    }

    /**
     * Xử lý từ chối truy cập chuẩn cho cả AJAX (JSON 403) và request thường.
     * Luôn trả về false để chặn thực thi action.
     */
    protected function denyAccess($user, $requireAuth = false)
    {
        if ($requireAuth && ($user !== false && $user->getIsGuest())) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                Yii::$app->response->statusCode = 401;
                Yii::$app->response->data = [
                    'success' => false,
                    'status' => false,
                    'message' => 'Vui lòng đăng nhập để tiếp tục.',
                ];
                return false;
            }
            $user->loginRequired();
            return false;
        }

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            Yii::$app->response->statusCode = 403;
            Yii::$app->response->data = [
                'success' => false,
                'status' => false,
                'message' => 'Bạn không có quyền thực hiện thao tác này!',
            ];
            return false;
        }

        Yii::$app->session->setFlash('danger', 'Bạn không có quyền truy cập vào chức năng này.');
        $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
        return false;
    }
}
