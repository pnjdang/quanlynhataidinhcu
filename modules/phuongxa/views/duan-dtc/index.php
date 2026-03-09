<?php

use app\widgets\crud\CrudAsset;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = (isset($const['title'])) ? $const['title'] : 'Phường xã';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

$phuongId = Yii::$app->request->get('phuong_id', 0);
?>
<div class="row">
    <div class="col-lg-12">
        <select id="phuongxa_filter" class="form-select mb-3 d-none" style="width: auto; font-weight: bold;" onchange="location.href = '<?= Url::to(['index']) ?>?phuong_id=' + this.value">
            <option value="0" <?= $phuongId == 0 ? 'selected' : '' ?>>Tất cả phường</option>
            <option value="37" <?= $phuongId == 37 ? 'selected' : '' ?>>Phường Phú An</option>
            <option value="36" <?= $phuongId == 36 ? 'selected' : '' ?>>Phường Phú Lợi</option>
            <option value="35" <?= $phuongId == 35 ? 'selected' : '' ?>>Phường An Nhơn</option>
        </select>

        <h2 class="mb-4">Phường Phú An </h2>
        
        <div class="approval-list-index mb-4">
            <?= GridView::widget([
                'dataProvider' => $dataProviderApproval,
                'columns' => require(__DIR__ . '/_columns_approval.php'),
                'striped' => true,
                'condensed' => true,
                'responsive' => false,
                'panelPrefix' => 'block ',
                'panel' => [
                    'type' => ' block-themed',
                    'headingOptions' => ['class' => 'block-header d-block bg-warning'],
                    'heading' => '<i class="fa fa-check-square me-2"></i> ' .  'Danh sách hồ sơ chờ phê duyệt',
                    'footerOptions' => ['class' => 'ps-4 pb-3']
                ]
            ]) ?>
        </div>

        <div class="duan-list-index">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => require(__DIR__ . '/_columns1.php'),
                'striped' => true,
                'condensed' => true,
                'responsive' => false,
                'panelPrefix' => 'block ',
                'panel' => [
                    'type' => ' block-themed',
                    'headingOptions' => ['class' => 'block-header d-block'],
                    'heading' => '<i class="fa fa-list"></i> ' .  'Danh sách dự án đầu tư công',
                    'footerOptions' => ['class' => 'ps-4 pb-3']
                ]
            ]) ?>
        </div>
        <div class="dangky-list-index">
            <?= GridView::widget([
                'dataProvider' => $dataProvider2,
                'columns' => require(__DIR__ . '/_columns2.php'),
                'striped' => true,
                'condensed' => true,
                'responsive' => false,
                'panelPrefix' => 'block ',
                'panel' => [
                    'type' => ' block-themed',
                    'headingOptions' => ['class' => 'block-header d-block'],
                    'heading' => '<i class="fa fa-list"></i> ' .  'Danh sách đợt đăng ký tái định cư',
                    'footerOptions' => ['class' => 'ps-4 pb-3']
                ]
            ]) ?>
        </div>
    </div>
</div>
<?php Modal::begin([
    "id" => "ajaxCrudModal",
    "size" => Modal::SIZE_EXTRA_LARGE,
    "footer" => "", // always need it for jquery plugin
]) ?>
<?php Modal::end(); ?>