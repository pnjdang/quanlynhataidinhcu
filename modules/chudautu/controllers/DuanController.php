<?php

namespace app\modules\chudautu\controllers;

use Yii;
use app\modules\base\BaseController;
use yii\data\ArrayDataProvider;

use app\modules\services\AuthService;

/**
 * DuanController implements the CRUD actions for Duan model.
 */
class DuanController extends BaseController
{

    public $const;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['create'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return AuthService::isAdmin() || AuthService::isChudautu();
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    Yii::$app->session->setFlash('danger', 'Bạn không có quyền truy cập vào chức năng này.');
                    return $action->controller->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
                }
            ],
        ];
    }

    public function init()
    {
        parent::init();
        $this->const = [
            'title' => 'Dự án tái định cư',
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
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'const' => $this->const,
        ]);
    }

    /**
     * Creates a new Duan model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $dsphuongxa = [
            1 => 'Xã Tân Vĩnh Lộc',
            2 => 'Xã Bình Lợi',
            3 => 'Xã Tân Nhựt',
            4 => 'Xã Bình Chánh',
            5 => 'Xã Hưng Long',
            6 => 'Xã Bình Hưng',
            7 => 'Xã Vĩnh Lộc',
            8 => 'Phường Bình Tân',
            9 => 'Phường Bình Hưng Hòa',
            10 => 'Phường Bình Trị Đông',
            11 => 'Phường An Lạc',
            12 => 'Phường Thạnh Mỹ Tây',
            13 => 'Xã Hóc Môn',
            14 => 'Xã Đông Thạnh',
            15 => 'Xã Nhà Bè',
            16 => 'Phường Bến Cát',
            17 => 'Phường Gia Định',
            18 => 'Xã Bàu Bàng',
            19 => 'Phường Long Nguyên',
            20 => 'Phường Bình Lợi Trung',
            21 => 'Phường Chánh Phú Hòa',
            22 => 'Phường Tân Đông Hiệp',
            23 => 'Phường Đông Hòa',
            24 => 'Phường Thủ Dầu Một',
            25 => 'Phường Bình Quới',
            26 => 'Phường Tân Định',
            27 => 'Xã An Long',
            28 => 'Xã Phú Giáo',
            29 => 'Phường Sài Gòn',
            30 => 'Phường Thông Tây Hội',
            31 => 'Xã Cần Giờ',
            32 => 'Xã Thái Mỹ',
            33 => 'Phường Hạnh Thông',
            34 => 'Phường Gò Vấp',
            35 => 'Phường An Nhơn',
            36 => 'Phường Phú Lợi',
            37 => 'Phường Phú An',
            38 => 'Phường Chánh Hiệp',
            39 => 'Phường Bình Dương',
            40 => 'Phường Thới Hòa',
            41 => 'Phường An Hội Tây',
            42 => 'Phường Hòa Lợi',
            43 => 'Xã Thanh An',
            44 => 'Phường Vĩnh Hội',
            45 => 'Phường Cầu Kiệu'
        ];
        if ($request->isPost) {
            Yii::$app->session->setFlash('success', 'Tạo dự án đầu tư công thành công!');
            return $this->redirect(['index']);
        }
        return $this->render('create', [
            'dsphuongxa' => $dsphuongxa,
        ]);
    }
}
