<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\DmTinhtrangVatly */
?>
<div class="dm-tinhtrang-vatly-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'ten',
            'ghi_chu:ntext',
        ],
    ]) ?>

</div>
