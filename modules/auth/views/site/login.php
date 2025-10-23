<?php

use yii\widgets\ActiveForm;

$this->params['hideBreadcrumbs'] = true;
$this->title = 'Đăng nhập';
?>
<style>
    .has-error {
        color: red
    }

    .has-error .form-control {
        border-color: red
    }

    .form-control {
        height: 50px;
        padding-left: 3rem;
        font-size: 1.1rem;
    }

    .icon {
        font-size: 1.5rem;
        padding-left: 1rem;
    }
</style>


<section class="py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-xl-5 col-lg-7 col-md-9">
                <div class="authWrap">
                    <div class="authbody d-black mb-4">
                        <div class="card rounded-4 p-sm-5 p-4 shadow-lg">
                            <div class="card-body p-0">
                                <div class="text-center mb-5">
                                    <img
                                        src="<?= Yii::$app->urlManager->createUrl('resources/images/logo.png') ?>" class="logo"
                                        style="width: 70%" alt="">
                                </div>
                                <!-- Form START -->
                                <?php $form = ActiveForm::begin([]) ?>

                                <div class="form">
                                    <div class="form-group mb-4">
                                        <?= $form->field($model, 'username', [
                                            'template' => '
        <div class="position-relative">
<span class="icon top-50 translate-middle-y position-absolute">
                        <iconify-icon icon="mage:user"></iconify-icon>
                    </span>
                                {input}
        </div>
        {error}{hint}
    ',
                                        ])->input('text', ['class' => 'form-control h-56-px bg-neutral-50 radius-12', 'placeholder' => 'Tài khoản'])->label(false) ?>
                                    </div>
                                    <div class="form-group position-relative mb-4">
                                        <?= $form->field($model, 'password', [
                                            'template' => '
                            <div class="position-relative">
                                <span class="icon top-50 translate-middle-y position-absolute">
                                    <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                                </span>
                                {input}
                                <span class="icon toggle-password position-absolute top-50 end-0 translate-middle-y me-3"
          data-toggle="#input-password"
          data-icon-show="solar:eye-linear"
          data-icon-hide="solar:eye-closed-outline">
        <iconify-icon icon="solar:eye-linear"></iconify-icon>
    </span>
                            </div>
                            {error}{hint}
                            ',
                                        ])->input('password', ['id' => 'input-password', 'class' => 'form-control h-56-px bg-neutral-50 radius-12', 'placeholder' => 'Mật khẩu'])->label(false) ?>
                                    </div>

                                    <div class="form-group mb-4 text-center">
                                        <button type="submit" class="btn btn-primary full-width fw-medium">Đăng nhập</button>
                                    </div>
                                </div>
                                <?php ActiveForm::end() ?>
                                <!-- Form END -->
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    // ================== Password Show Hide Js Start ==========
    function initializePasswordToggle(toggleSelector) {
        $(toggleSelector).on('click', function() {
            const $toggle = $(this);
            const input = $($toggle.attr("data-toggle"));
            const iconShow = $toggle.data("icon-show");
            const iconHide = $toggle.data("icon-hide");
            const iconEl = $toggle.find("iconify-icon");

            const isPassword = input.attr("type") === "password";

            // Toggle input type
            input.attr("type", isPassword ? "text" : "password");

            // Toggle icon
            iconEl.attr("icon", isPassword ? iconHide : iconShow);
        });
    }
    // Call the function
    initializePasswordToggle('.toggle-password');
    // ========================= Password Show Hide Js End ===========================
</script>