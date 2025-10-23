<?php

use app\services\UtilityService;
use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\DmPhuongxa */

?>
<div class="dm-phuongxa-update">
    <?= $this->render('_form', [
        'model' => $model,
        'const' => $const,
        'categories' => UtilityService::getCategories(),
    ]) ?>
</div>