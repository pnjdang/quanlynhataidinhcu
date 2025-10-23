<header id="page-header" class="bg-primary-darker">
    <div class="content-header">
        <div class="d-flex align-items-center h-100 pb-2">
            <a class="text-center h-100" href="<?= Yii::$app->homeUrl ?>">
                <img src="<?= Yii::$app->params['logoUrl'] ?>" width="100%" alt="logo" class="h-100" id="logo-header">
            </a>
            <div class="pt-4 ps-4 text-white">
                <h3><?= Yii::$app->params['siteName'] ?></h3>
            </div>
        </div>
        <div class="">
            <div class="dropdown">
                <button type="button" class="btn btn-light" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-user"></i>
                    <span class="" id="header-btn_title"><?= (!Yii::$app->user->isGuest) ? Yii::$app->user->identity->username : 'Admin' ?></span>
                    <i class="fa fa-fw fa-angle-down ml-1 d-none d-sm-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right p-0" aria-labelledby="page-header-user-dropdown">
                    <div class="p-2">
                        <a class="dropdown-item" href="<?= Yii::$app->urlManager->createUrl(['/user/auth-user/profile']) ?>">
                            <i class="fa fa-cogs me-1"></i> Quản trị hệ thống
                        </a>
                        <a class="dropdown-item" href="<?= Yii::$app->urlManager->createUrl(['user/auth/logout']) ?>">
                            <i class="far fa-fw fa-arrow-alt-circle-left mr-1"></i> Đăng xuất
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</header>