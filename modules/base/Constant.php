<?php

namespace app\modules\base;


class Constant
{
    const STATUS_ACTIVE = 1;
    const STATUS_DELETED = 0;
    const KEY_PHAMVI = 'phamvi';
    const KEY_DULIEU_TINH = 'dulieu-tinh';
    const KEY_NONGHO_DIENTICH = 'nongho-dientich';
    const ACTION_CREATE = 'Thêm';
    const ACTION_DELETE = 'Xóa';
    const ACTION_EDIT = 'Sửa';
    const ACTION_CHANGE = 'Đổi phiên bản';


    public static $TYPE = [
        'ADMIN' => 1,
        'LEVEL1' => 2,
        'LEVEL2' => 3,
    ];
}
