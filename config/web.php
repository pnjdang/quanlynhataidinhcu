<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'timeZone' => 'Asia/Ho_Chi_Minh',
    'language' => 'vi-VN',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@gitc/version' => '@vendor/gitc/version',
    ],
    'defaultRoute' => 'site/index',
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'RtlJY5u7vLbeTJQIcm-EFnm3jW6L3Cg9',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
            'csrfCookie' => [
                'httpOnly' => true,
                'secure' => true,
            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        // 'jwt' => [
        //     'class' => \sizeg\jwt\Jwt::class,
        //     'key'   => 'aGNtZ2lzXzMwMzA=',
        // ],
        'user' => [
            'identityClass' => 'app\modules\auth\models\AuthUser',
            'loginUrl' => ['user/auth/login'],
            // 'enableAutoLogin' => true,
        ],

        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            // send all mails to a file by default.
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'assetManager' => [
            'bundles' => [
                'yii\bootstrap5\BootstrapAsset' => false,
                'kartik\dialog\DialogBootstrapAsset' => [
                    'depends' => ['yii\web\YiiAsset', 'yii\bootstrap5\BootstrapPluginAsset']
                ],
            ],
        ],
        'session' => [
            'class' => 'yii\web\DbSession',
            'writeCallback' => function ($session) {
                if (Yii::$app->request->isAjax || Yii::$app->request->isPost) return;
                return [
                    'user_id' => Yii::$app->user->id,
                    'last_write' => time(),
                    'action' => Yii::$app->request->pathInfo
                ];
            },
            'cookieParams' => [
                'httpOnly' => true,
                'secure' => true,
            ],
        ],
        'view' => [
            'theme' => [
                'pathMap' => [
                    '@vendor/hcmgis/user/views/auth' => '@app/customviews/user/auth',
                ],
            ],
        ],
        'formatter' => [
            'dateFormat' => 'dd/MM/yyyy',
            'datetimeFormat' => 'HH:mm:ss, dd/MM/yyyy',
            'timeZone' => 'Asia/Ho_Chi_Minh',
        ],
        'db' => $db,
        // 'authClientCollection' => [
        //     'class' => 'yii\authclient\Collection',
        //     'clients' => [
        //         'hcmgis' => [
        //             'class' => 'hcmgis\contrib\oauth2\HcmgisClient',
        //             'clientId' => YII_ENV_DEV ? '4B8zlO8mG3z3OVuA5ymyn2mueOga' : '23vsacxT7ff4kEVrVpt3uSy4jdQa',
        //             'clientSecret' => YII_ENV_DEV ? 'm6LyadQ7g_5Z2W8Zizb5cj7d0zbGd35Fz0matSmIwqIa' : 'QYM1TiPsnPFGJL16vv3RxdX_iPtY8qxA30nfN_yyNAoa',
        //         ],

        //     ],
        // ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => [
                        'auth/api/user',
                        'auth/api/group',
                        'auth/api/icon',
                        'auth/api/role',
                        'auth/api/action',
                        'dashboard/api/thongke-api',
                        'dashboard/api/dashboard-api',
                        'dashboard/api/group-api',
                        'dashboard/api/user-api',
                        'api/lopdulieu',
                        'api/lopdulieu/search',
                        'api/path',
                        'api/node',
                        'api/history'
                    ],
                    'extraPatterns' => [
                        'GET user-info' => 'user-info',
                    ],
                ],
                "GET health-check" => 'site/health-check',
                'GET api/lopdulieu/search/<id:\d+>' => 'api/lopdulieu/search',
                'quanly/duan-tdc/<action:\w+>' => 'quanly/duan-dtc/<action>',
                'quanly/duan-tdc' => 'quanly/duan-dtc/index',
                'auth/user/change-pass' => 'quanly/tai-khoan/change-pass',
                'auth/user/profile' => 'quanly/tai-khoan/index',
                'auth/user/edit-profile' => 'quanly/tai-khoan/index',
                'user/auth-user/profile' => 'quanly/tai-khoan/index',
                'user/auth-user/edit-profile' => 'quanly/tai-khoan/index',
                'user/auth-user/change-pass' => 'quanly/tai-khoan/change-pass',
            ],
        ],

    ],
    'params' => $params,
    'modules' => [
        'gridview' =>  [
            'class' => 'kartik\grid\Module',
        ],
        'auth' => [
            'class' => 'app\modules\auth\AuthModule'
        ],
        'user' => [
            'class' => 'hcmgis\user\Module',
            'actionModules' => ['danhmuc', 'map', 'user', 'hethongcapnuoc', 'hethonggiaothong', 'lopdulieu',], // Danh sách module cần phân quyền
            'layout' => '@app/views/layouts/topmenu/main',
            'defaultUserGroupId' => 1
        ],
        'activity' => [
            'class' => 'hcmgis\contrib\activity\Module',
        ],
        'danhmuc' => [
            'class' => 'app\modules\danhmuc\Module'
        ],
        'quanly' => [
            'class' => 'app\modules\quanly\Module'
        ],
        'contrib' => [
            'class' => 'hcmgis\contrib\Module',
        ],
        'app' => [
            'class' => 'app\modules\app\AppModule'
        ],
        'api' => [
            'class' => 'app\modules\api\Module'
        ],
        'chudautu' => [
            'class' => 'app\modules\chudautu\Module'
        ],
        'phuongxa' => [
            'class' => 'app\modules\phuongxa\Module'
        ],
        'quanlynha' => [
            'class' => 'app\modules\quanlynha\Module'
        ],
        'nguoidan' => [
            'class' => 'app\modules\nguoidan\Module'
        ],
        'version' => [
            'class' => 'gitc\version\Module',
        ],
    ],
    'layout' => '@app/views/layouts/topmenu/main'
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'generators' => [
            'DCrud' => [
                'class' => 'app\widgets\crud\generators\Generator',
            ]
        ],
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];

//    $config['on beforeRequest'] = function () {
//        if (Yii::$app->user->isGuest) {
//            $user = hcmgis\user\models\AuthUser::findOne(1); // any test user
//            Yii::$app->user->login($user);
//        }
//    };
}

return $config;
