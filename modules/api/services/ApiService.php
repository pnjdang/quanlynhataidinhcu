<?php

namespace app\modules\api\services;

use app\modules\lopdulieu\models\Lopdulieu;
use Yii;

class ApiService
{
    /**
     * Common check not found data
     */
    public static function checkNotFound($message)
    {
        Yii::$app->response->statusCode = 404;
        return [
            'success' => false,
            'error' => $message
        ];
    }
}
