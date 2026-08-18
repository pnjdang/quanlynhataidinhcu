<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\NenDat */

?>
<div class="nen-dat-create">
    <?= $this->render('_form', [
        'model' => $model,
        'existingFiles' => $existingFiles ?? [],
        'existingDocFiles' => $existingDocFiles ?? [],
    ]) ?>
</div>
