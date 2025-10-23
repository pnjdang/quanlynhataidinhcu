<?php

use hcmgis\contrib\grid2\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\auth\models\AuthActionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->params['isManagement'] = true;
$this->title = "Danh sách hoạt động";
$this->params['breadcrumbs'][] = $this->title;
?>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'panel' => [
        'type' => 'primary',
        'heading' => $this->title,
    ],
    'toolbar' => [
        [
            'content' =>
            Html::a('<i class="fa fa-plus mr-1"></i> Tự động tạo hoạt động', ['generate'], ['class' => 'btn btn-success', 'title' => 'Tự động tạo action', 'data-pjax' => 0, 'data' => [
                'confirm' => 'Bạn có chắc muốn thực hiện thao tác này?',
                'method' => 'post',
            ],])
                . '{export}'
        ],

    ],
    'columns' => [
        ['class' => 'kartik\grid\SerialColumn'],
        'name',
        // 'description',
        'created_at:datetime',
        //'status',
    ],
]); ?>