<?php

namespace app\views\layouts\topmenu;

class menulist
{
    public static $adminSidebar = [
        [
            'name' => 'Quản trị hệ thống',
            'icon' => 'fa fa-cogs',
            'items' => [
                [
                    'name' => 'Quản lý người dùng',
                    'icon' => 'fa fa-users',
                    'url' => '/user/auth-user'
                ],
                [
                    'name' => 'Quản lý nhóm quyền',
                    'icon' => 'fa fa-th-list',
                    'url' => '/user/auth-group'
                ],
                [
                    'name' => 'Quản lý quyền truy cập',
                    'icon' => 'fa fa-th-list',
                    'url' => '/user/auth-role'
                ],
                [
                    'name' => 'Quản lý hành động',
                    'icon' => 'fa fa-th-list',
                    'url' => '/user/auth-action'
                ],
                [
                    'name' => 'Quản lý hoạt động người dùng',
                    'icon' => 'fa fa-th-list',
                    'url' => '/contrib/activity'
                ],

            ],

        ],
        [
            'name' => 'Phường xã',
            'icon' => 'fa fa-list',
            'items' => [
                [
                    'name' => 'Danh sách dự án đầu tư công',
                    'icon' => 'fa fa-clipboard-list',
                    'url' => '/chudautu/duan',
                ],
                   [
                    'name' => 'Danh sách đợt đăng ký tái định cư',
                    'icon' => 'fa fa-clipboard-list',
                    'url' => '/chudautu/dangky',
                ],
            ],
        ],
    ];
}
