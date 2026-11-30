<?php

use app\modules\quanly\services\SysConfigService;
use yii\helpers\Html;

$dynamicSiteName = '';
try {
    $dynamicSiteName = (string) SysConfigService::get('site.name', '');
} catch (\Throwable $e) {
    $dynamicSiteName = '';
}
$headerSiteName = $dynamicSiteName !== '' ? $dynamicSiteName : (Yii::$app->params['siteName'] ?? '');
?>
<header id="page-header" class="bg-hcmc">
    <div class="content-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <a class="flex-shrink-0" href="<?= Yii::$app->homeUrl ?>">
                <img src="<?= Yii::$app->params['logoUrl'] ?>" alt="logo" style="height: 40px; width: auto;" id="logo-header">
            </a>
            <div class="ms-3 text-white d-none d-lg-block">
                <h3 class="mb-0 fs-5"><?= Html::encode($headerSiteName) ?></h3>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <div class="dropdown d-inline-block">
                <button type="button" class="btn btn-light" id="page-header-user-dropdown" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-user"></i>
                    <span class="d-none d-sm-inline-block ms-1" id="header-btn_title"><?= (!Yii::$app->user->isGuest) ? Html::encode(Yii::$app->user->identity->username) : '_' ?></span>
                    <i class="fa fa-fw fa-angle-down ml-1 d-none d-sm-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-end p-0" aria-labelledby="page-header-user-dropdown">
                    <div class="p-2">
                        <a class="dropdown-item" href="<?= Yii::$app->urlManager->createUrl(['/quanly/tai-khoan/index']) ?>">
                            <i class="fa fa-fw fa-id-card me-1"></i> Tài khoản cá nhân
                        </a>
                        <a class="dropdown-item" href="<?= Yii::$app->urlManager->createUrl(['/quanly/tai-khoan/index', 'tab' => 'password']) ?>">
                            <i class="fa fa-fw fa-key me-1"></i> Đổi mật khẩu
                        </a>
                        <a class="dropdown-item" href="<?= Yii::$app->urlManager->createUrl(['/quanly/thong-bao/index', 'tab' => 'prefs']) ?>">
                            <i class="fa fa-fw fa-bell me-1"></i> Cài đặt thông báo
                        </a>
                        <div role="separator" class="dropdown-divider my-1"></div>
                        <a class="dropdown-item" href="<?= Yii::$app->urlManager->createUrl(['user/auth/logout']) ?>">
                            <i class="far fa-fw fa-arrow-alt-circle-left me-1"></i> Đăng xuất
                        </a>
                    </div>
                </div>
            </div>

            <?= $this->render('@app/modules/quanly/views/common/_header_bell') ?>
        </div>
    </div>
</header>
