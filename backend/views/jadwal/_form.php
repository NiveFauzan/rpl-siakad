<?php

/** @var yii\web\View $this */
/** @var common\models\Jadwal $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use common\models\MataKuliah;
use common\models\Dosen;
use common\models\TahunAjaran;
use common\models\Jadwal;

$mkList = yii\helpers\ArrayHelper::map(MataKuliah::find()->orderBy(['kode' => SORT_ASC])->all(), 'id', 'label');
$dosenList = yii\helpers\ArrayHelper::map(Dosen::find()->orderBy(['nama' => SORT_ASC])->all(), 'id', 'nama');
$taList = yii\helpers\ArrayHelper::map(TahunAjaran::find()->orderBy(['id' => SORT_DESC])->all(), 'id', 'label');

?>
<div class="card">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'mata_kuliah_id')->dropDownList($mkList, ['prompt' => 'Pilih mata kuliah']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'dosen_id')->dropDownList($dosenList, ['prompt' => 'Pilih dosen']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'tahun_ajaran_id')->dropDownList($taList, ['prompt' => 'Pilih tahun ajaran']) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($model, 'kelas')->textInput(['maxlength' => true, 'placeholder' => 'A']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'hari')->dropDownList(array_combine(Jadwal::HARI, Jadwal::HARI), ['prompt' => 'Pilih hari']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'jam_mulai')->textInput(['type' => 'time']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'jam_selesai')->textInput(['type' => 'time']) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($model, 'ruang')->textInput(['maxlength' => true, 'placeholder' => 'Lab 1']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'kapasitas')->textInput(['type' => 'number', 'min' => 1]) ?>
            </div>
        </div>

        <div class="form-group">
            <?= Html::submitButton('<i class="fas fa-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Batal', ['index'], ['class' => 'btn btn-default']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
