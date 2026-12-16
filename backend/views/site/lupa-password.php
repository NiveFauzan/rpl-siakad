<?php

/** @var yii\web\View $this */
/** @var common\models\PasswordResetRequestForm $model */
/** @var string|null $devResetUrl */
/** @var int $expireMinutes */

use common\components\BrandLogo;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Lupa Password';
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
            <p class="login-eyebrow">Pemulihan akun</p>
            <h1>Lupa password? Akses admin tetap terjaga.</h1>
            <p>Masukkan email atau username akun Admin Akademik atau Kaprodi untuk membuat tautan reset password yang aman.</p>
        </div>

        <p class="login-showcase-footer">Portal Administrasi <span>&bull;</span> Admin &amp; Kaprodi</p>
    </aside>

    <main class="login-card-wrap">
        <div class="login-card-head">
            <p class="login-card-kicker">Lupa password</p>
            <h2>Atur ulang akses</h2>
            <p>Kami akan membantu Anda kembali masuk ke panel administrasi.</p>
        </div>

        <div class="login-card-body">
            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $messages): ?>
                <?php foreach ((array) $messages as $message): ?>
                    <div class="login-flash login-flash-<?= $type === 'error' ? 'danger' : Html::encode($type) ?>"><?= Html::encode($message) ?></div>
                <?php endforeach; ?>
            <?php endforeach; ?>

            <?php if (!empty($devResetUrl)): ?>
                <div class="login-dev-note" role="status">
                    <div class="login-dev-note-title"><i data-lucide="flask-conical"></i> Mode pengembangan</div>
                    <p>Pengiriman email sedang memakai <em>file transport</em>, jadi email tidak dikirim sungguhan. Gunakan tautan berikut untuk melanjutkan reset password:</p>
                    <a class="login-dev-link" href="<?= Html::encode($devResetUrl) ?>">Buka formulir reset password <span aria-hidden="true">&rarr;</span></a>
                </div>
            <?php endif; ?>

            <?php $form = ActiveForm::begin(['id' => 'form-lupa-password-admin', 'options' => ['class' => 'login-form']]); ?>

            <?= $form->field($model, 'email', [
                'options' => ['class' => 'login-field'],
                'inputOptions' => [
                    'class' => 'form-control',
                    'autofocus' => true,
                    'placeholder' => 'contoh: admin atau admin@siakad.ac.id',
                    'autocomplete' => 'username',
                ],
            ])->textInput()->label('Email atau username') ?>

            <p class="login-hint">Hanya akun aktif milik Admin Akademik atau Kaprodi yang dapat dipulihkan dari portal ini. Tautan berlaku <?= (int) $expireMinutes ?> menit dan hanya dapat digunakan satu kali.</p>

            <div class="login-form-actions">
                <span></span>
                <?= Html::submitButton('Kirim tautan reset <span aria-hidden="true">&rarr;</span>', ['class' => 'btn login-submit', 'name' => 'lupa-password-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="login-alternate">
                Ingat password Anda? <a href="<?= Url::to(['site/login']) ?>">Kembali ke halaman masuk</a>
            </p>
            <p class="login-alternate login-alternate-muted">
                Mahasiswa &amp; dosen masuk lewat <a href="<?= Html::encode(Yii::$app->params['frontendUrl'] ?? '/rpl-siakad/frontend/web/') ?>">portal akademik</a>
            </p>
        </div>
    </main>
</div>
