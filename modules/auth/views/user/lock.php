<?php
use kartik\form\ActiveForm;
?>

<?php $form = ActiveForm::begin(); ?>
<span>Bạn chắc chắn muốn khóa tài khoản: "<?=$model->username?>"?</span>
<?php ActiveForm::end(); ?>

