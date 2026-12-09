<?php

/** @var yii\web\View $this */
/** @var common\models\LoginForm $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Login Admin & Kaprodi';
?>
<div class="login-box">
    <div class="login-logo mb-4 text-center">
        <span class="brand-logo mx-auto" style="width:64px;height:64px;border-radius:20px;margin-bottom:14px;"><i data-lucide="graduation-cap" style="width:30px;height:30px;"></i></span>
        <a href="<?= Yii::$app->homeUrl ?>">SIAKAD</a>
        <p class="text-white-50 mb-0 mt-1" style="font-size:0.9rem;">Sistem Informasi Akademik</p>
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Panel Admin Akademik & Kaprodi</p>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

            <?= $form->field($model, 'username', ['options' => ['class' => 'form-group']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Username'])
                ->label(false) ?>

            <?= $form->field($model, 'password', ['options' => ['class' => 'form-group']])
                ->passwordInput(['placeholder' => 'Password'])
                ->label(false) ?>

            <div class="row align-items-center mt-2">
                <div class="col-7">
                    <?= $form->field($model, 'rememberMe')->checkbox() ?>
                </div>
                <div class="col-5">
                    <?= Html::submitButton('Masuk <i data-lucide="log-in"></i>', ['class' => 'btn btn-primary btn-block', 'name' => 'login-button']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="mb-0 mt-4 text-muted small text-center">
                Mahasiswa & Dosen login di <a href="http://localhost/rpl-siakad/frontend/web/">portal akademik</a>.
            </p>
        </div>
    </div>
</div>
