<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Bước 3: Chọn căn hộ/nền đất';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;   
?>

<div class="dot-dangky-step3">
    <?php
    $checkStep2 = \app\modules\quanly\models\DotHodan::find()->where(['dot_id' => $model->id])->exists();
    $checkStep3 = \app\modules\quanly\models\DotNendat::find()->where(['dot_id' => $model->id])->exists() 
            || \app\modules\quanly\models\DotCanho::find()->where(['dot_id' => $model->id])->exists();
    ?>
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills nav-fill bg-white p-2 rounded shadow-sm">
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['update', 'id' => $model->id]) ?>">1. Nhập thông tin đợt</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= Url::to(['step2', 'id' => $model->id]) ?>">2. Nhập danh sách hộ dân</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(['step3', 'id' => $model->id]) : 'javascript:void(0)' ?>">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link <?= ($checkStep3) ? '' : 'disabled' ?>" href="<?= ($checkStep3) ? Url::to(['step4', 'id' => $model->id]) : 'javascript:void(0)' ?>">4. Tạo Mã định danh</a></li>
            </ul>
        </div>
    </div>

    <div class="block block-themed">
        <div class="block-header">
            <h3 class="block-title">Chọn danh sách Căn hộ / Nền đất</h3>
            <div class="block-options">
                <span class="badge bg-warning text-dark me-2">Đã chọn Căn hộ: <span id="count-canho">0</span></span>
                <span class="badge bg-warning text-dark">Đã chọn Nền đất: <span id="count-nendat">0</span></span>
            </div>
        </div>
        <div class="block-content block-content-full">
            <!-- Tabs -->
            <ul class="nav nav-tabs nav-tabs-block" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="tab-canho" data-bs-toggle="tab" data-bs-target="#content-canho" type="button" role="tab">
                        <i class="fa fa-building me-1"></i> Căn hộ
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="tab-nendat" data-bs-toggle="tab" data-bs-target="#content-nendat" type="button" role="tab">
                        <i class="fa fa-map me-1"></i> Nền đất
                    </button>
                </li>
            </ul>

            <div class="tab-content p-3 border border-top-0" style="max-height: 600px; overflow-y: auto;">
                <!-- Tab Căn hộ -->
                <div class="tab-pane fade show active" id="content-canho" role="tabpanel">
                    <?php Pjax::begin(['id' => 'pjax-canho', 'timeout' => false, 'enablePushState' => false]); ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProviderCanHo,
                        'filterModel' => $searchModelCanHo,
                        'id' => 'grid-canho',
                        'pjax' => false, // Tắt pjax nội bộ của gridview để dùng pjax bao ngoài
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'sohieu_can',
                            'tang',
                            'dientich',
                            [
                                'attribute' => 'tinhtrangvatly_id',
                                'value' => 'tinhtrangvatly.ten',
                                'label' => 'Tình trạng vật lý'
                            ],
                            [
                                'attribute' => 'is_selected',
                                'label' => 'Hành động',
                                'format' => 'raw',
                                'filter' => [1 => 'Đã chọn', 0 => 'Chưa chọn'],
                                'value' => function ($model) {
                                    return Html::button('Chọn', [
                                        'class' => 'btn btn-sm btn-outline-primary btn-select-canho',
                                        'data-id' => $model->id,
                                        'onclick' => "toggleSelection(this, 'canho', $model->id)"
                                    ]);
                                },
                            ],
                        ],
                    ]); ?>
                    <?php Pjax::end(); ?>
                </div>

                <!-- Tab Nền đất -->
                <div class="tab-pane fade" id="content-nendat" role="tabpanel">
                    <?php Pjax::begin(['id' => 'pjax-nendat', 'timeout' => false, 'enablePushState' => false]); ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProviderNenDat,
                        'filterModel' => $searchModelNenDat,
                        'id' => 'grid-nendat',
                        'pjax' => false,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'sothua', // Giả sử tên cột là sothua
                            'dientich',
                            [
                                'attribute' => 'trangthaisudung_ten', // Cần thêm vào NenDatSearch tương tự CanHoSearch
                                'value' => 'trangthaisudung.ten', // Giả sử relation
                                'label' => 'Tình trạng sử dụng'
                            ],
                            [
                                'attribute' => 'is_selected',
                                'label' => 'Hành động',
                                'format' => 'raw',
                                'filter' => [1 => 'Đã chọn', 0 => 'Chưa chọn'],
                                'value' => function ($model) {
                                    return Html::button('Chọn', [
                                        'class' => 'btn btn-sm btn-outline-primary btn-select-nendat',
                                        'data-id' => $model->id,
                                        'onclick' => "toggleSelection(this, 'nendat', $model->id)"
                                    ]);
                                },
                            ],
                        ],
                    ]); ?>
                    <?php Pjax::end(); ?>
                </div>
            </div>
        </div>

        <?= Html::beginForm(['save-step3', 'id' => $model->id], 'post', ['id' => 'form-step3']) ?>
            <?= Html::hiddenInput('selected_canho_ids', '', ['id' => 'input-selected-canho']) ?>
            <?= Html::hiddenInput('selected_nendat_ids', '', ['id' => 'input-selected-nendat']) ?>
            
        <div class="block-content block-content-full bg-body-light d-flex justify-content-between">
            <a href="<?= Url::to(['step2', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 2</a>
            <?= Html::submitButton("Lưu và Tiếp tục <i class='fa fa-arrow-right'></i>", ['class' => 'btn btn-primary', 'onclick' => 'prepareSubmit()']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php
$selectedCanHoJson = json_encode($selectedCanHo ?? []);
$selectedNenDatJson = json_encode($selectedNenDat ?? []);

$js = <<<JS
    // Khởi tạo mảng chứa ID đã chọn từ PHP
    var selectedCanHo = {$selectedCanHoJson}.map(String);
    var selectedNenDat = {$selectedNenDatJson}.map(String);

    var updateUI = function() {
        // Cập nhật giao diện cho Căn hộ
        $('.btn-select-canho').each(function() {
            var id = $(this).data('id').toString();
            var row = $(this).closest('tr');
            if (selectedCanHo.includes(id)) {
                $(this).removeClass('btn-outline-primary').addClass('btn-danger').text('Xóa');
                row.addClass('table-success');
            } else {
                $(this).removeClass('btn-danger').addClass('btn-outline-primary').text('Chọn');
                row.removeClass('table-success');
            }
        });
        $('#count-canho').text(selectedCanHo.length);

        // Cập nhật giao diện cho Nền đất
        $('.btn-select-nendat').each(function() {
            var id = $(this).data('id').toString();
            var row = $(this).closest('tr');
            if (selectedNenDat.includes(id)) {
                $(this).removeClass('btn-outline-primary').addClass('btn-danger').text('Xóa');
                row.addClass('table-success');
            } else {
                $(this).removeClass('btn-danger').addClass('btn-outline-primary').text('Chọn');
                row.removeClass('table-success');
            }
        });
        $('#count-nendat').text(selectedNenDat.length);
    }

    window.toggleSelection = function(btn, type, id) {
        id = id.toString();
        var list = (type === 'canho') ? selectedCanHo : selectedNenDat;
        var index = list.indexOf(id);

        if (index > -1) {
            list.splice(index, 1); // Xóa nếu đã tồn tại
        } else {
            list.push(id); // Thêm nếu chưa có
        }
        updateUI();
    }

    window.prepareSubmit = function() {
        $('#input-selected-canho').val(selectedCanHo.join(','));
        $('#input-selected-nendat').val(selectedNenDat.join(','));
    }

    // Initial call
    updateUI();

    $(document).on('pjax:success', function() {
        updateUI();
    });
JS;
$this->registerJs($js, \yii\web\View::POS_READY);
?>
