<?php

use hcmgis\contrib\oauth2\AuthChoice;
use hcmgis\user\assets\UserAsset;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$asset = UserAsset::register($this);
$defaultParams = [
    'logoUrl' => $asset->baseUrl . '/images/logo.png',
    'backgroundUrl' => $asset->baseUrl . '/images/tphcm.jpg'
];

$loginPageParams = ArrayHelper::getValue(Yii::$app->params, 'loginPage', $defaultParams);
$copyright = ArrayHelper::getValue(Yii::$app->params, 'copyright', 'HCMGIS');
$this->title = ArrayHelper::getValue(Yii::$app->params, 'siteName', 'Đăng nhập');

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>

    <?php $this->head() ?>
    <style>
        .help-block {
            font-size: 0.875rem;
        }
    </style>
    <script defer src="https://analytics.hcmgis.vn/script.js" data-website-id="45a53036-f51b-447e-92d9-dea69d564fe1"></script>

</head>

<body>
    <?php $this->beginBody() ?>
    <div class="bg-image" style="overflow: hidden;background-image: url('<?= $loginPageParams['backgroundUrl'] ?>');">

        <div class="row g-0 bg-primary-op">
            <div class="hero-static col-md-6 d-flex align-items-center bg-white">
                <div class="p-3 w-100">
                    <div class="mb-3 text-center">
                        <a href="<?= Yii::$app->homeUrl ?>">
                            <img src="<?= $loginPageParams['logoUrl'] ?>" style="max-width: 120px">
                        </a>
                        <p class="text-uppercase font-weight-bold fs-sm text-muted">Đăng nhập</p>
                    </div>
                    <div class="row g-0 justify-content-center pb-4">
                        <div class="col-sm-8 col-xl-6">

                            <?php if (\Yii::$app->has('authClientCollection')) : ?>

                                <?= AuthChoice::widget([
                                    'baseAuthUrl' => ['auth/auth']
                                ]) ?>
                            <?php endif ?>

                            <div class="text-center mb-2"><i>Hoặc:</i></div>
                            <?php $form = ActiveForm::begin([
                                'id' => 'login-form',
                            ]); ?>
                            <div class="py-3">

                                <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
                                <?= $form->field($model, 'password')->passwordInput() ?>

                                <?= $form->field($model, 'rememberMe')->checkbox() ?>

                                <div class="form-group">
                                    <button type="submit" class="btn w-100 btn-lg btn-hero btn-outline-primary">
                                        <i class="fa fa-fw fa-sign-in-alt opacity-50 me-1"></i> Đăng nhập
                                    </button>
                                </div>
                            </div>

                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-static col-md-6 d-none d-md-flex align-items-md-center justify-content-md-center text-md-center">
                <div class="p-3">
                    <p class="display-4 text-uppercase font-weight-bold text-white mb-3">
                        <?= $this->title ?>
                    </p>
                    <p class="fs-lg fw-semibold text-white-75 mb-0">
                        © <span data-toggle="year-copy" class="js-year-copy-enabled"><span id="year">2021</span> <?= $copyright ?></span>
                    </p>
                    <script>
                        document.getElementById("year").innerHTML = new Date().getFullYear();
                    </script>
                </div>
            </div>

        </div>
    </div>
    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>