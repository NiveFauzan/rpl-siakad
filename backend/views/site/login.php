<?php

/** @var yii\web\View $this */
/** @var common\models\LoginForm $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Url;

$this->title = 'Masuk · Admin & Kaprodi';
?>
<div class="login-ambient" aria-hidden="true">
    <span class="login-orb login-orb-one"></span>
    <span class="login-orb login-orb-two"></span>
    <span class="login-grid"></span>
</div>

<div class="login-shell login-shell-admin">
    <aside class="login-showcase">
        <a href="<?= Yii::$app->homeUrl ?>" class="login-brand-link">
            <?= common\components\BrandLogo::svg('brand-emblem brand-emblem-login') ?>
            <span class="login-brand-copy">
                <span class="login-brand-name">SIAKAD</span>
                <span class="login-brand-sub">Sistem Informasi Akademik</span>
            </span>
        </a>

        <div class="login-showcase-copy">
            <p class="login-eyebrow">Portal administrasi</p>
            <h1>Kelola akademik dengan lebih tertata.</h1>
            <p>Data mahasiswa, dosen, jadwal, KRS, dan laporan dalam satu ruang kerja yang terintegrasi.</p>
        </div>

        <p class="login-showcase-footer">Admin Akademik <span>·</span> Kaprodi</p>
    </aside>

    <main class="login-card-wrap">
        <div class="login-card-head">
            <p class="login-card-kicker">Masuk</p>
            <h2>Selamat datang kembali</h2>
            <p>Masuk sebagai Admin Akademik atau Kaprodi.</p>
        </div>

        <div class="login-card-body">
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
                    'id' => 'login-password-backend',
                ])->label('Password') ?>
                <button type="button" class="login-password-toggle" data-password-target="login-password-backend" aria-label="Tampilkan password" title="Tampilkan password">
                    <i data-lucide="eye" class="password-eye-open"></i>
                    <i data-lucide="eye-off" class="password-eye-off"></i>
                </button>
            </div>

            <div class="login-form-actions">
                <div class="login-remember">
                    <?= Html::hiddenInput('LoginForm[rememberMe]', '0') ?>
                    <?= Html::checkbox('LoginForm[rememberMe]', $model->rememberMe, [
                        'id' => 'remember-me-backend',
                        'value' => '1',
                        'class' => 'login-checkbox-input',
                    ]) ?>
                    <?= Html::label('Ingat saya', 'remember-me-backend', ['class' => 'login-checkbox-label']) ?>
                </div>
                <?= Html::submitButton('Masuk <span aria-hidden="true">→</span>', ['class' => 'btn login-submit', 'name' => 'login-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="login-alternate">
                Lupa password? <a href="<?= Url::to(['site/lupa-password']) ?>">Atur ulang di sini</a>
            </p>

            <p class="login-alternate login-alternate-muted">
                Mahasiswa & dosen masuk lewat <a href="<?= Yii::$app->params['frontendUrl'] ?? '/rpl-siakad/frontend/web/' ?>">portal akademik</a>
            </p>
        </div>
    </main>
</div>
