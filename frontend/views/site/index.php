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
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Profil mahasiswa</h3>
            </div>
            <div class="card-body">
                <?php if ($mahasiswa): ?>
                    <div class="profile-identity">
                        <div class="profile-avatar" aria-label="Foto profil">
                            <?= Html::encode(mb_substr($mahasiswa->nama, 0, 1, 'UTF-8')) ?>
                        </div>
                        <div class="profile-identity-copy">
                            <div class="profile-name"><?= Html::encode($mahasiswa->nama) ?></div>
                            <div class="profile-subtitle"><?= Html::encode($mahasiswa->nim) ?></div>
                        </div>
                    </div>
                    <dl class="profile-list mb-0">
                        <div class="profile-list-row">
                            <dt>Program studi</dt>
                            <span class="profile-colon">:</span>
                            <dd><?= Html::encode($mahasiswa->prodi->nama ?? '-') ?></dd>
                        </div>
                        <div class="profile-list-row">
                            <dt>Angkatan</dt>
                            <span class="profile-colon">:</span>
                            <dd><?= Html::encode($mahasiswa->angkatan) ?></dd>
                        </div>
                        <div class="profile-list-row">
                            <dt>Semester</dt>
                            <span class="profile-colon">:</span>
                            <dd><?= Html::encode($mahasiswa->semester) ?></dd>
                        </div>
                    </dl>
                <?php else: ?>
                    <p class="muted mb-0">Profil mahasiswa belum terhubung dengan akun ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="card-title">KRS aktif</h3>
                <?php if ($krsAktif): ?>
                    <?php $badge = match ($krsAktif->status) {
                        Krs::STATUS_APPROVED => 'success',
                        Krs::STATUS_SUBMITTED => 'warning',
                        Krs::STATUS_REJECTED => 'danger',
                        default => 'secondary',
                    }; ?>
                    <span class="badge badge-<?= $badge ?>"><?= Html::encode($krsAktif->statusLabel) ?></span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if ($krsAktif): ?>
                    <p class="muted mb-2" style="font-size:0.82rem;"><?= Html::encode($krsAktif->nomor) ?> · <?= Html::encode($tahunAktif->label ?? '-') ?></p>
                    <p class="stat-value" style="font-family:var(--font-serif);font-size:2.2rem;margin:0 0 0.25rem;"><?= $totalSks ?> <span style="font-size:0.9rem;color:var(--muted);">SKS</span></p>
                    <?= Html::a('Kelola KRS', ['mahasiswa/krs'], ['class' => 'btn btn-primary btn-sm']) ?>
                <?php else: ?>
                    <p class="muted mb-3">Belum ada KRS.</p>
                    <?= Html::a('Isi KRS', ['mahasiswa/krs'], ['class' => 'btn btn-primary btn-sm']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-1">
    <div class="col-12 col-sm-4">
        <div class="small-box">
            <div class="inner">
                <h3>Jadwal</h3>
                <p>Lihat jadwal perkuliahan</p>
            </div>
            <?= Html::a('Buka jadwal <i data-lucide="arrow-right"></i>', ['mahasiswa/jadwal'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="small-box">
            <div class="inner">
                <h3>Nilai</h3>
                <p>Hasil studi & IPK</p>
            </div>
            <?= Html::a('Buka nilai <i data-lucide="arrow-right"></i>', ['mahasiswa/nilai'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="small-box">
            <div class="inner">
                <h3>Presensi</h3>
                <p>Riwayat kehadiran</p>
            </div>
            <?= Html::a('Buka presensi <i data-lucide="arrow-right"></i>', ['mahasiswa/presensi'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
</div>
