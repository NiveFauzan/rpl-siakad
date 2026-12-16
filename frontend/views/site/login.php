<?php

/** @var yii\web\View $this */
/** @var common\models\LoginForm $model */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap4\ActiveForm;

$this->title = 'Masuk · Mahasiswa & Dosen';
?>
<div class="login-ambient" aria-hidden="true">
    <span class="login-orb login-orb-one"></span>
    <span class="login-orb login-orb-two"></span>
    <span class="login-grid"></span>
</div>

<div class="login-shell login-shell-portal">
    <aside class="login-showcase">
        <a href="<?= Yii::$app->homeUrl ?>" class="login-brand-link">
            <span class="brand-emblem brand-emblem-login" aria-hidden="true"><span class="brand-emblem-s">S</span></span>
            <span class="login-brand-copy">
                <span class="login-brand-name">SIAKAD</span>
                <span class="login-brand-sub">Sistem Informasi Akademik</span>
            </span>
        </a>

        <div class="login-showcase-copy">
            <p class="login-eyebrow">Portal akademik</p>
            <h1>Aktivitas akademik di satu tempat.</h1>
            <p>Lihat jadwal, kelola KRS, pantau presensi, dan akses nilai melalui satu portal yang terintegrasi.</p>
        </div>

        <p class="login-showcase-footer">Mahasiswa <span>·</span> Dosen</p>
    </aside>

    <main class="login-card-wrap">
        <div class="login-card-head">
            <p class="login-card-kicker">Masuk</p>
            <h2>Selamat datang kembali</h2>
            <p>Masuk sebagai Mahasiswa atau Dosen.</p>
        </div>

        <div class="login-card-body">
            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $messages): ?>
                <?php foreach ((array) $messages as $message): ?>
                    <div class="login-flash login-flash-<?= $type === 'error' ? 'danger' : Html::encode($type) ?>"><?= Html::encode($message) ?></div>
                <?php endforeach; ?>
            <?php endforeach; ?>

            <?php $form = ActiveForm::begin(['id' => 'login-form', 'options' => ['class' => 'login-form']]); ?>

            <?= $form->field($model, 'username', [
                'options' => ['class' => 'login-field'],
                'inputOptions' => ['class' => 'form-control', 'autofocus' => true, 'placeholder' => 'Masukkan username'],
            ])->label('Username') ?>

            <div class="login-password-field">
                <?= $form->field($model, 'password', [
                    'options' => ['class' => 'login-field'],
                ])->passwordInput([
                    'class' => 'form-control login-password-input',
                    'placeholder' => 'Masukkan password',
                    'autocomplete' => 'current-password',
                    'id' => 'login-password-frontend',
                ])->label('Password') ?>
                <button type="button" class="login-password-toggle" data-password-target="login-password-frontend" aria-label="Tampilkan password" title="Tampilkan password">
                    <i data-lucide="eye" class="password-eye-open"></i>
                    <i data-lucide="eye-off" class="password-eye-off"></i>
                </button>
            </div>

            <div class="login-form-actions">
                <div class="login-remember">
                    <?= Html::hiddenInput('LoginForm[rememberMe]', '0') ?>
                    <?= Html::checkbox('LoginForm[rememberMe]', $model->rememberMe, [
                        'id' => 'remember-me-frontend',
                        'value' => '1',
                        'class' => 'login-checkbox-input',
                    ]) ?>
                    <?= Html::label('Ingat saya', 'remember-me-frontend', ['class' => 'login-checkbox-label']) ?>
                </div>
                <?= Html::submitButton('Masuk <span aria-hidden="true">→</span>', ['class' => 'btn login-submit', 'name' => 'login-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="login-alternate">
                Belum punya akun? <a href="<?= Url::to(['site/ajukan-akun']) ?>">Ajukan akun</a>
            </p>

            <p class="login-alternate login-alternate-muted">
                Admin & kaprodi masuk lewat <a href="http://localhost/rpl-siakad/backend/web/">panel administrasi</a>
            </p>
        </div>
    </main>
</div>
