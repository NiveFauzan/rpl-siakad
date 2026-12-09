<?php

/** @var yii\web\View $this */
/** @var common\models\Dosen|null $dosen */
/** @var int $jadwal */

use yii\helpers\Html;

$this->title = 'Dashboard';
?>
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i data-lucide="presentation" class="mr-1"></i>Profil Dosen</h3>
            </div>
            <div class="card-body">
                <?php if ($dosen): ?>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Nama</dt><dd class="col-sm-9"><?= Html::encode($dosen->namaLengkap) ?></dd>
                        <dt class="col-sm-3">NIDN</dt><dd class="col-sm-9"><?= Html::encode($dosen->nidn) ?></dd>
                        <dt class="col-sm-3">Program Studi</dt><dd class="col-sm-9"><?= Html::encode($dosen->prodi->nama ?? '-') ?></dd>
                        <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= Html::encode($dosen->email ?? '-') ?></dd>
                    </dl>
                <?php else: ?>
                    <p class="text-muted mb-0">Profil dosen belum terhubung dengan akun ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $jadwal ?></h3>
                <p>Jadwal Mengajar</p>
            </div>
            <div class="icon"><i data-lucide="clock"></i></div>
            <?= Html::a('Lihat Jadwal <i data-lucide="arrow-right"></i>', ['dosen/jadwal'], ['class' => 'small-box-footer']) ?>
        </div>
        <div class="small-box bg-success">
            <div class="inner">
                <h3><i data-lucide="pen-line"></i></h3>
                <p>Input Nilai</p>
            </div>
            <div class="icon"><i data-lucide="bar-chart-3"></i></div>
            <?= Html::a('Input Nilai <i data-lucide="arrow-right"></i>', ['dosen/nilai'], ['class' => 'small-box-footer']) ?>
        </div>
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><i data-lucide="check-square"></i></h3>
                <p>Input Presensi</p>
            </div>
            <div class="icon"><i data-lucide="user-check"></i></div>
            <?= Html::a('Input Presensi <i data-lucide="arrow-right"></i>', ['dosen/presensi'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
</div>
