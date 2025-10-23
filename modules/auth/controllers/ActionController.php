<?php

namespace app\modules\auth\controllers;

use hcmgis\user\controllers\AuthRoleController as ControllersAuthRoleController;
use hcmgis\user\models\AuthActionSearch;
use hcmgis\user\services\AuthActionService;
use Yii;

class ActionController extends ControllersAuthRoleController
{
    public $isAdmin = true;
    
    public function actionIndex()
    {
        $searchModel = new AuthActionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionGenerate()
    {
        if (AuthActionService::generateActions()) {
            Yii::$app->session->setFlash('success', 'Tự động tạo action thành công');
        } else {
            Yii::$app->session->setFlash('error', 'Tự động tạo action thất bại');
        }

        return $this->redirect(['index']);
    }
}