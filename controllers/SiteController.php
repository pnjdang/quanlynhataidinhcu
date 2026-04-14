<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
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
                        'actions' => ['logout', 'index'],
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
        $countCanHoDaBanGiao = CanHo::find()->where(['status' => 1, 'tiendo_id' => 4])->count();
        $countCanHoChuaBoTri = CanHo::find()->where(['status' => 1, 'tiendo_id' => 1])->count();
        $countCanHoDaBoTri = CanHo::find()->where(['status' => 1, 'tiendo_id' => 3, 'tiendo_id' => 2])->count();

        $countKhuTdc = KhuTdc::find()->where(['status' => 1])->count();
        $countNenDat = NenDat::find()->where(['status' => 1])->count();
        $countNenDatDaBanGiao = NenDat::find()->where(['status' => 1, 'tiendo_id' => 4])->count();
        $countNenDatChuaBoTri = NenDat::find()->where(['status' => 1, 'tiendo_id' => 1])->count();
        $countNenDatDaBoTri = NenDat::find()->where(['status' => 1, 'tiendo_id' => 3, 'tiendo_id' => 2])->count();

        $countDuanDtc = DuanDtc::find()->where(['status' => 1])->count();
        $countDuAn = DuAn::find()->where(['status' => 1])->count();

        $sumSoHoAnhHuong = DuanDtc::find()->where(['status' => 1])->sum('soho_anhhuong');
        $sumNhuCauCanHo = DotDangky::find()->where(['status' => 1])->sum('nhucau_canho');
        $sumNhuCauNenDat = DotDangky::find()->where(['status' => 1])->sum('nhucau_nendat');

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
            'countKhuTdc' => $countKhuTdc,
            'countNenDat' => $countNenDat,
            'countNenDatDaBanGiao' => $countNenDatDaBanGiao,
            'countNenDatChuaBoTri' => $countNenDatChuaBoTri,
            'countNenDatDaBoTri' => $countNenDatDaBoTri,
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
