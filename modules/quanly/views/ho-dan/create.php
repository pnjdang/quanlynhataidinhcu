<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\HoDan */

?>
<div class="ho-dan-create">
    <?= $this->render('_form', [
        'model' => $model,
        'danhmuc' => $danhmuc,
    ]) ?>
</div>
