<?php

use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;
use yii\widgets\Pjax;
use app\modules\services\AuthService;

/* @var $this yii\web\View */
/* @var $activeTab string */
/* @var $canViewCanHo bool */
/* @var $canEditCanHo bool */
/* @var $canViewNenDat bool */
/* @var $canEditNenDat bool */
/* @var $searchModelCanho app\modules\quanlynha\models\HopDongSearch */
/* @var $dataProviderCanho yii\data\ActiveDataProvider|null */
/* @var $searchModelNendat app\modules\quanlynha\models\HopDongSearch */
/* @var $dataProviderNendat yii\data\ActiveDataProvider|null */

$this->title = 'Quản lý Hợp đồng & Bàn giao';
$this->params['breadcrumbs'][] = $this->title;

$tiendoFilter = [
    3 => 'Chờ bàn giao (Đã có QĐ bố trí TĐC)',
    2 => 'Đã bàn giao cho người dân',
];
?>

<div class="hop-dong-index">
    <!-- Tab điều hướng phân tách cụm Căn hộ & Nền đất -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <ul class="nav nav-pills bg-white p-2 rounded shadow-sm mb-0" role="tablist">
            <?php if ($canViewCanHo): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $activeTab === 'canho' ? 'active fw-bold' : '' ?>" href="<?= Url::to(['index', 'tab' => 'canho']) ?>">
                        <i class="fa fa-building me-1"></i> Hợp đồng Căn hộ
                        <span class="badge <?= $activeTab === 'canho' ? 'bg-white text-primary' : 'bg-primary text-white' ?> ms-1">
                            <?= number_format($dataProviderCanho ? $dataProviderCanho->getTotalCount() : 0) ?>
                        </span>
                    </a>
                </li>
            <?php endif; ?>
            <?php if ($canViewNenDat): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $activeTab === 'nendat' ? 'active fw-bold' : '' ?>" href="<?= Url::to(['index', 'tab' => 'nendat']) ?>">
                        <i class="fa fa-map-marked-alt me-1"></i> Hợp đồng Nền đất
                        <span class="badge <?= $activeTab === 'nendat' ? 'bg-white text-primary' : 'bg-warning text-dark' ?> ms-1">
                            <?= number_format($dataProviderNendat ? $dataProviderNendat->getTotalCount() : 0) ?>
                        </span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <div class="text-muted small">
            <?php if ($activeTab === 'canho'): ?>
                <i class="fa fa-shield-alt text-primary me-1"></i> Danh sách căn hộ đã ban hành QĐ bố trí (<strong>TT Quản lý nhà &amp; Giám định XD</strong> tiếp nhận ký HĐ &amp; bàn giao)
            <?php else: ?>
                <i class="fa fa-shield-alt text-success me-1"></i> Danh sách nền đất đã ban hành QĐ bố trí (<strong>UBND Phường/Xã quản lý vị trí nền đất</strong> phê duyệt HĐ &amp; bàn giao)
            <?php endif; ?>
        </div>
    </div>

    <?php Pjax::begin(['id' => 'pjax-hopdong', 'timeout' => false, 'enablePushState' => false]); ?>

    <?php if ($activeTab === 'canho' && $canViewCanHo && $dataProviderCanho !== null): ?>
        <div class="block block-themed shadow-sm">
            <div class="block-header bg-primary-dark">
                <h3 class="block-title">
                    <i class="fa fa-building me-2"></i> Danh sách Căn hộ đã ban hành QĐ bố trí — Hợp đồng &amp; Bàn giao (<?= number_format($dataProviderCanho->getTotalCount()) ?>)
                </h3>
            </div>
            <div class="block-content p-0">
                <?= GridView::widget([
                    'dataProvider' => $dataProviderCanho,
                    'filterModel' => $searchModelCanho,
                    'filterUrl' => Url::to(['index', 'tab' => 'canho']),
                    'id' => 'grid-hd-canho',
                    'striped' => true,
                    'condensed' => true,
                    'hover' => true,
                    'responsive' => true,
                    'columns' => [
                        ['class' => 'kartik\grid\SerialColumn', 'width' => '45px'],
                        [
                            'attribute' => 'search_ma_dinhdanh',
                            'label' => 'Mã định danh',
                            'hAlign' => 'center',
                            'filter' => Html::activeTextInput($searchModelCanho, 'search_ma_dinhdanh', ['class' => 'form-control form-control-sm', 'placeholder' => 'Mã ĐD...']),
                            'value' => function ($m) {
                                return $m->ch_madinhdanh ?: '-';
                            },
                        ],
                        [
                            'attribute' => 'search_canho',
                            'label' => 'Mã căn',
                            'hAlign' => 'center',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelCanho, 'search_canho', ['class' => 'form-control form-control-sm', 'placeholder' => 'Số căn...']),
                            'value' => function ($m) {
                                $label = $m->sohieu_can ?: ('#' . $m->id);
                                return Html::a(Html::encode($label), ['/quanly/can-ho/view', 'id' => $m->id], ['target' => '_blank', 'data-pjax' => 0, 'class' => 'fw-bold text-primary text-decoration-none']);
                            },
                        ],
                        [
                            'attribute' => 'search_khoi',
                            'label' => 'Khối',
                            'hAlign' => 'center',
                            'width' => '90px',
                            'filter' => Html::activeTextInput($searchModelCanho, 'search_khoi', ['class' => 'form-control form-control-sm', 'placeholder' => 'Khối...']),
                            'value' => function ($m) {
                                return ($m->khoi !== null && $m->khoi !== '') ? $m->khoi : '-';
                            },
                        ],
                        [
                            'attribute' => 'search_tang',
                            'label' => 'Tầng',
                            'hAlign' => 'center',
                            'width' => '80px',
                            'filter' => Html::activeTextInput($searchModelCanho, 'search_tang', ['class' => 'form-control form-control-sm', 'placeholder' => 'Tầng...']),
                            'value' => function ($m) {
                                return ($m->tang !== null && $m->tang !== '') ? $m->tang : '-';
                            },
                        ],
                        [
                            'attribute' => 'search_chungcu',
                            'label' => 'Chung cư & Địa bàn',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelCanho, 'search_chungcu', ['class' => 'form-control form-control-sm', 'placeholder' => 'Tên chung cư...']),
                            'value' => function ($m) {
                                $cc = $m->chungcu ? Html::encode($m->chungcu->ten_chungcu) : '-';
                                $px = ($m->chungcu && $m->chungcu->phuongxa) ? '<div class="small text-muted"><i class="fa fa-map-pin me-1"></i>' . Html::encode($m->chungcu->phuongxa->ten) . '</div>' : '';
                                return '<div class="fw-semibold">' . $cc . '</div>' . $px;
                            },
                        ],
                        [
                            'attribute' => 'search_chuho',
                            'label' => 'Chủ hộ',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelCanho, 'search_chuho', ['class' => 'form-control form-control-sm', 'placeholder' => 'Tên chủ hộ...']),
                            'value' => function ($m) {
                                $names = !empty($m->chuHos) ? \yii\helpers\ArrayHelper::getColumn($m->chuHos, 'hoten') : ($m->chuho_1 ? [$m->chuho_1] : []);
                                $names = array_filter($names);
                                return !empty($names) ? Html::encode(implode(', ', $names)) : '<span class="text-muted fst-italic">Chưa có</span>';
                            },
                        ],
                        [
                            'attribute' => 'search_so_qd',
                            'label' => 'Quyết định bố trí',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelCanho, 'search_so_qd', ['class' => 'form-control form-control-sm', 'placeholder' => 'Số QĐ...']),
                            'value' => function ($m) {
                                $qds = $m->qdDieuChinhs ?? [];
                                $soQd = !empty($qds) ? $qds[0]->so_qd : ($m->quyetdinh ?: $m->soqd_botri_bandau);
                                $pxBh = $m->qdBanHanhPhuongXa ? '<div class="small text-muted">Ban hành: ' . Html::encode($m->qdBanHanhPhuongXa->ten) . '</div>' : '';
                                return ($soQd ? '<span class="fw-semibold text-dark">' . Html::encode($soQd) . '</span>' : '-') . $pxBh;
                            },
                        ],
                        [
                            'attribute' => 'search_so_hd',
                            'label' => 'Hợp đồng & Giá trị',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelCanho, 'search_so_hd', ['class' => 'form-control form-control-sm', 'placeholder' => 'Số HĐ...']),
                            'value' => function ($m) {
                                $soHd = $m->so_hd ? 'HĐ: <strong>' . Html::encode($m->so_hd) . '</strong>' : '<span class="text-muted">Chưa nhập số HĐ</span>';
                                $gt = $m->giatri_hd ? '<div class="small text-muted">Giá trị: ' . number_format($m->giatri_hd, 0, ',', '.') . ' đ</div>' : '';
                                return $soHd . $gt;
                            },
                        ],
                        [
                            'attribute' => 'search_tiendo',
                            'label' => 'Tiến độ bố trí',
                            'hAlign' => 'center',
                            'format' => 'raw',
                            'filter' => Html::activeDropDownList($searchModelCanho, 'search_tiendo', $tiendoFilter, ['class' => 'form-select form-select-sm', 'prompt' => '- Tất cả -']),
                            'value' => function ($m) {
                                $tdId = (int) ($m->tiendo_id ?: 3);
                                $cls = ($tdId === 2) ? 'bg-success text-white' : 'bg-primary text-white';
                                $name = $m->tiendo ? $m->tiendo->ten : 'Đã có QĐ bố trí';
                                $html = '<span class="badge ' . $cls . ' px-2 py-1">' . Html::encode($name) . '</span>';
                                if (!empty($m->qd_khong_sudung)) {
                                    $html .= '<div class="mt-1"><span class="badge bg-danger text-white">QĐ chờ hoàn trả</span></div>';
                                }
                                return $html;
                            },
                        ],
                        [
                            'label' => 'Thao tác',
                            'hAlign' => 'center',
                            'width' => '95px',
                            'format' => 'raw',
                            'value' => function ($m) use ($canEditCanHo) {
                                $btns = [];
                                if ($canEditCanHo) {
                                    $btns[] = Html::button('<i class="fa fa-edit"></i>', [
                                        'class' => 'btn btn-sm btn-primary btn-open-hopdong',
                                        'data-url' => Url::to(['update-canho', 'id' => $m->id]),
                                        'data-title' => 'Hợp đồng & Bàn giao Căn hộ ' . ($m->sohieu_can ?: '#' . $m->id),
                                        'title' => 'Hành động',
                                        'data-pjax' => 0,
                                    ]);
                                }
                                $btns[] = Html::button('<i class="fa fa-route"></i>', [
                                    'class' => 'btn btn-sm btn-outline-info btn-open-hd-timeline',
                                    'data-url' => Url::to(['timeline', 'type' => 'canho', 'id' => $m->id]),
                                    'data-title' => 'Lộ trình hồ sơ Căn hộ ' . ($m->sohieu_can ?: '#' . $m->id),
                                    'title' => 'Xem lộ trình hồ sơ',
                                    'data-pjax' => 0,
                                ]);
                                return '<div class="d-flex justify-content-center gap-1">' . implode('', $btns) . '</div>';
                            },
                        ],
                    ],
                ]) ?>
            </div>
        </div>
    <?php elseif ($activeTab === 'nendat' && $canViewNenDat && $dataProviderNendat !== null): ?>
        <div class="block block-themed shadow-sm">
            <div class="block-header bg-success">
                <h3 class="block-title">
                    <i class="fa fa-map-marked-alt me-2"></i> Danh sách Nền đất đã ban hành QĐ bố trí — Hợp đồng &amp; Bàn giao (<?= number_format($dataProviderNendat->getTotalCount()) ?>)
                </h3>
            </div>
            <div class="block-content p-0">
                <?= GridView::widget([
                    'dataProvider' => $dataProviderNendat,
                    'filterModel' => $searchModelNendat,
                    'filterUrl' => Url::to(['index', 'tab' => 'nendat']),
                    'id' => 'grid-hd-nendat',
                    'striped' => true,
                    'condensed' => true,
                    'hover' => true,
                    'responsive' => true,
                    'columns' => [
                        ['class' => 'kartik\grid\SerialColumn', 'width' => '45px'],
                        [
                            'attribute' => 'search_ma_dinhdanh',
                            'label' => 'Mã định danh',
                            'hAlign' => 'center',
                            'filter' => Html::activeTextInput($searchModelNendat, 'search_ma_dinhdanh', ['class' => 'form-control form-control-sm', 'placeholder' => 'Mã ĐD...']),
                            'value' => function ($m) {
                                return $m->nd_madinhdanh ?: '-';
                            },
                        ],
                        [
                            'attribute' => 'search_nendat',
                            'label' => 'Mã nền',
                            'hAlign' => 'center',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelNendat, 'search_nendat', ['class' => 'form-control form-control-sm', 'placeholder' => 'Số nền...']),
                            'value' => function ($m) {
                                $label = $m->sohieu_can ?: ('#' . $m->id);
                                return Html::a(Html::encode($label), ['/quanly/nen-dat/view', 'id' => $m->id], ['target' => '_blank', 'data-pjax' => 0, 'class' => 'fw-bold text-primary text-decoration-none']);
                            },
                        ],
                        [
                            'attribute' => 'search_khu_tdc',
                            'label' => 'Khu HTKT & Địa bàn',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelNendat, 'search_khu_tdc', ['class' => 'form-control form-control-sm', 'placeholder' => 'Tên khu HTKT...']),
                            'value' => function ($m) {
                                $khu = $m->khuTdc ? Html::encode($m->khuTdc->ten_khu) : '-';
                                $pxObj = $m->phuongxa ?: ($m->khuTdc ? $m->khuTdc->phuongxa : null);
                                $px = $pxObj ? '<div class="small text-muted"><i class="fa fa-map-pin me-1"></i>' . Html::encode($pxObj->ten) . '</div>' : '';
                                return '<div class="fw-semibold">' . $khu . '</div>' . $px;
                            },
                        ],
                        [
                            'attribute' => 'search_chuho',
                            'label' => 'Chủ hộ',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelNendat, 'search_chuho', ['class' => 'form-control form-control-sm', 'placeholder' => 'Tên chủ hộ...']),
                            'value' => function ($m) {
                                $names = !empty($m->chuHos) ? \yii\helpers\ArrayHelper::getColumn($m->chuHos, 'hoten') : ($m->chuho_1 ? [$m->chuho_1] : []);
                                $names = array_filter($names);
                                return !empty($names) ? Html::encode(implode(', ', $names)) : '<span class="text-muted fst-italic">Chưa có</span>';
                            },
                        ],
                        [
                            'attribute' => 'search_so_qd',
                            'label' => 'Quyết định bố trí',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelNendat, 'search_so_qd', ['class' => 'form-control form-control-sm', 'placeholder' => 'Số QĐ...']),
                            'value' => function ($m) {
                                $qds = $m->qdDieuChinhs ?? [];
                                $soQd = !empty($qds) ? $qds[0]->so_qd : ($m->soqd_botri_bandau ?: $m->quyetdinh);
                                $pxBh = $m->qdBanHanhPhuongXa ? '<div class="small text-muted">Ban hành: ' . Html::encode($m->qdBanHanhPhuongXa->ten) . '</div>' : '';
                                return ($soQd ? '<span class="fw-semibold text-dark">' . Html::encode($soQd) . '</span>' : '-') . $pxBh;
                            },
                        ],
                        [
                            'attribute' => 'search_so_hd',
                            'label' => 'Hợp đồng & Giá trị',
                            'format' => 'raw',
                            'filter' => Html::activeTextInput($searchModelNendat, 'search_so_hd', ['class' => 'form-control form-control-sm', 'placeholder' => 'Số HĐ...']),
                            'value' => function ($m) {
                                $soHd = $m->so_hd ? 'HĐ: <strong>' . Html::encode($m->so_hd) . '</strong>' : '<span class="text-muted">Chưa nhập số HĐ</span>';
                                $gt = $m->giatri_hd ? '<div class="small text-muted">Giá trị: ' . number_format($m->giatri_hd, 0, ',', '.') . ' đ</div>' : '';
                                return $soHd . $gt;
                            },
                        ],
                        [
                            'attribute' => 'search_tiendo',
                            'label' => 'Tiến độ bố trí',
                            'hAlign' => 'center',
                            'format' => 'raw',
                            'filter' => Html::activeDropDownList($searchModelNendat, 'search_tiendo', $tiendoFilter, ['class' => 'form-select form-select-sm', 'prompt' => '- Tất cả -']),
                            'value' => function ($m) {
                                $tdId = (int) ($m->tiendo_id ?: 3);
                                $cls = ($tdId === 2) ? 'bg-success text-white' : 'bg-primary text-white';
                                $name = $m->tiendo ? $m->tiendo->ten : 'Đã có QĐ bố trí';
                                $html = '<span class="badge ' . $cls . ' px-2 py-1">' . Html::encode($name) . '</span>';
                                if (!empty($m->qd_khong_sudung)) {
                                    $html .= '<div class="mt-1"><span class="badge bg-danger text-white">QĐ chờ hoàn trả</span></div>';
                                }
                                return $html;
                            },
                        ],
                        [
                            'label' => 'Thao tác',
                            'hAlign' => 'center',
                            'width' => '95px',
                            'format' => 'raw',
                            'value' => function ($m) use ($canEditNenDat) {
                                $btns = [];
                                if ($canEditNenDat && AuthService::canEditHopDongNenDat($m)) {
                                    $btns[] = Html::button('<i class="fa fa-edit"></i>', [
                                        'class' => 'btn btn-sm btn-primary btn-open-hopdong',
                                        'data-url' => Url::to(['update-nendat', 'id' => $m->id]),
                                        'data-title' => 'Hợp đồng & Bàn giao Nền đất ' . ($m->sohieu_can ?: '#' . $m->id),
                                        'title' => 'Hành động',
                                        'data-pjax' => 0,
                                    ]);
                                }
                                $btns[] = Html::button('<i class="fa fa-route"></i>', [
                                    'class' => 'btn btn-sm btn-outline-info btn-open-hd-timeline',
                                    'data-url' => Url::to(['timeline', 'type' => 'nendat', 'id' => $m->id]),
                                    'data-title' => 'Lộ trình hồ sơ Nền đất ' . ($m->sohieu_can ?: '#' . $m->id),
                                    'title' => 'Xem lộ trình hồ sơ',
                                    'data-pjax' => 0,
                                ]);
                                return '<div class="d-flex justify-content-center gap-1">' . implode('', $btns) . '</div>';
                            },
                        ],
                    ],
                ]) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php Pjax::end(); ?>
</div>

<!-- Modal Hành động (Hợp đồng & Bàn giao / Lộ trình) -->
<div class="modal fade" id="modal-hopdong" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title mb-0 text-white" id="modalHopdongLabel">Hợp đồng &amp; Bàn giao</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body p-3" id="modal-hopdong-content">
                <div class="text-center py-5"><div class="spinner-border text-primary"></div></div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerCss(<<<CSS
#modal-hopdong .modal-dialog { max-width: 95vw !important; width: 95vw !important; }
@media (min-width: 1400px) {
    #modal-hopdong .modal-dialog { max-width: 1360px !important; width: 95% !important; }
}
CSS);

$js = <<<JS
(function($) {
    var hdModal = new bootstrap.Modal(document.getElementById('modal-hopdong'));

    function loadIntoModal(title, url) {
        $('#modalHopdongLabel').html('<i class="fa fa-file-contract me-2"></i>' + title);
        $('#modal-hopdong-content').html('<div class="text-center py-5"><div class="spinner-border text-primary"></div><div class="mt-2 text-muted">Đang tải dữ liệu...</div></div>');
        hdModal.show();
        $('#modal-hopdong-content').load(url, function(res, status, xhr) {
            if (status === 'error') {
                $('#modal-hopdong-content').html('<div class="alert alert-danger mb-0">' + (xhr.responseText || xhr.statusText) + '</div>');
            }
        });
    }

    $(document).on('click', '.btn-open-hopdong, .btn-open-hd-timeline', function(e) {
        e.preventDefault();
        loadIntoModal($(this).data('title') || 'Thông tin', $(this).data('url'));
    });

    $(document).on('click', '.btn-hd-submit', function() {
        $('#hd-handover-action').val($(this).data('action') || 'chuabangiao');
    });

    $(document).on('submit', '#form-hopdong-modal', function(e) {
        e.preventDefault();
        var form = this;
        var \$form = $(form);
        var act = $('#hd-handover-action').val() || 'chuabangiao';
        var \$btns = \$form.find('button[type="submit"]');
        var \$clicked = \$form.find('button[type="submit"][data-action="' + act + '"]');
        var orig = \$clicked.html();

        \$btns.prop('disabled', true);
        \$clicked.html('<i class="fa fa-spinner fa-spin me-1"></i> Đang lưu...');

        $.ajax({
            url: \$form.attr('action'),
            type: 'POST',
            data: new FormData(form),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res && res.success) {
                    hdModal.hide();
                    alert(res.message || 'Cập nhật thành công!');
                    $.pjax.reload({container: '#pjax-hopdong', timeout: false});
                } else {
                    alert((res && res.message) ? res.message : 'Có lỗi xảy ra khi lưu.');
                    \$btns.prop('disabled', false);
                    \$clicked.html(orig);
                }
            },
            error: function(xhr) {
                alert('Lỗi: ' + (xhr.responseText || xhr.statusText));
                \$btns.prop('disabled', false);
                \$clicked.html(orig);
            }
        });
    });
})(jQuery);
JS;
$this->registerJs($js);
?>
