<?php

/** @var yii\web\View $this */
/** @var frontend\models\PengajuanAkunForm $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use common\models\PengajuanAkun;
use yii\helpers\Url;

$this->title = 'Ajukan Akun';
?>
<div class="login-ambient" aria-hidden="true">
    <span class="login-orb login-orb-one"></span>
    <span class="login-orb login-orb-two"></span>
    <span class="login-grid"></span>
</div>

<div class="login-shell login-shell-portal">
    <aside class="login-showcase">
        <a href="<?= Yii::$app->homeUrl ?>" class="login-brand-link">
            <?= common\components\BrandLogo::svg('brand-emblem brand-emblem-login') ?>
            <span class="login-brand-copy">
                <span class="login-brand-name">SIAKAD</span>
                <span class="login-brand-sub">Sistem Informasi Akademik</span>
            </span>
        </a>

        <div class="login-showcase-copy">
            <p class="login-eyebrow">Pengajuan akun</p>
            <h1>Klaim akun akademik Anda.</h1>
            <p>Gunakan NIM atau NIDN yang sudah terdaftar. Admin Akademik akan memverifikasi sebelum akun dapat digunakan.</p>
        </div>

        <p class="login-showcase-footer">Verifikasi <span>·</span> Admin Akademik</p>
    </aside>

    <main class="login-card-wrap">
        <div class="login-card-head">
            <p class="login-card-kicker">Ajukan akun</p>
            <h2>Formulir pengajuan</h2>
            <p>Isi data berikut sesuai identitas akademik Anda.</p>
        </div>

        <div class="login-card-body">
            <?php $form = ActiveForm::begin(['id' => 'form-ajukan-akun', 'options' => ['class' => 'login-form']]); ?>

            <?= $form->field($model, 'tipe', [
                'options' => ['class' => 'login-field'],
            ])->dropDownList(PengajuanAkun::tipeLabels(), [
                'class' => 'form-control',
            ])->label('Jenis Pemohon') ?>

            <?= $form->field($model, 'identitas', [
                'options' => ['class' => 'login-field'],
                'labelOptions' => ['id' => 'ajukan-identitas-label'],
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'Contoh: 20240005',
                    'autocomplete' => 'off',
                ],
            ])->label('NIM') ?>

            <?= $form->field($model, 'username', [
                'options' => ['class' => 'login-field'],
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'Username untuk login',
                    'autocomplete' => 'off',
                ],
            ])->label('Username')->hint('Username ini akan dipakai untuk masuk setelah akun disetujui.') ?>

            <?= $form->field($model, 'email', [
                'options' => ['class' => 'login-field'],
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'nama@contoh.ac.id',
                    'autocomplete' => 'email',
                ],
            ])->label('Email') ?>

            <div class="login-form-row">
                <div class="login-password-field">
                    <?= $form->field($model, 'password', [
                        'options' => ['class' => 'login-field'],
                    ])->passwordInput([
                        'class' => 'form-control login-password-input',
                        'placeholder' => 'Min. 8 karakter',
                        'autocomplete' => 'new-password',
                    ])->label('Password') ?>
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
                    ])->label('Ulangi Password') ?>
                    <button type="button" class="login-password-toggle" data-password-target="<?= Html::getInputId($model, 'password_confirm') ?>" aria-label="Tampilkan password" title="Tampilkan password">
                        <i data-lucide="eye" class="password-eye-open"></i>
                        <i data-lucide="eye-off" class="password-eye-off"></i>
                    </button>
                </div>
            </div>

            <p class="login-hint">Akun baru aktif setelah disetujui Admin Akademik. Anda tidak dapat memilih role sendiri.</p>

            <div class="login-form-actions">
                <span></span>
                <?= Html::submitButton('Kirim pengajuan <span aria-hidden="true">→</span>', ['class' => 'btn login-submit', 'name' => 'ajukan-akun-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="login-alternate">
                Sudah punya akun? <a href="<?= Url::to(['site/login']) ?>">Masuk di sini</a>
            </p>
        </div>
    </main>
</div>

<?php
$this->registerJs(<<<JS
(function () {
    var tipe = document.querySelector('[name="PengajuanAkunForm[tipe]"]');
    var label = document.getElementById('ajukan-identitas-label');
    var input = document.querySelector('[name="PengajuanAkunForm[identitas]"]');

    if (!tipe || !label || !input) {
        return;
    }

    var apply = function () {
        var isDosen = tipe.value === 'dosen';
        label.textContent = isDosen ? 'NIDN' : 'NIM';
        input.placeholder = isDosen ? 'Contoh: 0011223301' : 'Contoh: 20240005';
    };

    tipe.addEventListener('change', apply);
    apply();
})();
JS);
