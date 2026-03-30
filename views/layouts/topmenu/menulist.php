<?php

namespace app\views\layouts\topmenu;

use app\modules\services\AuthService;

class menulist
{
    public static function getAdminSidebar()
    {
        $menu = [];

        if (AuthService::isChudautu()) {
            $menu[] = [
                'name' => 'Chủ đầu tư',
                'icon' => 'fa fa-list',
                'url' => '/quanly/duan-dtc/index',
            ];
        }

        if (AuthService::isPhuongxa()) {
            $menu[] = [
                'name' => 'Phường xã',
                'icon' => 'fa fa-list',
                'url' => '/phuongxa/duan-dtc/index',
            ];
        }

        if (AuthService::isDonviquanly()) {
            $menu[] = [
                'name' => 'ĐV QL Vận hành',
                'icon' => 'fa fa-list',
                'url' => '/quanlynha/hop-dong/index',
            ];
        }

        $menu[] = [
            'name' => 'Người dân',
            'icon' => 'fa fa-map',
            'url' => '/bando',
        ];

        // Menu "Quỹ" chung cho các nhóm quyền (Tránh lặp lại)
        if (AuthService::isPhuongxa() || AuthService::isDonviquanly() || AuthService::isSoxaydung() || AuthService::isAdmin()) {
            $menu[] = [
                'name' => 'Quản lý',
                'icon' => 'fa fa-list',
                'items' =>
                [
                    [
                    'name' => 'Dự án Đầu tư công',
                    'icon' => 'fa fa-list',
                    'url' => '/quanly/duan-dtc/index',
                    ],
                    [
                        'name' => 'Dự án tái định cư',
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
                        'name' => 'Khu TĐC',
                        'icon' => 'fa fa-square',
                        'url' => '/quanly/khu-tdc/index',
                    ],
                    [
                        'name' => 'Nền đất',
                        'icon' => 'fa fa-square',
                        'url' => '/quanly/nen-dat/index',
                    ],
                    [
                        'name' => 'Hộ dân',
                        'icon' => 'fa fa-users',
                        'url' => '/quanly/ho-dan/index',
                    ],
                ],
            ];
        }

        if (AuthService::isAdmin()) {

            $menu[] = [
                'name' => 'Quản trị hệ thống',
                'icon' => 'fa fa-cogs',
                'items' => [
                    [
                        'name' => 'Quản lý người dùng',
                        'icon' => 'fa fa-users',
                        'url' => '/auth/user/index'
                    ],
                    [
                        'name' => 'divider'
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
                ],
            ];
        }

        return $menu;
    }
}
