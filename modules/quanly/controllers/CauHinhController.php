<?php

namespace app\modules\quanly\controllers;

use app\modules\quanly\services\SysConfigService;
use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

/**
 * Trang Cấu hình hệ thống động (chỉ tài khoản Quản trị viên Admin được phép truy cập).
 */
class CauHinhController extends Controller
{
    /** Ánh xạ tên input HTML (không chứa dấu chấm) -> config_key trong sys_config */
    const FIELD_MAP = [
        'site_name' => 'site.name',
        'site_contact_hotline' => 'site.contact_hotline',
        'site_require_login' => 'site.require_login',
        'dot_dangky_filter_distance_step3' => 'dot_dangky.filter_distance_step3',
        'dot_dangky_filter_supply_multiplier' => 'dot_dangky.filter_supply_multiplier',
        'quytrinh_approve_user_ids' => 'quytrinh.approve_user_ids',
        'quyche_thoihan_giucho_thang' => 'quyche.thoihan_giucho_thang',
        'quyche_auto_hoantac_boctham' => 'quyche.auto_hoantac_boctham',
        'quyche_thoihan_nhannha_ngay' => 'quyche.thoihan_nhannha_ngay',
        'quyche_auto_thuhoi_quahan_nhannha' => 'quyche.auto_thuhoi_quahan_nhannha',
        'notif_expiry_warning_days' => 'notif.expiry_warning_days',
    ];

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        if (Yii::$app->user->isGuest) {
            Yii::$app->user->loginRequired();
            return false;
        }
        if (!SysConfigService::isAdmin()) {
            throw new ForbiddenHttpException('Chỉ tài khoản Quản trị viên (Admin) mới được phép truy cập Cấu hình hệ thống.');
        }
        return true;
    }

    /**
     * Hiển thị & lưu các cấu hình theo phân nhóm tab.
     */
    public function actionIndex($tab = 'general')
    {
        $request = Yii::$app->request;
        $validTabs = array_keys(SysConfigService::GROUPS);
        $activeTab = in_array($tab, $validTabs, true) ? $tab : 'general';

        if ($request->isPost) {
            $posted = $request->post('Config', []);
            $activeTabPost = (string) $request->post('active_tab', $activeTab);
            if (in_array($activeTabPost, $validTabs, true)) {
                $activeTab = $activeTabPost;
            }

            $savePairs = [];
            foreach (self::FIELD_MAP as $field => $configKey) {
                $meta = SysConfigService::REGISTRY[$configKey];
                if ($meta['type'] === 'user_ids') {
                    $savePairs[$configKey] = isset($posted[$field]) && is_array($posted[$field]) ? $posted[$field] : [];
                } elseif ($meta['type'] === 'bool') {
                    $savePairs[$configKey] = !empty($posted[$field]) ? '1' : '0';
                } else {
                    $savePairs[$configKey] = $posted[$field] ?? '';
                }
            }

            SysConfigService::saveMany($savePairs, Yii::$app->user->id);
            Yii::$app->session->setFlash('success', 'Đã lưu cấu hình hệ thống thành công.');
            return $this->redirect(['index', 'tab' => $activeTab]);
        }

        $values = [];
        foreach (SysConfigService::REGISTRY as $configKey => $meta) {
            if (!empty($meta['hidden'])) {
                continue;
            }
            if ($meta['type'] === 'user_ids') {
                $values[$configKey] = SysConfigService::getUserIds($configKey);
            } elseif ($meta['type'] === 'bool') {
                $values[$configKey] = SysConfigService::getBool($configKey, true);
            } else {
                $values[$configKey] = SysConfigService::get($configKey);
            }
        }

        return $this->render('index', [
            'activeTab' => $activeTab,
            'groups' => SysConfigService::GROUPS,
            'registry' => SysConfigService::REGISTRY,
            'fieldMap' => array_flip(self::FIELD_MAP),
            'values' => $values,
            'users' => SysConfigService::getActiveUsers(),
        ]);
    }
}
