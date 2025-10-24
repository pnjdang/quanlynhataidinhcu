<?php

use app\services\UtilityService;
use yii\helpers\Html;
use app\widgets\crud\CrudAsset;
use kartik\export\ExportMenu;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = (isset($const['title'])) ? $const['title'] : 'Danh sách dự án đầu tư công';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);
?>
<div class="block-content">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="content-heading">UBND TP.HCM</h4>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'toolbar' => [
                    [
                        'content' =>
                        Html::a(
                            '<i class="fa fa-plus"></i> Thêm mới',
                            ['create'],
                            [
                                'data-pjax' => 0,
                                'title' => 'Thêm mới',
                                'class' => 'btn btn-success' . (UtilityService::checkMobileAccess() ? ' mt-2' : '')
                            ]
                        )
                    ],
                ],
                'columns' => require(__DIR__ . '/_columns.php'),
                'striped' => true,
                'condensed' => true,
                'responsive' => false,
                'panelPrefix' => 'block ',
                'panel' => [
                    'type' => ' block-themed',
                    'headingOptions' => ['class' => 'block-header d-block'],
                    'heading' => '<i class="fa fa-list"></i> ' .  $this->title,
                    'footerOptions' => ['class' => 'ps-4 pb-3']
                ]
            ]) ?>
        </div>
    </div>
</div>
<?php Modal::begin([
    "id" => "ajaxCrudModal",
    "size" => Modal::SIZE_LARGE,
    "footer" => "", // always need it for jquery plugin
]) ?>
<?php Modal::end(); ?>