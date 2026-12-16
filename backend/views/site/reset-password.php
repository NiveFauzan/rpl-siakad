<?php

/** @var yii\web\View $this */
/** @var common\models\ResetPasswordForm $model */

use common\components\BrandLogo;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Reset Password';
?>
<div class="login-ambient" aria-hidden="true">
    <span class="login-orb login-orb-one"></span>
    <span class="login-orb login-orb-two"></span>
    <span class="login-grid"></span>
</div>

<div class="login-shell login-shell-admin">
    <aside class="login-showcase">
        <a href="<?= Yii::$app->homeUrl ?>" class="login-brand-link">
            <?= BrandLogo::svg('brand-emblem brand-emblem-login') ?>
            <span class="login-brand-copy">
                <span class="login-brand-name">SIAKAD</span>
                <span class="login-brand-sub">Sistem Informasi Akademik</span>
            </span>
        </a>

        <div class="login-showcase-copy">
            <p class="login-eyebrow">Kata sandi baru</p>
            <h1>Amankan kembali akses panel Anda.</h1>
            <p>Buat password baru yang kuat. Tautan reset ini hanya berlaku untuk satu kali penggunaan.</p>
        </div>

        <p class="login-showcase-footer">Portal Administrasi <span>&bull;</span> Admin &amp; Kaprodi</p>
    </aside>

    <main class="login-card-wrap">
        <div class="login-card-head">
            <p class="login-card-kicker">Reset password</p>
            <h2>Buat password baru</h2>
            <p>Akun <strong><?= Html::encode($model->getUsername()) ?></strong> &middot; <?= Html::encode($model->getEmail()) ?></p>
        </div>

        <div class="login-card-body">
            <?php $form = ActiveForm::begin(['id' => 'form-reset-password-admin', 'options' => ['class' => 'login-form']]); ?>

            <div class="login-form-row">
                <div class="login-password-field">
                    <?= $form->field($model, 'password', [
                        'options' => ['class' => 'login-field'],
                    ])->passwordInput([
                        'class' => 'form-control login-password-input',
                        'placeholder' => 'Min. 8 karakter',
                        'autocomplete' => 'new-password',
                        'autofocus' => true,
                    ])->label('Password baru') ?>
                    <button type="button" class="login-password-toggle" data-password-target="<?= Html::getInputId($model, 'password') ?>" aria-label="Tampilkan password" title="Tampilkan password">
                        <i data-lucide="eye" class="password-eye-open"></i>
                        <i data-lucide="eye-off" class="password-eye-off"></i>
                    </button>
                </div>

                <div class="login-password-field">
                    <?= $form->field($model, 'password_confirm', [
                        'options' => ['class' => 'login-field'],
                    ])->passwordInput([
                        'class' => 'form-control login-password-input',
                        'placeholder' => 'Ketik ulang',
                        'autocomplete' => 'new-password',
                    ])->label('Ulangi password baru') ?>
                    <button type="button" class="login-password-toggle" data-password-target="<?= Html::getInputId($model, 'password_confirm') ?>" aria-label="Tampilkan password" title="Tampilkan password">
                        <i data-lucide="eye" class="password-eye-open"></i>
                        <i data-lucide="eye-off" class="password-eye-off"></i>
                    </button>
                </div>
            </div>

            <p class="login-hint">Gunakan minimal 8 karakter. Setelah disimpan, Anda akan diarahkan ke halaman masuk untuk login dengan password baru.</p>

            <div class="login-form-actions">
                <span></span>
                <?= Html::submitButton('Simpan password baru <span aria-hidden="true">&rarr;</span>', ['class' => 'btn login-submit', 'name' => 'reset-password-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="login-alternate">
                Sudah ingat password? <a href="<?= Url::to(['site/login']) ?>">Masuk di sini</a>
            </p>
        </div>
    </main>
</div>
