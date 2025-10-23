<?php

namespace app\modules\phuongxa\controllers;

use app\modules\base\BaseController;
use yii\data\ArrayDataProvider;

/**
 * DuanController implements the CRUD actions for Duan model.
 */
class DuanController extends BaseController
{

    public $const;

    public function init()
    {
        parent::init();
        $this->const = [
            'title' => 'Phường xã',
            'label' => [
                'index' => 'Tìm kiếm',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
            ],
            'url' => [
                'index' => 'Thêm mới',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
            ],
        ];
    }

    /**
     * Lists all Duan models.
     * @return mixed
     */
    public function actionIndex()
    {
        $data = [
            ['project_name' => 'Sửa chữa nâng cấp đường Trịnh Thị Miếng (Tỉnh lộ 15 mới)', 'created_at' => '2025-01-15'],
            ['project_name' => 'Xây dựng cầu đường Bình Tiên (đoạn từ đường Phạm Văn Chí đến đường Nguyễn Văn Linh), quận 6, quận 8, huyện Bình Chánh', 'created_at' => '2025-03-22'],
            ['project_name' => 'NXây dựng đường trên cao Bắc – Nam từ đường Cộng Hòa đến đường Nguyễn Văn Linh', 'created_at' => '2025-05-10'],
            ['project_name' => 'Xây dựng đường trên cao tuyến số 5 (đi trùng với đường vành đai 2 (quốc lộ 1) từ nút giao trạm 2 đến nút giao An Sương)', 'created_at' => '2025-07-01'],
        ];
        $dataProvider = new ArrayDataProvider([
            'allModels' => $data,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        $data2 = [
            ['name' => 'ĐĂNG KÝ NGUYỆN VỌNG TÁI ĐỊNH CƯ PHỤC VỤ DỰ ÁN RẠCH XUYÊN TÂM', 'so_cd' => '23,329', 'created_at' => '2025-01-15'],
            ['name' => 'Đăng ký tái định cư phục vụ dự án cao tốc TPHCM - Mộc Bài', 'so_cd' => '146,329', 'created_at' => '2025-03-22'],
            ['name' => 'Đăng ký tái định cư khu vực bờ Nam kênh Đôi', 'so_cd' => '6,236', 'created_at' => '2025-05-10'],
            ['name' => 'Đăng ký bố trí tái định cư tại chỗ cho toàn bộ dân cư Bình Quới - Thanh Đa', 'so_cd' => '73,329', 'created_at' => '2025-07-01'],
        ];
        $dataProvider2 = new ArrayDataProvider([
            'allModels' => $data2,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'dataProvider2' => $dataProvider2,
            'const' => $this->const,
        ]);
    }


    /**
     * Detail all Duan models.
     * @return mixed
     */
    public function actionView($id)
    {
        $detail = [
            'ten_dot' => 'Đăng ký tái định cư khu vực bờ Nam kênh Đôi',
            'tai_lieu' => 'QuyetDinh_PheDuyet.pdf',
            'ngay_tao' => '2025-05-10',
            'nguoi_tao' => 'Nguyễn Văn A',
            'ngay_cap_nhat' => '2025-10-20',
            'nguoi_cap_nhat' => 'Trần Thị B',
            'ten_du_an' => 'Dự án Bờ Nam Kênh Đôi',
            'chu_truong' => 'UBND TP.HCM',
            'qd_phe_duyet' => 'Số 123/QĐ-UBND ngày 05/05/2025',
            'dia_ban' => 'Phường Bình Phú, Phường Bình Đông, Phường Chánh Hưng',
            'tong_nhu_cau' => '550 hộ',
            'nhu_cau_tren_dia_ban' => '420 hộ',
            'dan_cu' => [
                ['ho_ten' => 'Nguyễn Văn Nam', 'sdt' => '0909123456', 'email' => 'nam@example.com', 'dia_chi' => '123/5 Nguyễn Văn Cừ, Phường Bình Phú', 'dien_tich' => '85m²', 'nhan_khau' => 4, 'gioi_han' => '54m²'],
                ['ho_ten' => 'Trần Thị Hoa', 'sdt' => '0909988776', 'email' => 'hoa@example.com', 'dia_chi' => '24/3 Phạm Thế Hiển, Phường Chánh Hưng', 'dien_tich' => '60m²', 'nhan_khau' => 3, 'gioi_han' => '45m²'],
            ],
        ];
        $dataProvider = new ArrayDataProvider([
            'allModels' => $detail['dan_cu'],
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => ['ho_ten', 'sdt', 'email', 'dia_chi', 'dien_tich', 'nhan_khau', 'gioi_han'],
            ],
        ]);
        return $this->render('view', [
            'detail' => $detail,
            'dataProvider' => $dataProvider,
        ]);
    }
}
