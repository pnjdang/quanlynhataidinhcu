<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\modules\base\BaseController;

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
        $countChungCu = \app\modules\quanly\models\ChungCu::find()->where(['status' => 1])->count();
        $countCanHo = \app\modules\quanly\models\CanHo::find()->where(['status' => 1])->count();
        $countCanHoBoTri = \app\modules\quanly\models\CanHo::find()->where(['status' => 1, 'trangthaisudung_id' => 4])->count();

        $countKhuTdc = \app\modules\quanly\models\KhuTdc::find()->where(['status' => 1])->count();
        $countNenDatTrong = \app\modules\quanly\models\NenDat::find()->where(['status' => 1, 'trangthaisudung_id' => 1])->count();
        $countNenDatBoTri = \app\modules\quanly\models\NenDat::find()->where(['status' => 1, 'trangthaiphaply_id' => 3])->count();

        $countDuanDtc = \app\modules\quanly\models\DuanDtc::find()->where(['status' => 1])->count();
        $countDuAn = \app\modules\quanly\models\DuAn::find()->where(['status' => 1])->count();

        $sumSoHoAnhHuong = \app\modules\quanly\models\DuanDtc::find()->where(['status' => 1])->sum('soho_anhhuong');

        $countResettlementAwaiting = (new \yii\db\Query())
            ->from('resettlement_process')
            ->where(['status' => 'awaitingApproval'])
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
            'countCanHoBoTri' => $countCanHoBoTri,
            'countKhuTdc' => $countKhuTdc,
            'countNenDatTrong' => $countNenDatTrong,
            'countNenDatBoTri' => $countNenDatBoTri,
            'countDuanDtc' => $countDuanDtc,
            'countDuAn' => $countDuAn,
            'sumSoHoAnhHuong' => $sumSoHoAnhHuong,
            'countResettlementAwaiting' => $countResettlementAwaiting,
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
