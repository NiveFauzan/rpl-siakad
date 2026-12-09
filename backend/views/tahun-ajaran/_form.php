<?php

/** @var yii\web\View $this */
/** @var common\models\TahunAjaran $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

?>
<div class="card">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'nama')->textInput(['maxlength' => true, 'placeholder' => 'Contoh: 2026/2027']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'semester')->dropDownList(['Ganjil' => 'Ganjil', 'Genap' => 'Genap']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']) ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('<i class="fas fa-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Batal', ['index'], ['class' => 'btn btn-default']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
