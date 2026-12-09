<?php

/** @var yii\web\View $this */
/** @var common\models\Mahasiswa $model */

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
                <?= $form->field($model, 'nim')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-8">
                <?= $form->field($model, 'nama')->textInput(['maxlength' => true]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'prodi_id')->dropDownList($prodiList, ['prompt' => 'Pilih program studi']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'angkatan')->textInput(['type' => 'number', 'min' => 2000, 'max' => 2100]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'semester')->textInput(['type' => 'number', 'min' => 1, 'max' => 14]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'jenis_kelamin')->dropDownList(['L' => 'Laki-laki', 'P' => 'Perempuan'], ['prompt' => 'Pilih']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'tempat_lahir')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'tanggal_lahir')->textInput(['type' => 'date']) ?>
            </div>
        </div>

        <?= $form->field($model, 'alamat')->textarea(['rows' => 2]) ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'telepon')->textInput(['maxlength' => true]) ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('<i class="fas fa-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Batal', ['index'], ['class' => 'btn btn-default']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
