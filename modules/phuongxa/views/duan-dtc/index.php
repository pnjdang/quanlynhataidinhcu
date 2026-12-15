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

        <?php
        $activeTab = $activeTab ?? 'dot';
        $countDotTab = (int) $dataProvider2->getTotalCount();
        $countChuaTaoTab = (int) $dataProvider->getTotalCount();
        ?>
        <!-- Khối gộp 2 Tab: Đợt đăng ký TĐC & Dự án chưa tạo đợt -->
        <div class="block block-rounded shadow-sm mb-4" id="section-dangky">
            <ul class="nav nav-tabs nav-tabs-block bg-body-light" id="duan-dot-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 fw-semibold <?= $activeTab === 'dot' ? 'active' : '' ?>"
                            id="tab-btn-dot"
                            data-bs-toggle="tab"
                            data-bs-target="#pane-dot"
                            data-tab-key="dot"
                            type="button"
                            role="tab"
                            aria-controls="pane-dot"
                            aria-selected="<?= $activeTab === 'dot' ? 'true' : 'false' ?>">
                        <i class="fa fa-clipboard-list me-2 text-primary"></i>
                        Đợt đăng ký tái định cư
                        <span class="badge bg-primary text-white ms-1"><?= number_format($countDotTab) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 fw-semibold <?= $activeTab === 'chua-tao' ? 'active' : '' ?>"
                            id="tab-btn-chua-tao"
                            data-bs-toggle="tab"
                            data-bs-target="#pane-chua-tao"
                            data-tab-key="chua-tao"
                            type="button"
                            role="tab"
                            aria-controls="pane-chua-tao"
                            aria-selected="<?= $activeTab === 'chua-tao' ? 'true' : 'false' ?>">
                        <i class="fa fa-folder-plus me-2 text-warning"></i>
                        Dự án chưa có đợt đăng ký
                        <span class="badge bg-warning text-dark ms-1"><?= number_format($countChuaTaoTab) ?></span>
                    </button>
                </li>
            </ul>

            <div class="block-content tab-content p-3">
                <!-- Tab 1: Danh sách đợt đăng ký tái định cư -->
                <div class="tab-pane fade <?= $activeTab === 'dot' ? 'show active' : '' ?>" id="pane-dot" role="tabpanel" aria-labelledby="tab-btn-dot">
                    <div class="dangky-list-index">
                        <?= GridView::widget([
                            'id' => 'grid-dot-dangky',
                            'dataProvider' => $dataProvider2,
                            'filterModel' => $searchModelDot,
                            'filterUrl' => Url::current(['page-dot' => null, 'tab' => 'dot']),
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
                                'type' => 'block-bordered mb-0',
                                'heading' => false,
                                'footerOptions' => ['class' => 'ps-3 pb-2'],
                                'before' => '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-1">' .
                                    '<form method="get" action="' . Url::to(['index', '#' => 'section-dangky']) . '" class="search-form-ajax search-form-dot d-flex align-items-center gap-2 mb-0">' .
                                        Html::hiddenInput('tab', 'dot') .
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
                                            (!empty($searchDot) ? Html::a('<i class="fa fa-times"></i>', Url::to(['index', 'tab' => 'dot', 'phuongxa_id' => $phuongId, '#' => 'section-dangky']), [
                                                'class' => 'btn btn-outline-secondary btn-reset-search',
                                                'title' => 'Xóa tìm kiếm'
                                            ]) : '') .
                                            '<button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i> Tìm kiếm</button>' .
                                        '</div>' .
                                        (!empty($searchDot) ? '<span class="badge bg-info text-white"><i class="fa fa-filter me-1"></i> Đang lọc: "' . Html::encode($searchDot) . '"</span>' : '') .
                                    '</form>' .
                                    '<div class="text-muted small">' .
                                        'Tổng số: <strong>' . number_format($countDotTab) . '</strong> đợt đang triển khai' .
                                    '</div>' .
                                '</div>'
                            ]
                        ]) ?>
                    </div>
                </div>

                <!-- Tab 2: Danh sách dự án chưa có đợt đăng ký -->
                <div class="tab-pane fade <?= $activeTab === 'chua-tao' ? 'show active' : '' ?>" id="pane-chua-tao" role="tabpanel" aria-labelledby="tab-btn-chua-tao">
                    <div class="duan-list-index">
                        <?= GridView::widget([
                            'id' => 'grid-duan-chuatao',
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'filterUrl' => Url::current(['page' => null, 'tab' => 'chua-tao']),
                            'pjax' => true,
                            'pjaxSettings' => [
                                'neverTimeout' => true,
                                'options' => [
                                    'id' => 'pjax-duan-chuatao',
                                    'enablePushState' => false,
                                ],
                            ],
                            'columns' => require(__DIR__ . '/_columns1.php'),
                            'striped' => true,
                            'condensed' => true,
                            'responsive' => false,
                            'panelPrefix' => 'block ',
                            'panel' => [
                                'type' => 'block-bordered mb-0',
                                'heading' => false,
                                'footerOptions' => ['class' => 'ps-3 pb-2'],
                                'before' => '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-1">' .
                                    '<div class="small text-muted">' .
                                        '<i class="fa fa-info-circle text-warning me-1"></i>' .
                                        'Danh sách các dự án đầu tư công có nhu cầu TĐC nhưng <strong>chưa khởi tạo đợt đăng ký</strong>. Bấm <strong>Tạo đợt đăng ký TĐC</strong> để bắt đầu.' .
                                    '</div>' .
                                    '<div class="text-muted small">' .
                                        'Tổng số: <strong>' . number_format($countChuaTaoTab) . '</strong> dự án chưa tạo đợt' .
                                    '</div>' .
                                '</div>',
                            ]
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <?php
        $activeFundTab = $activeFundTab ?? 'chungcu';
        $countChungCuTab = (int) $dataProviderChungCu->getTotalCount();
        $countKhuTdcTab = (int) $dataProviderKhuTdc->getTotalCount();
        ?>
        <!-- Khối gộp 2 Tab: Danh sách Chung cư & Danh sách Khu hạ tầng kỹ thuật -->
        <div class="block block-rounded shadow-sm mb-4" id="section-quynhadat">
            <ul class="nav nav-tabs nav-tabs-block bg-body-light" id="quynhadat-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 fw-semibold <?= $activeFundTab === 'chungcu' ? 'active' : '' ?>"
                            id="tab-btn-chungcu"
                            data-bs-toggle="tab"
                            data-bs-target="#pane-chungcu"
                            data-fund-tab="chungcu"
                            type="button"
                            role="tab"
                            aria-controls="pane-chungcu"
                            aria-selected="<?= $activeFundTab === 'chungcu' ? 'true' : 'false' ?>">
                        <i class="fa fa-building me-2 text-primary"></i>
                        Danh sách Chung cư
                        <span class="badge bg-primary text-white ms-1"><?= number_format($countChungCuTab) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 px-4 fw-semibold <?= $activeFundTab === 'khutdc' ? 'active' : '' ?>"
                            id="tab-btn-khutdc"
                            data-bs-toggle="tab"
                            data-bs-target="#pane-khutdc"
                            data-fund-tab="khutdc"
                            type="button"
                            role="tab"
                            aria-controls="pane-khutdc"
                            aria-selected="<?= $activeFundTab === 'khutdc' ? 'true' : 'false' ?>">
                        <i class="fa fa-map-marked-alt me-2 text-warning"></i>
                        Danh sách Khu hạ tầng kỹ thuật
                        <span class="badge bg-warning text-dark ms-1"><?= number_format($countKhuTdcTab) ?></span>
                    </button>
                </li>
            </ul>

            <div class="block-content tab-content p-3">
                <!-- Tab 1: Danh sách Chung cư -->
                <div class="tab-pane fade <?= $activeFundTab === 'chungcu' ? 'show active' : '' ?>" id="pane-chungcu" role="tabpanel" aria-labelledby="tab-btn-chungcu">
                    <div class="chungcu-list-index" id="section-chungcu">
                        <?= GridView::widget([
                            'id' => 'grid-chungcu',
                            'dataProvider' => $dataProviderChungCu,
                            'filterModel' => $searchModelChungCu,
                            'filterUrl' => Url::current(['page-cc' => null, 'fund_tab' => 'chungcu']),
                            'pjax' => true,
                            'pjaxSettings' => [
                                'neverTimeout' => true,
                                'options' => [
                                    'id' => 'pjax-chungcu',
                                    'enablePushState' => false,
                                ],
                            ],
                            'columns' => [
                                ['class' => 'kartik\grid\SerialColumn', 'width' => '45px'],
                                [
                                    'attribute' => 'ma_dinhdanh',
                                    'label' => 'Mã định danh',
                                    'hAlign' => 'center',
                                    'width' => '130px',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Mã ĐD...'],
                                    'value' => function ($model) {
                                        return $model->ma_dinhdanh ?: '-';
                                    },
                                ],
                                [
                                    'attribute' => 'ten_chungcu',
                                    'label' => 'Tên Chung cư & Địa chỉ',
                                    'format' => 'raw',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Tên hoặc địa chỉ...'],
                                    'value' => function ($model) {
                                        $title = Html::a(Html::encode($model->ten_chungcu ?: ('Chung cư #' . $model->id)), ['/quanly/chung-cu/view', 'id' => $model->id], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'class' => 'fw-semibold text-primary text-decoration-none',
                                        ]);
                                        $meta = [];
                                        if (!empty($model->block)) $meta[] = 'Khối: ' . Html::encode($model->block);
                                        if (!empty($model->sotang)) $meta[] = Html::encode($model->sotang) . ' tầng';
                                        $metaHtml = !empty($meta) ? ' <span class="badge bg-light text-secondary border ms-1 fw-normal">' . implode(' · ', $meta) . '</span>' : '';
                                        $dc = !empty($model->diachi) ? '<div class="small text-muted mt-1"><i class="fa fa-map-marker-alt me-1"></i>' . Html::encode($model->diachi) . '</div>' : '';
                                        return '<div>' . $title . $metaHtml . '</div>' . $dc;
                                    },
                                ],
                                [
                                    'label' => 'Phường/Xã',
                                    'hAlign' => 'center',
                                    'width' => '145px',
                                    'filter' => false,
                                    'value' => function ($model) {
                                        return $model->phuongxa ? $model->phuongxa->ten : '-';
                                    },
                                ],
                                [
                                    'attribute' => 'donvi_quanly',
                                    'label' => 'Đơn vị quản lý',
                                    'width' => '180px',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Đơn vị QL...'],
                                    'value' => function ($model) {
                                        return $model->donvi_quanly ?: '-';
                                    },
                                ],
                                [
                                    'label' => 'Tổng căn',
                                    'hAlign' => 'center',
                                    'width' => '90px',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) use ($canhoStatsByChungCu) {
                                        $val = (int) ($canhoStatsByChungCu[$model->id]['tong'] ?? 0);
                                        return Html::a('<strong>' . number_format($val) . '</strong>', ['/quanly/can-ho/index', 'CanHoSearch[chungcu_id]' => $model->id], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'class' => 'text-dark text-decoration-none',
                                            'title' => 'Xem tất cả căn hộ thuộc chung cư này',
                                        ]);
                                    },
                                ],
                                [
                                    'label' => 'Chưa bố trí',
                                    'hAlign' => 'center',
                                    'width' => '100px',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) use ($canhoStatsByChungCu) {
                                        $val = (int) ($canhoStatsByChungCu[$model->id]['chua_botri'] ?? 0);
                                        $cls = $val > 0 ? 'bg-danger text-white' : 'bg-light text-muted border';
                                        return Html::a('<span class="badge ' . $cls . ' px-2 py-1">' . number_format($val) . '</span>', ['/quanly/can-ho/index', 'CanHoSearch[chungcu_id]' => $model->id, 'CanHoSearch[tiendo_id]' => 1], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'title' => 'Xem căn hộ chưa bố trí (sẵn sàng chọn vào đợt)',
                                        ]);
                                    },
                                ],
                                [
                                    'label' => 'Đã có QĐ',
                                    'hAlign' => 'center',
                                    'width' => '95px',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) use ($canhoStatsByChungCu) {
                                        $val = (int) ($canhoStatsByChungCu[$model->id]['da_co_qd'] ?? 0);
                                        $cls = $val > 0 ? 'bg-primary text-white' : 'bg-light text-muted border';
                                        return Html::a('<span class="badge ' . $cls . ' px-2 py-1">' . number_format($val) . '</span>', ['/quanly/can-ho/index', 'CanHoSearch[chungcu_id]' => $model->id, 'CanHoSearch[tiendo_id]' => 3], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'title' => 'Xem căn hộ đã ban hành QĐ bố trí',
                                        ]);
                                    },
                                ],
                                [
                                    'label' => 'Đã bàn giao',
                                    'hAlign' => 'center',
                                    'width' => '100px',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) use ($canhoStatsByChungCu) {
                                        $val = (int) ($canhoStatsByChungCu[$model->id]['da_bangiao'] ?? 0);
                                        $cls = $val > 0 ? 'bg-success text-white' : 'bg-light text-muted border';
                                        return Html::a('<span class="badge ' . $cls . ' px-2 py-1">' . number_format($val) . '</span>', ['/quanly/can-ho/index', 'CanHoSearch[chungcu_id]' => $model->id, 'CanHoSearch[tiendo_id]' => 2], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'title' => 'Xem căn hộ đã bàn giao cho người dân',
                                        ]);
                                    },
                                ],
                                [
                                    'class' => 'kartik\grid\ActionColumn',
                                    'header' => 'Thao tác',
                                    'template' => '<div class="btn-group btn-group-sm" role="group">{view} {canho}</div>',
                                    'width' => '100px',
                                    'buttons' => [
                                        'view' => function ($url, $model) {
                                            return Html::a('<i class="fa fa-eye"></i>', ['/quanly/chung-cu/view', 'id' => $model->id], [
                                                'class' => 'btn btn-sm btn-info text-white',
                                                'title' => 'Xem chi tiết chung cư',
                                                'target' => '_blank',
                                                'data-pjax' => 0,
                                            ]);
                                        },
                                        'canho' => function ($url, $model) {
                                            return Html::a('<i class="fa fa-door-open"></i>', ['/quanly/can-ho/index', 'CanHoSearch[chungcu_id]' => $model->id], [
                                                'class' => 'btn btn-sm btn-outline-primary',
                                                'title' => 'Xem danh sách căn hộ thuộc chung cư',
                                                'target' => '_blank',
                                                'data-pjax' => 0,
                                            ]);
                                        },
                                    ],
                                ],
                            ],
                            'striped' => true,
                            'condensed' => true,
                            'responsive' => false,
                            'panelPrefix' => 'block ',
                            'panel' => [
                                'type' => 'block-bordered mb-0',
                                'heading' => false,
                                'footerOptions' => ['class' => 'ps-3 pb-2'],
                                'before' => '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-1">' .
                                    '<form method="get" action="' . Url::to(['index', '#' => 'section-quynhadat']) . '" class="search-form-ajax search-form-cc d-flex align-items-center gap-2 mb-0">' .
                                        Html::hiddenInput('fund_tab', 'chungcu') .
                                        ($phuongId ? Html::hiddenInput('phuongxa_id', $phuongId) : '') .
                                        (!empty($searchDot) ? Html::hiddenInput('search_dot', $searchDot) : '') .
                                        (!empty($searchKhuTdc) ? Html::hiddenInput('search_khutdc', $searchKhuTdc) : '') .
                                        '<div class="input-group input-group-sm" style="min-width: 300px; max-width: 440px;">' .
                                            '<span class="input-group-text bg-white text-muted"><i class="fa fa-search"></i></span>' .
                                            Html::textInput('search_chungcu', $searchChungCu, [
                                                'class' => 'form-control',
                                                'placeholder' => 'Tìm mã, tên chung cư, địa chỉ, đơn vị QL...',
                                                'autocomplete' => 'off',
                                            ]) .
                                            (!empty($searchChungCu) ? Html::a('<i class="fa fa-times"></i>', Url::to(['index', 'fund_tab' => 'chungcu', 'phuongxa_id' => $phuongId, '#' => 'section-quynhadat']), [
                                                'class' => 'btn btn-outline-secondary btn-reset-search',
                                                'title' => 'Xóa tìm kiếm',
                                            ]) : '') .
                                            '<button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i> Tìm</button>' .
                                        '</div>' .
                                    '</form>' .
                                    '<div class="text-muted small">Tổng số: <strong>' . number_format($countChungCuTab) . '</strong> chung cư</div>' .
                                '</div>',
                            ],
                        ]) ?>
                    </div>
                </div>

                <!-- Tab 2: Danh sách Khu hạ tầng kỹ thuật -->
                <div class="tab-pane fade <?= $activeFundTab === 'khutdc' ? 'show active' : '' ?>" id="pane-khutdc" role="tabpanel" aria-labelledby="tab-btn-khutdc">
                    <div class="khutdc-list-index" id="section-khutdc">
                        <?= GridView::widget([
                            'id' => 'grid-khutdc',
                            'dataProvider' => $dataProviderKhuTdc,
                            'filterModel' => $searchModelKhuTdc,
                            'filterUrl' => Url::current(['page-ktdc' => null, 'fund_tab' => 'khutdc']),
                            'pjax' => true,
                            'pjaxSettings' => [
                                'neverTimeout' => true,
                                'options' => [
                                    'id' => 'pjax-khutdc',
                                    'enablePushState' => false,
                                ],
                            ],
                            'columns' => [
                                ['class' => 'kartik\grid\SerialColumn', 'width' => '45px'],
                                [
                                    'attribute' => 'ma_dinhdanh',
                                    'label' => 'Mã định danh',
                                    'hAlign' => 'center',
                                    'width' => '130px',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Mã ĐD...'],
                                    'value' => function ($model) {
                                        return $model->ma_dinhdanh ?: '-';
                                    },
                                ],
                                [
                                    'attribute' => 'ten_khu',
                                    'label' => 'Tên Khu HTKT & Địa chỉ',
                                    'format' => 'raw',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Tên hoặc địa chỉ...'],
                                    'value' => function ($model) {
                                        $title = Html::a(Html::encode($model->ten_khu ?: ('Khu HTKT #' . $model->id)), ['/quanly/khu-tdc/view', 'id' => $model->id], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'class' => 'fw-semibold text-primary text-decoration-none',
                                        ]);
                                        $metaHtml = !empty($model->nam_bangiao) ? ' <span class="badge bg-light text-secondary border ms-1 fw-normal">Năm BG: ' . Html::encode($model->nam_bangiao) . '</span>' : '';
                                        $dc = !empty($model->diachi) ? '<div class="small text-muted mt-1"><i class="fa fa-map-marker-alt me-1"></i>' . Html::encode($model->diachi) . '</div>' : '';
                                        return '<div>' . $title . $metaHtml . '</div>' . $dc;
                                    },
                                ],
                                [
                                    'label' => 'Phường/Xã',
                                    'hAlign' => 'center',
                                    'width' => '145px',
                                    'filter' => false,
                                    'value' => function ($model) {
                                        return $model->phuongxa ? $model->phuongxa->ten : '-';
                                    },
                                ],
                                [
                                    'attribute' => 'donvi_quanly',
                                    'label' => 'Đơn vị quản lý',
                                    'width' => '180px',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Đơn vị QL...'],
                                    'value' => function ($model) {
                                        return $model->donvi_quanly ?: '-';
                                    },
                                ],
                                [
                                    'label' => 'Tổng nền',
                                    'hAlign' => 'center',
                                    'width' => '90px',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) use ($nendatStatsByKhuTdc) {
                                        $val = (int) ($nendatStatsByKhuTdc[$model->id]['tong'] ?? 0);
                                        return Html::a('<strong>' . number_format($val) . '</strong>', ['/quanly/nen-dat/index', 'NenDatSearch[khu_tdc_id]' => $model->id], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'class' => 'text-dark text-decoration-none',
                                            'title' => 'Xem tất cả nền đất thuộc khu HTKT này',
                                        ]);
                                    },
                                ],
                                [
                                    'label' => 'Chưa bố trí',
                                    'hAlign' => 'center',
                                    'width' => '100px',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) use ($nendatStatsByKhuTdc) {
                                        $val = (int) ($nendatStatsByKhuTdc[$model->id]['chua_botri'] ?? 0);
                                        $cls = $val > 0 ? 'bg-danger text-white' : 'bg-light text-muted border';
                                        return Html::a('<span class="badge ' . $cls . ' px-2 py-1">' . number_format($val) . '</span>', ['/quanly/nen-dat/index', 'NenDatSearch[khu_tdc_id]' => $model->id, 'NenDatSearch[tiendo_id]' => 1], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'title' => 'Xem nền đất chưa bố trí (sẵn sàng chọn vào đợt)',
                                        ]);
                                    },
                                ],
                                [
                                    'label' => 'Đã có QĐ',
                                    'hAlign' => 'center',
                                    'width' => '95px',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) use ($nendatStatsByKhuTdc) {
                                        $val = (int) ($nendatStatsByKhuTdc[$model->id]['da_co_qd'] ?? 0);
                                        $cls = $val > 0 ? 'bg-primary text-white' : 'bg-light text-muted border';
                                        return Html::a('<span class="badge ' . $cls . ' px-2 py-1">' . number_format($val) . '</span>', ['/quanly/nen-dat/index', 'NenDatSearch[khu_tdc_id]' => $model->id, 'NenDatSearch[tiendo_id]' => 3], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'title' => 'Xem nền đất đã ban hành QĐ bố trí',
                                        ]);
                                    },
                                ],
                                [
                                    'label' => 'Đã bàn giao',
                                    'hAlign' => 'center',
                                    'width' => '100px',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) use ($nendatStatsByKhuTdc) {
                                        $val = (int) ($nendatStatsByKhuTdc[$model->id]['da_bangiao'] ?? 0);
                                        $cls = $val > 0 ? 'bg-success text-white' : 'bg-light text-muted border';
                                        return Html::a('<span class="badge ' . $cls . ' px-2 py-1">' . number_format($val) . '</span>', ['/quanly/nen-dat/index', 'NenDatSearch[khu_tdc_id]' => $model->id, 'NenDatSearch[tiendo_id]' => 2], [
                                            'target' => '_blank',
                                            'data-pjax' => 0,
                                            'title' => 'Xem nền đất đã bàn giao cho người dân',
                                        ]);
                                    },
                                ],
                                [
                                    'class' => 'kartik\grid\ActionColumn',
                                    'header' => 'Thao tác',
                                    'template' => '<div class="btn-group btn-group-sm" role="group">{view} {nendat}</div>',
                                    'width' => '100px',
                                    'buttons' => [
                                        'view' => function ($url, $model) {
                                            return Html::a('<i class="fa fa-eye"></i>', ['/quanly/khu-tdc/view', 'id' => $model->id], [
                                                'class' => 'btn btn-sm btn-info text-white',
                                                'title' => 'Xem chi tiết khu HTKT',
                                                'target' => '_blank',
                                                'data-pjax' => 0,
                                            ]);
                                        },
                                        'nendat' => function ($url, $model) {
                                            return Html::a('<i class="fa fa-th-large"></i>', ['/quanly/nen-dat/index', 'NenDatSearch[khu_tdc_id]' => $model->id], [
                                                'class' => 'btn btn-sm btn-outline-success',
                                                'title' => 'Xem danh sách nền đất thuộc khu HTKT',
                                                'target' => '_blank',
                                                'data-pjax' => 0,
                                            ]);
                                        },
                                    ],
                                ],
                            ],
                            'striped' => true,
                            'condensed' => true,
                            'responsive' => false,
                            'panelPrefix' => 'block ',
                            'panel' => [
                                'type' => 'block-bordered mb-0',
                                'heading' => false,
                                'footerOptions' => ['class' => 'ps-3 pb-2'],
                                'before' => '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-1">' .
                                    '<form method="get" action="' . Url::to(['index', '#' => 'section-quynhadat']) . '" class="search-form-ajax search-form-ktdc d-flex align-items-center gap-2 mb-0">' .
                                        Html::hiddenInput('fund_tab', 'khutdc') .
                                        ($phuongId ? Html::hiddenInput('phuongxa_id', $phuongId) : '') .
                                        (!empty($searchDot) ? Html::hiddenInput('search_dot', $searchDot) : '') .
                                        (!empty($searchChungCu) ? Html::hiddenInput('search_chungcu', $searchChungCu) : '') .
                                        '<div class="input-group input-group-sm" style="min-width: 300px; max-width: 440px;">' .
                                            '<span class="input-group-text bg-white text-muted"><i class="fa fa-search"></i></span>' .
                                            Html::textInput('search_khutdc', $searchKhuTdc, [
                                                'class' => 'form-control',
                                                'placeholder' => 'Tìm mã, tên khu HTKT, địa chỉ, đơn vị QL...',
                                                'autocomplete' => 'off',
                                            ]) .
                                            (!empty($searchKhuTdc) ? Html::a('<i class="fa fa-times"></i>', Url::to(['index', 'fund_tab' => 'khutdc', 'phuongxa_id' => $phuongId, '#' => 'section-quynhadat']), [
                                                'class' => 'btn btn-outline-secondary btn-reset-search',
                                                'title' => 'Xóa tìm kiếm',
                                            ]) : '') .
                                            '<button type="submit" class="btn btn-primary"><i class="fa fa-search me-1"></i> Tìm</button>' .
                                        '</div>' .
                                    '</form>' .
                                    '<div class="text-muted small">Tổng số: <strong>' . number_format($countKhuTdcTab) . '</strong> khu hạ tầng kỹ thuật</div>' .
                                '</div>',
                            ],
                        ]) ?>
                    </div>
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
            } else if (params.has('search_chungcu') || params.has('ChungCuSearch') || params.has('page-cc') || params.has('search_khutdc') || params.has('KhuTdcSearch') || params.has('page-ktdc') || params.has('fund_tab')) {
                target = $('#section-quynhadat');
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

    // Đồng bộ query ?tab=... và ?fund_tab=... khi bấm chuyển Tab
    $(document).on('shown.bs.tab', '#duan-dot-tabs button[data-bs-toggle="tab"]', function(e) {
        var tabKey = $(e.target).data('tab-key');
        if (tabKey && window.history && window.history.replaceState) {
            var url = new URL(window.location.href);
            url.searchParams.set('tab', tabKey);
            window.history.replaceState(null, '', url.toString());
        }
    });
    $(document).on('shown.bs.tab', '#quynhadat-tabs button[data-bs-toggle="tab"]', function(e) {
        var fundTab = $(e.target).data('fund-tab');
        if (fundTab && window.history && window.history.replaceState) {
            var url = new URL(window.location.href);
            url.searchParams.set('fund_tab', fundTab);
            window.history.replaceState(null, '', url.toString());
        }
    });

    // Handle AJAX search without reloading the page
    $(document).on('submit', '.search-form-ajax', function(e) {
        e.preventDefault();
        var form = $(this);
        var targetId = 'pjax-dot-dangky';
        var hashTarget = 'section-dangky';
        if (form.hasClass('search-form-cc')) {
            targetId = 'pjax-chungcu';
            hashTarget = 'section-quynhadat';
        } else if (form.hasClass('search-form-ktdc')) {
            targetId = 'pjax-khutdc';
            hashTarget = 'section-quynhadat';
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
            hashTarget = 'section-quynhadat';
        } else if (form.hasClass('search-form-ktdc')) {
            targetId = 'pjax-khutdc';
            hashTarget = 'section-quynhadat';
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