<?php

use app\widgets\crud\CrudAsset;
use app\widgets\echarts\EChartAsset;
use yii\bootstrap5\Modal;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\helpers\Html;
use app\modules\services\AuthService;
use app\modules\commons\models\Phuongxa;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\NenDat;
use app\modules\services\DanhmucServices;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel app\modules\quanly\models\DuanDtcSearch */
/* @var $dataProvider2 yii\data\ArrayDataProvider */
/* @var $searchModelDot app\modules\quanly\models\DotDangkySearch */
/* @var $searchDot string */
/* @var $totalNhucauCanho float */
/* @var $totalNhucauNendat float */
/* @var $totalCanhoPhucvu int */
/* @var $totalNendatPhucvu int */
/* @var $totalCanhoDachon int */
/* @var $totalNendatDachon int */
/* @var $chartDataByWard array */
/* @var $dataProviderChungCu yii\data\ActiveDataProvider */
/* @var $searchModelChungCu app\modules\quanly\models\ChungCuSearch */
/* @var $searchChungCu string */
/* @var $dataProviderKhuTdc yii\data\ActiveDataProvider */
/* @var $searchModelKhuTdc app\modules\quanly\models\KhuTdcSearch */
/* @var $searchKhuTdc string */

$this->title = (isset($const['title'])) ? $const['title'] : 'Phường xã';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);
EChartAsset::register($this);

$userPhuongId = AuthService::getPhuongxaId();
$phuongId = $userPhuongId ? $userPhuongId : Yii::$app->request->get('phuongxa_id');

$searchDot = $searchDot ?? Yii::$app->request->get('search_dot', '');
$searchChungCu = $searchChungCu ?? Yii::$app->request->get('search_chungcu', '');
$searchKhuTdc = $searchKhuTdc ?? Yii::$app->request->get('search_khutdc', '');

$tenPhuong = 'Tổng hợp'; // Giá trị mặc định cho Admin hoặc khi không có ID
if ($phuongId && ($modelPhuong = Phuongxa::findOne($phuongId))) {
    $tenPhuong = $modelPhuong->ten;
}

$totalCanhoChuachon = max(0, $totalCanhoPhucvu - $totalCanhoDachon);
$totalNendatChuachon = max(0, $totalNendatPhucvu - $totalNendatDachon);

$queryCanHo = CanHo::find()->alias('t')->where(['t.status' => 1]);
$queryNenDat = NenDat::find()->alias('t')->where(['t.status' => 1])->andWhere(['is not', 't.tiendo_id', null]);

if ($phuongId) {
    $queryCanHo->innerJoin('chung_cu', 'chung_cu.id = t.chungcu_id')->andWhere(['chung_cu.phuongxa_id' => $phuongId, 'chung_cu.status' => 1]);
    $queryNenDat->innerJoin('khu_tdc', 'khu_tdc.id = t.khu_tdc_id')->andWhere(['khu_tdc.phuongxa_id' => $phuongId, 'khu_tdc.status' => 1]);
}

// Tổng số chung cư / khu TĐC (không tính điều kiện tìm kiếm của grid)
$countChungCu = ChungCu::find()->where(['status' => 1])->andFilterWhere(['phuongxa_id' => $phuongId ?: null])->count();
$countKhuTdc = KhuTdc::find()->where(['status' => 1])->andFilterWhere(['phuongxa_id' => $phuongId ?: null])->count();

// Đếm căn hộ / nền đất theo tiến độ bằng 1 query GROUP BY
$canHoByTiendo = [];
foreach ($queryCanHo->select(['t.tiendo_id', 'cnt' => 'COUNT(*)'])->groupBy('t.tiendo_id')->asArray()->all() as $r) {
    $tid = $r['tiendo_id'] !== null ? (int)$r['tiendo_id'] : 0;
    $canHoByTiendo[$tid] = (int)$r['cnt'];
}
$countCanHo = array_sum($canHoByTiendo);
$countCanHoDaBanGiao = (int) ($canHoByTiendo[2] ?? 0);
$countCanHoChuaBoTri = (int) ($canHoByTiendo[1] ?? 0);
$countCanHoDaBoTri = (int) ($canHoByTiendo[3] ?? 0);

$nenDatByTiendo = [];
foreach ($queryNenDat->select(['t.tiendo_id', 'cnt' => 'COUNT(*)'])->groupBy('t.tiendo_id')->asArray()->all() as $r) {
    $tid = $r['tiendo_id'] !== null ? (int)$r['tiendo_id'] : 0;
    $nenDatByTiendo[$tid] = (int)$r['cnt'];
}
$countNenDat = array_sum($nenDatByTiendo);
$countNenDatDaBanGiao = (int) ($nenDatByTiendo[2] ?? 0);
$countNenDatChuaBoTri = (int) ($nenDatByTiendo[1] ?? 0);
$countNenDatDaBoTri = (int) ($nenDatByTiendo[3] ?? 0);
?>

<div class="block block-themed">
    <div class="block-header bg-info">
        <h3 class="block-title"><?= Html::encode($this->title) ?></h3>
    </div>
    <div class="block-content bg-light">
        <div class="row mb-4">
            <div class="col-lg-12">
                <?php if ($userPhuongId): ?>
                    <h2 class="mb-4"><?= Html::encode($tenPhuong) ?></h2>
                <?php else: ?>
                    <form method="get" action="<?= Url::to(['index']) ?>" class="d-flex align-items-center mb-4" style="max-width: 500px;">
                        <h2 class="mb-0 me-3 text-nowrap">Địa bàn:</h2>
                        <?php
                            $danhmuc = DanhmucServices::getDanhmuc();
                            $phuongxaList = ArrayHelper::map($danhmuc['phuongxa'] ?? [], 'id', 'ten');
                        ?>
                        <div class="flex-grow-1">
                            <?= \kartik\select2\Select2::widget([
                                'name' => 'phuongxa_id',
                                'value' => $phuongId,
                                'data' => $phuongxaList,
                                'options' => [
                                    'placeholder' => '--- Tổng hợp (Tất cả phường/xã) ---',
                                    'onchange' => 'this.form.submit()'
                                ],
                                'pluginOptions' => [
                                    'allowClear' => true,
                                ],
                            ]) ?>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

            <!-- Chart Summary -->

                <?php if (empty($phuongId) && !empty($chartDataByWard)): ?>
                    <div class="row mb-4">
                        <div class="col-lg-3">
                            <div class="row mb-3">
                                
                                <div class="col-md-12">
                                    <div class="d-flex flex-column gap-3 h-100">
                                        <div class="stat-card-modern stat-green">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-map-marked-alt"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label">Tổng Căn hộ đã phân bổ</div>
                                                <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoPhucvu, 0)) ?></div>
                                            </div>
                                        </div>

                                        <div class="stat-card-modern stat-green flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-check-circle"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Tổng căn hộ đã chọn</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoDachon, 0)) ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="stat-card-modern stat-red flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-clock"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Tổng căn hộ chưa chọn</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoChuachon, 0)) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-9">
                            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 15px;">
                                <h5 style="margin: 0 0 15px 0;">Căn hộ TĐC theo Phường/Xã</h5>
                                <div id="chart-canho-ward" class="chart-container" style="min-height: 250px;"></div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="row mb-3">
                                
                                <div class="col-md-12">
                                    <div class="d-flex flex-column gap-3 h-100">
                                        <div class="stat-card-modern stat-green">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-map-marked-alt"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label">Tổng Nền đất đã phân bổ</div>
                                                <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatPhucvu, 0)) ?></div>
                                            </div>
                                        </div>

                                        <div class="stat-card-modern stat-green flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-check-circle"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Tổng nền đất đã chọn</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatDachon, 0)) ?></div>
                                            </div>
                                        </div>
                                    
                                        <div class="stat-card-modern stat-red flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-clock"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Tổng nền đất chưa chọn</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatChuachon, 0)) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-9">
                            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                                <h5 style="margin: 0 0 15px 0;">Nền đất TĐC theo Phường/Xã</h5>
                                <div id="chart-nendat-ward" class="chart-container" style="min-height: 250px;"></div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                     <!-- General Info Row -->
                    <div class="row g-3 mt-3 mb-4">

                        <div class="col-md-3">
                            <a href="<?= Url::to($phuongId ? ['/quanly/chung-cu/index', 'ChungCuSearch[phuongxa_id]' => $phuongId] : ['/quanly/chung-cu/index']) ?>" target="_blank" class="text-decoration-none h-100">
                                <div class="stat-card-modern stat-blue">
                                    <div class="stat-icon">
                                        <i class="fa fa-city"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-label">Tổng số Chung cư</div>
                                        <div class="stat-value"><?= number_format($countChungCu) ?></div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href="<?= Url::to($phuongId ? ['/quanly/can-ho/index', 'CanHoSearch[phuongxa_id]' => $phuongId] : ['/quanly/can-ho/index']) ?>" target="_blank" class="text-decoration-none h-100">

                                <div class="stat-card-modern stat-indigo">
                                <div class="stat-icon">
                                    <i class="fa fa-home"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label">Tổng số Căn hộ</div>
                                    <div class="stat-value"><?= number_format($countCanHo) ?></div>
                                </div>
                            </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href="#?" class="text-decoration-none h-100">

                                <div class="stat-card-modern stat-orange">
                                <div class="stat-icon">
                                    <i class="fa fa-square"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label">Tổng căn hộ Trống</div>
                                    <div class="stat-value"><?= number_format($countCanHoDaBoTri + $countCanHoChuaBoTri) ?></div>
                                </div>
                            </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <div class="d-flex flex-column gap-3 h-100">
                                <a href="<?= Url::to($phuongId ? ['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 3, 'CanHoSearch[phuongxa_id]' => $phuongId] : ['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 3]) ?>" target="_blank" class="text-decoration-none flex-fill">
                                    <div class="stat-card-modern stat-green flex-fill">
                                        <div class="stat-icon" style="font-size: 1.2rem;">
                                            <i class="fa fa-file-signature"></i>
                                        </div>
                                        <div class="stat-content">
                                            <div class="stat-label" style="font-size: 0.85rem;">Đã ban hành QĐ bố trí</div>
                                            <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($countCanHoDaBoTri) ?></div>
                                        </div>
                                    </div>
                                </a>
                                <a href="<?= Url::to($phuongId ? ['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 1, 'CanHoSearch[phuongxa_id]' => $phuongId] : ['/quanly/can-ho/index', 'CanHoSearch[tiendo_id]' => 1]) ?>" target="_blank" class="text-decoration-none flex-fill">
                                    <div class="stat-card-modern stat-red flex-fill">
                                        <div class="stat-icon" style="font-size: 1.2rem;">
                                            <i class="fa fa-exclamation-triangle"></i>
                                        </div>
                                        <div class="stat-content">
                                            <div class="stat-label" style="font-size: 0.85rem;">Chưa ban hành QĐ bố trí</div>
                                            <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($countCanHoChuaBoTri) ?></div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-3 mb-4">

                            <div class="col-md-3">
                                <a href="<?= Url::to($phuongId ? ['/quanly/khu-tdc/index', 'KhuTdcSearch[phuongxa_id]' => $phuongId] : ['/quanly/khu-tdc/index']) ?>" target="_blank" class="text-decoration-none h-100">
                                    <div class="stat-card-modern stat-blue">
                                        <div class="stat-icon">
                                            <i class="fa fa-map-marked-alt"></i>
                                        </div>
                                        <div class="stat-content">
                                            <div class="stat-label">Tổng số Khu TĐC</div>
                                            <div class="stat-value"><?= number_format($countKhuTdc) ?></div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-3">
                                <a href="<?= Url::to($phuongId ? ['/quanly/nen-dat/index', 'NenDatSearch[phuongxa_id]' => $phuongId] : ['/quanly/nen-dat/index']) ?>" target="_blank" class="text-decoration-none h-100">

                                    <div class="stat-card-modern stat-indigo">
                                    <div class="stat-icon">
                                        <i class="fa fa-vector-square"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-label">Tổng nền đất</div>
                                        <div class="stat-value"><?= number_format($countNenDat) ?></div>
                                    </div>
                                </div>
                                </a>
                            </div>

                            <div class="col-md-3">
                                <a href="#?" class="text-decoration-none h-100">

                                    <div class="stat-card-modern stat-orange">
                                    <div class="stat-icon">
                                        <i class="fa fa-square"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-label">Tổng nền đất trống</div>
                                        <div class="stat-value"><?= number_format($countNenDatDaBoTri + $countNenDatChuaBoTri) ?></div>
                                    </div>
                                </div>
                                </a>
                            </div>

                            <div class="col-md-3">
                                <div class="d-flex flex-column gap-3 h-100">
                                    <a href="<?= Url::to($phuongId ? ['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 3, 'NenDatSearch[phuongxa_id]' => $phuongId] : ['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 3]) ?>" target="_blank" class="text-decoration-none flex-fill">
                                        <div class="stat-card-modern stat-green flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-file-signature"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Đã ban hành QĐ bố trí</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($countNenDatDaBoTri) ?></div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="<?= Url::to($phuongId ? ['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 1, 'NenDatSearch[phuongxa_id]' => $phuongId] : ['/quanly/nen-dat/index', 'NenDatSearch[tiendo_id]' => 1]) ?>" target="_blank" class="text-decoration-none flex-fill">
                                        <div class="stat-card-modern stat-red flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-exclamation-triangle"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Chưa ban hành QĐ bố trí</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= number_format($countNenDatChuaBoTri) ?></div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                    </div>
                     <!-- End General Info Row -->
                    <div class="row mb-4">
                        <div class="col-lg-6">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="stat-card-modern stat-green">
                                        <div class="stat-icon" style="font-size: 1.2rem;">
                                            <i class="fa fa-map-marked-alt"></i>
                                        </div>
                                        <div class="stat-content">
                                            <div class="stat-label">Tổng Căn hộ đã phân bổ</div>
                                            <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoPhucvu, 0)) ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-column gap-3 h-100">
                                        <div class="stat-card-modern stat-green flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-check-circle"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Tổng căn hộ đã chọn</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoDachon, 0)) ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="stat-card-modern stat-red flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-clock"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Tổng căn hộ chưa chọn</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalCanhoChuachon, 0)) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="stat-card-modern stat-green">
                                        <div class="stat-icon" style="font-size: 1.2rem;">
                                            <i class="fa fa-map-marked-alt"></i>
                                        </div>
                                        <div class="stat-content">
                                            <div class="stat-label">Tổng Nền đất đã phân bổ</div>
                                            <div class="stat-value"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatPhucvu, 0)) ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-column gap-3 h-100">
                                        <div class="stat-card-modern stat-green flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-check-circle"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Tổng nền đất đã chọn</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatDachon, 0)) ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="stat-card-modern stat-red flex-fill">
                                            <div class="stat-icon" style="font-size: 1.2rem;">
                                                <i class="fa fa-clock"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="stat-label" style="font-size: 0.85rem;">Tổng nền đất chưa chọn</div>
                                                <div class="stat-value" style="font-size: 1.2rem;"><?= Html::encode(\Yii::$app->formatter->asDecimal($totalNendatChuachon, 0)) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        
                        <div class="col-lg-6">
                            <div style="background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                                <h4 style="margin: 0 0 15px 0; text-align: center;">Biểu đồ so sánh Nhu cầu dự kiến và Khả năng phân bổ TĐC</h5>
                                <div id="duan-dtc-chart-4metrics" class="chart-container" style="min-height: 320px;"></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

        <div class="duan-list-index">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'filterUrl' => Url::current(['page' => null]),
                'columns' => require(__DIR__ . '/_columns1.php'),
                'striped' => true,
                'condensed' => true,
                'responsive' => false,
                'panelPrefix' => 'block ',
                'panel' => [
                    'type' => ' block-themed',
                    'headingOptions' => ['class' => 'block-header d-block'],
                    'heading' => '<i class="fa fa-list"></i> ' .  'Danh sách dự án có nhu cầu tái định cư',
                    'footerOptions' => ['class' => 'ps-4 pb-3'],
                    'before' => '<span class="me-3"><i class="fa fa-square me-1" style="color: #fd7e14;"></i>Chưa có đợt đăng ký</span>'
                        . '<span><i class="fa fa-square me-1 text-primary"></i>Đã có đợt đăng ký</span>',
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

        <div class="dangky-list-index mb-4" id="section-dangky">
            <?= GridView::widget([
                'id' => 'grid-dot-dangky',
                'dataProvider' => $dataProvider2,
                'filterModel' => $searchModelDot,
                'filterUrl' => Url::current(['page-dot' => null]),
                'pjax' => true,
                'pjaxSettings' => [
                    'neverTimeout' => true,
                    'options' => [
                        'id' => 'pjax-dot-dangky',
                        'enablePushState' => false,
                    ],
                ],
                'columns' => require(__DIR__ . '/_columns2.php'),
                'striped' => true,
                'condensed' => true,
                'responsive' => false,
                'panelPrefix' => 'block ',
                'panel' => [
                    'type' => ' block-themed',
                    'headingOptions' => ['class' => 'block-header d-block'],
                    'heading' => '<i class="fa fa-list me-2"></i> ' .  'Danh sách đợt đăng ký tái định cư (' . number_format($dataProvider2->getTotalCount()) . ')',
                    'footerOptions' => ['class' => 'ps-4 pb-3'],
                    'before' => '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-1">' .
                        '<form method="get" action="' . Url::to(['index', '#' => 'section-dangky']) . '" class="search-form-ajax search-form-dot d-flex align-items-center gap-2 mb-0">' .
                            ($phuongId ? Html::hiddenInput('phuongxa_id', $phuongId) : '') .
                            (!empty($searchChungCu) ? Html::hiddenInput('search_chungcu', $searchChungCu) : '') .
                            (!empty($searchKhuTdc) ? Html::hiddenInput('search_khutdc', $searchKhuTdc) : '') .
                            '<div class="input-group input-group-sm" style="min-width: 300px; max-width: 440px;">' .
                                '<span class="input-group-text bg-white text-muted"><i class="fa fa-search"></i></span>' .
                                Html::textInput('search_dot', $searchDot, [
                                    'class' => 'form-control',
                                    'placeholder' => 'Tìm tên đợt, tên dự án...',
                                    'autocomplete' => 'off',
                                ]) .
                                (!empty($searchDot) ? Html::a('<i class="fa fa-times"></i>', Url::to(['index', 'phuongxa_id' => $phuongId, '#' => 'section-dangky']), [
                                    'class' => 'btn btn-outline-secondary btn-reset-search',
                                    'title' => 'Xóa tìm kiếm'
                                ]) : '') .
                                '<button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i> Tìm kiếm</button>' .
                            '</div>' .
                            (!empty($searchDot) ? '<span class="badge bg-info text-dark"><i class="fa fa-filter me-1"></i> Đang lọc: "' . Html::encode($searchDot) . '"</span>' : '') .
                        '</form>' .
                        '<div class="text-muted small">' .
                            'Tổng số: <strong>' . number_format($dataProvider2->getTotalCount()) . '</strong> đợt' .
                        '</div>' .
                    '</div>'
                ]
            ]) ?>
        </div>

        <div class="row mb-4">
                <div class="col-lg-6"> 
                    <div class="chungcu-list-index mb-4" id="section-chungcu">
                        <?= GridView::widget([
                            'id' => 'grid-chungcu',
                            'dataProvider' => $dataProviderChungCu,
                            'filterModel' => $searchModelChungCu,
                            'filterUrl' => Url::current(['page-cc' => null]),
                            'pjax' => true,
                            'pjaxSettings' => [
                                'neverTimeout' => true,
                                'options' => [
                                    'id' => 'pjax-chungcu',
                                    'enablePushState' => false,
                                ],
                            ],
                            'columns' => [
                                ['class' => 'kartik\grid\SerialColumn'],
                                [
                                    'attribute' => 'ten_chungcu',
                                    'label' => 'Tên Chung cư',
                                ],
                                [
                                    'attribute' => 'diachi',
                                    'label' => 'Địa chỉ',
                                ],
                                [
                                    'label' => 'Tổng số căn',
                                    'hAlign' => 'center',
                                    'filter' => false,
                                    'value' => function ($model) use ($canhoStatsByChungCu) {
                                        return (int) ($canhoStatsByChungCu[$model->id]['tong'] ?? 0);
                                    }
                                ],
                                [
                                    'label' => 'Còn trống',
                                    'hAlign' => 'center',
                                    'filter' => false,
                                    'value' => function ($model) use ($canhoStatsByChungCu) {
                                        return (int) ($canhoStatsByChungCu[$model->id]['con_trong'] ?? 0);
                                    }
                                ],
                                [
                                    'class' => 'kartik\grid\ActionColumn',
                                    'template' => '{view}',
                                    'width' => '100px',
                                    'buttons' => [
                                        'view' => function ($url, $model) {
                                            return Html::a('<i class="fa fa-eye"></i>', ['/quanly/chung-cu/view', 'id' => $model->id], [
                                                'class' => 'btn btn-sm btn-info',
                                                'title' => 'Xem chi tiết',
                                                'target' => '_blank',
                                                'data-pjax' => 0
                                            ]);
                                        }
                                    ]
                                ]
                            ],
                            'striped' => true,
                            'condensed' => true,
                            'responsive' => false,
                            'panelPrefix' => 'block ',
                            'panel' => [
                                'type' => ' block-themed',
                                'headingOptions' => ['class' => 'block-header d-block bg-primary-dark'],
                                'heading' => '<i class="fa fa-building me-2"></i> Danh sách Chung cư (' . number_format($dataProviderChungCu->getTotalCount()) . ')',
                                'footerOptions' => ['class' => 'ps-4 pb-3'],
                                'before' => '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-1">' .
                                    '<form method="get" action="' . Url::to(['index', '#' => 'section-chungcu']) . '" class="search-form-ajax search-form-cc d-flex align-items-center gap-2 mb-0 w-100">' .
                                        ($phuongId ? Html::hiddenInput('phuongxa_id', $phuongId) : '') .
                                        (!empty($searchDot) ? Html::hiddenInput('search_dot', $searchDot) : '') .
                                        (!empty($searchKhuTdc) ? Html::hiddenInput('search_khutdc', $searchKhuTdc) : '') .
                                        '<div class="input-group input-group-sm flex-grow-1">' .
                                            '<span class="input-group-text bg-white text-muted"><i class="fa fa-search"></i></span>' .
                                            Html::textInput('search_chungcu', $searchChungCu, [
                                                'class' => 'form-control',
                                                'placeholder' => 'Tìm tên chung cư, địa chỉ...',
                                                'autocomplete' => 'off',
                                            ]) .
                                            (!empty($searchChungCu) ? Html::a('<i class="fa fa-times"></i>', Url::to(['index', 'phuongxa_id' => $phuongId, '#' => 'section-chungcu']), [
                                                'class' => 'btn btn-outline-secondary btn-reset-search',
                                                'title' => 'Xóa tìm kiếm'
                                            ]) : '') .
                                            '<button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i> Tìm</button>' .
                                        '</div>' .
                                    '</form>' .
                                '</div>'
                            ]
                        ]) ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="khutdc-list-index mb-4" id="section-khutdc">
                        <?= GridView::widget([
                            'id' => 'grid-khutdc',
                            'dataProvider' => $dataProviderKhuTdc,
                            'filterModel' => $searchModelKhuTdc,
                            'filterUrl' => Url::current(['page-ktdc' => null]),
                            'pjax' => true,
                            'pjaxSettings' => [
                                'neverTimeout' => true,
                                'options' => [
                                    'id' => 'pjax-khutdc',
                                    'enablePushState' => false,
                                ],
                            ],
                            'columns' => [
                                ['class' => 'kartik\grid\SerialColumn'],
                                [
                                    'attribute' => 'ten_khu',
                                    'label' => 'Tên Khu hạ tầng kỹ thuật',
                                ],
                                [
                                    'attribute' => 'diachi',
                                    'label' => 'Địa chỉ',
                                ],
                                [
                                    'label' => 'Tổng số nền',
                                    'hAlign' => 'center',
                                    'filter' => false,
                                    'value' => function ($model) use ($nendatStatsByKhuTdc) {
                                        return (int) ($nendatStatsByKhuTdc[$model->id]['tong'] ?? 0);
                                    }
                                ],
                                [
                                    'label' => 'Còn trống',
                                    'hAlign' => 'center',
                                    'filter' => false,
                                    'value' => function ($model) use ($nendatStatsByKhuTdc) {
                                        return (int) ($nendatStatsByKhuTdc[$model->id]['con_trong'] ?? 0);
                                    }
                                ],
                                [
                                    'class' => 'kartik\grid\ActionColumn',
                                    'template' => '{view}',
                                    'width' => '100px',
                                    'buttons' => [
                                        'view' => function ($url, $model) {
                                            return Html::a('<i class="fa fa-eye"></i>', ['/quanly/khu-tdc/view', 'id' => $model->id], [
                                                'class' => 'btn btn-sm btn-info',
                                                'title' => 'Xem chi tiết',
                                                'target' => '_blank',
                                                'data-pjax' => 0
                                            ]);
                                        }
                                    ]
                                ]
                            ],
                            'striped' => true,
                            'condensed' => true,
                            'responsive' => false,
                            'panelPrefix' => 'block ',
                            'panel' => [
                                'type' => ' block-themed',
                                'headingOptions' => ['class' => 'block-header d-block bg-warning'],
                                'heading' => '<i class="fa fa-map me-2"></i> Danh sách Khu hạ tầng kỹ thuật (' . number_format($dataProviderKhuTdc->getTotalCount()) . ')',
                                'footerOptions' => ['class' => 'ps-4 pb-3'],
                                'before' => '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-1">' .
                                    '<form method="get" action="' . Url::to(['index', '#' => 'section-khutdc']) . '" class="search-form-ajax search-form-ktdc d-flex align-items-center gap-2 mb-0 w-100">' .
                                        ($phuongId ? Html::hiddenInput('phuongxa_id', $phuongId) : '') .
                                        (!empty($searchDot) ? Html::hiddenInput('search_dot', $searchDot) : '') .
                                        (!empty($searchChungCu) ? Html::hiddenInput('search_chungcu', $searchChungCu) : '') .
                                        '<div class="input-group input-group-sm flex-grow-1">' .
                                            '<span class="input-group-text bg-white text-muted"><i class="fa fa-search"></i></span>' .
                                            Html::textInput('search_khutdc', $searchKhuTdc, [
                                                'class' => 'form-control',
                                                'placeholder' => 'Tìm tên khu TĐC, địa chỉ...',
                                                'autocomplete' => 'off',
                                            ]) .
                                            (!empty($searchKhuTdc) ? Html::a('<i class="fa fa-times"></i>', Url::to(['index', 'phuongxa_id' => $phuongId, '#' => 'section-khutdc']), [
                                                'class' => 'btn btn-outline-secondary btn-reset-search',
                                                'title' => 'Xóa tìm kiếm'
                                            ]) : '') .
                                            '<button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i> Tìm</button>' .
                                        '</div>' .
                                    '</form>' .
                                '</div>'
                            ]
                        ]) ?>
                    </div>
                </div>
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

$chartDataByWardJson = \yii\helpers\Json::encode($chartDataByWard ?? []);

$js = <<<JS
    const chartDataByWard = $chartDataByWardJson;
    
    if (chartDataByWard && chartDataByWard.length > 0 && !document.getElementById('duan-dtc-chart-4metrics')) {
        const wards = chartDataByWard.map(item => item.ten_phuong);
        
        const nhucauCanho = chartDataByWard.map(item => item.nhucau_canho);
        const dachonCanho = chartDataByWard.map(item => item.canho_dachon);
        const chuachonCanho = chartDataByWard.map(item => Math.max(0, item.canho_phucvu - item.canho_dachon));

        const nhucauNendat = chartDataByWard.map(item => item.nhucau_nendat);
        const dachonNendat = chartDataByWard.map(item => item.nendat_dachon);
        const chuachonNendat = chartDataByWard.map(item => Math.max(0, item.nendat_phucvu - item.nendat_dachon));

        const optionCanho = {
            tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
            legend: { data: ['Nhu cầu', 'Đã chọn', 'Chưa chọn'], bottom: 0, textStyle: { fontSize: 16 } },
            grid: { left: '3%', right: '4%', bottom: '25%', containLabel: true },
            dataZoom: [
                {
                    type: 'slider',
                    show: true,
                    xAxisIndex: [0],
                    bottom: 30,
                    start: 0,
                    end: 20
                },
                {
                    type: 'inside',
                    xAxisIndex: [0],
                    start: 0,
                    end: 20
                }
            ],
            xAxis: { type: 'category', data: wards, axisLabel: { interval: 0, rotate: 15, fontSize: 16 } },
            yAxis: { type: 'value', axisLabel: { fontSize: 16 } },
            series: [
                { name: 'Nhu cầu', type: 'bar', barGap: '10%', itemStyle: { color: '#2a5298' }, data: nhucauCanho },
                { name: 'Đã chọn', type: 'bar', stack: 'PhanBo', itemStyle: { color: '#d9534f' }, data: dachonCanho },
                { name: 'Chưa chọn', type: 'bar', stack: 'PhanBo', itemStyle: { color: '#4CAF50' }, data: chuachonCanho }
            ]
        };

        const optionNendat = {
            tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
            legend: { data: ['Nhu cầu', 'Đã chọn', 'Chưa chọn'], bottom: 0, textStyle: { fontSize: 16 }},
            grid: { left: '3%', right: '4%', bottom: '25%', containLabel: true },
            dataZoom: [
                {
                    type: 'slider',
                    show: true,
                    xAxisIndex: [0],
                    bottom: 30,
                    start: 0,
                    end: 15
                },
                {
                    type: 'inside',
                    xAxisIndex: [0],
                    start: 0,
                    end: 15
                }
            ],
            xAxis: { type: 'category', data: wards, axisLabel: { interval: 0, rotate: 15, fontSize: 16 } },
            yAxis: { type: 'value', axisLabel: { fontSize: 16 } },
            series: [
                { name: 'Nhu cầu', type: 'bar', barGap: '10%', itemStyle: { color: '#2a5298' }, data: nhucauNendat },
                { name: 'Đã chọn', type: 'bar', stack: 'PhanBo', itemStyle: { color: '#d9534f' }, data: dachonNendat },
                { name: 'Chưa chọn', type: 'bar', stack: 'PhanBo', itemStyle: { color: '#4CAF50' }, data: chuachonNendat }
            ]
        };

        const elCanho = document.getElementById('chart-canho-ward');
        if (elCanho && typeof echarts !== 'undefined') {
            const chartCanho = echarts.getInstanceByDom(elCanho) || echarts.init(elCanho);
            chartCanho.setOption(optionCanho);
            window.addEventListener('resize', function() { chartCanho.resize(); });
        }
        
        const elNendat = document.getElementById('chart-nendat-ward');
        if (elNendat && typeof echarts !== 'undefined') {
            const chartNendat = echarts.getInstanceByDom(elNendat) || echarts.init(elNendat);
            chartNendat.setOption(optionNendat);
            window.addEventListener('resize', function() { chartNendat.resize(); });
        }
    }

    const el = document.getElementById('duan-dtc-chart-4metrics');
    if (el && typeof echarts !== 'undefined') {
        const option = {
            tooltip: { trigger: 'axis', axisPointer: { type: 'shadow' } },
            legend: {
                data: ['Nhu cầu dự kiến', 'Đã chọn', 'Chưa chọn'],
                bottom: 0, textStyle: { fontSize: 16 }
            },
            grid: { left: '3%', right: '4%', bottom: '15%', containLabel: true },
            xAxis: {
                type: 'category',
                data: ['Căn hộ', 'Nền đất'],
                axisLabel: { fontSize: 16, fontWeight: 'bold' }
            },
            yAxis: { type: 'value', axisLabel: { fontSize: 16 } },
            series: [
                {
                    name: 'Nhu cầu dự kiến',
                    type: 'bar',
                    barGap: '10%',
                    itemStyle: { color: '#2a5298' }, // Xanh dương
                    label: { show: true, position: 'top', fontSize: 16 },
                    data: [$nhucauCanho, $nhucauNendat]
                },
                {
                    name: 'Đã chọn',
                    type: 'bar',
                    stack: 'PhanBo',
                    itemStyle: { color: '#d9534f' },
                    label: { show: true, position: 'inside', fontSize: 16 },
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
                        fontWeight: 'bold',
                        fontSize: 16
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

    // Auto-scroll to target section on full page reload
    function scrollToSearchTarget() {
        var hash = window.location.hash;
        var target = null;
        if (hash && $(hash).length) {
            target = $(hash);
        } else {
            var params = new URLSearchParams(window.location.search);
            if (params.has('search_dot') || params.has('DotDangkySearch') || params.has('page-dot')) {
                target = $('#section-dangky');
            } else if (params.has('search_chungcu') || params.has('ChungCuSearch') || params.has('page-cc')) {
                target = $('#section-chungcu');
            } else if (params.has('search_khutdc') || params.has('KhuTdcSearch') || params.has('page-ktdc')) {
                target = $('#section-khutdc');
            }
        }

        if (target && target.length) {
            setTimeout(function() {
                $('html, body').animate({
                    scrollTop: Math.max(0, target.offset().top - 80)
                }, 350);
            }, 150);
        }
    }

    $(document).ready(function() {
        scrollToSearchTarget();
    });

    // Handle AJAX search without reloading the page
    $(document).on('submit', '.search-form-ajax', function(e) {
        e.preventDefault();
        var form = $(this);
        var targetId = 'pjax-dot-dangky';
        var hashTarget = 'section-dangky';
        if (form.hasClass('search-form-cc')) {
            targetId = 'pjax-chungcu';
            hashTarget = 'section-chungcu';
        } else if (form.hasClass('search-form-ktdc')) {
            targetId = 'pjax-khutdc';
            hashTarget = 'section-khutdc';
        }

        var actionUrl = form.attr('action') || window.location.href;
        var urlClean = actionUrl.split('#')[0];

        if (window.history && window.history.replaceState) {
            var newSearch = form.serialize();
            var newUrl = window.location.pathname + '?' + newSearch + '#' + hashTarget;
            window.history.replaceState(null, '', newUrl);
        }

        if (typeof $.pjax !== 'undefined') {
            $.pjax({
                url: urlClean,
                data: form.serialize(),
                container: '#' + targetId,
                push: false,
                replace: false,
                timeout: 8000,
                scrollTo: false
            });
        } else {
            form.off('submit').submit();
        }
    });

    // Handle AJAX reset button click
    $(document).on('click', '.search-form-ajax .btn-reset-search', function(e) {
        e.preventDefault();
        var link = $(this);
        var form = link.closest('.search-form-ajax');
        var targetId = 'pjax-dot-dangky';
        var hashTarget = 'section-dangky';
        if (form.hasClass('search-form-cc')) {
            targetId = 'pjax-chungcu';
            hashTarget = 'section-chungcu';
        } else if (form.hasClass('search-form-ktdc')) {
            targetId = 'pjax-khutdc';
            hashTarget = 'section-khutdc';
        }

        var targetUrl = link.attr('href') || window.location.href;
        var urlClean = targetUrl.split('#')[0];

        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', targetUrl);
        }

        if (typeof $.pjax !== 'undefined') {
            $.pjax({
                url: urlClean,
                container: '#' + targetId,
                push: false,
                replace: false,
                timeout: 8000,
                scrollTo: false
            });
        } else {
            window.location.href = targetUrl;
        }
    });
JS;
$this->registerJs($js);
?>