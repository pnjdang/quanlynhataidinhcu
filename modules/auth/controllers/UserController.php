<?php

namespace app\modules\auth\controllers;

use app\modules\auth\models\AuthLoaitaikhoan;
use hcmgis\user\Constant;
use hcmgis\user\services\AuthService;
use hcmgis\user\models\AuthChangePass;
use hcmgis\user\models\AuthUpdatePass;
use hcmgis\user\services\AuthUserService;
use yii\web\Response;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use app\modules\auth\models\AuthUser;
use app\modules\auth\models\AuthUserSearch;
use hcmgis\user\controllers\AuthUserController;
use Yii;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Controller;

class UserController extends Controller
{

    public $title = 'Tài khoản người dùng';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['change-pass', 'profile', 'edit-profile'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'roles' => (isset(Yii::$app->params['require_login']) && Yii::$app->params['require_login']) ? ['@'] : ['?', '@'],
                        'matchCallback' => function ($rule, $action) {
                            if (Yii::$app->user->isGuest) {
                                return !(isset(Yii::$app->params['require_login']) && Yii::$app->params['require_login']);
                            }
                            return Yii::$app->user->identity->is_admin;
                        }
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST', 'GET'],
                    'lock' => ['POST', 'GET'],
                    'unlock' => ['POST', 'GET'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new AuthUserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single AuthUser model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $model = $this->findModel($id);
            return [
                'title' => "Thông tin chi tiết tài khoản",
                'content' => $this->renderAjax('view', [
                    'model' => $model,
                ]),
                'footer' => Html::a('Cập nhật', ['update', 'id' => $id], ['class' => 'btn btn-primary float-start', 'role' => 'modal-remote']) .
                    Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
            ];
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Creates a new AuthUser model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {

        $request = Yii::$app->request;

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $model = new AuthUser([
                'active' => Constant::STATUS_ACTIVE,
            ]);
            $groups = AuthService::getAllGroups();
            $userGroups = [];
            $loaitaikhoan = AuthLoaitaikhoan::find()->where(['status' => 1])->all();
            $phuongXas = \app\modules\commons\models\Phuongxa::find()->select(['id', 'ten'])->orderBy('ten')->asArray()->all();
            $chuDauTus = \app\modules\danhmuc\models\DmChudautu::find()->where(['status' => 1])->all();
            $donviQuanLys = \app\modules\danhmuc\models\DonviQuanly::find()->where(['status' => 1])->all();
            if ($request->isGet) {
                return [
                    'title' => "Thêm mới tài khoản",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'groups' => $groups,
                        'userGroups' => $userGroups,
                        'loaitaikhoan' => $loaitaikhoan,
                        'phuongXas' => $phuongXas,
                        'chuDauTus' => $chuDauTus,
                        'donviQuanLys' => $donviQuanLys,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                $message = AuthUserService::Create($model, $request->post());
                if ($message === true) {
                    AuthService::assign($model->id, $request->post('roles', []));
                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => "Thêm mới tài khoản",
                        'content' => $this->renderAjax('view', [
                            'model' => $model,
                            'message' => 'Thêm mới thành công!',
                        ]),
                        'footer' => Html::a('Tiếp tục thêm mới', ['create'], ['class' => 'btn btn-primary float-start', 'role' => 'modal-remote']) .
                            Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                    ];
                } else {
                    Yii::$app->session->setFlash('error', $message);
                    return [
                        'title' => "Thêm mới tài khoản",
                        'content' => $this->renderAjax('create', [
                            'model' => $model,
                            'groups' => $groups,
                            'userGroups' => $userGroups,
                            'loaitaikhoan' => $loaitaikhoan,
                            'phuongXas' => $phuongXas,
                            'chuDauTus' => $chuDauTus,
                            'donviQuanLys' => $donviQuanLys,
                        ]),
                        'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                            Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                    ];
                }
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Updates an existing AuthUser model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $model = $this->findModel($id);
            $groups = AuthService::getAllGroups();
            $userGroups = ArrayHelper::getColumn(AuthService::getGroupsByUserId($id), 'id');
            $loaitaikhoan = AuthLoaitaikhoan::find()->where(['status' => 1])->all();
            $phuongXas = \app\modules\commons\models\Phuongxa::find()->select(['id', 'ten'])->orderBy('ten')->asArray()->all();
            $chuDauTus = \app\modules\danhmuc\models\DmChudautu::find()->where(['status' => 1])->all();
            $donviQuanLys = \app\modules\danhmuc\models\DonviQuanly::find()->where(['status' => 1])->all();

            if ($request->isGet) {
                return [
                    'title' => "Cập nhật tài khoản",
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'groups' => $groups,
                        'userGroups' => $userGroups,
                        'loaitaikhoan' => $loaitaikhoan,
                        'phuongXas' => $phuongXas,
                        'chuDauTus' => $chuDauTus,
                        'donviQuanLys' => $donviQuanLys,
                    ]),
                    'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                $message = AuthUserService::Update($model, $request->post());
                if ($message === true) {
                    AuthService::assign($model->id, $request->post('roles', []));
                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => "Cập nhật tài khoản",
                        'content' => $this->renderAjax('view', [
                            'model' => $model,
                            'message' => 'Cập nhật thành công!',
                        ]),
                        'footer' => Html::a('Cập nhật', ['update', 'id' => $id], ['class' => 'btn btn-primary float-start', 'role' => 'modal-remote']) .
                            Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                    ];
                } else {
                    Yii::$app->session->setFlash('error', $message);
                    return [
                        'title' => "Cập nhật tài khoản",
                        'content' => $this->renderAjax('update', [
                            'model' => $model,
                            'groups' => $groups,
                            'userGroups' => $userGroups,
                            'loaitaikhoan' => $loaitaikhoan,
                            'phuongXas' => $phuongXas,
                            'chuDauTus' => $chuDauTus,
                            'donviQuanLys' => $donviQuanLys,
                        ]),
                        'footer' => Html::button('Lưu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                            Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                    ];
                }
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Delete an existing AuthUser model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {

        $request = Yii::$app->request;

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $model = $this->findModel($id);
            if ($model->is_admin) {
                return [
                    'title' => "Xóa tài khoản",
                    'content' => '<span class="text-danger">Không thể xóa tài khoản quản trị!</span>',
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            }
            if ($request->isPost && AuthUserService::Delete($model)) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Xóa tài khoản",
                    'content' => '<span class="text-success">Xóa tài khoản thành công!</span>',
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => "Xóa tài khoản",
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Xóa', ['class' => 'btn btn-danger float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])

                ];
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    public function actionUnlock($id)
    {

        $request = Yii::$app->request;

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $model = $this->findModel($id);
            $model->active = Constant::UNLOCK;
            if ($request->isPost && $model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Mở khóa tài khoản",
                    'content' => '<span class="text-success">Mở khóa tài khoản thành công!</span>',
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => "Mở khóa tài khoản",
                    'content' => $this->renderAjax('delete', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Mở khóa', ['class' => 'btn btn-success float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])

                ];
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    public function actionLock($id)
    {

        $request = Yii::$app->request;

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $model = $this->findModel($id);
            $model->active = Constant::LOCK;
            if ($request->isPost && $model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Khóa tài khoản",
                    'content' => '<span class="text-success">Khóa tài khoản thành công!</span>',
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => "Khóa tài khoản",
                    'content' => $this->renderAjax('lock', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Khóa', ['class' => 'btn btn-danger float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])

                ];
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    /**
     * Updates password.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionChangePass()
    {
        $request = Yii::$app->request;
        $model = AuthUser::find()->where(['id' => Yii::$app->user->id])->one();
        $authChangePass = new AuthChangePass();
        if ($request->isPost && $authChangePass->load($request->post())) {
            if ($authChangePass->changePassword() == TRUE) {
                Yii::$app->session->setFlash('success', "Đã cập nhật mật khẩu");
                return $this->redirect(['change-pass']);
            } else {
                Yii::$app->session->setFlash('error', "Cập nhật thất bại!");
            }
        }
        return $this->render('change-pass', compact('model', 'authChangePass'));
    }
    /**
     * Updates password.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdatePass($id)
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            $model['tai-khoan'] = AuthUser::find()->where(['id' => $id])->one();
            $model['doimatkhau'] = new AuthUpdatePass();

            if ($request->isPost && $model['doimatkhau']->load($request->post()) && $model['doimatkhau']->updatePassword($model['tai-khoan'])) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Cập nhật mật khẩu tài khoản",
                    'content' => '<span class="text-success">Cập nhật mật khẩu tài khoản thành công!</span>',
                    'footer' => Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => "Cập nhật mật khẩu tài khoản",
                    'content' => $this->renderAjax('update-pass', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button('Cập nhật mật khẩu', ['class' => 'btn btn-primary float-start', 'type' => "submit"]) .
                        Html::button('Đóng', ['class' => 'btn btn-light float-end', 'data-bs-dismiss' => "modal"])

                ];
            }
        } else {
            return $this->redirect(['index']);
        }
    }

    public function actionProfile()
    {
        $model = $this->findModel(\Yii::$app->user->id);
        return $this->render('profile', compact('model'));
    }

    public function actionEditProfile()
    {
        $model = $this->findModel(\Yii::$app->user->id);
        // if (Yii::$app->request->isPost) {
        //     dd(Yii::$app->request->post());
        // }
        if ($model->load(Yii::$app->request->post()) &&  $model->save()) {
            Yii::$app->session->setFlash('success', "Cập nhật thành công!");
            return $this->redirect(['profile']);
        }
        return $this->render('edit-profile', compact('model'));
    }

    /**
     * Finds the AuthUser model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AuthUser the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AuthUser::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
