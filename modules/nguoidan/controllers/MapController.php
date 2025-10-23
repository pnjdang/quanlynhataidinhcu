<?php

namespace app\modules\nguoidan\controllers;

use Yii;
use app\modules\base\BaseController;
use yii\data\ArrayDataProvider;

class MapController extends BaseController
{

    public function actionIndex()
    {
        return $this->render('index');
    }
}
