<?php

/** @var yii\web\View $this */
/** @var common\models\User $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$currentRole = $model->isNewRecord ? 'mahasiswa' : $model->getPrimaryRole();
$roleList = ['admin' => 'Admin Akademik', 'kaprodi' => 'Kaprodi', 'dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'];

?>
<div class="card">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'nama')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'type' => 'email']) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <label class="control-label">Role</label>
                <?= Html::dropDownList('role', $currentRole, $roleList, ['class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
                <label class="control-label">Password <?= $model->isNewRecord ? '' : '(kosongkan jika tidak diubah)' ?></label>
                <?= Html::passwordInput('password', '', ['class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList([10 => 'Aktif', 9 => 'Nonaktif']) ?>
            </div>
        </div>

        <div class="form-group mt-3">
            <?= Html::submitButton('<i class="fas fa-save"></i> Simpan', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Batal', ['index'], ['class' => 'btn btn-default']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
