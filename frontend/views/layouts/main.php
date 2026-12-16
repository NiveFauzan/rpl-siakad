<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\User;
use common\models\Mahasiswa;
use common\models\Dosen;

\frontend\assets\DesignAsset::register($this);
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
$role = $user instanceof User ? $user->getPrimaryRole() : null;
$roleLabel = $role === 'dosen' ? 'Dosen' : 'Mahasiswa';

$profil = null;
if ($user instanceof User && $role !== null) {
    $profil = $role === 'dosen' ? Dosen::findByUserId($user->id) : Mahasiswa::findByUserId($user->id);
}

// Nama tampilan wajib berasal dari profil dosen/mahasiswa, bukan hanya tabel user.
$displayName = 'Tamu';
if ($profil instanceof Dosen) {
    $displayName = $profil->namaLengkap;
} elseif ($profil instanceof Mahasiswa) {
    $displayName = $profil->nama;
} elseif ($user instanceof User) {
    $displayName = $user->getDisplayName();
}

$initial = mb_substr(trim($displayName), 0, 1, 'UTF-8') ?: 'S';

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
                <span class="brand-sub">Portal Akademik</span>
            </span>
        </a>

        <nav class="sidebar">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= $isActiveRoute('site', 'index') ?>" href="<?= \yii\helpers\Url::to(['site/index']) ?>">
                        <i data-lucide="layout-dashboard"></i> Dashboard
                    </a>
                </li>

                <?php if ($role === 'dosen'): ?>
                    <li class="nav-header">Perkuliahan</li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('dosen', 'jadwal') ?>" href="<?= \yii\helpers\Url::to(['dosen/jadwal']) ?>"><i data-lucide="clock"></i> Jadwal mengajar</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('dosen', 'presensi') ?>" href="<?= \yii\helpers\Url::to(['dosen/presensi']) ?>"><i data-lucide="calendar-check"></i> Input presensi</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('dosen', 'nilai') ?>" href="<?= \yii\helpers\Url::to(['dosen/nilai']) ?>"><i data-lucide="pen-line"></i> Input nilai</a></li>
                <?php else: ?>
                    <li class="nav-header">Akademik</li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('mahasiswa', 'krs') ?>" href="<?= \yii\helpers\Url::to(['mahasiswa/krs']) ?>"><i data-lucide="clipboard-list"></i> Pengisian KRS</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('mahasiswa', 'jadwal') ?>" href="<?= \yii\helpers\Url::to(['mahasiswa/jadwal']) ?>"><i data-lucide="calendar-days"></i> Jadwal kuliah</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('mahasiswa', 'nilai') ?>" href="<?= \yii\helpers\Url::to(['mahasiswa/nilai']) ?>"><i data-lucide="bar-chart-3"></i> Nilai</a></li>
                    <li class="nav-item"><a class="nav-link <?= $isActiveRoute('mahasiswa', 'presensi') ?>" href="<?= \yii\helpers\Url::to(['mahasiswa/presensi']) ?>"><i data-lucide="check-square"></i> Presensi</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="user-panel">
            <div class="avatar-circle"><?= Html::encode($initial) ?></div>
            <div>
                <div class="name"><?= Html::encode($displayName) ?></div>
                <div class="role"><?= $roleLabel ?><?= $profil ? ' · ' . Html::encode($role === 'dosen' ? $profil->nidn : $profil->nim) : '' ?></div>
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
