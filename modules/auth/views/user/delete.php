<?php
use kartik\form\ActiveForm;
?>

<?php $form = ActiveForm::begin(); ?>
<span>Bạn chắc chắn muốn xóa tài khoản: "<?=$model->username?>"?</span>
<?php ActiveForm::end(); ?>

