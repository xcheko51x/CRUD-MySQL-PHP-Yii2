<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin();
?>

<?= $form->field($model, 'nombre')->textInput() ?>
<?= $form->field($model, 'precio')->textInput() ?>
<?= $form->field($model, 'stock')->textInput() ?>

<div class="form-group">
    <?= Html::submitButton('Guardar', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>