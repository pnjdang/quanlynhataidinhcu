<?php
use yii\helpers\Html;
use yii\helpers\Url;
use kartik\grid\GridView;

$this->title = 'Bước 3: Chọn Dự án TĐC';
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
            <h3 class="block-title">Chọn Dự án có quỹ nhà/đất trống</h3>
            <div class="block-options">
                <span class="badge bg-primary me-2">Tổng cộng: <span id="count-sum">0</span></span>
                <span class="badge bg-info text-dark me-2">Căn hộ: <span id="count-canho">0</span></span>
                <span class="badge bg-warning text-dark">Nền đất: <span id="count-nendat">0</span></span>
            </div>
        </div>
        
        <?= Html::beginForm(['save-step3', 'id' => $model->id], 'post', ['id' => 'form-step3']) ?>
        <div class="block-content p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'id' => 'grid-projects',
                'pjax' => false,
                'summary' => false,
                'columns' => [
                    [
                        'class' => 'kartik\grid\CheckboxColumn',
                        'headerOptions' => ['class' => 'kartik-sheet-style'],
                        'checkboxOptions' => function ($model, $key, $index, $column) use ($selectedProjectIds) {
                            return ['checked' => in_array($key, $selectedProjectIds)];
                        }
                    ],
                    [
                        'class' => 'kartik\grid\SerialColumn',
                        'width' => '50px',
                    ],
                    [
                        'attribute' => 'ten',
                        'label' => 'Tên Dự án',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return Html::a($model->ten, ['/quanly/du-an/view', 'id' => $model->id], ['target' => '_blank', 'data-pjax' => 0]);
                        }
                    ],
                    [
                        'attribute' => 'count_canho',
                        'label' => 'Số căn hộ trống',
                        'hAlign' => 'center',
                        'format' => ['decimal', 0],
                        'contentOptions' => function ($model) {
                            return ['class' => 'fw-bold text-info', 'data-canho' => $model->count_canho];
                        }
                    ],
                    [
                        'attribute' => 'count_nendat',
                        'label' => 'Số nền đất trống',
                        'hAlign' => 'center',
                        'format' => ['decimal', 0],
                        'contentOptions' => function ($model) {
                            return ['class' => 'fw-bold text-warning', 'data-nendat' => $model->count_nendat];
                        }
                    ],
                ],
                'rowOptions' => function($model) {
                    // Thêm data attribute vào dòng để JS dễ đọc
                    return [
                        'data-canho' => $model->count_canho,
                        'data-nendat' => $model->count_nendat
                    ];
                }
            ]); ?>
        </div>

        <div class="block-content block-content-full bg-body-light d-flex justify-content-between">
            <a href="<?= Url::to(['step2', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 2</a>
            <?= Html::submitButton("Lưu và Tiếp tục <i class='fa fa-arrow-right'></i>", ['class' => 'btn btn-primary']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php
$js = <<<JS
    function calculateTotals() {
        var totalCanHo = 0;
        var totalNenDat = 0;
        
        // Duyệt qua các checkbox được chọn
        $('#grid-projects .kv-row-checkbox:checked').each(function() {
            var row = $(this).closest('tr');
            var c = parseInt(row.attr('data-canho')) || 0;
            var n = parseInt(row.attr('data-nendat')) || 0;
            
            totalCanHo += c;
            totalNenDat += n;
        });

        $('#count-canho').text(new Intl.NumberFormat().format(totalCanHo));
        $('#count-nendat').text(new Intl.NumberFormat().format(totalNenDat));
        $('#count-sum').text(new Intl.NumberFormat().format(totalCanHo + totalNenDat));
    }

    // Lắng nghe sự kiện change trên checkbox (bao gồm cả check all)
    $(document).on('change', '#grid-projects .kv-row-checkbox, #grid-projects .select-on-check-all', function() {
        calculateTotals();
    });

    // Tính toán ban đầu (nếu có dữ liệu cũ được check sẵn - logic này cần xử lý thêm ở controller nếu muốn giữ state)
    calculateTotals();
JS;
$this->registerJs($js, \yii\web\View::POS_READY);
?>
