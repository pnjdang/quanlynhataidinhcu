<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\NenDat */
?>
<div class="nen-dat-update">

    <?= $this->render('_form', [
        'model' => $model,
        'existingFiles' => $existingFiles ?? [],
        'existingDocFiles' => $existingDocFiles ?? [],
        'canEditCore' => $canEditCore ?? null,
        'canEditQd' => $canEditQd ?? null,
    ]) ?>

</div>
