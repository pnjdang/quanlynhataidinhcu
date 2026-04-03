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
/* @var $totalCanhoDachon int */
/* @var $totalNendatDachon int */

$this->title = (isset($const['title'])) ? $const['title'] : 'Phường xã';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);
EChartAsset::register($this);

$phuongId = AuthService::getPhuongxaId();
$tenPhuong = 'Tổng hợp'; // Giá trị mặc định cho Admin hoặc khi không có ID
if ($phuongId && ($modelPhuong = Phuongxa::findOne($phuongId))) {
    $tenPhuong = $modelPhuong->ten;
}

$totalCanhoChuachon = max(0, $totalCanhoPhucvu - $totalCanhoDachon);
$totalNendatChuachon = max(0, $totalNendatPhucvu - $totalNendatDachon);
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
                        <a href="#?" class="text-decoration-none h-100">

                            <div class="stat-card-modern stat-green">
                            <div class="stat-content">
                                <div class="stat-label">Tổng Căn hộ đã phân bổ</div>
                                <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoPhucvu, 0)) ?></div>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex flex-column gap-3 h-100">
                            <a href="/quanly/can-ho/index?CanHoSearch%5Btiendo_id%5D=3" target="_blank" class="text-decoration-none flex-fill">
                                <div class="stat-card-modern stat-green flex-fill">
                                <div class="stat-icon" style="font-size: 1.2rem;">
                                    <i class="fa fa-check-circle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label" style="font-size: 0.85rem;">Tổng căn hộ đã chọn</div>
                                    <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoDachon, 0)) ?></div>
                                </div>
                            </div>
                            </a>
                            <a href="/quanly/can-ho/index?CanHoSearch%5Btiendo_id%5D=1" target="_blank" class="text-decoration-none flex-fill">
                                <div class="stat-card-modern stat-red flex-fill">
                                    <div class="stat-icon" style="font-size: 1.2rem;">
                                        <i class="fa fa-clock"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-label" style="font-size: 0.85rem;">Tổng căn hộ chưa chọn</div>
                                        <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoChuachon, 0)) ?></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="col">
                        <a href="#?" class="text-decoration-none h-100">

                            <div class="stat-card-modern stat-green">
                            <div class="stat-content">
                                <div class="stat-label">Tổng Nền đất đã phân bổ</div>
                                <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatPhucvu, 0)) ?></div>
                            </div>
                        </div>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex flex-column gap-3 h-100">
                            <a href="/quanly/nen-dat/index?NenDatSearch%5Btiendo_id%5D=3" target="_blank" class="text-decoration-none flex-fill">
                                <div class="stat-card-modern stat-green flex-fill">
                                <div class="stat-icon" style="font-size: 1.2rem;">
                                    <i class="fa fa-check-circle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label" style="font-size: 0.85rem;">Tổng nền đất đã chọn</div>
                                    <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatDachon, 0)) ?></div>
                                </div>
                            </div>
                            </a>
                            <a href="/quanly/nen-dat/index?NenDatSearch%5Btiendo_id%5D=1" target="_blank" class="text-decoration-none flex-fill">
                                <div class="stat-card-modern stat-red flex-fill">
                                    <div class="stat-icon" style="font-size: 1.2rem;">
                                        <i class="fa fa-clock"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-label" style="font-size: 0.85rem;">Tổng nền đất chưa chọn</div>
                                        <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatChuachon, 0)) ?></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Chart Summary -->
                <div class="row mb-4">
                    <div class="col-lg-12">
                        <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                            <h5 style="margin: 0 0 15px 0;">Biểu đồ so sánh Nhu cầu dự kiến và Khả năng phân bổ TĐC</h5>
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
$nhucauCanho = (float)$totalNhucauCanho;
$phucvuCanho = (float)$totalCanhoPhucvu;
$nhucauNendat = (float)$totalNhucauNendat;
$phucvuNendat = (float)$totalNendatPhucvu;
$dachonCanho = (float)$totalCanhoDachon;
$dachonNendat = (float)$totalNendatDachon;
$chuachonCanho = (float)$totalCanhoChuachon;
$chuachonNendat = (float)$totalNendatChuachon;

$js = <<<JS
    const el = document.getElementById('duan-dtc-chart-4metrics');
    if (el && typeof echarts !== 'undefined') {
        const option = {
            tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
            legend: {
                data: ['Nhu cầu dự kiến', 'Đã chọn', 'Chưa chọn'],
                bottom: 0
            },
            grid: { left: '3%', right: '4%', bottom: '15%', containLabel: true },
            xAxis: {
                type: 'category',
                data: ['Căn hộ', 'Nền đất'],
                axisLabel: { fontSize: 14, fontWeight: 'bold' }
            },
            yAxis: { type: 'value' },
            series: [
                {
                    name: 'Nhu cầu dự kiến',
                    type: 'bar',
                    barGap: '10%',
                    itemStyle: { color: '#2a5298' }, // Xanh dương
                    label: { show: true, position: 'top' },
                    data: [$nhucauCanho, $nhucauNendat]
                },
                {
                    name: 'Đã chọn',
                    type: 'bar',
                    stack: 'PhanBo',
                    itemStyle: { color: '#d9534f' },
                    label: { show: true, position: 'inside' },
                    data: [$dachonCanho, $dachonNendat]
                },
                {
                    name: 'Chưa chọn',
                    type: 'bar',
                    stack: 'PhanBo',
                    itemStyle: { color: '#4CAF50' },
                    label: { 
                        show: true, 
                        position: 'top',
                        formatter: function(params) {
                            return params.dataIndex === 0 ? $phucvuCanho : $phucvuNendat;
                        },
                        color: '#000',
                        fontWeight: 'bold'
                    },
                    data: [$chuachonCanho, $chuachonNendat]
                }
            ]
        };

        const myChart = echarts.getInstanceByDom(el) || echarts.init(el);
        myChart.setOption(option);
        
        window.addEventListener('resize', function() {
            myChart.resize();
        });
    }
JS;
$this->registerJs($js);
?>