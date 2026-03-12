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

            $menu[] = [
                'name' => 'Quỹ',
                'icon' => 'fa fa-list',
                'items' =>
                [
                    // [
                    //     'name' => 'Dự án Đầu tư công',
                    //     'icon' => 'fa fa-list',
                    //     'url' => '/quanly/duan-dtc/index',
                    // ],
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
                    // [
                    //     'name' => 'Hộ dân',
                    //     'icon' => 'fa fa-user',
                    //     'url' => '/quanly/ho-dan/index',
                    // ],
                ],
            ];
        }

        if (AuthService::isDonviquanly()) {
            $menu[] = [
                'name' => 'ĐV QL Vận hành',
                'icon' => 'fa fa-list',
                'url' => '/quanlynha/hop-dong/index',
            ];

            $menu[] = [
                'name' => 'Quỹ',
                'icon' => 'fa fa-list',
                'items' =>
                [
                    // [
                    //     'name' => 'Dự án Đầu tư công',
                    //     'icon' => 'fa fa-list',
                    //     'url' => '/quanly/duan-dtc/index',
                    // ],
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
                    // [
                    //     'name' => 'Hộ dân',
                    //     'icon' => 'fa fa-user',
                    //     'url' => '/quanly/ho-dan/index',
                    // ],
                ],
            ];
        }

        if (AuthService::isSoxaydung()) {
            $menu[] = [
                'name' => 'Dự án Đầu tư công',
                'icon' => 'fa fa-list',
                'url' => '/quanly/duan-dtc/index',
            ];

            $menu[] = [
                'name' => 'Hộ dân',
                'icon' => 'fa fa-user',
                'url' => '/quanly/ho-dan/index',
            ];

            $menu[] = [
                'name' => 'Quỹ',
                'icon' => 'fa fa-list',
                'items' =>
                [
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
                ],
            ];
        }

        // Chỉ Admin mới thấy các menu quản lý hệ thống
        if (AuthService::isAdmin()) {
            $menu[] = [
                'name' => 'Người dân',
                'icon' => 'fa fa-list',
                'url' => '/bando',
            ];

            $menu[] = [
                'name' => 'Quỹ',
                'icon' => 'fa fa-list',
                'items' =>
                [
                    // [
                    //     'name' => 'Dự án Đầu tư công',
                    //     'icon' => 'fa fa-list',
                    //     'url' => '/quanly/duan-dtc/index',
                    // ],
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
                    // [
                    //     'name' => 'Hộ dân',
                    //     'icon' => 'fa fa-user',
                    //     'url' => '/quanly/ho-dan/index',
                    // ],
                ],
            ];

            $menu[] = [
                'name' => 'Danh mục',
                'icon' => 'fa fa-folder',
                'items' => [
                    [
                        'name' => 'Trạng thái dự án',
                        'icon' => 'fa fa-caret-right',
                        'url' => '/danhmuc/dm-trangthai-da',
                    ],
                    [
                        'name' => 'Trạng thái sử dụng',
                        'icon' => 'fa fa-caret-right',
                        'url' => '/danhmuc/dm-trangthaisudung',
                    ],
                    [
                        'name' => 'Pháp lý',
                        'icon' => 'fa fa-caret-right',
                        'url' => '/danhmuc/dm-phaply',
                    ],
                    [
                        'name' => 'Tình trạng vật lý',
                        'icon' => 'fa fa-caret-right',
                        'url' => '/danhmuc/dm-tinhtrang-vatly',
                    ],
                ],
            ];

            $menu[]= 
            [
                'name' => 'Quản trị hệ thống',
                'icon' => 'fa fa-cogs',
                'items' => [
                    [
                        'name' => 'Quản lý người dùng',
                        'icon' => 'fa fa-users',
                        'url' => '/auth/user/index'
                    ],
                ],
            ];
        }

        return $menu;
    }
}
