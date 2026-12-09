<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use common\models\User;

\hail812\adminlte3\assets\FontAwesomeAsset::register($this);
\hail812\adminlte3\assets\AdminLteAsset::register($this);
$this->registerCssFile('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback');

$assetDir = Yii::$app->assetManager->getPublishedUrl('@vendor/almasaeed2010/adminlte/dist');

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
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link">Sistem Informasi Akademik</span>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="fas fa-user-circle fa-lg"></i>
                    <span class="ml-1 d-none d-sm-inline-block"><?= Html::encode($displayName) ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-header"><?= $roleLabel ?></span>
                    <div class="dropdown-divider"></div>
                    <?= Html::a('<i class="fas fa-sign-out-alt mr-2"></i>Keluar', ['/site/logout'], ['data-method' => 'post', 'class' => 'dropdown-item']) ?>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="<?= Yii::$app->homeUrl ?>" class="brand-link">
            <img src="<?= $assetDir ?>/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">SIAKAD</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="info">
                    <span class="d-block text-light"><?= Html::encode($displayName) ?></span>
                    <span class="d-block text-muted small"><?= $roleLabel ?></span>
                </div>
            </div>

            <nav class="mt-2">
                <?php
                $menuItems = [
                    ['label' => 'Dashboard', 'icon' => 'tachometer-alt', 'url' => ['site/index']],
                ];

                if ($role === 'admin' || $role === 'kaprodi') {
                    $menuItems[] = ['label' => 'MASTER DATA', 'header' => true];
                    $menuItems[] = ['label' => 'Program Studi', 'icon' => 'university', 'url' => ['prodi/index']];
                    $menuItems[] = ['label' => 'Mahasiswa', 'icon' => 'user-graduate', 'url' => ['mahasiswa/index']];
                    $menuItems[] = ['label' => 'Dosen', 'icon' => 'chalkboard-teacher', 'url' => ['dosen/index']];
                    $menuItems[] = ['label' => 'Mata Kuliah', 'icon' => 'book', 'url' => ['mata-kuliah/index']];
                    $menuItems[] = ['label' => 'Tahun Ajaran', 'icon' => 'calendar-alt', 'url' => ['tahun-ajaran/index']];

                    $menuItems[] = ['label' => 'AKADEMIK', 'header' => true];
                    $menuItems[] = ['label' => 'Jadwal Perkuliahan', 'icon' => 'clock', 'url' => ['jadwal/index']];
                    $menuItems[] = ['label' => 'Verifikasi KRS', 'icon' => 'clipboard-check', 'url' => ['krs/index']];

                    $menuItems[] = ['label' => 'LAPORAN', 'header' => true];
                    $menuItems[] = ['label' => 'Rekap Nilai', 'icon' => 'chart-bar', 'url' => ['laporan/nilai']];
                    $menuItems[] = ['label' => 'Rekap Presensi', 'icon' => 'calendar-check', 'url' => ['laporan/presensi']];
                }

                if ($role === 'admin') {
                    $menuItems[] = ['label' => 'PENGATURAN', 'header' => true];
                    $menuItems[] = ['label' => 'Pengguna', 'icon' => 'users-cog', 'url' => ['user/index']];
                }

                echo \hail812\adminlte\widgets\Menu::widget(['items' => $menuItems]);
                ?>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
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
