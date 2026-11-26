<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\DotDangky;
use app\modules\quanly\models\DuAn;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\NenDat;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error', 'captcha', 'thongke'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index', 'search'],
                        'allow' => true,
                        'roles' => (isset(Yii::$app->params['require_login']) && Yii::$app->params['require_login']) ? ['@'] : ['?', '@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $countChungCu = ChungCu::find()->where(['status' => 1])->count();
        $countCanHo = CanHo::find()->where(['status' => 1])->count();
        $countCanHoDaBanGiao = CanHo::find()->where(['status' => 1, 'tiendo_id' => 2])->count();
        $countCanHoChuaBoTri = CanHo::find()->where(['status' => 1, 'tiendo_id' => [1]])->count();
        $countCanHoDaBoTri = CanHo::find()->where(['status' => 1, 'tiendo_id' => 3])->count();
        $countCanHoTamCu = CanHo::find()->where(['status' => 1, 'hinhthucbotri_id' => 1])->count();
        $countCanHoDangTiepNhan = 0;
        $countCanHoDaDuaVaoPaBt = 0;

        $countKhuTdc = KhuTdc::find()->where(['status' => 1])->count();
        $countNenDat = NenDat::find()->where(['status' => 1])->andWhere(['is not', 'tiendo_id', null])->count();
        $countNenDatDaBanGiao = NenDat::find()->where(['status' => 1, 'tiendo_id' => 2])->count();
        $countNenDatChuaBoTri = NenDat::find()->where(['status' => 1, 'tiendo_id' => [1]])->count();
        $countNenDatDaBoTri = NenDat::find()->where(['status' => 1, 'tiendo_id' => 3])->count();
        $countNenDatDangTiepNhan = 0;
        $countNenDatDaDuaVaoPaBt = 0;

        $countDuanDtc = DuanDtc::find()->where(['status' => 1])->count();
        $countDuAn = DuAn::find()->where(['status' => 1])->count();

        $sumSoHoAnhHuong = DuanDtc::find()->where(['status' => 1])->sum('soho_anhhuong');
        $sumNhuCauCanHo = DotDangky::find()->where(['status' => 1])->sum('nhucau_canho');
        $sumNhuCauNenDat = DotDangky::find()->where(['status' => 1])->sum('nhucau_nendat');

        // Nhu cầu TĐC dự kiến: số căn hộ / nền đất phường-xã đã chọn trong các đợt đăng ký đang hoạt động
        $canHoDaChonQuery = (new \yii\db\Query())
            ->from('dot_canho')
            ->innerJoin('dot_dangky', 'dot_dangky.id = dot_canho.dot_id')
            ->innerJoin('can_ho', 'can_ho.id = dot_canho.canho_id')
            ->where(['dot_dangky.status' => 1, 'can_ho.status' => 1]);
        $nenDatDaChonQuery = (new \yii\db\Query())
            ->from('dot_nendat')
            ->innerJoin('dot_dangky', 'dot_dangky.id = dot_nendat.dot_id')
            ->innerJoin('nen_dat', 'nen_dat.id = dot_nendat.nendat_id')
            ->where(['dot_dangky.status' => 1, 'nen_dat.status' => 1]);

        $nhuCauCanHoDuKien = (int)(clone $canHoDaChonQuery)->count('DISTINCT can_ho.id');
        $nhuCauNenDatDuKien = (int)(clone $nenDatDaChonQuery)->count('DISTINCT nen_dat.id');

        // Số căn hộ / nền đất đã chọn và đã bốc thăm
        $canHoDaBocTham = (int)(clone $canHoDaChonQuery)->andWhere(['can_ho.trangthai_boctham' => true])->count('DISTINCT can_ho.id');
        $nenDatDaBocTham = (int)(clone $nenDatDaChonQuery)->andWhere(['nen_dat.trangthai_boctham' => true])->count('DISTINCT nen_dat.id');

        // Nhu cầu TĐC thực tế = Đã chọn - Đã bốc thăm
        $nhuCauCanHoThucTe = max(0, $nhuCauCanHoDuKien - $canHoDaBocTham);
        $nhuCauNenDatThucTe = max(0, $nhuCauNenDatDuKien - $nenDatDaBocTham);

        $countHoSoDangKy = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'awaitingApproval'])
            ->count();

        $countHoSoDaPheDuyet = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'approved'])
            ->count();

        $countHoSoDangXuLy = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'inProgress'])
            ->count();

        $countHoSoTuChoi = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'Cancelled'])
            ->count();

        $countDuanDtcDaPhanBo = (new \yii\db\Query())
            ->select('duan_dtc.id')
            ->distinct()
            ->from('duan_dtc')
            ->innerJoin('dot_dangky', 'dot_dangky.duan_id = duan_dtc.id')
            ->where(['duan_dtc.status' => 1])
            ->andWhere(['!=', 'dot_dangky.status', 0])
            ->andWhere([
                'OR',
                ['exists', (new \yii\db\Query())->from('dot_canho')->where('dot_canho.dot_id = dot_dangky.id')],
                ['exists', (new \yii\db\Query())->from('dot_nendat')->where('dot_nendat.dot_id = dot_dangky.id')]
            ])
            ->count();

        return $this->render('index', [
            'countChungCu' => $countChungCu,
            'countCanHo' => $countCanHo,
            'countCanHoDaBanGiao' => $countCanHoDaBanGiao,
            'countCanHoChuaBoTri' => $countCanHoChuaBoTri,
            'countCanHoDaBoTri' => $countCanHoDaBoTri,
            'countCanHoTamCu' => $countCanHoTamCu,
            'countCanHoDangTiepNhan' => $countCanHoDangTiepNhan,
            'countCanHoDaDuaVaoPaBt' => $countCanHoDaDuaVaoPaBt,
            'countKhuTdc' => $countKhuTdc,
            'countNenDat' => $countNenDat,
            'countNenDatDaBanGiao' => $countNenDatDaBanGiao,
            'countNenDatChuaBoTri' => $countNenDatChuaBoTri,
            'countNenDatDaBoTri' => $countNenDatDaBoTri,
            'countNenDatDangTiepNhan' => $countNenDatDangTiepNhan,
            'countNenDatDaDuaVaoPaBt' => $countNenDatDaDuaVaoPaBt,
            'countDuanDtc' => $countDuanDtc,
            'sumNhuCauCanHo' => $sumNhuCauCanHo,
            'sumNhuCauNenDat' => $sumNhuCauNenDat,
            'countDuAn' => $countDuAn,
            'sumSoHoAnhHuong' => $sumSoHoAnhHuong,
            'countHoSoDangKy' => $countHoSoDangKy,
            'countHoSoDaPheDuyet' => $countHoSoDaPheDuyet,
            'countHoSoDangXuLy' => $countHoSoDangXuLy,
            'countHoSoTuChoi' => $countHoSoTuChoi,
            'countDuanDtcDaPhanBo' => $countDuanDtcDaPhanBo,
            'nhuCauCanHoDuKien' => $nhuCauCanHoDuKien,
            'nhuCauNenDatDuKien' => $nhuCauNenDatDuKien,
            'nhuCauCanHoThucTe' => $nhuCauCanHoThucTe,
            'nhuCauNenDatThucTe' => $nhuCauNenDatThucTe,
        ]);
    }

    /**
     * Search action.
     *
     * @param string $q
     * @return string
     */
    public function actionSearch($q = '')
    {
        $results = [];
        $qTrim = trim($q);

        if (!empty($qTrim)) {
            // 1. Tìm kiếm Dự án
            $duans = DuAn::find()->where(['ilike', 'ten', $qTrim])->orWhere(['ilike', 'ma', $qTrim])->all();
            foreach ($duans as $d) {
                $results[] = [
                    'type' => 'Dự án',
                    'title' => $d->ten,
                    'description' => 'Mã dự án: ' . $d->ma . ' | Chủ đầu tư: ' . ($d->chudautu ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/du-an/view', 'id' => $d->id])
                ];
            }

            // 2. Tìm kiếm Chung cư
            $chungcus = ChungCu::find()->where(['ilike', 'ten_chungcu', $qTrim])->orWhere(['ilike', 'ma_dinhdanh', $qTrim])->orWhere(['ilike', 'diachi', $qTrim])->all();
            foreach ($chungcus as $c) {
                $results[] = [
                    'type' => 'Chung cư',
                    'title' => $c->ten_chungcu,
                    'description' => 'Địa chỉ: ' . ($c->diachi ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/chung-cu/view', 'id' => $c->id])
                ];
            }

            // 3. Tìm kiếm Căn hộ
            $canhos = CanHo::find()->where(['ilike', 'sohieu_can', $qTrim])->orWhere(['ilike', 'ma_dinhdanh', $qTrim])->all();
            foreach ($canhos as $c) {
                $results[] = [
                    'type' => 'Căn hộ',
                    'title' => 'Số hiệu: ' . $c->sohieu_can,
                    'description' => 'Thuộc chung cư: ' . ($c->chungcu ? $c->chungcu->ten_chungcu : 'Chưa xác định'),
                    'url' => Url::to(['/quanly/can-ho/view', 'id' => $c->id])
                ];
            }

            // 4. Tìm kiếm Khu TĐC
            $khutdcs = KhuTdc::find()->where(['ilike', 'ten_khu', $qTrim])->orWhere(['ilike', 'ma_dinhdanh', $qTrim])->orWhere(['ilike', 'diachi', $qTrim])->all();
            foreach ($khutdcs as $k) {
                $results[] = [
                    'type' => 'Khu TĐC',
                    'title' => $k->ten_khu,
                    'description' => 'Địa chỉ: ' . ($k->diachi ?: 'Chưa xác định'),
                    'url' => Url::to(['/quanly/khu-tdc/view', 'id' => $k->id])
                ];
            }

            // 5. Tìm kiếm Nền đất
            $nendats = NenDat::find()->where(['ilike', 'sohieu_can', $qTrim])->orWhere(['ilike', 'ma_dinhdanh', $qTrim])->all();
            foreach ($nendats as $n) {
                $results[] = [
                    'type' => 'Nền đất',
                    'title' => 'Mã định danh: ' . $n->ma_dinhdanh,
                    'description' => 'Thuộc khu: ' . ($n->khuTdc ? $n->khuTdc->ten_khu : 'Chưa xác định'),
                    'url' => Url::to(['/quanly/nen-dat/view', 'id' => $n->id])
                ];
            }

            // 6. Tìm kiếm Hộ dân (Dựa theo dữ liệu có thể liên quan của hệ thống)
            if (class_exists('app\modules\quanly\models\HoDan')) {
                $hodans = \app\modules\quanly\models\HoDan::find()->where(['ilike', 'ten', $qTrim])->orWhere(['ilike', 'cccd', $qTrim])->all();
                foreach ($hodans as $h) {
                    $results[] = [
                        'type' => 'Hộ dân',
                        'title' => $h->ten,
                        'description' => 'CCCD: ' . $h->cccd . ' | Địa chỉ: ' . ($h->diachi ?? 'Chưa xác định'),
                        'url' => Url::to(['/quanly/ho-dan/view', 'id' => $h->id])
                    ];
                }
            }
        }

        $dataProvider = new ArrayDataProvider([
            'allModels' => $results,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('search', [
                'q' => $q,
                'dataProvider' => $dataProvider,
            ]);
        }

        return $this->render('search', [
            'q' => $q,
            'dataProvider' => $dataProvider,
        ]);
    }

    // public function actionThongke()
    // {
    //     //$this->layout = false;
    //     return $this->render('thongke');
    // }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
