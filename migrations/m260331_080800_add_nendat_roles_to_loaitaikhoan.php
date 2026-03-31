<?php

use yii\db\Migration;

class m260331_080800_add_nendat_roles_to_loaitaikhoan extends Migration
{
    public function safeUp()
    {
        $newRoles = [
            ['code' => 'PHUONGXA_NENDAT', 'ten' => 'Phường xã và Quản lý nền đất', 'status' => 1],
            ['code' => 'QUANLY_NENDAT',   'ten' => 'Quản lý nền đất',               'status' => 1],
        ];

        foreach ($newRoles as $role) {
            $exists = (new \yii\db\Query())
                ->from('auth_loaitaikhoan')
                ->where(['code' => $role['code']])
                ->exists();
            if (!$exists) {
                $this->insert('auth_loaitaikhoan', $role);
            }
        }
    }

    public function safeDown()
    {
        $this->delete('auth_loaitaikhoan', ['code' => ['PHUONGXA_NENDAT', 'QUANLY_NENDAT']]);
    }
}
