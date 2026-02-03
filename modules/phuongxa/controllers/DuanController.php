<?php

namespace app\modules\phuongxa\controllers;

use app\modules\base\BaseController;
use app\modules\quanly\models\DuAn;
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
            ['name' => 'ĐĂNG KÝ NGUYỆN VỌNG TÁI ĐỊNH CƯ PHỤC VỤ DỰ ÁN RẠCH XUYÊN TÂM', 'so_cd' => '23,329', 'created_at' => '2025-01-15', 'deadline' => '2025-05-15'],
            ['name' => 'Đăng ký tái định cư phục vụ dự án cao tốc TPHCM - Mộc Bài', 'so_cd' => '146,329', 'created_at' => '2025-03-22', 'deadline' => '2025-05-15'],
            ['name' => 'Đăng ký tái định cư khu vực bờ Nam kênh Đôi', 'so_cd' => '6,236', 'created_at' => '2025-05-10', 'deadline' => '2025-07-15'],
            ['name' => 'Đăng ký bố trí tái định cư tại chỗ cho toàn bộ dân cư Bình Quới - Thanh Đa', 'so_cd' => '73,329', 'created_at' => '2025-07-01', 'deadline' => '2025-09-15'],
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
            'dia_ban' => 'Phường Bình Phú, Phường Bình Đông, Phường Chánh Hưng',
            'tong_nhu_cau' => '550 hộ',
            'nhu_cau_tren_dia_ban' => '420 hộ',
            'dan_cu' => [
                [
                    'ho_ten' => 'Nguyễn Văn Nam',
                    'sdt' => '0909123456',
                    'email' => 'nam@example.com',
                    'dia_chi' => '123/5 Nguyễn Văn Cừ, Phường Bình Phú',
                    'dien_tich' => '85m²',
                    'nhan_khau' => 4,
                    'gioi_han' => '54m²',
                    'phuong' => 'Bình Phú',
                ],
                [
                    'ho_ten' => 'Trần Thị Hoa',
                    'sdt' => '0909988776',
                    'email' => 'hoa@example.com',
                    'dia_chi' => '24/3 Phạm Thế Hiển, Phường Chánh Hưng',
                    'dien_tich' => '60m²',
                    'nhan_khau' => 3,
                    'gioi_han' => '45m²',
                    'phuong' => 'Chánh Hưng',
                ],
                [
                    'ho_ten' => 'Lê Văn Bình',
                    'sdt' => '0912233445',
                    'email' => 'binh@example.com',
                    'dia_chi' => '45 Nguyễn Văn Linh, Phường Bình Đông',
                    'dien_tich' => '70m²',
                    'nhan_khau' => 5,
                    'gioi_han' => '50m²',
                    'phuong' => 'Bình Đông',
                ],
                [
                    'ho_ten' => 'Phạm Thị Mai',
                    'sdt' => '0933445566',
                    'email' => 'mai@example.com',
                    'dia_chi' => '78 Đường 6, Phường Bình Phú',
                    'dien_tich' => '90m²',
                    'nhan_khau' => 4,
                    'gioi_han' => '60m²',
                    'phuong' => 'Bình Phú',
                ],
                [
                    'ho_ten' => 'Hoàng Văn Dũng',
                    'sdt' => '0944556677',
                    'email' => 'dung@example.com',
                    'dia_chi' => '12 Lê Hồng Phong, Phường Chánh Hưng',
                    'dien_tich' => '80m²',
                    'nhan_khau' => 3,
                    'gioi_han' => '55m²',
                    'phuong' => 'Chánh Hưng',
                ],
                [
                    'ho_ten' => 'Võ Thị Hương',
                    'sdt' => '0977888999',
                    'email' => 'huong@example.com',
                    'dia_chi' => '234 Nguyễn Trãi, Phường Bình Đông',
                    'dien_tich' => '75m²',
                    'nhan_khau' => 2,
                    'gioi_han' => '50m²',
                    'phuong' => 'Bình Đông',
                ],
                [
                    'ho_ten' => 'Đỗ Minh Tuấn',
                    'sdt' => '0911556677',
                    'email' => 'tuan@example.com',
                    'dia_chi' => '15/2 Tạ Quang Bửu, Phường Bình Phú',
                    'dien_tich' => '65m²',
                    'nhan_khau' => 3,
                    'gioi_han' => '45m²',
                    'phuong' => 'Bình Phú',
                ],
                [
                    'ho_ten' => 'Huỳnh Thị Lan',
                    'sdt' => '0909333222',
                    'email' => 'lan@example.com',
                    'dia_chi' => '35 Nguyễn Duy, Phường Chánh Hưng',
                    'dien_tich' => '95m²',
                    'nhan_khau' => 5,
                    'gioi_han' => '65m²',
                    'phuong' => 'Chánh Hưng',
                ],
                [
                    'ho_ten' => 'Phan Văn An',
                    'sdt' => '0988112233',
                    'email' => 'an@example.com',
                    'dia_chi' => '57 Đường 5, Phường Bình Đông',
                    'dien_tich' => '85m²',
                    'nhan_khau' => 4,
                    'gioi_han' => '55m²',
                    'phuong' => 'Bình Đông',
                ],
                [
                    'ho_ten' => 'Vũ Thị Hòa',
                    'sdt' => '0912667788',
                    'email' => 'hoa2@example.com',
                    'dia_chi' => '19/8 An Dương Vương, Phường Bình Phú',
                    'dien_tich' => '70m²',
                    'nhan_khau' => 3,
                    'gioi_han' => '50m²',
                    'phuong' => 'Bình Phú',
                ],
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

    public function actionCreate()
    {
        // $request = Yii::$app->request;
        // $model = new DuAn();

        // if ($model->load($request->post()) && $model->save()) {
        //     return $this->redirect(['view', 'id' => $model->id]);
        // } else {
            return $this->render('create');
        // }
    }
}
