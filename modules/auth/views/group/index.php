<?php

use hcmgis\contrib\grid2\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\auth\models\AuthGroupSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = "Danh sách nhóm quyền";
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
            Html::a('<i class="fa fa-plus mr-1"></i> Thêm mới', ['create'], ['class' => 'btn btn-success', 'title' => 'Thêm mới', 'data-pjax' => 0])
                . '{export}'
        ],

    ],
    'columns' => [
        ['class' => 'kartik\grid\SerialColumn'],
        'id',
        'name',
        'description',
        'created_at',
        'updated_at',
        //'status',
        [
            'class' => 'hcmgis\contrib\grid2\ActionColumn',
            'buttons' => [
                'view' => function ($url, $model) {
                    return Html::a('<span class="fas fa-eye"></span>', $url, [
                        'title' => Yii::t('yii', 'View'),
                        'data-pjax' => '0',
                        'class' => 'btn btn-info btn-sm'
                    ]);
                },
                'update' => function ($url, $model) {
                    return Html::a('<span class="fas fa-edit"></span>', $url, [
                        'title' => Yii::t('yii', 'Update'),
                        'data-pjax' => '0',
                        'class' => 'btn btn-warning btn-sm'
                    ]);
                },
                'delete' => function ($url, $model) {
                    return Html::a('<span class="fas fa-trash-alt"></span>', $url, [
                        'title' => Yii::t('yii', 'Delete'),
                        'data-pjax' => '0',
                        'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                        'data-method' => 'post',
                        'class' => 'btn btn-danger btn-sm'
                    ]);
                },
            ]
        ],
    ],
]); ?>