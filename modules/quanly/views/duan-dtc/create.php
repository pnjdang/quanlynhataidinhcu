<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DuanDtc */

?>
<div class="duan-dtc-create">
    <?= $this->render('_form', [
        'model' => $model,
        'danhmuc' => $danhmuc,
        'existingFiles' => $existingFiles,
    ]) ?>
</div>
