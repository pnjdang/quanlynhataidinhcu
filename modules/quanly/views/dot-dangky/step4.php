<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Bước 4. Tạo Mã định danh';
$this->params['breadcrumbs'][] = ['label' => 'Danh sách đợt đăng ký', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ten, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = $this->title;    
?>

<div class="dot-dangky-step4">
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
                <li class="nav-item"><a class="nav-link <?= ($checkStep2) ? '' : 'disabled' ?>" href="<?= ($checkStep2) ? Url::to(['step3', 'id' => $model->id]) : 'javascript:void(0)' ?>">3. Chọn căn hộ/nền đất</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold <?= ($checkStep3) ? '' : 'disabled' ?>" href="<?= ($checkStep3) ? Url::to(['step4', 'id' => $model->id]) : 'javascript:void(0)' ?>">4. Tạo Mã định danh</a></li>
            </ul>
        </div>
    </div>

    <!-- Màn hình thành công (ẩn mặc định) -->
    <div class="block block-themed block-transparent bg-success-light" id="success-screen" style="display: none;">
        <div class="block-content text-center py-5">
            <div class="py-4">
                <i class="fa fa-check-circle text-success fa-4x mb-3"></i>
                <h3 class="fw-bold text-success">Cấp mã định danh thành công!</h3>
                <p class="fs-lg text-muted">Hệ thống đã xử lý xong yêu cầu của bạn.</p>
                <div class="mt-4">
                    <a href="<?= Url::to(['/phuongxa/duan-dtc/index']) ?>" class="btn btn-alt-success me-2">
                        <i class="fa fa-arrow-left me-1"></i> Về danh sách dự án
                    </a>
                    <a href="<?= Url::to(['view', 'id' => $model->id]) ?>" class="btn btn-success">
                        <i class="fa fa-eye me-1"></i> Xem chi tiết đợt đăng ký
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Màn hình chính -->
    <div class="block block-themed" id="main-screen">
        <div class="block-header">
            <h3 class="block-title">Xác nhận thông tin và Gửi mã định danh</h3>
        </div>
        <div class="block-content">
            <!-- Danh sách Hộ dân -->
            <?php
            $processMap = \yii\helpers\ArrayHelper::map((new \yii\db\Query())
                ->select(['ho_dan_id', 'process_id'])
                ->from('resettlement_process')
                ->where(['dot_dangky_id' => $model->id])
                ->all(), 'ho_dan_id', 'process_id');
            ?>
            <h5 class="fw-bold border-bottom pb-2 mb-3"><i class="fa fa-users me-1"></i> Danh sách Hộ dân (<?= count($hoDans) ?>)</h5>
            <div class="table-responsive mb-4" style="max-height: 300px;">
                <table class="table table-bordered table-striped table-vcenter table-sm">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th>Mã định danh</th>
                            <th>Họ và tên</th>
                            <th>CCCD</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hoDans as $index => $hd): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td class="text-center fw-bold text-primary"><?= isset($processMap[$hd->id]) ? Html::encode($processMap[$hd->id]) : '' ?></td>
                            <td><?= Html::encode($hd->ten) ?></td>
                            <td><?= Html::encode($hd->cccd) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($hoDans)): ?>
                            <tr><td colspan="5" class="text-center text-muted">Chưa có hộ dân nào được chọn</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <!-- Danh sách Căn hộ -->
                <div class="col-md-6">
                    <h5 class="fw-bold border-bottom pb-2 mb-3"><i class="fa fa-building me-1"></i> Danh sách Căn hộ (<?= count($canHos) ?>)</h5>
                    <div class="table-responsive mb-4" style="max-height: 300px;">
                        <table class="table table-bordered table-striped table-vcenter table-sm">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Số hiệu</th>
                                    <th>Tầng</th>
                                    <th>Diện tích</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($canHos as $index => $ch): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= Html::encode($ch->sohieu_can) ?></td>
                                    <td><?= Html::encode($ch->tang) ?></td>
                                    <td><?= Html::encode($ch->dientich) ?> m²</td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($canHos)): ?>
                                    <tr><td colspan="4" class="text-center text-muted">Không có căn hộ</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Danh sách Nền đất -->
                <div class="col-md-6">
                    <h5 class="fw-bold border-bottom pb-2 mb-3"><i class="fa fa-map me-1"></i> Danh sách Nền đất (<?= count($nenDats) ?>)</h5>
                    <div class="table-responsive mb-4" style="max-height: 300px;">
                        <table class="table table-bordered table-striped table-vcenter table-sm">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Số thửa</th>
                                    <th>Diện tích</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($nenDats as $index => $nd): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= Html::encode($nd->sothua ?? 'N/A') ?></td>
                                    <td><?= Html::encode($nd->dientich) ?> m²</td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($nenDats)): ?>
                                    <tr><td colspan="3" class="text-center text-muted">Không có nền đất</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <div class="block-content block-content-full bg-body-light d-flex justify-content-between">
            <a href="<?= Url::to(['step3', 'id' => $model->id]) ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Quay lại Bước 3</a>
            <button type="button" class="btn btn-success" id="btn-finish">
                <i class="fa fa-check"></i> Hoàn thành & Gửi mã
            </button>
        </div>
    </div>
</div>

<?php
$urlSubmit = Url::to(['/phuongxa/duan-dtc/test']);
$dotId = $model->id;

$js = <<<JS
    $('#btn-finish').click(function() {
        if (confirm('Bạn có chắc chắn muốn hoàn thành và tạo mã định danh cho đợt đăng ký này không?')) {
            var btn = $(this);
            var originalText = btn.html();
            
            // Loading state
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Đang xử lý...');

            $.ajax({
                url: '$urlSubmit',
                type: 'POST',
                data: { id: '$dotId' },
                success: function(response) {
                    if (response.success) {
                        // Ẩn màn hình chính, hiện màn hình thành công
                        $('#main-screen').slideUp();
                        $('#success-screen').slideDown();
                    } else {
                        alert('Có lỗi xảy ra: ' + response.message);
                        btn.prop('disabled', false).html(originalText);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Lỗi kết nối hệ thống: ' + error);
                    btn.prop('disabled', false).html(originalText);
                }
            });
        }
    });
JS;
$this->registerJs($js);
?>
