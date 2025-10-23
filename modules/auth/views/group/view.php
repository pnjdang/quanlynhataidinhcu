<?php

use hcmgis\contrib\widgets\DualListboxWidget;
use kartik\grid\GridView;
use yii\base\DynamicModel;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\widgets\ListView;

/* @var $this yii\web\View */
/* @var $model app\modules\auth\models\AuthGroup */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Nhóm quyền', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

?>

<div class="card mb-3">
    <h5 class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <div class="text-uppercase">
            <?= Html::encode($this->title) ?>
        </div>
        <div class="header-buttons">
            <?= Html::a('Cập nhật', ['update', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
            <?= Html::a('Xóa', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Bạn có chắc muốn xóa mục này?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </h5>
    <div class="card-body">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                'name',
                'description',
                'created_at:datetime',
                'updated_at:datetime',
                // 'status',
                [
                    'attribute' => 'roleIds',
                    'value' => function ($model) {
                        $value = "<ol class='pl-3'>";
                        foreach ($model->roles as $role) {
                            $value .= "<li>{$role->name}</li>";
                        }
                        $value .= "</ol>";
                        return $value;
                    },
                    'format' => 'raw'
                ]
            ],
        ]) ?>
    </div>
</div>

<div class="card">
    <h5 class="card-header bg-primary text-white">
        <div class="text-uppercase">
            Danh sách người dùng được phân quyền
        </div>

    </h5>
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'pjax' => true,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'username',
                    'value' => function ($model) {
                        if ($model->user == null) return;
                        return Html::a($model->user->username, ['auth-user/view', 'id' => $model->user->id], ['data-pjax' => '0']);
                    },
                    'format' => 'raw'
                ],
                ['attribute' => 'fullname', 'value' => 'user.fullname'],
                ['attribute' => 'email', 'value' => 'user.email']
            ]
        ]) ?>
    </div>
</div>