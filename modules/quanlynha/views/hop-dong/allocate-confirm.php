<?php
use yii\widgets\ActiveForm;
?>

<div class="allocate-confirm">
    <?php $form = ActiveForm::begin(); ?>
    
    <div class="alert alert-warning">
        <i class="fa fa-exclamation-triangle me-2"></i>
        Bạn có chắc chắn muốn chuyển trạng thái hồ sơ sang <b>Đã phân bổ</b>?<br>
        <small>Hồ sơ sẽ bị khóa và không thể cập nhật sau khi thực hiện thao tác này.</small>
    </div>

    <?php ActiveForm::end(); ?>
</div>
