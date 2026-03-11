<?php

/**
 * Created by PhpStorm.
 * User: MinhDuc
 * Date: 4/22/2017
 * Time: 10:15 AM
 */
?>

<!-- <footer id="page-footer" class="bg-primary">
    <div class="content py-2 px-7">
        <div class="row font-size-sm">
            <div class="col-lg-12 text-white text-center">
                <div class="text-uppercase text-white font-weight-bold">Cổng chia sẻ nội bộ và công khai dữ liệu GIS của quận - huyện</div>
            </div>
        </div>
    </div>
</footer> -->

<div class="content py-2 px-7 bg-dark">
    <div class="row">
        <div class="col-lg-12 text-white text-center font-size-sm">
            <span>© <?= date('Y') ?> <a href="http://gitc.com.vn/" target="_blank" class="text-uppercase text-white">GITC</a> <span>
        </div>
    </div>
</div>

<script>
    const alertCard = document.querySelector('.kv-alert-container');

    if (alertCard != undefined || alertCard != null) {
        setTimeout(() => {
            alertCard.style.display = "none";
        }, 3000);
    }
</script>
