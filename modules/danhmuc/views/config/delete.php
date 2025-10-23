<?php
/**
 * Created by PhpStorm.
 * User: Duc
 * Date: 8/11/2021
 * Time: 10:49 PM
 */
use kartik\form\ActiveForm;

?>

<?php $form = ActiveForm::begin()?>

    <span> Bạn chắc chắn muốn xóa? <h4><?= $model->ten_phuong ?> </h4></span>
<?php ActiveForm::end()?>