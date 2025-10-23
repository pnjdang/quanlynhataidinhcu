<?php
use kartik\form\ActiveForm;
?>

<?php $form = ActiveForm::begin(); ?>
<span>Bạn chắc chắn muốn mở khóa tài khoản: "<?=$model->username?>"?</span>
<?php ActiveForm::end(); ?>

