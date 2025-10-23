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
        <h3 class="block-title">Danh sách bản ghi đã nhập dữ liệu thành công</h3>
    </div>
    <div class="block" style="padding: 20px">
        <div class="row">
            <div class="col-lg-12">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'summary' => 'Hiển thị {begin} - {end} trong tổng số {totalCount} bản ghi',
                    'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],
                        ...array_map(fn($column) => [
                            'attribute' => $column,
                            'value' => function ($model) use ($column) {
                                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $model[$column])) {
                                    $date = DateTime::createFromFormat('Y-m-d', $model[$column]);
                                    return $date ? $date->format('d/m/Y') : $model[$column];
                                }
                                return $model[$column];
                            }
                        ], array_keys($dataProvider->allModels[0] ?? [])),
                    ],
                    'pager' => [
                        'firstPageLabel' => 'Trang đầu',
                        'lastPageLabel' => 'Trang cuối',
                        'prevPageLabel' => '&laquo;',
                        'nextPageLabel' => '&raquo;',
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>