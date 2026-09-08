<?php

use yii\helpers\Html;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;
use hcmgis\contrib\widgets\FlashMessageWidget;
use yii\helpers\ArrayHelper;

AppAsset::register($this);
$this->title = ArrayHelper::getValue(Yii::$app->params, 'siteName', 'siteName');

$this->registerJsVar("APP", "{}");
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
    <link rel="shortcut icon" href="<?= Yii::$app->homeUrl ?>favicon.ico" type="image/x-icon">
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= $this->title ?></title>
    <?php $this->head() ?>
    <script defer src="https://analytics.hcmgis.vn/script.js" data-website-id="37bf70b0-482a-4f4d-9562-83d7456fe28d"></script>
</head>

<body>
    <?php $this->beginBody() ?>
    <div id="page-container" class="page-header-dark">
        <div id="page-overlay"></div>
        <?php include('header.php'); ?>
        <main id="main-container">
            <?php include('menu.php'); ?>
            <div class="<?= Yii::$app->controller->module->id == 'map' ? 'content-full' : 'content pt-1' ?>">
                <?php if (isset($this->params['breadcrumbs'])) : ?>
                    <nav aria-label="breadcrumb">
                        <?= Breadcrumbs::widget([
                            'tag' => 'ol',
                            'homeLink' => [
                                'label' => Html::encode(Yii::t('yii', 'Trang chủ')),
                                'url' => Yii::$app->urlManager->createUrl(''),
                                'encode' => false,
                            ],
                            'links' => $this->params['breadcrumbs'] ?? [],
                            'itemTemplate' => "<li class='breadcrumb-item'>{link}</li>",
                            'activeItemTemplate' => "<li class='active breadcrumb-item'>{link}</li>",
                            'options' => [
                                'class' => 'breadcrumb text-uppercase py-3',
                            ],
                        ]) ?>
                    </nav>
                <?php endif; ?>
                <?= $content ?>
            </div>
        </main>
        <?php if (Yii::$app->controller->module->id != 'map') : ?>
            <?php include('footer.php'); ?>
        <?php endif ?>
    </div>

    <!-- Flash Message Toasts -->
    <div class="toast-container position-absolute top-0 end-0 p-3" style="z-index: 1100">
        <?php
        // Lấy tất cả thông báo flash từ session
        $flashes = Yii::$app->session->getAllFlashes();
        foreach ($flashes as $type => $message):
            // Cấu hình icon và màu sắc dựa trên loại thông báo
            $icon = 'fa fa-check';
            $title = 'Thông báo';
            $headerClass = 'text-primary';

            if ($type == 'error') $type = 'danger'; // Map error -> danger

            switch ($type) {
                case 'success':
                    $icon = 'fa fa-check-circle';
                    $title = 'Thành công';
                    $headerClass = 'text-success';
                    break;
                case 'danger':
                    $icon = 'fa fa-times-circle';
                    $title = 'Lỗi';
                    $headerClass = 'text-danger';
                    break;
                case 'warning':
                    $icon = 'fa fa-exclamation-triangle';
                    $title = 'Cảnh báo';
                    $headerClass = 'text-warning';
                    break;
                case 'info':
                    $icon = 'fa fa-info-circle';
                    $title = 'Thông tin';
                    $headerClass = 'text-info';
                    break;
            }
        ?>
            <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <i class="<?= $icon ?> <?= $headerClass ?> me-2"></i>
                    <strong class="me-auto <?= $headerClass ?>"><?= $title ?></strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    <?= $message ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php
    // Kích hoạt Toast bằng JS
    if (!empty($flashes)) {
        $this->registerJs("
        var toastElList = [].slice.call(document.querySelectorAll('.toast'));
        var toastList = toastElList.map(function (toastEl) {
            return new bootstrap.Toast(toastEl).show();
        });
    ", \yii\web\View::POS_READY);
    }

    // Gửi thông tin user đến umami
    if (!Yii::$app->user->isGuest && Yii::$app->controller->route === 'site/index') {
        $user = Yii::$app->user->identity;
        $userData = json_encode([
            'id' => $user->id,
            'username' => $user->username,
            'fullname' => $user->fullname,
        ]);
        $this->registerJs("
        var checkUmami = setInterval(function() {
            if (typeof umami !== 'undefined') {
                umami.identify($userData);
                clearInterval(checkUmami);
            }
        }, 500);
        setTimeout(function() { clearInterval(checkUmami); }, 10000);
    ", \yii\web\View::POS_READY);
    }
    ?>
    <!-- Floating Chatbot AI Widget -->
    <?php echo $this->render('@app/views/site/gemini_chatbot.php') ?>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>