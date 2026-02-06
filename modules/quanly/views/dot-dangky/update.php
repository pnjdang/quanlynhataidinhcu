<?php

use yii\helpers\Html;
use app\modules\base\ExcelTemp;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\DotDangky */
?>
<div class="dot-dangky-update">

    <?php $excelTemp = new ExcelTemp(); ?>
    <?= $this->render('_form', [
        'model' => $model,
        'excelTemp' => $excelTemp,
    ]) ?>

</div>
