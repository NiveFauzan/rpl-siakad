<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use common\models\Krs;

$this->title = 'Dashboard';
$counts = $counts ?? [];
$tahunAktif = $tahunAktif ?? null;
$jadwalTerbaru = $jadwalTerbaru ?? [];
$krsTerbaru = $krsTerbaru ?? [];
?>
<div class="stat-grid">
    <div class="stat-card">
        <p class="stat-label">Mahasiswa</p>
        <p class="stat-value"><?= $counts['mahasiswa'] ?? 0 ?></p>
        <p class="stat-foot"><?= $counts['prodi'] ?? 0 ?> program studi</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Dosen</p>
        <p class="stat-value"><?= $counts['dosen'] ?? 0 ?></p>
        <p class="stat-foot">Pengajar aktif</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Mata kuliah</p>
        <p class="stat-value"><?= $counts['mataKuliah'] ?? 0 ?></p>
        <p class="stat-foot"><?= $counts['jadwal'] ?? 0 ?> jadwal terjadwal</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">KRS menunggu verifikasi</p>
        <p class="stat-value"><?= $counts['krsMenunggu'] ?? 0 ?></p>
        <p class="stat-foot"><?= $counts['krsDisetujui'] ?? 0 ?> disetujui</p>
    </div>
    <?php if (isset($counts['pengajuanMenunggu'])): ?>
        <div class="stat-card">
            <p class="stat-label">Pengajuan akun</p>
            <p class="stat-value"><?= (int) $counts['pengajuanMenunggu'] ?></p>
            <p class="stat-foot">
                <?= Html::a(
                    'Tinjau pengajuan',
                    ['pengajuan-akun/index'],
                    ['style' => 'color: var(--accent); font-weight: 600;'],
                ) ?>
            </p>
        </div>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title mb-0">Jadwal perkuliahan terbaru</h3>
                <?= Html::a('Lihat semua', ['jadwal/index'], ['class' => 'btn btn-sm btn-default ml-auto']) ?>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Mata kuliah</th>
                            <th>Dosen</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Ruang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jadwalTerbaru as $j): ?>
                            <tr>
                                <td><?= Html::encode($j->mataKuliah->nama ?? '-') ?></td>
                                <td><?= Html::encode($j->dosen->nama ?? '-') ?></td>
                                <td><?= Html::encode($j->hari) ?></td>
                                <td><?= Html::encode($j->jam) ?></td>
                                <td><?= Html::encode($j->ruang) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($jadwalTerbaru)): ?>
                            <tr><td colspan="5" class="text-center muted">Belum ada jadwal.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title mb-0">KRS terbaru</h3>
                <?= Html::a('Semua', ['krs/index'], ['class' => 'btn btn-sm btn-default ml-auto']) ?>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php foreach ($krsTerbaru as $k): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="font-weight-600"><?= Html::encode($k->mahasiswa->nama ?? '-') ?></div>
                                <div class="muted" style="font-size:0.78rem;"><?= Html::encode($k->nomor) ?></div>
                            </div>
                            <?php $badge = match ($k->status) {
                                Krs::STATUS_APPROVED => 'success',
                                Krs::STATUS_SUBMITTED => 'warning',
                                Krs::STATUS_REJECTED => 'danger',
                                default => 'secondary',
                            }; ?>
                            <span class="badge badge-<?= $badge ?>"><?= Html::encode($k->statusLabel) ?></span>
                        </li>
                    <?php endforeach; ?>
                    <?php if (empty($krsTerbaru)): ?>
                        <li class="list-group-item muted">Belum ada KRS.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <?php if ($tahunAktif !== null): ?>
            <div class="callout callout-info mb-0">
                <h5 style="font-size:0.9rem;margin:0 0 0.25rem;">Tahun ajaran aktif</h5>
                <p class="mb-0" style="font-size:0.88rem;"><?= Html::encode($tahunAktif->nama . ' · Semester ' . $tahunAktif->semester) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>
