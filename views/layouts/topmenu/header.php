
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bs-primary-custom: #005ea8;
            --bs-secondary-custom: #f47a20;
            --bs-ai-purple: #8b5cf6;
        }

        /* Tiện ích màu sắc tùy chỉnh */
        .text-primary-custom { color: var(--bs-primary-custom) !important; }
        .text-secondary-custom { color: var(--bs-secondary-custom) !important; }
        .text-ai { color: var(--bs-ai-purple) !important; }
        
        .bg-primary-custom { background-color: var(--bs-primary-custom) !important; }
        .bg-secondary-custom { background-color: var(--bs-secondary-custom) !important; }
        .bg-ai-light { background-color: #f3e8ff !important; }
        
        .border-primary-custom { border-color: var(--bs-primary-custom) !important; }
        .border-secondary-custom { border-color: var(--bs-secondary-custom) !important; }
        .border-ai { border-color: #d8b4fe !important; }

        /* Gradients */
        .gradient-bg {
            background: linear-gradient(135deg, #005ea8 0%, #00a4e4 100%);
        }
        .ai-gradient-bg {
            background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%);
        }


        /* Hiệu ứng gõ chữ AI */
        .typing-indicator span {
            display: inline-block;
            width: 6px;
            height: 6px;
            background-color: var(--bs-ai-purple);
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out both;
            margin: 0 2px;
        }
        .typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
        .typing-indicator span:nth-child(2) { animation-delay: -0.16s; }
        @keyframes typing {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }
        
        /* Bubble chat bo góc */
        .bubble-user { border-radius: 1rem; border-top-right-radius: 0; background-color: var(--bs-ai-purple); color: white;}
        .bubble-ai { border-radius: 1rem; border-top-left-radius: 0; background-color: white; border: 1px solid #dee2e6;}
    </style>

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