<?php

namespace app\views\layouts\topmenu;

class menulist
{
    public static $adminSidebar = [
       
        [
            'name' => 'Chủ đầu tư',
            'icon' => 'fa fa-list',
            'url' => '/quanly/duan-dtc/index',
        ],
        [
            'name' => 'Phường xã',
            'icon' => 'fa fa-list',
            'url' => '/phuongxa/duan-dtc/index',
        ],
         [
            'name' => 'ĐV QL Vận hành',
            'icon' => 'fa fa-list',
            'url' => '/quanlynha/hop-dong/index',
        ],
        [
            'name' => 'Người dân',
            'icon' => 'fa fa-list',
            'url' => '/bando',
        ],
        //  [
        //     'name' => 'Quản trị hệ thống',
        //     'icon' => 'fa fa-cogs',
        //     'items' => [
        //         [
        //             'name' => 'Quản lý người dùng',
        //             'icon' => 'fa fa-users',
        //             'url' => '/auth/user/index'
        //         ],
        //         // [
        //         //     'name' => 'Quản lý nhóm quyền',
        //         //     'icon' => 'fa fa-th-list',
        //         //     'url' => '/user/auth-group'
        //         // ],
        //         // [
        //         //     'name' => 'Quản lý quyền truy cập',
        //         //     'icon' => 'fa fa-th-list',
        //         //     'url' => '/user/auth-role'
        //         // ],
        //         // [
        //         //     'name' => 'Quản lý hành động',
        //         //     'icon' => 'fa fa-th-list',
        //         //     'url' => '/user/auth-action'
        //         // ],
        //         // [
        //         //     'name' => 'Quản lý hoạt động người dùng',
        //         //     'icon' => 'fa fa-th-list',
        //         //     'url' => '/contrib/activity'
        //         // ],
        //     ],
        // ],
        [
            'name' => 'Quỹ',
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
                    'icon' => 'fa fa-user',
                    'url' => '/quanly/ho-dan/index',
                ],
            ],
        ],
        [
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
        ],
    ];
}
