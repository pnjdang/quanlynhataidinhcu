<?php

namespace app\modules\phuongxa;

use yii\filters\AccessControl;

/**
 * dashboard module definition class
 */
class Module extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\phuongxa\controllers';

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        $this->layout = "@app/views/layouts/topmenu/main";
        parent::init();

        // custom initialization code goes here
    }

    public function behaviors()
    {
        return  [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => (isset(\Yii::$app->params['require_login']) && \Yii::$app->params['require_login']) ? ['@'] : ['?', '@'],
                    ],

                ],
            ]
        ];
    }
}
