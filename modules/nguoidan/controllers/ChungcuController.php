<?php

namespace app\modules\nguoidan\controllers;

use app\modules\base\BaseController;
use Yii;
use yii\helpers\FileHelper;

/**
 * ChungcuController implements the CRUD actions for Chungcu model.
 */
class ChungcuController extends BaseController
{

    public $const;

    public function init()
    {
        parent::init();
        $this->const = [
            'title' => 'Chung cư',
            'label' => [
                'index' => 'Tìm kiếm',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
            ],
            'url' => [
                'index' => 'Thêm mới',
                'create' => 'Thêm mới',
                'update' => 'Cập nhật',
                'view' => 'Thông tin chi tiết',
                'statistic' => 'Thống kê',
            ],
        ];
    }

    /**
     * Lists all Duan models.
     * @return mixed
     */
    public function actionIndex()
    {
        $imageFolder = Yii::getAlias('@webroot/images/chungcu');
        $imageFiles = FileHelper::findFiles($imageFolder, [
            'only' => ['*.jpg', '*.jpeg', '*.png', '*.gif', '*.webp'],
            'recursive' => false
        ]);
        $images = [];
        foreach ($imageFiles as $file) {
            $filename = basename($file);
            $images[] = Yii::getAlias('@web/images/chungcu/' . $filename);
        }
        sort($images);
        return $this->render('index', [
            'const' => $this->const,

            'images' => $images
        ]);
    }
}
