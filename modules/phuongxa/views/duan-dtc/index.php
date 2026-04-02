<?php

use app\widgets\crud\CrudAsset;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\helpers\Html;
use app\modules\services\AuthService;
use app\modules\commons\models\Phuongxa;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $totalNhucauCanho float */
/* @var $totalNhucauNendat float */
/* @var $totalCanhoPhucvu int */
/* @var $totalNendatPhucvu int */

$this->title = (isset($const['title'])) ? $const['title'] : 'Phường xã';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

$phuongId = AuthService::getPhuongxaId();
$tenPhuong = 'Tổng hợp'; // Giá trị mặc định cho Admin hoặc khi không có ID
if ($phuongId && ($modelPhuong = Phuongxa::findOne($phuongId))) {
    $tenPhuong = $modelPhuong->ten;
}
?>

<div class="block block-themed">
    <div class="block-header bg-info">
        <h3 class="block-title"><?= Html::encode($this->title) ?></h3>
    </div>
    <div class="block-content">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-4"><?= Html::encode($tenPhuong) ?></h2>

                <!-- General Info Row -->
                <div class="row mb-3">
                    <div class="col">
                    <a href="/quanly/duan-dtc/index" target="_blank" class="text-decoration-none h-100">
                        <div class="stat-card-modern stat-green">
                        <div class="stat-content">
                            <div class="stat-label">Tổng Nhu cầu căn hộ dự kiến</div>
                            <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNhucauCanho, 0)) ?></div>
                        </div>
                    </div>
                    </a>
                    </div>

                    <div class="col">
                        <a href="#?" class="text-decoration-none h-100">

                            <div class="stat-card-modern stat-green">
                            <div class="stat-content">
                                <div class="stat-label">Tổng Căn hộ phục vụ TĐC</div>
                                <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoPhucvu, 0)) ?></div>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col">
                        <a href="#?" class="text-decoration-none h-100">

                            <div class="stat-card-modern stat-green">
                            
                            <div class="stat-content">
                                <div class="stat-label">Tổng nhu cầu nền đất dự kiến</div>
                                <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNhucauNendat, 0)) ?></div>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col">
                        <a href="#?" class="text-decoration-none h-100">

                            <div class="stat-card-modern stat-green">
                            <div class="stat-content">
                                <div class="stat-label">Tổng Nền đất phục vụ TĐC</div>
                                <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatPhucvu, 0)) ?></div>
                            </div>
                        </div>
                        </a>
                    </div>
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