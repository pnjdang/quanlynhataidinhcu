<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\CautrucLopdulieu */

?>
<div class="cautruc-lopdulieu-create">
    <?= $this->render('_form', [
        'model' => $model,
        'const' => $const,
        'type' => $type,
        'columns' => $columns
    ]) ?>
</div>