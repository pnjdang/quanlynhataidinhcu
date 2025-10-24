<?php

namespace app\views\layouts\topmenu;

class menulist
{
    public static $adminSidebar = [
        // [
        //     'name' => 'Quản trị hệ thống',
        //     'icon' => 'fa fa-cogs',
        //     'items' => [
        //         [
        //             'name' => 'Quản lý người dùng',
        //             'icon' => 'fa fa-users',
        //             'url' => '/user/auth-user'
        //         ],
        //         [
        //             'name' => 'Quản lý nhóm quyền',
        //             'icon' => 'fa fa-th-list',
        //             'url' => '/user/auth-group'
        //         ],
        //         [
        //             'name' => 'Quản lý quyền truy cập',
        //             'icon' => 'fa fa-th-list',
        //             'url' => '/user/auth-role'
        //         ],
        //         [
        //             'name' => 'Quản lý hành động',
        //             'icon' => 'fa fa-th-list',
        //             'url' => '/user/auth-action'
        //         ],
        //         [
        //             'name' => 'Quản lý hoạt động người dùng',
        //             'icon' => 'fa fa-th-list',
        //             'url' => '/contrib/activity'
        //         ],

        //     ],

        // ],
        [
            'name' => 'Chủ đầu tư',
            'icon' => 'fa fa-list',
            'url' => '/chudautu/duan',
        ],
        [
            'name' => 'Phường xã',
            'icon' => 'fa fa-list',
            'url' => '/phuongxa/duan',
        ],
        [
            'name' => 'Người dân',
            'icon' => 'fa fa-list',
            'url' => '/nguoidan/map',
        ],
    ];
}
