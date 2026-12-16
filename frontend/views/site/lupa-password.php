<?php

/** @var yii\web\View $this */
/** @var frontend\models\PasswordResetRequestForm $model */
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

<div class="login-shell login-shell-portal">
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
            <h1>Lupa password? Ada jalan kembali.</h1>
            <p>Masukkan email atau username akun Anda. Kami akan membuat tautan aman untuk mengatur ulang password portal mahasiswa dan dosen.</p>
        </div>

        <p class="login-showcase-footer">Portal Akademik <span>&bull;</span> Mahasiswa &amp; Dosen</p>
    </aside>

    <main class="login-card-wrap">
        <div class="login-card-head">
            <p class="login-card-kicker">Lupa password</p>
            <h2>Atur ulang akses</h2>
            <p>Kami akan membantu Anda kembali masuk ke portal akademik.</p>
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

            <?php $form = ActiveForm::begin(['id' => 'form-lupa-password', 'options' => ['class' => 'login-form']]); ?>

            <?= $form->field($model, 'email', [
                'options' => ['class' => 'login-field'],
                'inputOptions' => [
                    'class' => 'form-control',
                    'autofocus' => true,
                    'placeholder' => 'contoh: mhs1 atau mhs1@siakad.ac.id',
                    'autocomplete' => 'username',
                ],
            ])->textInput()->label('Email atau username') ?>

            <p class="login-hint">Hanya akun aktif milik mahasiswa atau dosen yang dapat dipulihkan dari portal ini. Tautan berlaku <?= (int) $expireMinutes ?> menit dan hanya dapat digunakan satu kali.</p>

            <div class="login-form-actions">
                <span></span>
                <?= Html::submitButton('Kirim tautan reset <span aria-hidden="true">&rarr;</span>', ['class' => 'btn login-submit', 'name' => 'lupa-password-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="login-alternate">
                Ingat password Anda? <a href="<?= Url::to(['site/login']) ?>">Kembali ke halaman masuk</a>
            </p>
        </div>
    </main>
</div>
