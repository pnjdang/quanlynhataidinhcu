<?php

use app\services\UtilityService;
use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\modules\danhmuc\models\Parameter */

?>
<div class="config-update">
    <?= $this->render('_form', [
        'model' => $model,
        'const' => $const,
        'categories' => UtilityService::getCategories(),
    ]) ?>
</div>