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
/* @var $totalNhucauCanho float */
/* @var $totalNhucauNendat float */
/* @var $totalCanhoPhucvu int */
/* @var $totalNendatPhucvu int */
/* @var $totalCanhoDachon int */
/* @var $totalNendatDachon int */
/* @var $chartDataByWard array */
/* @var $dataProviderChungCu yii\data\ActiveDataProvider */
/* @var $dataProviderKhuTdc yii\data\ActiveDataProvider */

$this->title = (isset($const['title'])) ? $const['title'] : 'Phường xã';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);
EChartAsset::register($this);

$userPhuongId = AuthService::getPhuongxaId();
$phuongId = $userPhuongId ? $userPhuongId : Yii::$app->request->get('phuongxa_id');

$tenPhuong = 'Tổng hợp'; // Giá trị mặc định cho Admin hoặc khi không có ID
if ($phuongId && ($modelPhuong = Phuongxa::findOne($phuongId))) {
    $tenPhuong = $modelPhuong->ten;
}

$totalCanhoChuachon = max(0, $totalCanhoPhucvu - $totalCanhoDachon);
$totalNendatChuachon = max(0, $totalNendatPhucvu - $totalNendatDachon);

$queryDuanDtc = \app\modules\quanly\models\DuanDtc::find()->alias('duan_dtc')->where(['duan_dtc.status' => 1]);
$queryChungCu = ChungCu::find()->where(['status' => 1]);
$queryCanHo = CanHo::find()->alias('t')->where(['t.status' => 1]);
$queryKhuTdc = KhuTdc::find()->where(['status' => 1]);
$queryNenDat = NenDat::find()->alias('t')->where(['t.status' => 1]);

if ($phuongId) {
    $queryDuanDtc->innerJoin('duantdc_px', 'duantdc_px.duan_id = duan_dtc.id')->andWhere(['duantdc_px.phuongxa_id' => $phuongId, 'duantdc_px.status' => 1]);
    $queryChungCu->andWhere(['phuongxa_id' => $phuongId]);
    $queryCanHo->innerJoin('chung_cu', 'chung_cu.id = t.chungcu_id')->andWhere(['chung_cu.phuongxa_id' => $phuongId]);
    $queryKhuTdc->andWhere(['phuongxa_id' => $phuongId]);
    $queryNenDat->innerJoin('khu_tdc', 'khu_tdc.id = t.khu_tdc_id')->andWhere(['khu_tdc.phuongxa_id' => $phuongId]);
}

$countDuanDtc = $queryDuanDtc->count();
$countChungCu = $queryChungCu->count();
$countCanHo = (clone $queryCanHo)->count();
$countCanHoDaBanGiao = (clone $queryCanHo)->andWhere(['t.tiendo_id' => 2])->count();
$countCanHoChuaBoTri = (clone $queryCanHo)->andWhere(['t.tiendo_id' => 1])->count();
$countCanHoDaBoTri = (clone $queryCanHo)->andWhere(['t.tiendo_id' => 3])->count();

$countKhuTdc = $queryKhuTdc->count();
$countNenDat = (clone $queryNenDat)->count();
$countNenDatDaBanGiao = (clone $queryNenDat)->andWhere(['t.tiendo_id' => 2])->count();
$countNenDatChuaBoTri = (clone $queryNenDat)->andWhere(['t.tiendo_id' => 1])->count();
$countNenDatDaBoTri = (clone $queryNenDat)->andWhere(['t.tiendo_id' => 3])->count();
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
                'columns' => require(__DIR__ . '/_columns1.php'),
                'striped' => true,
                'condensed' => true,
                'responsive' => false,
                'panelPrefix' => 'block ',
                'panel' => [
                    'type' => ' block-themed',
                    'headingOptions' => ['class' => 'block-header d-block'],
                    'heading' => '<i class="fa fa-list"></i> ' .  'Danh sách dự án có nhu cầu tái định cư',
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

        <div class="row mb-4">
                <div class="col-lg-6"> 
                    <div class="chungcu-list-index mb-4">
                        <?= GridView::widget([
                            'dataProvider' => $dataProviderChungCu,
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
                                    'value' => function ($model) {
                                        return $model->getCanHos()->where(['status' => 1])->count();
                                    }
                                ],
                                [
                                    'label' => 'Còn trống',
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        $canHoDaBoTri = $model->getCanHos()->where(['status' => 1, 'tiendo_id' => 3])->count();
                                        $canHoChuaBoTri = $model->getCanHos()->where(['status' => 1, 'tiendo_id' => [1, 4]])->count();
                                        return $canHoDaBoTri + $canHoChuaBoTri;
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
                                'heading' => '<i class="fa fa-building me-2"></i> Danh sách Chung cư (' . number_format($countChungCu) . ')',
                                'footerOptions' => ['class' => 'ps-4 pb-3']
                            ]
                        ]) ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="khutdc-list-index mb-4">
                        <?= GridView::widget([
                        'dataProvider' => $dataProviderKhuTdc,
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
                                'value' => function ($model) {
                                    return $model->getNenDats()->where(['status' => 1])->count();
                                }
                            ],
                            [
                                'label' => 'Còn trống',
                                'hAlign' => 'center',
                                'value' => function ($model) {
                                    $nenDatDaBoTri = $model->getNenDats()->where(['status' => 1, 'tiendo_id' => 3])->count();
                                    $nenDatChuaBoTri = $model->getNenDats()->where(['status' => 1, 'tiendo_id' => [1, 4]])->count();
                                    return $nenDatDaBoTri + $nenDatChuaBoTri;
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
                            'heading' => '<i class="fa fa-map me-2"></i> Danh sách Khu hạ tầng kỹ thuật (' . number_format($countKhuTdc) . ')',
                            'footerOptions' => ['class' => 'ps-4 pb-3']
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
JS;
$this->registerJs($js);
?>