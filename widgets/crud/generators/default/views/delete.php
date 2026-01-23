<?php
echo "<?php\n";
?>
use kartik\form\ActiveForm;
?>

<?= "<?php " ?>$form = ActiveForm::begin(); ?>
<h6>Bạn chắc chắn muốn xóa <?= $generator->title?> "<?= '<?=$model->ten?>'?>"?</h6>
<?= "<?php " ?>ActiveForm::end(); ?>

