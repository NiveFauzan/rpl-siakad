<?php

/** @var yii\web\View $this */
/** @var common\models\MataKuliah $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use common\models\Prodi;

$prodiList = yii\helpers\ArrayHelper::map(Prodi::find()->orderBy(['kode' => SORT_ASC])->all(), 'id', 'label');

?>
<div class="card">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'kode')->textInput(['maxlength' => true, 'placeholder' => 'Contoh: IF101']) ?>
            </div>
            <div class="col-md-8">
                <?= $form->field($model, 'nama')->textInput(['maxlength' => true]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($model, 'sks')->textInput(['type' => 'number', 'min' => 1, 'max' => 6]) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'semester')->textInput(['type' => 'number', 'min' => 1, 'max' => 8]) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'prodi_id')->dropDownList($prodiList, ['prompt' => 'Pilih program studi']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'jenis')->dropDownList(['Teori' => 'Teori', 'Praktikum' => 'Praktikum']) ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('<i class="fas fa-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Batal', ['index'], ['class' => 'btn btn-default']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
