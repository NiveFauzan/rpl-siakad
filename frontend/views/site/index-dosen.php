<?php

/** @var yii\web\View $this */
/** @var common\models\Dosen|null $dosen */
/** @var int $jadwal */

use yii\helpers\Html;

$this->title = 'Dashboard';
?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Profil dosen</h3>
            </div>
            <div class="card-body">
                <?php if ($dosen): ?>
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-circle mr-3" style="width:46px;height:46px;font-size:1.2rem;"><?= Html::encode(mb_substr($dosen->nama, 0, 1)) ?></div>
                        <div>
                            <div style="font-family:var(--font-serif);font-size:1.2rem;font-weight:500;color:var(--ink);"><?= Html::encode($dosen->namaLengkap) ?></div>
                            <div class="muted" style="font-size:0.85rem;"><?= Html::encode($dosen->nidn) ?></div>
                        </div>
                    </div>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 muted" style="font-weight:600;">Program studi</dt><dd class="col-sm-8"><?= Html::encode($dosen->prodi->nama ?? '-') ?></dd>
                        <dt class="col-sm-4 muted" style="font-weight:600;">Email</dt><dd class="col-sm-8"><?= Html::encode($dosen->email ?? '-') ?></dd>
                    </dl>
                <?php else: ?>
                    <p class="muted mb-0">Profil dosen belum terhubung dengan akun ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-card mb-3">
            <p class="stat-label">Jadwal mengajar</p>
            <p class="stat-value"><?= $jadwal ?></p>
            <p class="stat-foot">Mata kuliah aktif</p>
        </div>
    </div>
</div>

<div class="row mt-1">
    <div class="col-12 col-sm-4">
        <div class="small-box">
            <div class="inner">
                <h3>Jadwal</h3>
                <p>Jadwal mengajar</p>
            </div>
            <?= Html::a('Buka jadwal <i data-lucide="arrow-right"></i>', ['dosen/jadwal'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="small-box">
            <div class="inner">
                <h3>Presensi</h3>
                <p>Input kehadiran mahasiswa</p>
            </div>
            <?= Html::a('Input presensi <i data-lucide="arrow-right"></i>', ['dosen/presensi'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
    <div class="col-12 col-sm-4">
        <div class="small-box">
            <div class="inner">
                <h3>Nilai</h3>
                <p>Input nilai mahasiswa</p>
            </div>
            <?= Html::a('Input nilai <i data-lucide="arrow-right"></i>', ['dosen/nilai'], ['class' => 'small-box-footer']) ?>
        </div>
    </div>
</div>
