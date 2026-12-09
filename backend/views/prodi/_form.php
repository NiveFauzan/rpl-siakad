<?php

/** @var yii\web\View $this */
/** @var common\models\Prodi $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

?>
<div class="card">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'kode')->textInput(['maxlength' => true, 'placeholder' => 'Contoh: IF']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'jenjang')->dropDownList(['D3' => 'D3', 'D4' => 'D4', 'S1' => 'S1'], ['prompt' => 'Pilih jenjang']) ?>
            </div>
        </div>

        <?= $form->field($model, 'nama')->textInput(['maxlength' => true, 'placeholder' => 'Contoh: Informatika']) ?>

        <div class="form-group">
            <?= Html::submitButton('<i class="fas fa-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Batal', ['index'], ['class' => 'btn btn-default']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
