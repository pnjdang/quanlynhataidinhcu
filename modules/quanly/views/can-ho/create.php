<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\CanHo */

?>
<div class="can-ho-create">
    <?= $this->render('_form', [
        'model' => $model,
        'danhmuc' => $danhmuc,
        'existingFiles' => $existingFiles ?? [],
        'existingDocFiles' => $existingDocFiles ?? [],
    ]) ?>
</div>
