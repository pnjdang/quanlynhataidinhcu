<?php
use kartik\form\ActiveForm;
?>

<?php $form = ActiveForm::begin(); ?>
<h6>Bạn chắc chắn muốn xóa Căn hộ <b><?=$model->sohieu_can ?></b> thuộc chung cư <b><?=$model->chungcu->ten_chungcu ?></b>?</h6>
<?php ActiveForm::end(); ?>

