<?php

namespace app\views\layouts\topmenu;

use app\modules\services\AuthService;

class menulist
{
    public static function getAdminSidebar()
    {
        $menu = [];

        $menu[] = [
            'name' => 'Chủ đầu tư',
            'icon' => 'fa fa-list',
            'url' => '/quanly/duan-dtc/index',
        ];

        $menu[] = [
            'name' => 'Phường xã',
            'icon' => 'fa fa-list',
            'items' => [
                [
                    'name' => 'Dự án & Đợt đăng ký TĐC',
                    'icon' => 'fa fa-project-diagram',
                    'url' => '/phuongxa/duan-dtc/index',
                ],
                [
                    'name' => 'Quỹ Căn hộ & Nền đất quản lý',
                    'icon' => 'fa fa-layer-group',
                    'url' => '/phuongxa/quy-nha-dat/index',
                ],
            ],
        ];

        $menu[] = [
            'name' => 'ĐV QL Vận hành',
            'icon' => 'fa fa-list',
            'url' => '/quanlynha/hop-dong/index',
        ];

        $menu[] = [
            'name' => 'Quản lý',
            'icon' => 'fa fa-list',
            'items' => [
                [
                    'name' => 'Dự án có nhu cầu tái định cư',
                    'icon' => 'fa fa-list',
                    'url' => '/quanly/duan-dtc/index',
                ],
                [
                    'name' => 'Khu tái định cư',
                    'icon' => 'fa fa-list',
                    'url' => '/quanly/du-an',
                ],
                [
                    'name' => 'Chung cư',
                    'icon' => 'fa fa-building',
                    'url' => '/quanly/chung-cu',
                ],
                [
                    'name' => 'Căn hộ',
                    'icon' => 'fa fa-home',
                    'url' => '/quanly/can-ho',
                ],
                [
                    'name' => 'Khu hạ tầng kỹ thuật',
                    'icon' => 'fa fa-square',
                    'url' => '/quanly/khu-tdc/index',
                ],
                [
                    'name' => 'Nền đất',
                    'icon' => 'fa fa-square',
                    'url' => '/quanly/nen-dat/index',
                ],
            ],
        ];

        $menu[] = [
            'name' => 'Quản trị hệ thống',
            'icon' => 'fa fa-cogs',
            'items' => [
                [
                    'name' => 'Quản lý người dùng',
                    'icon' => 'fa fa-users',
                    'url' => '/quanly/quan-tri/nguoi-dung',
                    'adminOnly' => true,
                ],
                [
                    'name' => 'Phân quyền nhóm (Ma trận)',
                    'icon' => 'fa fa-shield-alt',
                    'url' => '/quanly/quan-tri/nhom-quyen',
                    'adminOnly' => true,
                ],
                [
                    'name' => 'Cấu hình hệ thống',
                    'icon' => 'fa fa-sliders-h',
                    'url' => '/quanly/cau-hinh/index',
                    'adminOnly' => true,
                ],
                [
                    'name' => 'Lịch sử thay đổi dữ liệu',
                    'icon' => 'fa fa-history',
                    'url' => '/auth/history/index',
                    'adminOnly' => true,
                ],
                [
                    'name' => 'divider',
                ],
                [
                    'name' => 'DM Trạng thái dự án',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-trangthai-da',
                ],
                [
                    'name' => 'DM Trạng thái sử dụng',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-trangthaisudung',
                ],
                [
                    'name' => 'DM Pháp lý',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-phaply',
                ],
                [
                    'name' => 'DM Tình trạng vật lý',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-tinhtrang-vatly',
                ],
                [
                    'name' => 'DM Hình thức bố trí',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-hinhthucbotri',
                ],
                [
                    'name' => 'DM Tiến độ bố trí',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-tiendobotri',
                ],
                [
                    'name' => 'DM Nguồn vốn hình thành',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-nguonvon',
                ],
                [
                    'name' => 'DM Dự án đặc biệt',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-duan-dacbiet',
                ],
                [
                    'name' => 'DM Vị trí đất',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-vitridat',
                ],
                [
                    'name' => 'DM Loại giải toả',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-loaigiaitoa',
                ],
                [
                    'name' => 'DM Loại hồ sơ',
                    'icon' => 'fa fa-caret-right',
                    'url' => '/danhmuc/dm-loaihoso',
                ],
            ],
        ];

        return self::filterMenuByPermission($menu);
    }

    /**
     * Lọc menu theo quyền RBAC (AuthService::canRoute), ẩn nhóm cha rỗng và dọn divider thừa.
     */
    public static function filterMenuByPermission(array $items)
    {
        $isAdmin = AuthService::isAdmin();
        $out = [];

        foreach ($items as $item) {
            if (($item['name'] ?? '') === 'divider') {
                if (!empty($out) && ($out[count($out) - 1]['name'] ?? '') !== 'divider') {
                    $out[] = $item;
                }
                continue;
            }

            if (!empty($item['adminOnly']) && !$isAdmin) {
                continue;
            }

            if (isset($item['items'])) {
                $children = self::filterMenuByPermission($item['items']);
                while (!empty($children) && ($children[count($children) - 1]['name'] ?? '') === 'divider') {
                    array_pop($children);
                }
                if (empty($children)) {
                    continue;
                }
                $item['items'] = $children;
                $out[] = $item;
                continue;
            }

            if (isset($item['url']) && !AuthService::canRoute($item['url'])) {
                continue;
            }

            $out[] = $item;
        }

        while (!empty($out) && ($out[count($out) - 1]['name'] ?? '') === 'divider') {
            array_pop($out);
        }

        return $out;
    }
}
