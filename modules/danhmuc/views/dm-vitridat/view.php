<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\DmVitridat */
?>
<div class="dm-vitridat-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ten',
            'ghi_chu:ntext',
        ],
    ]) ?>

</div>
