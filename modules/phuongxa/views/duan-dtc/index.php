<?php

use app\widgets\crud\CrudAsset;
use app\widgets\echarts\EChartAsset;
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
EChartAsset::register($this);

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

                <!-- Chart Summary -->
                <div class="row mb-4">
                    <div class="col-lg-12">
                        <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                            <h5 style="margin: 0 0 15px 0;">Biểu đồ 4 số liệu tổng hợp</h5>
                            <div id="duan-dtc-chart-4metrics" class="chart-container" style="min-height: 320px;"></div>
                        </div>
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

<?php
$chartData = [
    ['name' => 'Tổng nhu cầu căn hộ', 'value' => (float)$totalNhucauCanho, 'color' => '#2a5298'],
    ['name' => 'Căn hộ phục vụ TĐC', 'value' => (float)$totalCanhoPhucvu, 'color' => '#4CAF50'],
    ['name' => 'Tổng nhu cầu nền đất', 'value' => (float)$totalNhucauNendat, 'color' => '#f0ad4e'],
    ['name' => 'Nền đất phục vụ TĐC', 'value' => (float)$totalNendatPhucvu, 'color' => '#d9534f'],
];
?>
<script>
    (function () {
        const el = document.getElementById('duan-dtc-chart-4metrics');
        if (!el || typeof echarts === 'undefined') return;

        const chartData = <?= json_encode($chartData, JSON_UNESCAPED_UNICODE) ?>;
        const option = {
            tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
            grid: { left: '3%', right: '4%', bottom: '10%', containLabel: true },
            xAxis: {
                type: 'category',
                data: chartData.map(d => d.name),
                axisLabel: { interval: 0, rotate: 15 }
            },
            yAxis: { type: 'value' },
            series: [{
                name: 'Giá trị',
                type: 'bar',
                data: chartData.map(d => ({ value: d.value, itemStyle: { color: d.color } }))
            }]
        };

        const myChart = echarts.getInstanceByDom(el) || echarts.init(el);
        myChart.setOption(option);
        myChart.resize();
    })();
</script>