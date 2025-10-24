<?php

use yii\helpers\Html;

$this->title = 'Chi tiết chung cư';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs("
let currentIndex = 0;
const images = " . json_encode($images) . ";

function showImage(index) {
    if (index < 0) index = images.length - 1;
    if (index >= images.length) index = 0;
    
    currentIndex = index;
    
    // Update main image
    $('#mainImage').attr('src', images[index]);
    
    // Update counter
    $('#imageCounter').text((index + 1) + ' / ' + images.length);
    
    // Update active thumbnail
    $('.thumbnail-wrapper').removeClass('active');
    $('.thumbnail-wrapper').eq(index).addClass('active');
    
    // Scroll thumbnail into view
    const thumbnail = $('.thumbnail-wrapper').eq(index)[0];
    if (thumbnail) {
        thumbnail.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
    }
}

$(document).ready(function() {
    showImage(0);
    
    $('#prevBtn').click(function() {
        showImage(currentIndex - 1);
    });
    
    $('#nextBtn').click(function() {
        showImage(currentIndex + 1);
    });
    
    $('.thumbnail-wrapper').click(function() {
        const index = $(this).data('index');
        showImage(index);
    });
    
    // Keyboard navigation
    $(document).keydown(function(e) {
        if (e.key === 'ArrowLeft') showImage(currentIndex - 1);
        if (e.key === 'ArrowRight') showImage(currentIndex + 1);
    });
});
");
?>
<div class="block block-themed">
    <div class="block-header bg-primary">
        <h3 class="block-title"><?= Html::encode($this->title) ?></h3>
    </div>
    <div class="block-content">
        <div class="row pb-3">
            <div class="image-slider-container">
                <div class="main-image-wrapper">
                    <img id="mainImage" class="main-image" src="" alt="Property Image">

                    <button class="nav-button prev" id="prevBtn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M12 16L6 10L12 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    <button class="nav-button next" id="nextBtn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M8 4L14 10L8 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div class="image-counter" id="imageCounter">1 / <?= count($images) ?></div>
                </div>

                <div class="thumbnail-container">
                    <?php foreach ($images as $index => $image): ?>
                        <div class="thumbnail-wrapper" data-index="<?= $index ?>">
                            <img class="thumbnail" src="<?= Html::encode($image) ?>" alt="Thumbnail <?= $index + 1 ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <h3> Chung cư HQC 3PN 47m2</h3>
        </div>

        <!-- Thông tin dự án -->
        <div class="row pb-3">
            <div class="col-lg-12">
                <h4 class="content-heading">Thông tin dự án</h4>
                <span>
                    DT 54m², 2PN, 2WC. Giá 1 tỷ. </br>
                    Đã có sổ năm 2021. Sổ hồng lâu dài.</br>
                    Thanh toán 750tr. Nhận nhà, góp 1th 4tr.</br>
                    Vị trí: MT Nguyễn Văn Linh, ngay chợ Bình Điền Q8. Cách trung tâm Huyện Bình Chánh 2km, đi Q1, Q5, Q6, Q7, Q8... Hết 5 - 20p. Gần trường Đại Học Văn Hiến, Đại Học Kinh tế, Làng Đại Học, Bệnh viện Bình Chánh, BV Nhi Đồng, nhà văn hóa thiếu nhi, trường học từ mầm non đến đại học...</br>
                    Tiện ích: Siêu thị, công viên, phòng gym, spa, khu cafe, khu ăn uống, khu vui chơi trẻ em,... Gần trường học.</br>
                    Thiết kế chuẩn Căn nào cũng có ban công riêng, sân phơi riêng, phòng khách, phòng ngủ, WC... Thoáng mát.</br>
                </span>
            </div>
        </div>
    </div>
    <!-- Buttons -->
    <div class="block-content">
        <div class="row pb-3">
            <div class="col-lg-12">
                <?= Html::a("<i class='fa fa-pencil'></i> Cập nhật", "#", [
                    'class' => 'btn btn-warning float-left'
                ]) ?>
                <?= Html::a("<i class='fa fa-angle-left'></i> Quay lại", "javascript:window.history.back()", [
                    'class' => 'btn btn-outline-secondary float-right'
                ]) ?>
            </div>
        </div>
    </div>
</div>