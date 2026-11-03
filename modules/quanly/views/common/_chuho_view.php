<?php

use app\modules\quanly\models\ChuHo;
use yii\helpers\Html;

/* @var $model app\modules\quanly\models\CanHo|app\modules\quanly\models\NenDat */
$chuHos = $model->chuHos;
?>

<div class="row border-top pt-3 mt-3">
    <div class="col-md-12">
        <h6 class="fw-bold text-primary mb-3">
            <i class="fa fa-users me-1"></i> Danh sách Chủ hộ / Thành viên trong hộ
            <?php if (!empty($chuHos)): ?>
                <span class="badge bg-secondary"><?= count($chuHos) ?> thành viên</span>
            <?php endif; ?>
        </h6>
        <?php if (!empty($chuHos)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-sm table-hover align-middle">
                    <thead class="table-light text-center small">
                        <tr>
                            <th style="width: 40px;">STT</th>
                            <th>Họ và tên</th>
                            <th>Ngày sinh</th>
                            <th>Số CCCD</th>
                            <th>Ngày cấp</th>
                            <th>Nơi cấp</th>
                            <th>Số ĐT</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($chuHos as $idx => $chuHo): ?>
                            <tr>
                                <td class="text-center fw-bold"><?= $idx + 1 ?></td>
                                <td class="fw-semibold">
                                    <?= Html::encode($chuHo->hoten) ?>
                                </td>
                                <td class="text-center"><?= ChuHo::toDisplayDate($chuHo->ngaysinh) ?: '-' ?></td>
                                <td class="text-center fw-bold"><?= Html::encode($chuHo->cccd) ?: '-' ?></td>
                                <td class="text-center"><?= ChuHo::toDisplayDate($chuHo->ngaycap) ?: '-' ?></td>
                                <td><?= Html::encode($chuHo->noicap) ?: '-' ?></td>
                                <td><?= Html::encode($chuHo->sdt) ?: '-' ?></td>
                                <td><?= Html::encode($chuHo->ghichu) ?: '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted small fst-italic mb-0">Chưa có danh sách chủ hộ được lưu chi tiết.</p>
        <?php endif; ?>
    </div>
</div>

