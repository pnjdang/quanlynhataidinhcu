<?php

/**
 * Created by PhpStorm.
 * User: Duc
 * Date: 9/24/2021
 * Time: 9:55 PM
 */

namespace app\modules\base;

use hcmgis\contrib\activity\models\Activity;
use hcmgis\user\services\AuthService;
use yii\filters\AccessControl;
use Yii;
use yii\helpers\VarDumper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

class BaseController extends \hcmgis\user\controllers\BaseController
{

    public $code;

    public $title;

    public $url;

    public $label = [
        'index' => 'Danh sách',
        'search' => 'Tìm kiếm',
        'create' => 'Thêm mới',
        'update' => 'Cập nhật',
        'view' => 'Thông tin chi tiết',
        'delete' => 'Xóa',
        'import' => 'Nhập liệu',
    ];

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        // // log the activity
        // $activity = new Activity();
        // $activity->data = VarDumper::dumpAsString(Yii::$app->request);
        // $activity->url = Yii::$app->request->url;

        // if (!Yii::$app->user->isGuest) {
        //     $activity->user_id = Yii::$app->user->id;
        //     $activity->username = Yii::$app->user->identity->username;
        // }
        // $activity->save();

        return true;
    }
}
