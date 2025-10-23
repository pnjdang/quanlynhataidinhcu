<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\KieudulieuDanhsach */

?>
<div class="kieudulieu-danhsach-create">
    <?= $this->render('_form', [
        'categories' => \app\services\UtilityService::getCategories(),
        'model' => $model,
        'const' => $const,
    ]) ?>
</div>