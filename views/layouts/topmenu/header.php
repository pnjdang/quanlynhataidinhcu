<header id="page-header" class="bg-primary-darker">
    <div class="content-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <a class="flex-shrink-0" href="<?= Yii::$app->homeUrl ?>">
                <img src="<?= Yii::$app->params['logoUrl'] ?>" alt="logo" style="height: 40px; width: auto;" id="logo-header">
            </a>
            <div class="ms-3 text-white d-none d-lg-block">
                <h3 class="mb-0 fs-5"><?= Yii::$app->params['siteName'] ?></h3>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <div class="dropdown d-inline-block">
                <button type="button" class="btn btn-light" id="page-header-user-dropdown" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-user"></i>
                    <span class="d-none d-sm-inline-block ms-1" id="header-btn_title"><?= (!Yii::$app->user->isGuest) ? Yii::$app->user->identity->username : 'Admin' ?></span>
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

            <div class="dropdown d-inline-block ms-2">
                <button type="button" class="btn btn-alt-secondary" id="page-header-notifications-dropdown" data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-bell"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown" style="">
                    <div class="bg-primary-dark rounded-top fw-semibold text-white text-center p-3">
                        Thông báo
                    </div>
                    <ul class="nav-items my-2">
                        <li>
                            <a class="d-flex text-dark py-2" href="javascript:void(0)">
                                <div class="flex-shrink-0 mx-3">
                                    <i class="fa fa-fw fa-check-circle text-success"></i>
                                </div>
                                <div class="flex-grow-1 fs-sm pe-2">
                                    <div class="fw-semibold">Dự Án Metro Tuyến 1 chậm tiến độ!</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="d-flex text-dark py-2" href="javascript:void(0)">
                                <div class="flex-shrink-0 mx-3">
                                    <i class="fa fa-fw fa-user-plus text-info"></i>
                                </div>
                                <div class="flex-grow-1 fs-sm pe-2">
                                    <div class="fw-semibold">Hồ sơ chung cư B chưa xử lý quá 15 ngày!</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="p-2 border-top">
                        <a class="btn btn-alt-primary w-100 text-center" href="javascript:void(0)">
                            <i class="fa fa-fw fa-eye opacity-50 me-1"></i> Xem tất cả
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</header>