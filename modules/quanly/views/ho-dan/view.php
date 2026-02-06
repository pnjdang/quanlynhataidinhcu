<?php

use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\quanly\models\HoDan */
?>
<div class="ho-dan-view">
 
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'ma_hs',
            'ten:ntext',
            'cccd:ntext',
            'diachi_thuongtru:ntext',
            'diachi_giaitoa:ntext',
            'giaitoa_id',
            'vitridat_id',
            'mota_vitri:ntext',
            'tong_dt_thuhoi',
            'dt_dat_o',
            'dt_dat_nn',
            'dt_dat_khac',
            'giatri_bt_dat_o',
            'tong_giatri_bt_dat',
            'tong_dt_xaydung',
            'dt_nha',
            'dt_congtrinh_khac',
            'dt_san',
            'tong_giatri_bt_ht',
            'hoso_id',
            'tieuchuan_tdc:ntext',
            'ghichu:ntext',
            'status',
            'created_at',
            'created_by',
            'updated_at',
            'updated_by',
            'thanhvien:ntext',
        ],
    ]) ?>

</div>
