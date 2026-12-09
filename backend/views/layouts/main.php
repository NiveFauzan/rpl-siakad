<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\User;

\hail812\adminlte3\assets\AdminLteAsset::register($this);
\hail812\adminlte3\assets\FontAwesomeAsset::register($this);
$this->registerCssFile('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap');
$this->registerCssFile('@web/css/site.css');
$this->registerJsFile('https://unpkg.com/lucide@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJs('lucide.createIcons();', \yii\web\View::POS_END);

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

$controllerId = Yii::$app->controller->id ?? '';
$isActive = fn (array $ids): string => in_array($controllerId, $ids, true) ? 'active' : '';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | SIAKAD</title>
    <?php $this->head() ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<?php $this->beginBody() ?>
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i data-lucide="menu"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link font-weight-bold">Panel Administrasi</span>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
                    <span class="avatar-circle avatar-circle-sm mr-2"><?= Html::encode($initial) ?></span>
                    <span class="d-none d-sm-inline-block mr-2"><?= Html::encode($displayName) ?></span>
                    <i data-lucide="chevron-down" class="small"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-header text-muted"><?= $roleLabel ?></span>
                    <div class="dropdown-divider"></div>
                    <?= Html::a('<i data-lucide="log-out" class="mr-2"></i>Keluar', ['/site/logout'], ['data-method' => 'post', 'class' => 'dropdown-item d-flex align-items-center']) ?>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar -->
    <aside class="main-sidebar elevation-1">
        <a href="<?= Yii::$app->homeUrl ?>" class="brand-link">
            <span class="brand-logo"><i data-lucide="graduation-cap"></i></span>
            <span class="brand-text">SIAKAD</span>
        </a>

        <div class="user-panel">
            <div class="avatar-circle"><?= Html::encode($initial) ?></div>
            <div class="info">
                <div class="name"><?= Html::encode($displayName) ?></div>
                <div class="role"><?= $roleLabel ?></div>
            </div>
        </div>

        <nav class="sidebar">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= $isActive(['site']) ?>" href="<?= \yii\helpers\Url::to(['site/index']) ?>">
                        <i data-lucide="layout-dashboard"></i> Dashboard
                    </a>
                </li>

                <?php if ($role === 'admin' || $role === 'kaprodi'): ?>
                    <li class="nav-header">Master Data</li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['prodi']) ?>" href="<?= \yii\helpers\Url::to(['prodi/index']) ?>"><i data-lucide="school"></i> Program Studi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['mahasiswa']) ?>" href="<?= \yii\helpers\Url::to(['mahasiswa/index']) ?>"><i data-lucide="users"></i> Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['dosen']) ?>" href="<?= \yii\helpers\Url::to(['dosen/index']) ?>"><i data-lucide="presentation"></i> Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['mata-kuliah']) ?>" href="<?= \yii\helpers\Url::to(['mata-kuliah/index']) ?>"><i data-lucide="book-open"></i> Mata Kuliah</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['tahun-ajaran']) ?>" href="<?= \yii\helpers\Url::to(['tahun-ajaran/index']) ?>"><i data-lucide="calendar-days"></i> Tahun Ajaran</a>
                    </li>

                    <li class="nav-header">Akademik</li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['jadwal']) ?>" href="<?= \yii\helpers\Url::to(['jadwal/index']) ?>"><i data-lucide="clock"></i> Jadwal Perkuliahan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['krs']) ?>" href="<?= \yii\helpers\Url::to(['krs/index']) ?>"><i data-lucide="clipboard-check"></i> Verifikasi KRS</a>
                    </li>

                    <li class="nav-header">Laporan</li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['laporan']) ?>" href="<?= \yii\helpers\Url::to(['laporan/nilai']) ?>"><i data-lucide="bar-chart-3"></i> Rekap Nilai</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['laporan']) ?>" href="<?= \yii\helpers\Url::to(['laporan/presensi']) ?>"><i data-lucide="calendar-check"></i> Rekap Presensi</a>
                    </li>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                    <li class="nav-header">Pengaturan</li>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive(['user']) ?>" href="<?= \yii\helpers\Url::to(['user/index']) ?>"><i data-lucide="settings"></i> Pengguna</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row align-items-center mb-2">
                    <div class="col-sm-6">
                        <h1><?= Html::encode($this->title) ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <?php if (isset($this->params['breadcrumbs'])): ?>
                            <?= \yii\widgets\Breadcrumbs::widget([
                                'tag' => 'ol',
                                'class' => 'breadcrumb float-sm-right',
                                'homeLink' => ['label' => 'Beranda', 'url' => ['site/index']],
                                'links' => $this->params['breadcrumbs'] ?? [],
                            ]) ?>
                        <?php endif; ?>
                    </div>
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
    </div>
    <!-- /.content-wrapper -->

    <!-- Footer -->
    <footer class="main-footer">
        <div class="float-right d-none d-sm-inline">Kelompok 3 - RPL</div>
        <strong>&copy; <?= date('Y') ?> SIAKAD.</strong> Sistem Informasi Akademik.
    </footer>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
