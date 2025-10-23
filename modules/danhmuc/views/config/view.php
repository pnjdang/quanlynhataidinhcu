<?php

use yii\widgets\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\Parameter */

$requestedAction = Yii::$app->requestedAction;

$this->title = implode(' ', [$const['label'][$requestedAction->id], $const['title']]);
$this->params['breadcrumbs'][] = ['label' => implode(' ', [$const['label']['index'], $const['title']]), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title"><?= $this->title ?></h3>
    </div>
    <div class="block-content">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'url',
                'method',
                'path',
                [
                    'attribute' => 'dulieunguon.ten',
                    'label' => 'Dữ liệu nguồn'
                ],
                [
                    'attribute' => 'dulieudich.ten',
                    'label' => 'Dữ liệu đích'
                ],
                [
                    'attribute' => 'schedule_time',
                    'format' => ['date', 'php:d/m/Y']
                ],
            ],
        ]) ?>
        <div class="row pb-3">
            <div class="col-lg-12 form-group">
                <a class="btn btn-outline-secondary float-right" href="<?= Url::to(['index']) ?>"><i class="fa fa-angle-left"></i> Quay lại</a>
                <a class="btn btn-warning float-left" href="<?= Url::to(['update', 'id' => $model->id]) ?>"><?= $const['label']['update'] ?></a>
            </div>
        </div>
    </div>
</div>