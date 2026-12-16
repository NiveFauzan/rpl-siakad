<?php

/** @var yii\web\View $this */
/** @var common\models\ChangePasswordForm $model */

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$this->title = 'Ganti Password';
$this->params['breadcrumbs'] = [$this->title];

$user = Yii::$app->user->identity;
$displayName = $user instanceof common\models\User ? $user->getDisplayName() : '';
$username = $user instanceof common\models\User ? $user->username : '';
$email = $user instanceof common\models\User ? $user->email : '';
$initial = $displayName !== '' ? mb_substr($displayName, 0, 1, 'UTF-8') : 'S';

$fieldTemplate = static function (string $inputId): string {
    return "{label}\n"
        . '<div class="password-field">{input}'
        . '<button type="button" class="password-field-toggle" data-password-target="' . Html::encode($inputId) . '" aria-label="Tampilkan password" title="Tampilkan password">'
        . '<i data-lucide="eye" class="password-eye-open"></i>'
        . '<i data-lucide="eye-off" class="password-eye-off"></i>'
        . '</button></div>' . "\n{error}";
};
?>
<div class="row">
    <div class="col-lg-8">
        <div class="card password-card">
            <div class="card-header">
                <h3 class="card-title"><i data-lucide="key-round" class="mr-2"></i>Keamanan akun</h3>
            </div>
            <div class="card-body">
                <div class="password-intro">
                    <div class="password-intro-icon"><i data-lucide="shield-check"></i></div>
                    <div>
                        <h4 class="password-intro-title">Perbarui password Anda</h4>
                        <p class="password-intro-text">Gunakan password yang kuat dan mudah Anda ingat. Setelah berhasil diubah, sesi &ldquo;ingat saya&rdquo; di perangkat lain akan diakhiri.</p>
                    </div>
                </div>

                <?php $form = ActiveForm::begin(['id' => 'form-change-password']); ?>

                <?= $form->field($model, 'current_password', [
                    'template' => $fieldTemplate(Html::getInputId($model, 'current_password')),
                    'inputOptions' => [
                        'class' => 'form-control password-field-input',
                        'placeholder' => 'Masukkan password saat ini',
                        'autocomplete' => 'current-password',
                        'autofocus' => true,
                    ],
                ])->passwordInput()->label('Password saat ini') ?>

                <div class="password-grid">
                    <div>
                        <?= $form->field($model, 'new_password', [
                            'template' => $fieldTemplate(Html::getInputId($model, 'new_password')),
                            'inputOptions' => [
                                'class' => 'form-control password-field-input',
                                'placeholder' => 'Min. 8 karakter',
                                'autocomplete' => 'new-password',
                            ],
                        ])->passwordInput()->label('Password baru') ?>
                    </div>
                    <div>
                        <?= $form->field($model, 'new_password_confirm', [
                            'template' => $fieldTemplate(Html::getInputId($model, 'new_password_confirm')),
                            'inputOptions' => [
                                'class' => 'form-control password-field-input',
                                'placeholder' => 'Ketik ulang password baru',
                                'autocomplete' => 'new-password',
                            ],
                        ])->passwordInput()->label('Ulangi password baru') ?>
                    </div>
                </div>

                <div class="password-actions">
                    <?= Html::a('<i data-lucide="arrow-left" class="mr-1"></i>Kembali ke dashboard', ['site/index'], ['class' => 'btn btn-default']) ?>
                    <?= Html::submitButton('<i data-lucide="save" class="mr-1"></i>Simpan password baru', ['class' => 'btn btn-primary password-submit', 'name' => 'change-password-button']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card password-side-card">
            <div class="card-header">
                <h3 class="card-title"><i data-lucide="user-round" class="mr-2"></i>Akun aktif</h3>
            </div>
            <div class="card-body">
                <div class="password-account">
                    <div class="avatar-circle-sm"><?= Html::encode($initial) ?></div>
                    <div class="password-account-copy">
                        <div class="password-account-name"><?= Html::encode($displayName) ?></div>
                        <div class="password-account-meta"><?= Html::encode($username) ?></div>
                        <div class="password-account-meta"><?= Html::encode($email) ?></div>
                    </div>
                </div>

                <hr class="password-divider">

                <p class="password-tips-title">Tips password aman</p>
                <ul class="password-tips">
                    <li><i data-lucide="check" class="mr-2"></i>Minimal 8 karakter</li>
                    <li><i data-lucide="check" class="mr-2"></i>Berbeda dari password lama</li>
                    <li><i data-lucide="check" class="mr-2"></i>Kombinasi huruf, angka, dan simbol</li>
                    <li><i data-lucide="check" class="mr-2"></i>Jangan bagikan ke siapa pun</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
document.querySelectorAll('.password-field-toggle').forEach(function (button) {
    if (button.dataset.initialized === '1') {
        return;
    }
    button.dataset.initialized = '1';
    button.addEventListener('click', function () {
        var input = document.getElementById(button.getAttribute('data-password-target'));
        if (!input) {
            return;
        }
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.classList.toggle('is-visible', show);
        button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        button.setAttribute('title', show ? 'Sembunyikan password' : 'Tampilkan password');
        input.focus();
    });
});
JS, \yii\web\View::POS_READY);
?>
