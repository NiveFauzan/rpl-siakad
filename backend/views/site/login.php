<?php

/** @var yii\web\View $this */
/** @var common\models\LoginForm $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Masuk · Admin & Kaprodi';
?>
<div class="login-box">
    <div class="login-logo mb-4">
        <a href="<?= Yii::$app->homeUrl ?>" class="login-brand-link">
            <span class="brand-emblem brand-emblem-login" aria-hidden="true"><span class="brand-emblem-s">S</span></span>
            <span class="login-brand-copy">
                <span class="login-brand-name">SIAKAD</span>
                <span class="login-brand-sub">Sistem Informasi Akademik</span>
            </span>
        </a>
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Masuk sebagai Admin Akademik atau Kaprodi</p>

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
                    <?= Html::submitButton('Masuk', ['class' => 'btn btn-primary btn-block', 'name' => 'login-button']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="mb-0 mt-4 text-muted small text-center">
                Mahasiswa & dosen masuk lewat <a href="http://localhost/rpl-siakad/frontend/web/">portal akademik</a>.
            </p>
        </div>
    </div>
</div>
