<?php

/** @var yii\web\View $this */
/** @var common\models\Mahasiswa|null $mahasiswa */
/** @var common\models\TahunAjaran|null $tahunAktif */
/** @var common\models\Krs|null $krsAktif */
/** @var int $totalSks */

use yii\helpers\Html;
use common\models\Krs;

$this->title = 'Dashboard';
?>
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-graduate mr-1"></i>Profil Mahasiswa</h3>
            </div>
            <div class="card-body">
                <?php if ($mahasiswa): ?>
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Nama</dt><dd class="col-sm-9"><?= Html::encode($mahasiswa->nama) ?></dd>
                        <dt class="col-sm-3">NIM</dt><dd class="col-sm-9"><?= Html::encode($mahasiswa->nim) ?></dd>
                        <dt class="col-sm-3">Program Studi</dt><dd class="col-sm-9"><?= Html::encode($mahasiswa->prodi->nama ?? '-') ?></dd>
                        <dt class="col-sm-3">Angkatan</dt><dd class="col-sm-9"><?= Html::encode($mahasiswa->angkatan) ?></dd>
                        <dt class="col-sm-3">Semester</dt><dd class="col-sm-9"><?= Html::encode($mahasiswa->semester) ?></dd>
                    </dl>
                <?php else: ?>
                    <p class="text-muted mb-0">Profil mahasiswa belum terhubung dengan akun ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-clipboard-list mr-1"></i>KRS Aktif</h3>
            </div>
            <div class="card-body">
                <?php if ($krsAktif): ?>
                    <?php $badge = match ($krsAktif->status) {
                        Krs::STATUS_APPROVED => 'success',
                        Krs::STATUS_SUBMITTED => 'warning',
                        Krs::STATUS_REJECTED => 'danger',
                        default => 'secondary',
                    }; ?>
                    <p>
                        <strong><?= Html::encode($krsAktif->nomor) ?></strong><br>
                        <?= Html::encode($tahunAktif->label ?? '-') ?> · Semester <?= Html::encode($krsAktif->semester) ?><br>
                        <span class="badge badge-<?= $badge ?>"><?= Html::encode($krsAktif->statusLabel) ?></span>
                    </p>
                    <h3><?= $totalSks ?> <small>SKS</small></h3>
                    <?= Html::a('Kelola KRS', ['mahasiswa/krs'], ['class' => 'btn btn-primary btn-sm']) ?>
                <?php else: ?>
                    <p class="text-muted">Belum ada KRS.</p>
                    <?= Html::a('Isi KRS', ['mahasiswa/krs'], ['class' => 'btn btn-primary btn-sm']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-sm-4">
        <div class="small-box bg-info">
            <div class="inner"><h3><i class="fas fa-clock"></i></h3><p>Jadwal Kuliah</p></div>
            <?= Html::a('Lihat <i class="fas fa-arrow-circle-right"></i>', ['mahasiswa/jadwal'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="small-box bg-success">
            <div class="inner"><h3><i class="fas fa-chart-bar"></i></h3><p>Nilai</p></div>
            <?= Html::a('Lihat <i class="fas fa-arrow-circle-right"></i>', ['mahasiswa/nilai'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="small-box bg-warning">
            <div class="inner"><h3><i class="fas fa-calendar-check"></i></h3><p>Presensi</p></div>
            <?= Html::a('Lihat <i class="fas fa-arrow-circle-right"></i>', ['mahasiswa/presensi'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
</div>
