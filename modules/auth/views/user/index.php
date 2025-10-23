<?php

use app\widgets\gridview\GridView;
use yii\helpers\Html;
use app\widgets\crud\CrudAsset;
use yii\bootstrap5\Modal;

CrudAsset::register($this);

/* @var $this View */
/* @var $searchModel AuthUserSearch */
/* @var $dataProvider ActiveDataProvider */

$this->title = 'Tài khoản người dùng';
$this->params['breadcrumbs'][] = $this->title;

?>

<div id="ajaxCrudDatatable">
    <?= GridView::widget([
        'id' => 'crud-datatable',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pjax' => true,
        'columns' => require(__DIR__ . '/_columns.php'),
        'toolbar' => [
            [
                'content' =>
                Html::a('<i class="fa fa-plus"></i> Thêm mới', ['create'], ['class' => 'btn btn-success', 'title' => 'Thêm mới', 'role' => 'modal-remote']) .
                    '{export}'
            ],
        ],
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
    ])
    ?>
</div>
<?php Modal::begin([
    "id" => "ajaxCrudModal",
    "footer" => "", // always need it for jquery plugin
    'footerOptions' => ['class' => 'd-block'],
]) ?>
<?php Modal::end(); ?>