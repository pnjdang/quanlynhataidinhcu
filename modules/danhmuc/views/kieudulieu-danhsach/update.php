<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\KieudulieuDanhsach */

?>
<div class="kieudulieu-danhsach-update">
    <?= $this->render('_form', [
        'model' => $model,
        'const' => $const,
        'gia_tri' => $gia_tri,
        ]) ?>
</div>