<?php

namespace app\modules\services;

use stdClass;

class TestMockDataService
{
    /**
     * Tạo đối tượng User giả lập dựa trên quyền hạn
     * @param string $role 'ADMIN', 'PHUONGXA', 'DONVIQUANLY', 'CHUDAUTU'
     * @return stdClass
     */
    public static function createMockUser($role = 'ADMIN')
    {
        $user = new stdClass();
        $user->id = 1; // ID giả lập mặc định
        $user->username = 'test_' . strtolower($role);
        $user->is_admin = ($role === 'ADMIN');
        
        // Giả lập dữ liệu ID liên kết (Mặc định là 1)
        // Sử dụng constant từ AuthService để đảm bảo đồng bộ
        $user->phuongxa_id = ($role === AuthService::ROLE_PHUONGXA) ? 1 : null;
        $user->chudautu_id = ($role === AuthService::ROLE_CHUDAUTU) ? 1 : null;
        $user->donvi_quanly_id = ($role === AuthService::ROLE_DONVIQUANLY) ? 1 : null;
        
        // Giả lập object loaitaikhoan để truy cập ->code
        $loai = new stdClass();
        $loai->code = $role;
        $user->loaitaikhoan = $loai;

        return $user;
    }
}
