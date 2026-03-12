<?php

/**
 * Created by PhpStorm.
 * User: Duc
 * Date: 9/24/2021
 * Time: 9:55 PM
 */

namespace app\modules\base;

use hcmgis\contrib\activity\models\Activity;
use app\modules\services\AuthService;
use app\modules\services\TestMockDataService;
use yii\filters\AccessControl;
use Yii;
use yii\helpers\VarDumper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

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
        // ====================================================
        // CẤU HÌNH TEST: Bỏ comment dòng dưới để kích hoạt
        // ====================================================
        
        // AuthService::$overrideUser = MockDataService::createMockUser('ADMIN');
        // AuthService::$overrideUser = MockDataService::createMockUser(AuthService::ROLE_PHUONGXA);
         //AuthService::$overrideUser = TestMockDataService::createMockUser(AuthService::ROLE_CHUDAUTU);
        // AuthService::$overrideUser = MockDataService::createMockUser(AuthService::ROLE_DONVIQUANLY);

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
