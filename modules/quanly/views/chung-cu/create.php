<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\ChungCu */

?>
<div class="chung-cu-create">
    <?= $this->render('_form', [
        'model' => $model,
        'danhmuc' => $danhmuc,
        'existingFiles' => $existingFiles ?? [],
    ]) ?>
</div>
