<?php

/**
 * Created by PhpStorm.
 * User: Duc
 * Date: 9/24/2021
 * Time: 9:55 PM
 */

namespace app\modules\base;

use hcmgis\contrib\activity\models\Activity;
use hcmgis\user\services\AuthService;
use yii\filters\AccessControl;
use Yii;
use yii\helpers\VarDumper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

class BaseController extends \hcmgis\user\controllers\BaseController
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

        if ($requireLogin && Yii::$app->user->isGuest) {
            // Nếu request là Ajax, có thể cần trả về lỗi 403 hoặc 401
            if (Yii::$app->request->isAjax) {
                throw new ForbiddenHttpException('Vui lòng đăng nhập để tiếp tục.');
            }
            // Ngược lại, chuyển hướng sang trang đăng nhập
            Yii::$app->user->loginRequired();
            return false;
        }

        return true;
    }
}
