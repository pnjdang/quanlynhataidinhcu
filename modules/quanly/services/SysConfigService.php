<?php

namespace app\modules\quanly\services;

use app\modules\auth\models\AuthUser;
use app\modules\quanly\models\SysConfig;
use app\modules\services\AuthService;
use hcmgis\user\models\AuthGroup;
use Yii;

/**
 * Dịch vụ quản lý Cấu hình hệ thống tập trung (sys_config) và kiểm tra quyền Admin động.
 */
class SysConfigService
{
    const CACHE_KEY = 'sys_config_all_v1';
    const ADMIN_GROUP_DEFAULT_NAME = 'Quản trị hệ thống';

    /** Nhóm cấu hình hiển thị dạng tab trên trang Quản trị Cấu hình */
    const GROUPS = [
        'general' => [
            'title' => 'Thông tin chung',
            'icon' => 'fa fa-cogs',
            'desc' => 'Tên hệ thống, thông tin hỗ trợ kỹ thuật và chính sách đăng nhập.',
        ],
        'nghiepvu' => [
            'title' => 'Nghiệp vụ Tái định cư',
            'icon' => 'fa fa-building',
            'desc' => 'Tham số lọc quỹ nhà/đất mặc định và danh sách chuyên viên theo dõi phê duyệt quy trình.',
        ],
        'thongbao' => [
            'title' => 'Thông báo & Nhắc hạn',
            'icon' => 'fa fa-bell',
            'desc' => 'Cấu hình ngưỡng cảnh báo sớm cho căn hộ/nền đất sắp hết hạn bố trí hoặc tạm cư.',
        ],
    ];

    /** Danh mục key cấu hình chuẩn hóa (dễ mở rộng thêm key mới về sau) */
    const REGISTRY = [
        'site.name' => [
            'group' => 'general',
            'type' => 'string',
            'default' => '',
            'label' => 'Tên hệ thống hiển thị trên thanh tiêu đề',
            'description' => 'Để trống nếu muốn sử dụng tên mặc định trong file cấu hình params.php.',
        ],
        'site.contact_hotline' => [
            'group' => 'general',
            'type' => 'string',
            'default' => '',
            'label' => 'Thông tin liên hệ / Hỗ trợ kỹ thuật',
            'description' => 'Số điện thoại hoặc email đầu mối hỗ trợ cán bộ sử dụng hệ thống.',
        ],
        'site.require_login' => [
            'group' => 'general',
            'type' => 'bool',
            'default' => '1',
            'label' => 'Bắt buộc đăng nhập khi truy cập hệ thống',
            'description' => 'Khi bật, người dùng chưa đăng nhập sẽ được chuyển về trang đăng nhập.',
        ],
        'dot_dangky.filter_distance_step3' => [
            'group' => 'nghiepvu',
            'type' => 'string',
            'default' => '15000',
            'label' => 'Khoảng cách lọc quỹ nhà/đất mặc định tại Bước 3 (mét)',
            'description' => 'Bán kính tìm kiếm mặc định (mét) khi lọc chung cư / khu TĐC quanh dự án có nhu cầu.',
        ],
        'dot_dangky.filter_supply_multiplier' => [
            'group' => 'nghiepvu',
            'type' => 'string',
            'default' => '2',
            'label' => 'Hệ số nhân nhu cầu khi tìm quỹ nhà/đất',
            'description' => 'Tìm số lượng căn hộ / nền đất tối thiểu gấp N lần nhu cầu thực tế của đợt đăng ký.',
        ],
        'quytrinh.approve_user_ids' => [
            'group' => 'nghiepvu',
            'type' => 'user_ids',
            'default' => '[]',
            'label' => 'Chuyên viên phụ trách theo dõi & nhận thông báo phê duyệt quy trình',
            'description' => 'Tài khoản Admin và cán bộ có quyền phê duyệt mặc định được nhận thông báo; có thể chỉ định thêm chuyên viên đầu mối tại đây.',
        ],
        'quyche.thoihan_giucho_thang' => [
            'group' => 'nghiepvu',
            'type' => 'string',
            'default' => '6',
            'label' => 'Quy chế 1: Thời hạn giữ chỗ sau khi bốc thăm (tháng)',
            'description' => 'Quá thời hạn này kể từ ngày bốc thăm mà chưa ban hành QĐ bố trí TĐC, hệ thống cảnh báo hoặc hoàn tác về Chưa bốc thăm.',
        ],
        'quyche.auto_hoantac_boctham' => [
            'group' => 'nghiepvu',
            'type' => 'bool',
            'default' => '1',
            'label' => 'Tự động hoàn tác trạng thái bốc thăm khi quá thời hạn giữ chỗ',
            'description' => 'Khi bật, hệ thống tự động trả căn hộ/nền đất quá hạn giữ chỗ về trạng thái Chưa bốc thăm và gửi thông báo.',
        ],
        'quyche.thoihan_nhannha_ngay' => [
            'group' => 'nghiepvu',
            'type' => 'string',
            'default' => '0',
            'label' => 'Quy chế 2: Thời hạn nhận nhà/nền sau khi có QĐ bố trí (ngày, 0 = chưa áp dụng)',
            'description' => 'Số ngày quy định hộ dân nhận bàn giao sau ngày ban hành QĐ bố trí (để 0 khi chờ Sở Nông nghiệp & Môi trường chốt quy chế).',
        ],
        'quyche.auto_thuhoi_quahan_nhannha' => [
            'group' => 'nghiepvu',
            'type' => 'bool',
            'default' => '0',
            'label' => 'Tự động chuyển về Chưa bố trí khi quá thời hạn nhận nhà/nền',
            'description' => 'Chỉ kích hoạt khi đã thiết lập số ngày tại Quy chế 2 và được cấp có thẩm quyền phê duyệt áp dụng.',
        ],
        'notif.expiry_warning_days' => [
            'group' => 'thongbao',
            'type' => 'string',
            'default' => '30',
            'label' => 'Số ngày cảnh báo trước khi hết hạn bố trí / tạm cư',
            'description' => 'Hệ thống tự nhắc trên chuông thông báo đối với căn hộ chưa bàn giao có ngày hết hạn bố trí trong vòng N ngày tới.',
        ],
        'rbac.admin_group_id' => [
            'group' => 'general',
            'type' => 'string',
            'default' => '',
            'label' => 'ID nhóm Quản trị hệ thống mặc định',
            'description' => 'Lưu tự động bởi hệ thống khi khởi tạo nhóm Quản trị.',
            'hidden' => true,
        ],
    ];

    /**
     * Lấy ID nhóm Quản trị hệ thống động (từ sys_config hoặc tìm theo tên trong auth_group).
     * Trả về null nếu chưa có nhóm nào.
     */
    public static function getAdminGroupId()
    {
        try {
            $configured = (int) self::get('rbac.admin_group_id', 0);
            if ($configured > 0) {
                return $configured;
            }
            if (Yii::$app->has('db', true) && Yii::$app->db->getTableSchema('auth_group') !== null) {
                $id = Yii::$app->db->createCommand(
                    "SELECT id FROM auth_group WHERE status = 1 AND (name = :n1 OR name ILIKE :n2) ORDER BY id ASC LIMIT 1",
                    [':n1' => self::ADMIN_GROUP_DEFAULT_NAME, ':n2' => '%Quản trị%']
                )->queryScalar();
                return $id ? (int) $id : null;
            }
        } catch (\Throwable $e) {
            return null;
        }
        return null;
    }

    /**
     * Kiểm tra tài khoản hiện tại (hoặc chỉ định) có phải Quản trị viên hệ thống hay không.
     */
    public static function isAdmin($user = null)
    {
        if ($user === null) {
            $identity = AuthService::getUser();
            if (!$identity) {
                return false;
            }
            $userId = (int) ($identity->id ?? 0);
        } elseif (is_object($user)) {
            $identity = $user;
            $userId = (int) ($user->id ?? 0);
        } else {
            $userId = (int) $user;
            if ($userId <= 0) {
                return false;
            }
            $override = AuthService::$overrideUser;
            if ($override && (int) ($override->id ?? 0) === $userId) {
                $identity = $override;
            } else {
                $identity = AuthUser::findOne(['id' => $userId]);
            }
            if (!$identity) {
                return false;
            }
        }

        if (!empty($identity->is_admin)) {
            return true;
        }
        if (isset($identity->username) && strtolower((string) $identity->username) === 'admin') {
            return true;
        }

        $adminGid = self::getAdminGroupId();
        return $userId > 0 && $adminGid !== null && AuthService::hasGroup($userId, $adminGid);
    }

    /**
     * Nạp toàn bộ cặp key => value từ DB (có cache 1 giờ, tự xóa cache khi lưu cấu hình).
     */
    public static function all()
    {
        $cache = Yii::$app->has('cache', true) ? Yii::$app->cache : null;
        $loader = function () {
            try {
                if (!Yii::$app->has('db', true) || Yii::$app->db->getTableSchema('sys_config') === null) {
                    return [];
                }
                $rows = SysConfig::find()->select(['config_key', 'config_value'])->asArray()->all();
                $out = [];
                foreach ($rows as $r) {
                    $out[$r['config_key']] = $r['config_value'];
                }
                return $out;
            } catch (\Throwable $e) {
                return [];
            }
        };

        return $cache ? $cache->getOrSet(self::CACHE_KEY, $loader, 3600) : $loader();
    }

    public static function flushCache()
    {
        if (Yii::$app->has('cache', true) && Yii::$app->cache) {
            Yii::$app->cache->delete(self::CACHE_KEY);
        }
    }

    /**
     * Lấy giá trị cấu hình dạng chuỗi (trả về default trong REGISTRY nếu chưa có trong DB).
     */
    public static function get($key, $default = null)
    {
        $all = self::all();
        if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
            return $all[$key];
        }
        if ($default !== null) {
            return $default;
        }
        return self::REGISTRY[$key]['default'] ?? null;
    }

    public static function getBool($key, $default = false)
    {
        $val = self::get($key, $default ? '1' : '0');
        return in_array(strtolower(trim((string) $val)), ['1', 'true', 'yes', 'on'], true);
    }

    public static function getInt($key, $default = 0)
    {
        $val = self::get($key, (string) $default);
        return is_numeric($val) ? (int) $val : (int) $default;
    }

    /**
     * Lấy danh sách ID tài khoản (mảng int) từ một key cấu hình kiểu user_ids.
     */
    public static function getUserIds($key)
    {
        $raw = self::get($key, '[]');
        if (is_array($raw)) {
            $arr = $raw;
        } else {
            $arr = json_decode((string) $raw, true);
        }
        if (!is_array($arr)) {
            return [];
        }
        return array_values(array_unique(array_filter(array_map('intval', $arr), function ($id) {
            return $id > 0;
        })));
    }

    /**
     * Lưu một giá trị cấu hình nội bộ (bao gồm các key hidden như rbac.admin_group_id).
     */
    public static function setSystemValue($key, $value, $updatedBy = null)
    {
        if (!isset(self::REGISTRY[$key]) || Yii::$app->db->getTableSchema('sys_config') === null) {
            return false;
        }
        $meta = self::REGISTRY[$key];
        $model = SysConfig::findOne(['config_key' => $key]);
        if (!$model) {
            $model = new SysConfig();
            $model->config_key = $key;
            $model->group_code = $meta['group'];
            $model->label = $meta['label'];
            $model->description = $meta['description'];
            $model->value_type = $meta['type'];
        }
        $model->config_value = (string) $value;
        $model->updated_by = $updatedBy ? (int) $updatedBy : null;
        $model->updated_at = date('Y-m-d H:i:s');
        $ok = $model->save(false);
        self::flushCache();
        return $ok;
    }

    /**
     * Lưu hàng loạt cấu hình trong 1 transaction và xóa cache.
     */
    public static function saveMany(array $pairs, $updatedBy = null)
    {
        $db = Yii::$app->db;
        $tx = $db->beginTransaction();
        try {
            $now = date('Y-m-d H:i:s');
            foreach ($pairs as $key => $val) {
                if (!isset(self::REGISTRY[$key]) || !empty(self::REGISTRY[$key]['hidden'])) {
                    continue;
                }
                $meta = self::REGISTRY[$key];
                if ($meta['type'] === 'user_ids') {
                    if (is_string($val)) {
                        $decoded = json_decode($val, true);
                        if (is_array($decoded)) {
                            $val = $decoded;
                        }
                    }
                    $ids = array_values(array_unique(array_filter(array_map('intval', (array) $val), function ($id) {
                        return $id > 0;
                    })));
                    $stored = json_encode($ids);
                } elseif ($meta['type'] === 'bool') {
                    $stored = (!empty($val) && $val !== '0' && $val !== 'false') ? '1' : '0';
                } else {
                    $stored = trim((string) $val);
                }

                $model = SysConfig::findOne(['config_key' => $key]);
                if (!$model) {
                    $model = new SysConfig();
                    $model->config_key = $key;
                    $model->group_code = $meta['group'];
                    $model->label = $meta['label'];
                    $model->description = $meta['description'];
                    $model->value_type = $meta['type'];
                }
                $model->config_value = $stored;
                $model->updated_by = $updatedBy ? (int) $updatedBy : null;
                $model->updated_at = $now;
                if (!$model->save(false)) {
                    throw new \RuntimeException('Không thể lưu cấu hình ' . $key);
                }
            }
            $tx->commit();
            self::flushCache();
            return true;
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }
    }

    /**
     * Danh sách tài khoản đang hoạt động để chọn trong màn hình Cấu hình.
     */
    public static function getActiveUsers()
    {
        return AuthUser::find()
            ->select(['id', 'username', 'fullname', 'email', 'is_admin'])
            ->where(['status' => 1])
            ->andWhere(['or', ['active' => 1], ['active' => null]])
            ->orderBy(['is_admin' => SORT_DESC, 'fullname' => SORT_ASC, 'username' => SORT_ASC])
            ->asArray()
            ->all();
    }
}
