<?php
use app\modules\quanly\models\ChungCu;
use app\modules\quanly\models\CanHo;
use app\modules\quanly\models\KhuTdc;
use app\modules\quanly\models\NenDat;
use app\modules\quanly\models\DuanDtc;
use app\modules\quanly\models\DuAn;
use app\modules\quanly\models\ChungCuSearch;
use app\modules\services\DanhmucServices;
use yii\helpers\ArrayHelper;
use yii\widgets\Pjax;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use kartik\select2\Select2;

$danhmuc = DanhmucServices::getDanhmuc();
$phuongXaList = ArrayHelper::map($danhmuc['phuongxa'], 'id', 'ten');

// Thống kê số liệu
$countChungCu = ChungCu::find()->where(['status' => 1])->count();
$countCanHo = CanHo::find()->where(['status' => 1])->count();
$countCanHoBoTri = CanHo::find()->where(['status' => 1, 'trangthaisudung_id' => 4])->count();

$countKhuTdc = KhuTdc::find()->where(['status' => 1])->count();
$countNenDatTrong = NenDat::find()->where(['status' => 1, 'trangthaisudung_id' => 1])->count();
$countNenDatBoTri = NenDat::find()->where(['status' => 1, 'trangthaiphaply_id' => 3])->count();

$countDuanDtc = DuanDtc::find()->where(['status' => 1])->count();
$countDuAn = DuAn::find()->where(['status' => 1])->count();

$countResettlementAwaiting = (new \yii\db\Query())
    ->from('resettlement_process')
    ->where(['status' => 'awaitingApproval'])
    ->count();
?>
<div  class="block block-rounded">
   <div class="block-header block-header-default">
      <h3 class="block-title">
        Dashboard - Tổng quan
      </h3>
    </div>

    <div class="block-content tab-content pb-3">

        <!-- Tab 1: Quản lý Chung cư / Căn hộ -->
        <div class="tab-pane fade show active" id="tab-apartments" role="tabpanel" aria-labelledby="tab-apartments-tab" tabindex="0">
            <h4>Quản lý Chung cư / Căn hộ</h4>
            <div class="metrics-grid mt-3">
                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-city"></i>
                    </div>
                    <div class="metric-label">Tổng số chung cư</div>
                    <div class="metric-value"><?= number_format($countChungCu) ?> </div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-home"></i>
                    </div>
                    <div class="metric-label">Tổng nhu cầu căn hộ TĐC</div>
                    <div class="metric-value"><?php number_format($countCanHo) ?>4.165</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-key"></i>
                    </div>
                    <div class="metric-label">Số căn hộ đã ban hành QĐ bố trí TĐC</div>
                    <div class="metric-value"><?php number_format($countCanHoBoTri) ?> 7.803</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-key"></i>
                    </div>
                    <div class="metric-label">Số căn hộ chưa ban hành QĐ bố trí TĐC</div>
                    <div class="metric-value"> 803</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-key"></i>
                    </div>
                    <div class="metric-label">Tổng nhu cầu căn hộ TĐC dự kiến</div>
                    <div class="metric-value">5.334</div>
                </div>
            </div>

            <!-- Tab 2: Quản lý Nền đất -->
            <h4>Quản lý Khu TĐC / Nền đất</h4>
            <div class="metrics-grid mt-3">

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Khu TĐC có nền đất</div>
                    <div class="metric-value"><?= number_format($countKhuTdc) ?></div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Tổng nhu cầu nền đất TĐC</div>
                    <div class="metric-value"><?php number_format($countNenDatTrong) ?> 7.803</div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Số nền đất đã ban hành QĐ bố trí TĐC</div>
                    <div class="metric-value"><?php number_format($countNenDatBoTri) ?> 7.791</div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Số nền đất chưa ban hành QĐ bố trí TĐC</div>
                    <div class="metric-value"> 791</div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Tổng nhu cầu nền đất TĐC dự kiến</div>
                    <div class="metric-value">8.528</div>
                </div>
            </div>

            <!-- Tab 3: Quản lý Dự án Đầu tư công -->
            <h4>Quản lý Dự án Đầu tư công</h4>
            <div class="metrics-grid mt-3">
                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Tổng nhu cầu TĐC dự kiến</div>
                    <div class="metric-value"><?php number_format($countDuanDtc) ?> 329</div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <div class="metric-label">Tổng số dự án đầu tư công</div>
                    <div class="metric-value"><?= number_format($countDuAn) ?></div>
                </div>
            </div>

            <!-- Tab 4: Quản lý Đăng ký & Xử lý -->
            <h4>Quản lý Đăng ký &amp; Quy trình xử lý</h4>
            <div class="metrics-grid mt-3">

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Tổng số Hồ sơ đăng ký</div>
                    <div class="metric-value"><?= number_format($countResettlementAwaiting) ?></div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <div class="metric-label">Số Hồ sơ Đã phê duyệt</div>
                    <div class="metric-value">1,234 (77%)</div>
                </div> 

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-exclamation"></i>
                    </div>
                    <div class="metric-label">🧾 Số Hồ sơ đang xử lý</div>
                    <div class="metric-value">248 (18%)</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-file"></i>
                    </div>
                    <div class="metric-label">🧾 Số Hồ sơ từ chối/ thiếu giấy tờ</div>
                    <div class="metric-value">34 (5%)</div>
                </div>
            </div>

            <div id="map-container" style="height: 700px; overflow: hidden;">
                <iframe src="https://tdc.hmcic.io.vn/" style="width: 100%; height: calc(100% + 52px); border: none; margin-top: -52px;" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>
