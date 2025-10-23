<?php

use hcmgis\contrib\grid2\GridView;

/* @var $this yii\web\View */

$requestedAction = Yii::$app->requestedAction;

$this->title = implode(' ', [$const['label'][$requestedAction->id]]);
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-lg-12">
        <?php if (Yii::$app->session->hasFlash('uploadSuccess')) : ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <p class="mb-0"><?= Yii::$app->session->getFlash('uploadSuccess') ?></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (Yii::$app->session->hasFlash('uploadError')) : ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <p class="mb-0"><?= Yii::$app->session->getFlash('uploadError') ?></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="block block-themed">
    <div class="block-header">
        <h3 class="block-title">Thông tin bảng dữ liệu</h3>
    </div>
    <div class="block" style="padding: 20px">
        <div class="row">
            <div class="col-lg-12">
                <?= GridView::widget([
                    'dataProvider' => $provider,
                    'columns' => array_map(function ($header, $index) {
                        return [
                            'attribute' => "col_$index",
                            'label' => $header,
                            'value' => function ($row) use ($index) {
                                return $row[$index] ?? null;
                            }
                        ];
                    }, $headers, array_keys($headers)),
                ]) ?>

            </div>
        </div>
    </div>
</div>