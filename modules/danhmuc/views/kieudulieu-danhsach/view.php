<?php

use yii\widgets\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\KieudulieuDanhsach */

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
                'ten_kieu',
                [
                    'attribute' => 'loai_kieu',
                    'value' => function ($model) {
                        if ($model->loai_kieu === 'string') {
                            return 'Kiểu chuỗi';
                        } elseif ($model->loai_kieu === 'number') {
                            return 'Kiểu số';
                        }
                        return 'Không có';
                    },
                ],
                'mo_ta',
                [
                    'attribute' => 'gia_tri',
                    'format' => 'raw', // Allow HTML output
                    'value' => function ($model) {
                        $gia_tri = json_decode($model->gia_tri, true);
                        if (!empty($gia_tri)) {
                            $formattedValues = [];
                            foreach ($gia_tri as $item) {
                                $boldStart = $item['flg_default'] ? '<b>' : '';
                                $boldEnd = $item['flg_default'] ? '</b>' : '';
                                $formattedValues[] = "{$boldStart}{$item['ma_giatri']}. {$item['ten_giatri']}{$boldEnd}";
                            }
                            return implode('<br>', $formattedValues);
                        }
                        return null;
                    },
                ],
                [
                    'attribute' => 'flg_public',
                    'value' => $model->flg_public ? 'Có' : 'Không',
                ],
                [
                    'attribute' => 'flg_select_all',
                    'value' => $model->flg_select_all ? 'Có' : 'Không',
                ],
            ],
        ]) ?>
        <div class="row mb-3">
            <div class="col-lg-12 form-group">
                <a class="btn btn-outline-secondary float-right" href="<?= Url::to(['index']) ?>"><i class="fa fa-angle-left"></i> Quay lại</a>
                <a class="btn btn-warning float-left" href="<?= Url::to(['update', 'id' => $model->id]) ?>"><?= $const['label']['update'] ?></a>
            </div>
        </div>
    </div>
</div>