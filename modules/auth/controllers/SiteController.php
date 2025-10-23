<?php

namespace app\modules\auth\controllers;

use app\modules\auth\models\AuthUser;
use app\modules\auth\models\LoginForm;
use hcmgis\user\models\AuthChangePass;
use Yii;

class SiteController extends \hcmgis\user\controllers\AuthController
{
    public $layout = '@app/modules/app/layouts/layout_dashmix/main';
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        // dd(Yii::$app->security->generatePasswordHash('Abc@123'));
        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $user = Yii::$app->user->identity;
            
            if ($user->is_admin) {
                return $this->redirect(Yii::$app->urlManager->createUrl(['quanly/site/index']));
            } 
            if($user->module != null) {
                switch ($user->module) {
                    case 'dost':
                        return $this->redirect(Yii::$app->urlManager->createUrl(['dost/site/index']));
                    case 'baocao':
                        return $this->redirect(Yii::$app->urlManager->createUrl(['baocao/site/index']));
                    default:
                        return $this->redirect(Yii::$app->urlManager->createUrl(['site/index']));
                }
            }
            return $this->redirect(Yii::$app->urlManager->createUrl(['quanly/site/index']));
        }

        return $this->render('login', [
            'model' => $model
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionNoPermission()
    {
        return $this->render('no-permission');
    }
}
