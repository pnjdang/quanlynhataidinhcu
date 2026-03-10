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

// Init data for Tab 1: Chung Cu
$searchModelChungCu = new ChungCuSearch();
$dataProviderChungCu = $searchModelChungCu->search(Yii::$app->request->queryParams);
$dataProviderChungCu->pagination = ['pageSize' => 10];
$dataProviderChungCu->setSort(['defaultOrder' => ['id' => SORT_DESC]]);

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
<div  id="dashboard-data" class="sub-tab-content active-tab block block-rounded">
    <ul class="nav nav-tabs nav-tabs-block" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="tab-apartments-tab" data-bs-toggle="tab" data-bs-target="#tab-apartments" type="button" role="tab" aria-controls="tab-apartments" aria-selected="true">
                <i class="fa fa-building me-1"></i> Quản lý Chung cư / Căn hộ
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-land-tab" data-bs-toggle="tab" data-bs-target="#tab-land" type="button" role="tab" aria-controls="tab-land" aria-selected="false">
                <i class="fa fa-square me-1"></i> Quản lý Nền đất
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-projects-tab" data-bs-toggle="tab" data-bs-target="#tab-projects" type="button" role="tab" aria-controls="tab-projects" aria-selected="false">
                <i class="fa fa-cube me-1"></i> Quản lý Dự án Đầu tư
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-registration-tab" data-bs-toggle="tab" data-bs-target="#tab-registration" type="button" role="tab" aria-controls="tab-registration" aria-selected="false">
                <i class="fa fa-edit me-1"></i> Quản lý Đăng ký & Xử lý
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="tab-process-tab" data-bs-toggle="tab" data-bs-target="#tab-process" type="button" role="tab" aria-controls="tab-process" aria-selected="false">
                <i class="fa fa-tasks me-1"></i> Quy trình Đăng ký (Công dân)
            </button>
        </li>
        <li class="nav-item ms-auto">
            <div class="block-options ps-3 pe-2">
                <button type="button" class="btn-block-option" data-toggle="block-option" data-action="fullscreen_toggle">
                    <i class="fa fa-expand"></i>
                </button>
            </div>
        </li>
    </ul>

    <div class="block-content tab-content pb-3">

<!-- AI Summary Section -->
                    <!-- <div class="bg-purple-50 rounded-lg shadow-sm border border-purple-200 mb-6 overflow-hidden">
                        <div class="p-4 flex justify-between items-center bg-purple-100/50 border-b border-purple-100">
                            <div class="flex items-center text-purple-800 font-bold">
                                <i class="fas fa-magic mr-2"></i> Báo Cáo Thông Minh Bằng AI
                            </div>
                            <button onclick="generateAISummary()" id="btn-generate-ai" class="ai-gradient-bg text-white px-4 py-2 rounded-md text-sm font-semibold hover:shadow-lg transition flex items-center">
                                ✨ Phân tích số liệu hiện tại
                            </button>
                        </div>
                        <div class="p-5">
                            <div id="ai-loading" class="hidden flex items-center text-purple-600 text-sm font-medium">
                                <i class="fas fa-robot animate-bounce mr-3 text-lg"></i> AI đang phân tích toàn bộ dữ liệu dự án...
                                <div class="typing-indicator ml-2"><span></span><span></span><span></span></div>
                            </div>
                            <div id="ai-result" class="text-gray-700 text-sm leading-relaxed hidden">
                            </div>
                            <p id="ai-placeholder" class="text-gray-400 text-sm italic text-center py-4">Nhấn nút bên trên để nhận báo cáo phân tích chiến lược tự động từ hệ thống AI.</p>
                        </div>
                    </div> -->

        <!-- Tab 1: Quản lý Chung cư / Căn hộ -->
        <div class="tab-pane fade show active" id="tab-apartments" role="tabpanel" aria-labelledby="tab-apartments-tab" tabindex="0">
            <h4>🏢 Quản lý Chung cư / Căn hộ</h4>
            <div class="metrics-grid mt-3">
                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-city"></i>
                    </div>
                    <div class="metric-label">🏙️ Tổng số chung cư TĐC</div>
                    <div class="metric-value"><?php number_format($countChungCu) ?> 94</div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-home"></i>
                    </div>
                    <div class="metric-label">🏘️ Tổng số căn hộ TĐC</div>
                    <div class="metric-value"><?php number_format($countCanHo) ?>4.165</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-key"></i>
                    </div>
                    <div class="metric-label">🧩 Số căn hộ đã ban hành QĐ bố trí TĐC</div>
                    <div class="metric-value"><?php number_format($countCanHoBoTri) ?> 3.657</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-key"></i>
                    </div>
                    <div class="metric-label">🧩 Tổng nhu cầu TĐC dự kiến</div>
                    <div class="metric-value">5.334</div>
                </div>
            </div>

            <div id="map-container" style="height: 600px; overflow: hidden;">
        <iframe src="https://tdc.hmcic.io.vn/" style="width: 100%; height: calc(100% + 52px); border: none; margin-top: -52px;" allowfullscreen></iframe>
    </div>

            <?php Pjax::begin(['id' => 'pjax-chung-cu', 'enablePushState' => false, 'timeout' => 10000]); ?>
                <div class="">
                    <?php $form = ActiveForm::begin([
                        'action' => ['index'], // Submit to current action
                        'method' => 'get',
                        'options' => ['data-pjax' => true, 'class' => 'd-flex align-items-center gap-2'],
                    ]); ?>
                    
                    <?= $form->field($searchModelChungCu, 'ten_chungcu', [
                        'template' => "{input}",
                        'options' => ['class' => 'm-0', 'style' => 'width: 300px;']
                    ])->textInput(['placeholder' => 'Tìm kiếm chung cư...', 'class' => 'form-control']) ?>

                    <?= $form->field($searchModelChungCu, 'phuongxa_id', [
                        'template' => "{input}",
                        'options' => ['class' => 'm-0', 'style' => 'width: 250px;']
                    ])->widget(Select2::classname(), [
                        'data' => $phuongXaList,
                        'theme' => Select2::THEME_KRAJEE_BS5,
                        'options' => ['placeholder' => 'Tất cả phường'],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'width' => '100%'
                        ],
                    ]) ?>

                    <?= Html::submitButton('<i class="fa fa-search"></i> Lọc', ['class' => 'btn-action']) ?>
                    
                    <?php ActiveForm::end(); ?>
                </div>

                <div class="table-responsive" style="margin-top: 20px;">
                    <?= GridView::widget([
                        'dataProvider' => $dataProviderChungCu,
                        'summary' => '<div class="mb-2 text-muted small">Hiển thị <b>{begin}-{end}</b> của <b>{totalCount}</b> kết quả.</div>',
                        'tableOptions' => ['class' => 'data-table table table-striped table-hover'],
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            [
                                'attribute' => 'ten_chungcu',
                                'format' => 'raw',
                                'value' => function($model) {
                                    return '<strong>' . Html::encode($model->ten_chungcu) . '</strong>';
                                }
                            ],
                            [
                                'label' => 'Địa chỉ',
                                'attribute' => 'diachi_full',
                            ],
                            [
                                'label' => 'Phường/Xã',
                                'attribute' => 'phuongxa.ten',
                            ],
                            [
                                'label' => 'Tổng số căn',
                                 'attribute' => 'tongso_can',
                            ],
                            [
                                'label' => 'Còn trống',
                                'value' => function($model) {
                                    return $model->getCanHos()->where(['trangthaisudung_id' => 1])->count();
                                }
                            ],
                            [
                                'label' => 'Năm bàn giao',
                                'attribute' => 'nam_bangiao',
                            ],
                        ],
                        'pager' => [
                            'class' => \yii\bootstrap5\LinkPager::class,
                            'options' => ['class' => 'pagination justify-content-center mt-3'],
                        ]
                    ]); ?>
                </div>
            <?php Pjax::end(); ?>
        </div>

    <!-- Tab 2: Quản lý Nền đất -->
        <div class="tab-pane fade" id="tab-land" role="tabpanel" aria-labelledby="tab-land-tab" tabindex="0">
            <h4>🧱 Quản lý Nền đất</h4>

            <div class="metrics-grid mt-3">

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🏗️ Khu TĐC có nền đất</div>
                    <div class="metric-value"><?= number_format($countKhuTdc) ?></div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🧾 Tổng số nền đất TĐC còn trống</div>
                    <div class="metric-value"><?php number_format($countNenDatTrong) ?> 7.803</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🧾 Số nền đất đã ban hành QĐ bố trí TĐC</div>
                    <div class="metric-value"><?= number_format($countNenDatBoTri) ?> 7.791</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Tổng nhu cầu TĐC dự kiến (demo)</div>
                    <div class="metric-value">8.528</div>
                </div>
            </div>

            <div class="search-filters">
                <input type="text" placeholder="Tìm kiếm nền đất...">
                <select>
                    <option>Tất cả dự án</option>
                    <option>Dự án A</option>
                    <option>Dự án B</option>
                </select>
                <select>
                    <option>Tất cả phường</option>
                    <option>Phường Tân Sơn Hòa</option>
                    <option>Phường Bình Trưng</option>
                    <option>Xã Hưng Long</option>
                    <option>Xã Tân Nhựt</option>
                    <option>Phường Gò Vấp</option>
                    <option>Phường Hạnh Thông</option>
                    <option>Xã Vĩnh Lộc</option>
                </select>
                <button class="btn-action"><i class="fa fa-download"></i> Xuất báo cáo</button>
            </div>

            <div class="table-responsive" style="margin-top: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã nền</th>
                            <th>Dự án</th>
                            <th>Phường / Xã</th>
                            <th>Diện tích (m²)</th>
                            <th>Tọa độ GPS</th>
                            <th>Tình trạng pháp lý</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>NĐ-001</strong></td>
                            <td>Khu TĐC Vĩnh Lộc B</td>
                            <td>Phường Sài Gòn</td>
                            <td>54.5</td>
                            <td>10.7769, 106.7009</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-002</strong></td>
                            <td>Khu TĐC Nam Rạch Chiếc</td>
                            <td>Phường Bình Thới</td>
                            <td>60.0</td>
                            <td>10.8035, 106.7789</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-003</strong></td>
                            <td>Khu TĐC Vĩnh Lộc B</td>
                            <td>Phường Tân Phú</td>
                            <td>48.0</td>
                            <td>10.7834, 106.6544</td>
                            <td><span class="status-badge empty">Chờ thẩm định</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-004</strong></td>
                            <td>Khu TĐC Long Bửu</td>
                            <td>Phường Long Bình</td>
                            <td>80.0</td>
                            <td>10.8534, 106.8144</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-005</strong></td>
                            <td>Khu TĐC Tân Tạo</td>
                            <td>Phường Tân Tạo</td>
                            <td>55.0</td>
                            <td>10.7634, 106.5844</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-006</strong></td>
                            <td>Khu TĐC Hiệp Phước</td>
                            <td>Xã Hiệp Phước</td>
                            <td>100.0</td>
                            <td>10.6534, 106.7244</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-007</strong></td>
                            <td>Khu TĐC Vĩnh Lộc B</td>
                            <td>Xã Vĩnh Lộc B</td>
                            <td>62.5</td>
                            <td>10.7934, 106.5944</td>
                            <td><span class="status-badge empty">Chờ thẩm định</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-008</strong></td>
                            <td>Khu TĐC An Phú</td>
                            <td>Phường An Phú</td>
                            <td>75.0</td>
                            <td>10.8034, 106.7444</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-009</strong></td>
                            <td>Khu TĐC Bình Khánh</td>
                            <td>Phường Bình Khánh</td>
                            <td>90.0</td>
                            <td>10.7834, 106.7144</td>
                            <td><span class="status-badge approved">Hợp lệ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>NĐ-010</strong></td>
                            <td>Khu TĐC Cát Lái</td>
                            <td>Phường Cát Lái</td>
                            <td>120.0</td>
                            <td>10.7734, 106.7844</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </nav>
            </div>

            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <strong>Quỹ nền đất còn trống toàn thành phố:</strong>
                <ul style="margin: 10px 0 0 20px; color: #666; font-size: 13px;">
                    <li>Phường Bình Thới: 125 nền | Phường Tân Phú: 187 nền | Xã Long Hải: 98 nền</li>
                    <li>Phường Tân Bình: 256 nền | Phường Tân Phú: 189 nền | Phường Gò Vấp: 167 nền</li>
                    <li><strong>Tổng cộng: 1,022 nền đất còn trống</strong></li>
                </ul>
            </div>
        </div>

    <!-- Tab 3: Quản lý Dự án Đầu tư công -->
        <div class="tab-pane fade" id="tab-projects" role="tabpanel" aria-labelledby="tab-projects-tab" tabindex="0">
            <h4>🏗️ Quản lý Dự án Đầu tư công</h4>

            <div class="metrics-grid mt-3">
                <div class="metric-card ">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">Tổng số các dự án ĐTC</div>
                    <div class="metric-value"><?php number_format($countDuanDtc) ?> 329</div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <div class="metric-label">Tổng số các quỹ dự án TĐC</div>
                    <div class="metric-value"><?= number_format($countDuAn) ?></div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-star"></i>
                    </div>
                    <div class="metric-label">🧾 Số dự án Trọng điểm (demo)</div>
                    <div class="metric-value">182 (9%)</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-exclamation"></i>
                    </div>
                    <div class="metric-label">🧾 Số dự án Cấp bách (demo)</div>
                    <div class="metric-value">48 (4%)</div>
                </div>
            </div>

            <div class="search-filters">
                <input type="text" placeholder="Tìm kiếm dự án..." style="min-width: 250px;">
                <button class="btn-action">
                    <i class="fa fa-star"></i> Dự án Trọng điểm
                </button>
                <button class="btn-action secondary">
                    <i class="fa fa-exclamation"></i> Dự án Cấp bách
                </button>
                <button class="btn-action secondary">
                    <i class="fa fa-list"></i> Tất cả dự án
                </button>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tên dự án</th>
                            <th>Chủ đầu tư</th>
                            <th>Phường / Xã</th>
                            <th>Số hộ ảnh hưởng</th>
                            <th>Tiến độ</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Dự án Metro Tuyến 1</strong></td>
                            <td>UBND TP.HCM</td>
                            <td>P. An Phú, P. Chợ Lớn, P. Bình Thới</td>
                            <td>2,450</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 78%; background: #4CAF50; height: 100%;"></div>
                                </div>
                                <small>78%</small>
                            </td>
                            <td><span class="status-badge occupied">Đang thực hiện</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Dự án cầu Ba Son</strong></td>
                            <td>Sở Giao thông - Vận tải</td>
                            <td>P. An Khánh</td>
                            <td>1,850</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 45%; background: #FFC107; height: 100%;"></div>
                                </div>
                                <small>45%</small>
                            </td>
                            <td><span class="status-badge pending">Bồi thường TĐC</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Dự án Khai Hoàn Hạng Giai</strong></td>
                            <td>Sở Xây dựng</td>
                            <td>P.Tân Bình</td>
                            <td>920</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 92%; background: #4CAF50; height: 100%;"></div>
                                </div>
                                <small>92%</small>
                            </td>
                            <td><span class="status-badge approved">Hoàn tất</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Mở rộng Quốc lộ 50</strong></td>
                            <td>Ban QLDA ĐTXD CTGT</td>
                            <td>H. Bình Chánh</td>
                            <td>750</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 60%; background: #FFC107; height: 100%;"></div>
                                </div>
                                <small>60%</small>
                            </td>
                            <td><span class="status-badge pending">Đang thi công</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Nút giao An Phú</strong></td>
                            <td>Sở Giao thông - Vận tải</td>
                            <td>TP. Thủ Đức</td>
                            <td>1,200</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 30%; background: #f44336; height: 100%;"></div>
                                </div>
                                <small>30%</small>
                            </td>
                            <td><span class="status-badge occupied">GPMB</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Vành đai 3 TP.HCM</strong></td>
                            <td>UBND TP.HCM</td>
                            <td>TP. Thủ Đức, Củ Chi, Hóc Môn, Bình Chánh</td>
                            <td>3,500</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 25%; background: #f44336; height: 100%;"></div>
                                </div>
                                <small>25%</small>
                            </td>
                            <td><span class="status-badge occupied">Khởi công</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Cải tạo rạch Xuyên Tâm</strong></td>
                            <td>Ban QLDA ĐTXD Hạ tầng đô thị</td>
                            <td>Q. Bình Thạnh, Q. Gò Vấp</td>
                            <td>2,100</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 15%; background: #f44336; height: 100%;"></div>
                                </div>
                                <small>15%</small>
                            </td>
                            <td><span class="status-badge pending">Chuẩn bị đầu tư</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Cầu Thủ Thiêm 4</strong></td>
                            <td>Sở Giao thông - Vận tải</td>
                            <td>Q.7, TP. Thủ Đức</td>
                            <td>300</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 10%; background: #f44336; height: 100%;"></div>
                                </div>
                                <small>10%</small>
                            </td>
                            <td><span class="status-badge pending">Lập dự án</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Mở rộng đường Tân Kỳ Tân Quý</strong></td>
                            <td>Ban QLDA ĐTXD CTGT</td>
                            <td>Q. Bình Tân</td>
                            <td>450</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 85%; background: #4CAF50; height: 100%;"></div>
                                </div>
                                <small>85%</small>
                            </td>
                            <td><span class="status-badge occupied">Sắp hoàn thành</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                        <tr>
                            <td><strong>Khu công nghệ cao giai đoạn 2</strong></td>
                            <td>Ban Quản lý KCNC</td>
                            <td>TP. Thủ Đức</td>
                            <td>600</td>
                            <td>
                                <div style="width: 100px; background: #eee; border-radius: 4px; overflow: hidden; height: 6px;">
                                    <div style="width: 50%; background: #FFC107; height: 100%;"></div>
                                </div>
                                <small>50%</small>
                            </td>
                            <td><span class="status-badge pending">GPMB</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Chi tiết</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </nav>
            </div>
        </div>

    <!-- Tab 4: Quản lý Đăng ký & Xử lý -->
      <div class="tab-pane fade" id="tab-registration" role="tabpanel" aria-labelledby="tab-registration-tab" tabindex="0">
            <h4>🧾 Quản lý Đăng ký &amp; Quy trình xử lý</h4>

            <div class="metrics-grid mt-3">

                <div class="metric-card">
                    <div class="metric-icon">
                        <i class="fa fa-square"></i>
                    </div>
                    <div class="metric-label">🧩 Tổng số Hồ sơ đăng ký</div>
                    <div class="metric-value"><?= number_format($countResettlementAwaiting) ?></div>
                </div>

                <div class="metric-card green">
                    <div class="metric-icon">
                        <i class="fa fa-chart-line"></i>
                    </div>
                    <div class="metric-label">🧾 Số Hồ sơ Đã phê duyệt (demo)</div>
                    <div class="metric-value">1,234 (77%)</div>
                </div>

                <div class="metric-card orange">
                    <div class="metric-icon">
                        <i class="fa fa-exclamation"></i>
                    </div>
                    <div class="metric-label">🧾 Số Hồ sơ đang xử lý (demo)</div>
                    <div class="metric-value">248 (18%)</div>
                </div>

                <div class="metric-card red">
                    <div class="metric-icon">
                        <i class="fa fa-file"></i>
                    </div>
                    <div class="metric-label">🧾 Số Hồ sơ từ chối/ thiếu giấy tờ (demo)</div>
                    <div class="metric-value">34 (5%)</div>
                </div>
            </div>

            <div class="search-filters">
                <input type="text" placeholder="Tìm kiếm hồ sơ (Tên, CCCD)...">
                <select>
                    <option>Đã phê duyệt</option>
                    <option>Đang xử lý</option>
                    <option>Thiếu giấy tờ</option>
                    <option>Từ chối</option>
                </select>
                <button class="btn-action"><i class="fa fa-filter"></i> Lọc</button>
            </div>

            <div class="table-responsive" style="margin-top: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Họ tên</th>
                            <th>CCCD</th>
                            <th>Địa chỉ cũ</th>
                            <th>Diện tích (m²)</th>
                            <th>Dự án</th>
                            <th>Trạng thái xử lý</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Nguyễn Văn A</strong></td>
                            <td>123456789</td>
                            <td>Q.1, TP.HCM</td>
                            <td>45</td>
                            <td>Dự án Metro</td>
                            <td><span class="status-badge approved">Đã phê duyệt</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Trần Thị B</strong></td>
                            <td>987654321</td>
                            <td>Q.2, TP.HCM</td>
                            <td>52</td>
                            <td>Dự án Cầu 2</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Lê Văn C</strong></td>
                            <td>456789123</td>
                            <td>Q.3, TP.HCM</td>
                            <td>38</td>
                            <td>Dự án Metro</td>
                            <td><span class="status-badge empty">Thiếu giấy tờ</span></td>
                            <td>
                                <button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Phạm Thị D</strong></td>
                            <td>079123456789</td>
                            <td>Q.4, TP.HCM</td>
                            <td>60</td>
                            <td>Cầu Thủ Thiêm 4</td>
                            <td><span class="status-badge approved">Đã phê duyệt</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Hoàng Văn E</strong></td>
                            <td>079987654321</td>
                            <td>Q. Bình Thạnh</td>
                            <td>42</td>
                            <td>Rạch Xuyên Tâm</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Vũ Thị F</strong></td>
                            <td>079456123789</td>
                            <td>TP. Thủ Đức</td>
                            <td>100</td>
                            <td>Vành đai 3</td>
                            <td><span class="status-badge approved">Đã phê duyệt</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Đặng Văn G</strong></td>
                            <td>079321654987</td>
                            <td>H. Bình Chánh</td>
                            <td>85</td>
                            <td>QL 50</td>
                            <td><span class="status-badge empty">Từ chối</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Bùi Thị H</strong></td>
                            <td>079159753456</td>
                            <td>Q. Gò Vấp</td>
                            <td>55</td>
                            <td>Rạch Xuyên Tâm</td>
                            <td><span class="status-badge pending">Đang xử lý</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Ngô Văn I</strong></td>
                            <td>079357159258</td>
                            <td>Q.12</td>
                            <td>70</td>
                            <td>Metro Tuyến 2</td>
                            <td><span class="status-badge approved">Đã phê duyệt</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                        <tr>
                            <td><strong>Lý Thị K</strong></td>
                            <td>079258369147</td>
                            <td>Q. Tân Bình</td>
                            <td>48</td>
                            <td>Mở rộng sân bay</td>
                            <td><span class="status-badge empty">Thiếu giấy tờ</span></td>
                            <td><button class="btn-action" style="padding: 4px 8px; font-size: 12px;">Xem</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
                    </ul>
                </nav>
            </div>

            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <strong>Tóm tắt trạng thái xử lý hồ sơ:</strong>
                <div style="margin: 10px 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                    <div style="padding: 10px; background: white; border-radius: 6px; border-left: 4px solid #4CAF50;">
                        <div style="font-size: 13px; color: #666;">Đã phê duyệt</div>
                        <div style="font-size: 20px; font-weight: 600; color: #4CAF50;">1,200</div>
                    </div>
                    <div style="padding: 10px; background: white; border-radius: 6px; border-left: 4px solid #FFC107;">
                        <div style="font-size: 13px; color: #666;">Đang xử lý</div>
                        <div style="font-size: 20px; font-weight: 600; color: #FFC107;">182</div>
                    </div>
                    <div style="padding: 10px; background: white; border-radius: 6px; border-left: 4px solid #f44336;">
                        <div style="font-size: 13px; color: #666;">Thiếu giấy tờ</div>
                        <div style="font-size: 20px; font-weight: 600; color: #f44336;">85</div>
                    </div>
                    <div style="padding: 10px; background: white; border-radius: 6px; border-left: 4px solid #9c27b0;">
                        <div style="font-size: 13px; color: #666;">Từ chối</div>
                        <div style="font-size: 20px; font-weight: 600; color: #9c27b0;">45</div>
                    </div>
                </div>
            </div>
        </div>


    <!-- Tab 5: Quy trình đăng ký cho công dân -->
        <div class="tab-pane fade" id="tab-process" role="tabpanel" aria-labelledby="tab-process-tab" tabindex="0">
            <h4>🧭 Quy trình Đăng ký Nhà Tái Định Cư (Cho Công dân)</h4>
            
            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-title">Kiểm tra Điều kiện</div>
                    <div class="step-desc">Xác minh điều kiện tham gia TĐC</div>
                </div>
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-title">Nhập Thông tin</div>
                    <div class="step-desc">Cập nhật hồ sơ và tài liệu</div>
                </div>
                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-title">Chọn Khu vực</div>
                    <div class="step-desc">Lựa chọn khu vực mong muốn</div>
                </div>
                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-title">Gợi ý Căn hộ</div>
                    <div class="step-desc">Hệ thống đề xuất căn hộ phù hợp</div>
                </div>
                <div class="process-step">
                    <div class="step-number">5</div>
                    <div class="step-title">Nộp Phiếu</div>
                    <div class="step-desc">Đăng ký chính thức hồ sơ</div>
                </div>
                <div class="process-step">
                    <div class="step-number">6</div>
                    <div class="step-title">Nhận Kết quả</div>
                    <div class="step-desc">Theo dõi và nhận thông báo</div>
                </div>
            </div>

            <div style="margin: 30px 0; padding: 20px; background: #e3f2fd; border-radius: 8px; border-left: 4px solid #2a5298;">
                <h5 style="margin-top: 0;">Hướng dẫn Chi tiết</h5>
                <ol style="margin: 0; padding-left: 20px; color: #333; font-size: 13px;">
                    <li><strong>Bước 1:</strong> Kiểm tra xem bạn có đủ điều kiện để đăng ký nhà TĐC không (là cư dân bị ảnh hưởng bởi dự án đầu tư công)</li>
                    <li><strong>Bước 2:</strong> Nhập thông tin cá nhân, thông tin căn hộ cũ (diện tích, địa chỉ, pháp lý)</li>
                    <li><strong>Bước 3:</strong> Chọn khu vực mong muốn bố trí căn hộ tái định cư</li>
                    <li><strong>Bước 4:</strong> Hệ thống sẽ gợi ý các căn hộ phù hợp dựa trên diện tích và khu vực</li>
                    <li><strong>Bước 5:</strong> Kiểm tra và nộp phiếu đăng ký chính thức</li>
                    <li><strong>Bước 6:</strong> Nhận phản hồi tự động qua email/SMS và theo dõi tiến độ xử lý</li>
                </ol>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <h6 style="margin-top: 0; color: #2a5298;">📋 Các Giấy tờ Cần Thiết</h6>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px; font-size: 13px;">
                        <li>Chứng minh nhân dân / Căn cước công dân</li>
                        <li>Hợp đồng căn hộ cũ hoặc Giấy chứng nhận quyền sử dụng đất</li>
                        <li>Sổ hộ khẩu hoặc Giấy xác nhận thường trú</li>
                        <li>Biên bản quy hoạch, bản vẽ thiết kế</li>
                    </ul>
                </div>
                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <h6 style="margin-top: 0; color: #2a5298;">⏱️ Thời Gian Xử Lý</h6>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px; font-size: 13px;">
                        <li>Kiểm tra hồ sơ: 5-7 ngày</li>
                        <li>Phê duyệt: 10-15 ngày</li>
                        <li>Cấp ID nhận căn hộ: 3-5 ngày</li>
                        <li>Bàn giao căn hộ: Thực hiện theo lịch trình dự án</li>
                    </ul>
                </div>
                <div style="padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <h6 style="margin-top: 0; color: #2a5298;">❓ Hỗ Trợ Liên Hệ</h6>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px; font-size: 13px;">
                        <li>📞 Hotline: 1900.xxxx</li>
                        <li>📧 Email: support@quanlytdc.hcm.gov.vn</li>
                        <li>🏢 Trụ sở: UBND TP.HCM</li>
                        <li>⏰ Giờ làm việc: 8:00 - 17:00 (Thứ 2 - 6)</li>
                    </ul>
                </div>
            </div>

            <div style="margin-top: 20px; text-align: center;">
                <a href="/bando" class="btn-action" style="padding: 12px 30px; font-size: 14px;">
                    <i class="fa fa-plus"></i> Bắt đầu Đăng ký
</a>
            </div>
        </div>
    </div>
</div>
