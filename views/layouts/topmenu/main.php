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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= $this->title ?></title>
    <?php $this->head() ?>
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
                        <?=
                        Breadcrumbs::widget([
                            'tag' => 'ol',
                            'homeLink' => [
                                'label' => Html::encode(Yii::t('yii', 'Trang chủ')),
                                'url' => Yii::$app->urlManager->createUrl(''),
                                'encode' => false,
                            ],
                            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                            'itemTemplate' => "<li class='breadcrumb-item'>{link}</li>",
                            'activeItemTemplate' => "<li class='active breadcrumb-item'>{link}</li>",
                            'options' => [
                                'class' => 'breadcrumb text-uppercase py-3',
                            ]
                        ])
                        ?>
                    </nav>
                <?php endif; ?>
                <?= FlashMessageWidget::widget(); ?>
                <?= $content ?>
            </div>
        </main>
        <?php if (Yii::$app->controller->module->id != 'map') : ?>
            <?php include('footer.php'); ?>
        <?php endif ?>
    </div>



    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>