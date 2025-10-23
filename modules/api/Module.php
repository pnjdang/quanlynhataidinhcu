<?php


namespace app\modules\api;

use app\modules\auth\api\services\AuthService;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\ErrorHandler;
use yii\web\Response;

class Module extends \yii\base\Module
{
    public function init()
    {
        parent::init();
        \Yii::$app->user->enableSession = false;
        \Yii::configure($this, [
            'components' => [
                'response' => [
                    'class' => 'yii\web\Response',
                    'on beforeSend' => function ($event) {
                        $response = $event->sender;
                        $response->format = Response::FORMAT_JSON;
                        if ($response->data !== null && $response->statusCode != 200) {
                            $response->data = [
                                'success' => $response->isSuccessful,
                                'data' => $response->data,
                                'message' => ArrayHelper::getValue($response->data, 'message')
                            ];
                        }
                    },
                    'format' =>  \yii\web\Response::FORMAT_JSON
                ],
                'errorHandler' => [
                    'class' => ErrorHandler::class,
                ]
            ],
        ]);


        /** @var ErrorHandler $handler */
        $handler = $this->get('errorHandler');
        \Yii::$app->set('errorHandler', $handler);
        $handler->register();

        $response = $this->get('response');
        \Yii::$app->set('response', $response);
    }

    public function behaviors()
    {
        return  [
            // For cross-domain AJAX request
            'corsFilter'  => [
                'class' => \yii\filters\Cors::class,
                'cors'  => [
                    // restrict access to domains:
                    'Origin'                           => static::allowedDomains(),
                    'Access-Control-Request-Method'    => ['POST'],
                    'Access-Control-Allow-Credentials' => true,
                    'Access-Control-Max-Age'           => 3600,                 // Cache (seconds)
                ],
            ],
            'authenticator' => [
                'class' => \sizeg\jwt\JwtHttpBearerAuth::class,
                'except' => [
                    'auth/login',
                    'auth/userinfo'
                ],
                'auth' => [AuthService::class, 'loginFromToken'],
            ],
        ];
    }

    public static function allowedDomains()
    {
        return [
            '*',                        // star allows all domains
            'http://localhost',
            'http://localhost:8080',
            'https://3030.hcmgis.vn',
        ];
    }
}
