<?php

namespace app\modules\quanly\services;

use Yii;

/**
 * Danh mục Chức năng nghiệp vụ (Feature-based RBAC Catalog) cho hệ thống Quản lý Nhà & Đất tái định cư.
 * - Ánh xạ chức năng thân thiện <-> danh sách action kỹ thuật + phụ thuộc chéo.
 * - Khai báo endpoint tra cứu/dropdown dùng chung (COMMON_READ_ACTIONS) để tránh lỗi 403 trên form.
 * - Khai báo 7 Nhóm quyền mẫu (Presets) tương thích 1-1 với 7 auth_loaitaikhoan + ADMIN_FULL.
 * - Khai báo danh mục Loại thông báo gắn theo quyền.
 */
class PermissionCatalog
{
    /**
     * Các action tra cứu / dropdown / cá nhân / công khai dùng chung cho mọi tài khoản đã đăng nhập.
     */
    const COMMON_READ_ACTIONS = [
        'site.index',
        'site.login',
        'site.logout',
        'site.error',
        'site.search',
        'site.thongke',
        'site.captcha',
        'site.health-check',
        'site.heatmap-nhucau',
        'quanly.thong-bao.index',
        'quanly.thong-bao.summary',
        'quanly.thong-bao.mark-read',
        'quanly.thong-bao.mark-all-read',
        'quanly.tai-khoan.index',
        'quanly.tai-khoan.change-pass',
        'auth.user.profile',
        'auth.user.edit-profile',
        'auth.user.change-pass',
        'auth.user.update-pass',
        'user.auth.login',
        'user.auth.logout',
        'user.auth-user.profile',
        'user.auth-user.edit-profile',
        'user.auth-user.change-pass',
        'user.auth-user.update-pass',
        'quanly.chung-cu.list',
        'quanly.du-an.list',
        'quanly.duan-dtc.list',
        'quanly.khu-tdc.list',
        'quanly.dot-dangky.get-units',
        'quanly.dot-dangky.get-hodan-list',
        'quanly.can-ho.timeline',
        'quanly.nen-dat.timeline',
        'quanly.dot-dangky.timeline',
        'quanlynha.hop-dong.timeline',
        'danhmuc.dm-quanhuyen.get-phuong',
        'nguoidan.chungcu.index',
        'nguoidan.map.index',
    ];

    /** Các controller hệ thống / tự phục vụ không đưa thành dòng riêng trên Ma trận Chức năng */
    const AUTO_DISCOVER_SKIP_CONTROLLERS = [
        'base',
        'cau-hinh',
        'quan-tri',
        'thong-bao',
        'tai-khoan',
    ];

    private static $_featuresCache = null;

    public static function clearCache()
    {
        self::$_featuresCache = null;
    }

    /**
     * Kiểm tra một actionKey có nằm trong danh sách endpoint dùng chung không.
     */
    public static function isCommonAction($actionKey)
    {
        $actionKey = trim((string) $actionKey);
        if ($actionKey === '') {
            return false;
        }
        if (in_array($actionKey, self::COMMON_READ_ACTIONS, true)) {
            return true;
        }
        if (strpos($actionKey, 'quanly.thong-bao.') === 0 || strpos($actionKey, 'quanly.tai-khoan.') === 0) {
            return true;
        }
        if (strpos($actionKey, 'site.') === 0) {
            return true;
        }
        // Cho phép mọi endpoint tìm kiếm / lấy danh mục phụ trợ có hậu tố chuẩn trên form
        if (preg_match('/^(quanly|danhmuc|phuongxa|chudautu|quanlynha)\.[^.]+\.(tim-[a-z0-9-]+|chi-tiet-[a-z0-9-]+|get-[a-z0-9-]+|ajax-[a-z0-9-]+|list|wards|parents)$/', $actionKey)) {
            return true;
        }
        return false;
    }

    /**
     * Danh sách các phân khu khớp với cấu trúc nghiệp vụ của hệ thống.
     */
    public static function getSections()
    {
        return [
            'nha_chungcu' => 'Quản lý Nhà & Chung cư',
            'dat_khutdc' => 'Quản lý Đất & Khu TĐC',
            'botri_tdc' => 'Dự án ĐTC & Bố trí Tái định cư',
            'vanhanh_hopdong' => 'Vận hành & Hợp đồng bàn giao',
            'danhmuc' => 'Danh mục dùng chung',
            'khac' => 'Chức năng mở rộng / Tự nhận diện',
        ];
    }

    /**
     * Danh mục toàn bộ chức năng nghiệp vụ (kèm auto-discovery cho controller mới trong quanly).
     */
    public static function getFeatures()
    {
        if (self::$_featuresCache !== null) {
            return self::$_featuresCache;
        }
        $qdmActions = self::collectDanhmucActions();

        $features = [
            'du_an' => [
                'key' => 'du_an',
                'section' => 'nha_chungcu',
                'name' => 'Khu tái định cư (Dự án nhà/đất)',
                'description' => 'Quản lý thông tin tổng hợp các khu tái định cư trên địa bàn.',
                'sidebar_routes' => ['/quanly/du-an/index', '/quanly/du-an'],
                'caps' => [
                    'view' => ['quanly.du-an.index', 'quanly.du-an.view', 'quanly.du-an.download-file', 'quanly.du-an.list'],
                    'create' => ['quanly.du-an.create'],
                    'update' => ['quanly.du-an.update', 'quanly.du-an.delete-file'],
                    'delete' => ['quanly.du-an.delete'],
                ],
                'dependencies' => [],
                'dependency_note' => '',
            ],
            'chung_cu' => [
                'key' => 'chung_cu',
                'section' => 'nha_chungcu',
                'name' => 'Quản lý Chung cư',
                'description' => 'Quản lý danh mục chung cư, quy mô, pháp lý và hồ sơ đính kèm.',
                'sidebar_routes' => ['/quanly/chung-cu/index', '/quanly/chung-cu'],
                'caps' => [
                    'view' => ['quanly.chung-cu.index', 'quanly.chung-cu.view', 'quanly.chung-cu.list'],
                    'create' => ['quanly.chung-cu.create'],
                    'update' => ['quanly.chung-cu.update', 'quanly.chung-cu.delete-file'],
                    'delete' => ['quanly.chung-cu.delete'],
                ],
                'dependencies' => ['quanly.du-an.list'],
                'dependency_note' => 'Tự kèm danh sách Khu TĐC khi tạo/sửa Chung cư.',
            ],
            'can_ho' => [
                'key' => 'can_ho',
                'section' => 'nha_chungcu',
                'name' => 'Quản lý Căn hộ',
                'description' => 'Quản lý chi tiết căn hộ, chủ hộ, tiến độ bố trí, hợp đồng và xuất Excel.',
                'sidebar_routes' => ['/quanly/can-ho/index', '/quanly/can-ho'],
                'caps' => [
                    'view' => ['quanly.can-ho.index', 'quanly.can-ho.view', 'quanly.can-ho.download-file', 'quanly.can-ho.export'],
                    'create' => ['quanly.can-ho.create'],
                    'update' => ['quanly.can-ho.update', 'quanly.can-ho.delete-file', 'quanly.can-ho.huy-qd-botri', 'quanly.can-ho.chuyen-chua-botri'],
                    'delete' => ['quanly.can-ho.delete'],
                    'special' => [
                        'label' => 'Import Excel',
                        'actions' => ['quanly.can-ho.import'],
                    ],
                ],
                'dependencies' => ['quanly.chung-cu.list'],
                'dependency_note' => 'Tự kèm API tra cứu Chung cư khi tìm kiếm/chỉnh sửa Căn hộ.',
            ],
            'khu_tdc' => [
                'key' => 'khu_tdc',
                'section' => 'dat_khutdc',
                'name' => 'Khu hạ tầng kỹ thuật / Khu TĐC',
                'description' => 'Quản lý khu hạ tầng kỹ thuật, ranh giới và hồ sơ pháp lý.',
                'sidebar_routes' => ['/quanly/khu-tdc/index', '/quanly/khu-tdc'],
                'caps' => [
                    'view' => ['quanly.khu-tdc.index', 'quanly.khu-tdc.view', 'quanly.khu-tdc.list'],
                    'create' => ['quanly.khu-tdc.create'],
                    'update' => ['quanly.khu-tdc.update', 'quanly.khu-tdc.delete-file'],
                    'delete' => ['quanly.khu-tdc.delete'],
                ],
                'dependencies' => ['quanly.du-an.list'],
                'dependency_note' => 'Tự kèm danh sách Khu TĐC.',
            ],
            'nen_dat' => [
                'key' => 'nen_dat',
                'section' => 'dat_khutdc',
                'name' => 'Quản lý Nền đất',
                'description' => 'Quản lý lô nền đất tái định cư, chủ hộ, tiến độ bố trí và xuất Excel.',
                'sidebar_routes' => ['/quanly/nen-dat/index', '/quanly/nen-dat'],
                'caps' => [
                    'view' => ['quanly.nen-dat.index', 'quanly.nen-dat.view', 'quanly.nen-dat.download-file', 'quanly.nen-dat.export'],
                    'create' => ['quanly.nen-dat.create'],
                    'update' => ['quanly.nen-dat.update', 'quanly.nen-dat.delete-file', 'quanly.nen-dat.huy-qd-botri', 'quanly.nen-dat.chuyen-chua-botri'],
                    'delete' => ['quanly.nen-dat.delete'],
                ],
                'dependencies' => ['quanly.khu-tdc.list'],
                'dependency_note' => 'Tự kèm API tra cứu Khu HTKT khi thao tác trên Nền đất.',
            ],
            'duan_dtc' => [
                'key' => 'duan_dtc',
                'section' => 'botri_tdc',
                'name' => 'Dự án có nhu cầu tái định cư (ĐTC)',
                'description' => 'Quản lý dự án đầu tư công có nhu cầu bố trí tái định cư (cả màn hình Chủ đầu tư).',
                'sidebar_routes' => ['/quanly/duan-dtc/index', '/chudautu/duan/index'],
                'caps' => [
                    'view' => ['quanly.duan-dtc.index', 'quanly.duan-dtc.view', 'quanly.duan-dtc.download-file', 'quanly.duan-dtc.list', 'chudautu.duan.index'],
                    'create' => ['quanly.duan-dtc.create', 'chudautu.duan.create'],
                    'update' => ['quanly.duan-dtc.update', 'quanly.duan-dtc.delete-file'],
                    'delete' => ['quanly.duan-dtc.delete'],
                ],
                'dependencies' => [],
                'dependency_note' => '',
            ],
            'phuongxa_duan' => [
                'key' => 'phuongxa_duan',
                'section' => 'botri_tdc',
                'name' => 'Phường/Xã — Theo dõi & Phê duyệt TĐC',
                'description' => 'Nghiệp vụ cấp Phường/Xã theo dõi hộ dân, quỹ nhà/đất quản lý, upload hồ sơ và phê duyệt quy trình bố trí.',
                'sidebar_routes' => ['/phuongxa/duan-dtc/index', '/phuongxa/quy-nha-dat/index'],
                'caps' => [
                    'view' => ['phuongxa.duan-dtc.index', 'phuongxa.duan-dtc.view', 'phuongxa.duan-dtc.hodan', 'phuongxa.duan-dtc.pheduyet', 'phuongxa.duan-dtc.download-file', 'phuongxa.quy-nha-dat.index'],
                    'update' => ['phuongxa.duan-dtc.upload-process', 'phuongxa.duan-dtc.delete-file', 'phuongxa.duan-dtc.test'],
                    'special' => [
                        'label' => 'Phê duyệt quy trình',
                        'actions' => ['phuongxa.duan-dtc.approve-process'],
                    ],
                ],
                'dependencies' => [],
                'dependency_note' => '',
            ],
            'dot_dangky' => [
                'key' => 'dot_dangky',
                'section' => 'botri_tdc',
                'name' => 'Đợt đăng ký & Bốc thăm tái định cư',
                'description' => 'Lập đợt đăng ký, chọn hộ dân, lọc quỹ căn hộ/nền đất, bốc thăm và cấp mã định danh.',
                'sidebar_routes' => ['/quanly/dot-dangky/index'],
                'caps' => [
                    'view' => ['quanly.dot-dangky.index', 'quanly.dot-dangky.view', 'quanly.dot-dangky.download-file', 'quanly.dot-dangky.get-units', 'quanly.dot-dangky.get-hodan-list'],
                    'create' => ['quanly.dot-dangky.create'],
                    'update' => [
                        'quanly.dot-dangky.update',
                        'quanly.dot-dangky.delete-file',
                        'quanly.dot-dangky.select-hodan',
                        'quanly.dot-dangky.preview-import',
                        'quanly.dot-dangky.save-select-hodan',
                        'quanly.dot-dangky.select-ccktdc',
                        'quanly.dot-dangky.filter-algorithm',
                        'quanly.dot-dangky.save-select-ccktdc',
                        'quanly.dot-dangky.step4',
                        'quanly.dot-dangky.import-ho-dan',
                        'quanly.dot-dangky.save-import-direct',
                        'quanly.dot-dangky.delete-hodan-from-dot',
                        'quanly.dot-dangky.select-hodan-modal',
                        'quanly.dot-dangky.add-hodan-to-dot',
                        'quanly.dot-dangky.delete-unit-from-dot',
                    ],
                    'delete' => ['quanly.dot-dangky.delete'],
                    'special' => [
                        'label' => 'Bốc thăm & Ban hành QĐ',
                        'actions' => [
                            'quanly.dot-dangky.select-boctham',
                            'quanly.dot-dangky.update-canho',
                            'quanly.dot-dangky.boctham-modal',
                            'quanly.dot-dangky.banhanh-qd-modal',
                            'quanly.dot-dangky.boctham-canho',
                            'quanly.dot-dangky.boctham-nendat',
                            'quanly.dot-dangky.toggle-boctham',
                            'quanly.dot-dangky.cap-ma-dinh-danh',
                        ],
                    ],
                ],
                'dependencies' => ['quanly.ho-dan.index', 'quanly.ho-dan.view'],
                'dependency_note' => 'Tự kèm quyền tra cứu Hộ dân trong các bước lập đợt.',
            ],
            'ho_dan' => [
                'key' => 'ho_dan',
                'section' => 'botri_tdc',
                'name' => 'Quản lý Hộ dân tái định cư',
                'description' => 'Hồ sơ hộ dân bị giải tỏa, tiêu chuẩn tái định cư và thông tin bồi thường.',
                'sidebar_routes' => ['/quanly/ho-dan/index'],
                'caps' => [
                    'view' => ['quanly.ho-dan.index', 'quanly.ho-dan.view'],
                    'create' => ['quanly.ho-dan.create', 'quanly.ho-dan.create-modal'],
                    'update' => ['quanly.ho-dan.update'],
                    'delete' => ['quanly.ho-dan.delete'],
                ],
                'dependencies' => [],
                'dependency_note' => '',
            ],
            'hop_dong_canho' => [
                'key' => 'hop_dong_canho',
                'section' => 'vanhanh_hopdong',
                'name' => 'Hợp đồng & Bàn giao — Căn hộ (TT QLN&GĐXD)',
                'description' => 'Tiếp nhận hồ sơ căn hộ đã ban hành QĐ bố trí, cập nhật hợp đồng, đính kèm file và xác nhận bàn giao căn hộ.',
                'sidebar_routes' => ['/quanlynha/hop-dong/index'],
                'caps' => [
                    'view' => ['quanlynha.hop-dong.canho', 'quanlynha.hop-dong.index', 'quanlynha.hop-dong.download-file', 'quanlynha.hop-dong.timeline'],
                    'update' => ['quanlynha.hop-dong.update-canho'],
                    'special' => [
                        'label' => 'Xác nhận bàn giao Căn hộ',
                        'actions' => ['quanlynha.hop-dong.bangiao-canho'],
                    ],
                ],
                'dependencies' => [],
                'dependency_note' => 'Dành cho Trung tâm QLN&GĐXD, Sở Xây dựng và Quản trị viên.',
            ],
            'hop_dong_nendat' => [
                'key' => 'hop_dong_nendat',
                'section' => 'vanhanh_hopdong',
                'name' => 'Hợp đồng & Bàn giao — Nền đất (UBND Phường/Xã)',
                'description' => 'Tiếp nhận hồ sơ nền đất tọa lạc trên địa bàn đã ban hành QĐ bố trí, cập nhật hợp đồng, đính kèm file và xác nhận bàn giao nền đất.',
                'sidebar_routes' => ['/quanlynha/hop-dong/index'],
                'caps' => [
                    'view' => ['quanlynha.hop-dong.nendat', 'quanlynha.hop-dong.index', 'quanlynha.hop-dong.download-file', 'quanlynha.hop-dong.timeline'],
                    'update' => ['quanlynha.hop-dong.update-nendat'],
                    'special' => [
                        'label' => 'Xác nhận bàn giao Nền đất',
                        'actions' => ['quanlynha.hop-dong.bangiao-nendat'],
                    ],
                ],
                'dependencies' => [],
                'dependency_note' => 'Dành cho UBND Phường/Xã (địa bàn nền đất), Quản lý nền đất, Sở Xây dựng và Quản trị viên.',
            ],
            'danhmuc' => [
                'key' => 'danhmuc',
                'section' => 'danhmuc',
                'name' => 'Danh mục dùng chung hệ thống',
                'description' => 'Các bảng danh mục: Trạng thái dự án, Trạng thái sử dụng, Pháp lý, Vật lý, Hình thức/Tiến độ bố trí, Nguồn vốn, Vị trí đất, Đơn vị quản lý...',
                'sidebar_routes' => ['/danhmuc/dm-trangthai-da', '/danhmuc/dm-phaply'],
                'caps' => [
                    'view' => $qdmActions['view'],
                    'create' => $qdmActions['create'],
                    'update' => $qdmActions['update'],
                    'delete' => $qdmActions['delete'],
                    'special' => [
                        'label' => 'Import dữ liệu DM',
                        'actions' => $qdmActions['special'],
                    ],
                ],
                'dependencies' => [],
                'dependency_note' => 'Tự nhận diện toàn bộ controller mới trong module danhmuc.',
            ],
        ];

        // Tự nhận diện các controller mới chưa đăng ký thủ công ở module quanly
        foreach (self::discoverUnregisteredFeatures($features) as $autoKey => $autoFeat) {
            $features[$autoKey] = $autoFeat;
        }

        self::$_featuresCache = $features;
        return $features;
    }

    /**
     * Tự động phát hiện các controller trong module quanly chưa có trong danh mục cố định.
     * Hỗ trợ khai báo `const RBAC_META = ['name' => '...', 'section' => '...', 'description' => '...'];` trên controller.
     */
    private static function discoverUnregisteredFeatures(array $registeredFeatures)
    {
        $usedPrefixes = [];
        foreach ($registeredFeatures as $feat) {
            foreach ($feat['caps'] as $capKey => $capData) {
                $list = ($capKey === 'special') ? ($capData['actions'] ?? []) : (array) $capData;
                foreach ($list as $act) {
                    $parts = explode('.', $act);
                    if (count($parts) >= 2) {
                        $usedPrefixes[$parts[0] . '.' . $parts[1]] = true;
                    }
                }
            }
        }

        $dir = Yii::getAlias('@app/modules/quanly/controllers', false);
        if (!$dir || !is_dir($dir)) {
            return [];
        }

        $sections = self::getSections();
        $discovered = [];
        foreach (glob($dir . '/*Controller.php') ?: [] as $file) {
            $base = basename($file, 'Controller.php');
            $cid = ltrim(strtolower(preg_replace('/(?<![A-Z])[A-Z]/', '-$0', $base)), '-');
            if (in_array($cid, self::AUTO_DISCOVER_SKIP_CONTROLLERS, true)) {
                continue;
            }
            $prefix = 'quanly.' . $cid;
            if (isset($usedPrefixes[$prefix])) {
                continue;
            }

            $className = 'app\\modules\\quanly\\controllers\\' . $base . 'Controller';
            if (!class_exists($className) || !is_subclass_of($className, 'yii\base\Controller')) {
                continue;
            }

            $meta = defined($className . '::RBAC_META') ? constant($className . '::RBAC_META') : [];
            $section = (isset($meta['section']) && isset($sections[$meta['section']])) ? $meta['section'] : 'khac';
            $name = !empty($meta['name']) ? $meta['name'] : ('Chức năng: ' . $base);
            $desc = !empty($meta['description']) ? $meta['description'] : ('Tự động nhận diện từ controller ' . $base . 'Controller.');

            $caps = [];
            try {
                $ref = new \ReflectionClass($className);
                foreach ($ref->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                    $mName = $method->getName();
                    if ($mName === 'actions' || strpos($mName, 'action') !== 0) {
                        continue;
                    }
                    $act = ltrim(strtolower(preg_replace('/(?<![A-Z])[A-Z]/', '-$0', substr($mName, 6))), '-');
                    if ($act === '') {
                        continue;
                    }
                    $full = $prefix . '.' . $act;
                    if (in_array($act, ['index', 'view', 'download-file', 'export', 'list'], true)) {
                        $caps['view'][] = $full;
                    } elseif (in_array($act, ['create', 'create-modal'], true)) {
                        $caps['create'][] = $full;
                    } elseif (in_array($act, ['update', 'edit', 'delete-file'], true)) {
                        $caps['update'][] = $full;
                    } elseif (in_array($act, ['delete', 'remove'], true)) {
                        $caps['delete'][] = $full;
                    } else {
                        $caps['special']['label'] = 'Thao tác khác';
                        $caps['special']['actions'][] = $full;
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }

            if (empty($caps)) {
                continue;
            }

            $fKey = 'auto_' . str_replace('-', '_', $cid);
            $discovered[$fKey] = [
                'key' => $fKey,
                'section' => $section,
                'name' => $name,
                'description' => $desc,
                'sidebar_routes' => ['/quanly/' . $cid . '/index'],
                'caps' => $caps,
                'dependencies' => [],
                'dependency_note' => '',
                'auto_discovered' => true,
            ];
        }

        return $discovered;
    }

    /**
     * Thu thập động toàn bộ action CRUD của module danhmuc.
     */
    private static function collectDanhmucActions()
    {
        $view = [];
        $create = [];
        $update = [];
        $delete = [];
        $special = [
            'danhmuc.data.view',
            'danhmuc.data.detail',
            'danhmuc.data.template',
            'danhmuc.data.error-data',
            'danhmuc.data.error-import',
            'danhmuc.data.import',
            'danhmuc.data.delete',
            'danhmuc.data.delete-all',
        ];

        $dir = Yii::getAlias('@app/modules/danhmuc/controllers', false);
        if ($dir && is_dir($dir)) {
            foreach (glob($dir . '/*Controller.php') ?: [] as $file) {
                $base = basename($file, 'Controller.php');
                if ($base === 'Data') {
                    continue;
                }
                $cid = ltrim(strtolower(preg_replace('/(?<![A-Z])[A-Z]/', '-$0', $base)), '-');
                $prefix = 'danhmuc.' . $cid;
                $view[] = $prefix . '.index';
                $view[] = $prefix . '.view';
                $create[] = $prefix . '.create';
                $update[] = $prefix . '.update';
                $delete[] = $prefix . '.delete';
            }
        }

        return [
            'view' => array_values(array_unique($view)),
            'create' => array_values(array_unique($create)),
            'update' => array_values(array_unique($update)),
            'delete' => array_values(array_unique($delete)),
            'special' => array_values(array_unique($special)),
        ];
    }

    /**
     * Danh sách Nhóm quyền mẫu (Presets) tương ứng 7 auth_loaitaikhoan + ADMIN_FULL.
     */
    public static function getPresets()
    {
        $features = self::getFeatures();
        $allKeys = array_keys($features);

        $build = function (array $map) use ($features) {
            $matrix = [];
            foreach ($map as $fKey => $caps) {
                if (!isset($features[$fKey])) {
                    continue;
                }
                foreach ($caps as $c) {
                    if (isset($features[$fKey]['caps'][$c])) {
                        $matrix[$fKey][$c] = true;
                    }
                }
            }
            return $matrix;
        };

        $fullAll = [];
        foreach ($allKeys as $k) {
            $fullAll[$k] = array_keys($features[$k]['caps']);
        }

        return [
            'SOXAYDUNG' => [
                'loai_code' => 'SOXAYDUNG',
                'name' => 'Sở Xây dựng',
                'description' => 'Toàn quyền quản lý Quỹ Nhà, Chung cư, Căn hộ, Khu TĐC, Nền đất, Dự án ĐTC, Hộ dân, Hợp đồng; xem Đợt đăng ký, Phường xã & Danh mục.',
                'matrix' => $build([
                    'du_an' => ['view', 'create', 'update', 'delete'],
                    'chung_cu' => ['view', 'create', 'update', 'delete'],
                    'can_ho' => ['view', 'create', 'update', 'delete', 'special'],
                    'khu_tdc' => ['view', 'create', 'update', 'delete'],
                    'nen_dat' => ['view', 'create', 'update', 'delete'],
                    'duan_dtc' => ['view', 'create', 'update', 'delete'],
                    'ho_dan' => ['view', 'create', 'update', 'delete'],
                    'hop_dong_canho' => ['view', 'update', 'special'],
                    'hop_dong_nendat' => ['view', 'update', 'special'],
                    'phuongxa_duan' => ['view'],
                    'dot_dangky' => ['view'],
                    'danhmuc' => ['view'],
                ]),
            ],
            'CHUDAUTU' => [
                'loai_code' => 'CHUDAUTU',
                'name' => 'Chủ đầu tư',
                'description' => 'Quản lý Dự án có nhu cầu tái định cư được giao; xem thông tin Khu TĐC, Chung cư, Căn hộ, Nền đất.',
                'matrix' => $build([
                    'duan_dtc' => ['view', 'create', 'update', 'delete'],
                    'du_an' => ['view'],
                    'chung_cu' => ['view'],
                    'can_ho' => ['view'],
                    'khu_tdc' => ['view'],
                    'nen_dat' => ['view'],
                ]),
            ],
            'PHUONGXA' => [
                'loai_code' => 'PHUONGXA',
                'name' => 'Phường, Xã',
                'description' => 'Quản lý Đợt đăng ký, Bốc thăm, Ban hành QĐ, Hợp đồng bàn giao Nền đất địa bàn; xem toàn TP và nhập Mục Quyết định bố trí cho Căn hộ/Nền đất.',
                'matrix' => $build([
                    'du_an' => ['view', 'create', 'update', 'delete'],
                    'phuongxa_duan' => ['view', 'update', 'special'],
                    'dot_dangky' => ['view', 'create', 'update', 'delete', 'special'],
                    'ho_dan' => ['view', 'create', 'update', 'delete'],
                    'chung_cu' => ['view'],
                    'can_ho' => ['view', 'update'],
                    'khu_tdc' => ['view', 'create', 'update'],
                    'nen_dat' => ['view', 'create', 'update'],
                    'duan_dtc' => ['view'],
                    'hop_dong_nendat' => ['view', 'update', 'special'],
                ]),
            ],
            'DONVIQUANLY' => [
                'loai_code' => 'DONVIQUANLY',
                'name' => 'Đơn vị quản lý vận hành',
                'description' => 'Quản lý Hợp đồng bàn giao Căn hộ, Chung cư, Căn hộ (không chỉnh mục QĐ bố trí); xem Khu TĐC & Nền đất.',
                'matrix' => $build([
                    'du_an' => ['view', 'create', 'update', 'delete'],
                    'chung_cu' => ['view', 'create', 'update', 'delete'],
                    'can_ho' => ['view', 'create', 'update', 'delete', 'special'],
                    'khu_tdc' => ['view'],
                    'nen_dat' => ['view'],
                    'duan_dtc' => ['view', 'create', 'update', 'delete'],
                    'phuongxa_duan' => ['view', 'update', 'special'],
                    'dot_dangky' => ['view', 'create', 'update', 'delete', 'special'],
                    'ho_dan' => ['view', 'create', 'update', 'delete'],
                    'hop_dong_canho' => ['view', 'update', 'special'],
                ]),
            ],
            'QUANLY_CANHO' => [
                'loai_code' => 'QUANLY_CANHO',
                'name' => 'Quản lý căn hộ',
                'description' => 'Đơn vị quản lý vận hành căn hộ (TT QLN&GĐXD): quản lý Chung cư, Căn hộ (khóa mục QĐ bố trí), Hợp đồng bàn giao Căn hộ và Hộ dân; xem Khu TĐC, Nền đất, Dự án và Đợt đăng ký.',
                'matrix' => $build([
                    'chung_cu' => ['view', 'create', 'update', 'delete'],
                    'can_ho' => ['view', 'create', 'update', 'delete', 'special'],
                    'hop_dong_canho' => ['view', 'update', 'special'],
                    'ho_dan' => ['view', 'create', 'update', 'delete'],
                    'du_an' => ['view'],
                    'khu_tdc' => ['view'],
                    'nen_dat' => ['view'],
                    'duan_dtc' => ['view'],
                    'dot_dangky' => ['view'],
                    'phuongxa_duan' => ['view'],
                ]),
            ],
            'PHUONGXA_NENDAT' => [
                'loai_code' => 'PHUONGXA_NENDAT',
                'name' => 'Phường xã và Quản lý nền đất',
                'description' => 'Chuyên trách cập nhật Khu TĐC, Nền đất địa bàn, Hợp đồng bàn giao Nền đất và nhập Quyết định bố trí cho Căn hộ/Nền đất.',
                'matrix' => $build([
                    'du_an' => ['view', 'create', 'update', 'delete'],
                    'khu_tdc' => ['view', 'create', 'update', 'delete'],
                    'nen_dat' => ['view', 'create', 'update', 'delete'],
                    'chung_cu' => ['view'],
                    'can_ho' => ['view', 'update'],
                    'phuongxa_duan' => ['view'],
                    'duan_dtc' => ['view'],
                    'ho_dan' => ['view'],
                    'hop_dong_nendat' => ['view', 'update', 'special'],
                ]),
            ],
            'QUANLY_NENDAT' => [
                'loai_code' => 'QUANLY_NENDAT',
                'name' => 'Quản lý nền đất',
                'description' => 'Quản lý Khu TĐC, Khu HTKT, Nền đất và Hợp đồng bàn giao Nền đất; xem các phân hệ Chung cư, Căn hộ, Dự án, Hộ dân.',
                'matrix' => $build([
                    'du_an' => ['view', 'create', 'update', 'delete'],
                    'khu_tdc' => ['view', 'create', 'update', 'delete'],
                    'nen_dat' => ['view', 'create', 'update', 'delete'],
                    'chung_cu' => ['view'],
                    'can_ho' => ['view'],
                    'duan_dtc' => ['view'],
                    'ho_dan' => ['view'],
                    'hop_dong_nendat' => ['view', 'update', 'special'],
                ]),
            ],
            'KHACH' => [
                'loai_code' => 'KHACH',
                'name' => 'Khách / Tra cứu',
                'description' => 'Tài khoản chỉ xem dữ liệu (Read-only), không có quyền thêm, sửa, xóa hay import.',
                'matrix' => $build([
                    'du_an' => ['view'],
                    'chung_cu' => ['view'],
                    'can_ho' => ['view'],
                    'khu_tdc' => ['view'],
                    'nen_dat' => ['view'],
                    'duan_dtc' => ['view'],
                    'phuongxa_duan' => ['view'],
                    'dot_dangky' => ['view'],
                    'ho_dan' => ['view'],
                    'hop_dong_canho' => ['view'],
                    'hop_dong_nendat' => ['view'],
                ]),
            ],
            'ADMIN_FULL' => [
                'loai_code' => null,
                'name' => 'Quản trị hệ thống (Toàn quyền)',
                'description' => 'Chọn toàn bộ quyền xem, thêm, sửa, xóa và quyền đặc thù trên tất cả phân hệ & danh mục.',
                'matrix' => $build($fullAll),
            ],
        ];
    }

    /**
     * Lấy map [actionKey => true] mặc định theo mã auth_loaitaikhoan (dùng làm fallback khi DB chưa seed auth_group).
     */
    public static function getPresetActionsByLoaiCode($code)
    {
        $code = strtoupper(trim((string) $code));
        $presets = self::getPresets();
        if (!isset($presets[$code])) {
            return [];
        }
        $actions = self::expandMatrixToActions($presets[$code]['matrix']);
        return array_fill_keys($actions, true);
    }

    /**
     * Danh mục các loại thông báo chuẩn cho Chuông thông báo & màn hình Cấu hình người dùng.
     */
    public static function getNotificationTypes()
    {
        return [
            [
                'type' => 'dot_dangky_moi',
                'label' => 'Đợt đăng ký tái định cư mới được tạo',
                'desc' => 'Thông báo khi Phường/Xã hoặc đơn vị chuyên trách khởi tạo đợt đăng ký mới.',
                'feature_key' => 'dot_dangky',
                'cap' => 'view',
            ],
            [
                'type' => 'pheduyet_quytrinh',
                'label' => 'Phê duyệt / Chuyển bước quy trình tái định cư',
                'desc' => 'Thông báo khi hồ sơ quy trình tái định cư của hộ dân được phê duyệt hoặc cập nhật trạng thái.',
                'feature_key' => 'phuongxa_duan',
                'cap' => 'view',
            ],
            [
                'type' => 'hopdong_bangiao',
                'label' => 'Chuyển hồ sơ / Cập nhật hợp đồng & bàn giao nhà/đất',
                'desc' => 'Thông báo khi Phường/Xã chuyển hồ sơ QĐ bố trí hoặc Đơn vị quản lý cập nhật hợp đồng, thu tiền, xác nhận bàn giao.',
                'feature_key' => '',
                'cap' => 'view',
            ],
            [
                'type' => 'canho_hethan_botri',
                'label' => 'Nhắc hạn bố trí / tạm cư căn hộ',
                'desc' => 'Cảnh báo các căn hộ sắp đến hoặc quá ngày hết hạn bố trí nhưng chưa hoàn tất bàn giao.',
                'feature_key' => 'can_ho',
                'cap' => 'view',
            ],
            [
                'type' => 'duan_dtc_moi',
                'label' => 'Cập nhật Dự án có nhu cầu tái định cư',
                'desc' => 'Thông báo khi có dự án đầu tư công mới cần bố trí quỹ nhà/đất tái định cư.',
                'feature_key' => 'duan_dtc',
                'cap' => 'view',
            ],
            [
                'type' => 'huy_qd_botri',
                'label' => 'Quyết định bố trí không sử dụng nữa / Hoàn trả quỹ',
                'desc' => 'Thông báo khi UBND P-X đánh dấu căn hộ/nền đất không sử dụng QĐ bố trí nữa hoặc khi đơn vị quản lý xác nhận chuyển về Chưa bố trí.',
                'feature_key' => 'can_ho',
                'cap' => 'view',
            ],
            [
                'type' => 'quyche_quahan',
                'label' => 'Cảnh báo / Tự động hoàn tác quá hạn theo Quy chế',
                'desc' => 'Thông báo khi căn hộ/nền đất quá thời hạn giữ chỗ sau bốc thăm hoặc quá thời hạn nhận bàn giao.',
                'feature_key' => 'can_ho',
                'cap' => 'view',
            ],
        ];
    }

    /**
     * Chuyển ma trận đã tick [$featureKey => ['view' => 1, ...]] thành danh sách action_name đầy đủ (kèm dependencies).
     */
    public static function expandMatrixToActions(array $matrix)
    {
        $features = self::getFeatures();
        $actions = [];

        foreach ($features as $fKey => $feat) {
            if (empty($matrix[$fKey]) || !is_array($matrix[$fKey])) {
                continue;
            }
            $hasAny = false;
            foreach ($feat['caps'] as $capKey => $capData) {
                if (empty($matrix[$fKey][$capKey])) {
                    continue;
                }
                $hasAny = true;
                $list = ($capKey === 'special') ? ($capData['actions'] ?? []) : (array) $capData;
                foreach ($list as $act) {
                    $actions[$act] = true;
                }
            }
            if ($hasAny) {
                if (isset($feat['caps']['view'])) {
                    foreach ((array) $feat['caps']['view'] as $vAct) {
                        $actions[$vAct] = true;
                    }
                }
                foreach ($feat['dependencies'] ?? [] as $depAct) {
                    $actions[$depAct] = true;
                }
            }
        }

        foreach (self::COMMON_READ_ACTIONS as $cAct) {
            $actions[$cAct] = true;
        }

        return array_keys($actions);
    }

    /**
     * Suy ngược từ danh sách action_name hiện có trong DB ra ma trận tick [$featureKey => ['view' => bool, ...]].
     */
    public static function extractMatrixFromActions(array $actionNames)
    {
        $lookup = array_flip($actionNames);
        $features = self::getFeatures();
        $matrix = [];

        foreach ($features as $fKey => $feat) {
            $matrix[$fKey] = [];
            foreach ($feat['caps'] as $capKey => $capData) {
                $list = ($capKey === 'special') ? ($capData['actions'] ?? []) : (array) $capData;
                $checked = false;
                if ($capKey === 'view') {
                    $primary = $list[0] ?? null;
                    $checked = $primary !== null && isset($lookup[$primary]);
                } else {
                    foreach ($list as $act) {
                        if (isset($lookup[$act])) {
                            $checked = true;
                            break;
                        }
                    }
                }
                $matrix[$fKey][$capKey] = $checked;
            }
        }

        return $matrix;
    }

    /**
     * Trả về tất cả action kỹ thuật đã được khai báo trong Catalog.
     */
    public static function getAllCatalogedActions()
    {
        $actions = array_flip(self::COMMON_READ_ACTIONS);
        foreach (self::getFeatures() as $feat) {
            foreach ($feat['caps'] as $capKey => $capData) {
                $list = ($capKey === 'special') ? ($capData['actions'] ?? []) : (array) $capData;
                foreach ($list as $act) {
                    $actions[$act] = true;
                }
            }
            foreach ($feat['dependencies'] ?? [] as $dep) {
                $actions[$dep] = true;
            }
        }
        return array_keys($actions);
    }

    /**
     * Lấy danh sách notif_type hợp lệ theo danh sách action của nhóm / user.
     */
    public static function getAllowedNotifTypesForActions(array $actionNames, $isAdmin = false, $userId = null)
    {
        $matrix = self::extractMatrixFromActions($actionNames);
        $allowed = [];
        foreach (self::getNotificationTypes() as $nt) {
            if ($isAdmin) {
                $allowed[] = $nt['type'];
                continue;
            }
            $fk = $nt['feature_key'] ?? '';
            $cap = $nt['cap'] ?? 'view';
            if ($fk === '' || !empty($matrix[$fk][$cap]) || (!empty($matrix[$fk]['view']) && $cap === 'view')) {
                $allowed[] = $nt['type'];
            }
        }
        return array_values(array_unique($allowed));
    }
}
