<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\PengajuanAkun;
use common\models\User;

\backend\assets\DesignAsset::register($this);
$this->registerCssFile('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap');
$this->registerJsFile('https://unpkg.com/lucide@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJs(<<<JS
var t = document.getElementById('sidebar-toggle');
if (t) {
    t.addEventListener('click', function (e) {
        e.preventDefault();
        if (window.innerWidth >= 992) {
            document.body.classList.toggle('sidebar-collapsed');
        } else {
            document.body.classList.toggle('sidebar-open');
        }
    });
}
if (window.lucide) { lucide.createIcons(); }
JS, \yii\web\View::POS_END);

$user = Yii::$app->user->identity;
$displayName = $user instanceof User ? $user->getDisplayName() : 'Tamu';
$role = $user instanceof User ? $user->getPrimaryRole() : null;
$roleLabel = match ($role) {
    'admin' => 'Admin Akademik',
    'kaprodi' => 'Kaprodi',
    'dosen' => 'Dosen',
    'mahasiswa' => 'Mahasiswa',
    default => 'Pengguna',
};
$initial = $displayName !== '' ? mb_substr($displayName, 0, 1) : 'S';
$pengajuanPending = $role === 'admin' ? PengajuanAkun::findPendingCount() : 0;

$controllerId = Yii::$app->controller->id ?? '';
$actionId = Yii::$app->controller->action->id ?? '';
$isActive = fn (array $ids): string => in_array($controllerId, $ids, true) ? 'active' : '';
$isActiveRoute = fn (string $controller, string $action = ''): string => (
    $controllerId === $controller && ($action === '' || $actionId === $action)
) ? 'active' : '';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> · SIAKAD</title>
    <?php $this->head() ?>
</head>
<body class="hold-transition">
<?php $this->beginBody() ?>
<div class="wrapper">

    <!-- Sidebar -->
    <aside class="main-sidebar">
        <a href="<?= Yii::$app->homeUrl ?>" class="brand-link">
            <?= common\components\BrandLogo::svg('brand-emblem') ?>
            <span class="brand-copy">
                <span class="brand-text">SIAKAD</span>
                <span class="brand-sub">Sistem Informasi Akademik</span>
            </span>
        </a>

        <nav class="sidebar">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= $isActiveRoute('site', 'index') ?>" href="<?= \yii\helpers\Url::to(['site/index']) ?>">
                        <i data-lucide="layout-dashboard"></i> Dashboard
                    </a>
                </li>

                <?php if ($role === 'admin' || $role === 'kaprodi'): ?>
                    <li class="nav-header">Master data</li>
                    <li class="nav-item"><a class="nav-link <?= $isActive(['prodi']) ?>" href="<?= \yii\helpers\Url::to(['prodi/index']) ?>"><i data-lucide="school"></i> Program studi</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActive(['mahasiswa']) ?>" href="<?= \yii\helpers\Url::to(['mahasiswa/index']) ?>"><i data-lucide="users"></i> Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActive(['dosen']) ?>" href="<?= \yii\helpers\Url::to(['dosen/index']) ?>"><i data-lucide="presentation"></i> Dosen</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActive(['mata-kuliah']) ?>" href="<?= \yii\helpers\Url::to(['mata-kuliah/index']) ?>"><i data-lucide="book-open"></i> Mata kuliah</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActive(['tahun-ajaran']) ?>" href="<?= \yii\helpers\Url::to(['tahun-ajaran/index']) ?>"><i data-lucide="calendar-days"></i> Tahun ajaran</a></li>

                    <li class="nav-header">Akademik</li>
                    <li class="nav-item"><a class="nav-link <?= $isActive(['jadwal']) ?>" href="<?= \yii\helpers\Url::to(['jadwal/index']) ?>"><i data-lucide="clock"></i> Jadwal kuliah</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActive(['krs']) ?>" href="<?= \yii\helpers\Url::to(['krs/index']) ?>"><i data-lucide="clipboard-check"></i> Verifikasi KRS</a></li>

                    <li class="nav-header">Laporan</li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('laporan', 'nilai') ?>" href="<?= \yii\helpers\Url::to(['laporan/nilai']) ?>"><i data-lucide="bar-chart-3"></i> Rekap nilai</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('laporan', 'presensi') ?>" href="<?= \yii\helpers\Url::to(['laporan/presensi']) ?>"><i data-lucide="check-square"></i> Rekap presensi</a></li>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                    <li class="nav-header">Pengaturan</li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['pengajuan-akun']) ?>" href="<?= \yii\helpers\Url::to(['pengajuan-akun/index']) ?>">
                            <i data-lucide="user-plus"></i> Pengajuan akun
                            <?php if ($pengajuanPending > 0): ?>
                                <span class="badge badge-warning ml-1"><?= (int) $pengajuanPending ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link <?= $isActive(['user']) ?>" href="<?= \yii\helpers\Url::to(['user/index']) ?>"><i data-lucide="settings"></i> Pengguna</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="user-panel">
            <div class="avatar-circle"><?= Html::encode($initial) ?></div>
            <div>
                <div class="name"><?= Html::encode($displayName) ?></div>
                <div class="role"><?= $roleLabel ?></div>
            </div>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <nav class="main-header navbar navbar-expand">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" id="sidebar-toggle" href="#" title="Sembunyikan/tampilkan menu"><i data-lucide="menu"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
                        <span class="avatar-circle-sm mr-2"><?= Html::encode($initial) ?></span>
                        <span class="mr-2 d-none d-sm-inline-block font-weight-600"><?= Html::encode($displayName) ?></span>
                        <i data-lucide="chevron-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <span class="dropdown-header text-muted"><?= $roleLabel ?></span>
                        <div class="dropdown-divider"></div>
                        <?= Html::a('<i data-lucide="key-round" class="mr-2"></i>Ganti password', ['/site/change-password'], ['class' => 'dropdown-item d-flex align-items-center']) ?>
                        <?= Html::a('<i data-lucide="log-out" class="mr-2"></i>Keluar', ['/site/logout'], ['data-method' => 'post', 'class' => 'dropdown-item d-flex align-items-center']) ?>
                    </div>
                </li>
            </ul>
        </nav>

        <section class="content-header">
            <div class="container-fluid">
                <div class="page-heading">
                    <h1><?= Html::encode($this->title) ?></h1>
                    <?php if (isset($this->params['breadcrumbs'])): ?>
                        <?php
                        $breadcrumbLinks = $this->params['breadcrumbs'] ?? [];
                        if (!empty($breadcrumbLinks)):
                            $breadcrumbItems = [];
                            $breadcrumbItems[] = \yii\helpers\Html::a('Beranda', ['site/index']);
                            $lastIndex = count($breadcrumbLinks) - 1;
                            foreach ($breadcrumbLinks as $i => $link) {
                                if (is_array($link)) {
                                    $label = $link['label'] ?? '';
                                    $breadcrumbItems[] = $i === $lastIndex
                                        ? \yii\helpers\Html::encode($label)
                                        : \yii\helpers\Html::a($label, $link['url'] ?? '#');
                                } else {
                                    $breadcrumbItems[] = $i === $lastIndex
                                        ? \yii\helpers\Html::encode((string) $link)
                                        : \yii\helpers\Html::a((string) $link, '#');
                                }
                            }
                        ?>
                            <div class="page-breadcrumb" aria-label="Breadcrumb"><?= implode('<span class="breadcrumb-separator">›</span>', $breadcrumbItems) ?></div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <?php foreach (Yii::$app->session->getAllFlashes() as $type => $messages): ?>
                    <?php foreach ((array) $messages as $message): ?>
                        <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <?= Html::encode($message) ?>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                <?= $content ?>
            </div>
        </section>

        <footer class="main-footer" style="background:transparent;border:none;padding:1rem 1.75rem;color:var(--faint);font-size:0.78rem;">
            <div class="float-right d-none d-sm-inline">Kelompok 3 · RPL</div>
            SIAKAD &copy; <?= date('Y') ?>
        </footer>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
