<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\KhuTdc */
?>
<div class="khu-tdc-update">

    <?= $this->render('_form', [
        'model' => $model,
        'danhmuc' => $danhmuc,
        'existingFiles' => $existingFiles ?? [],
    ]) ?>

</div>
