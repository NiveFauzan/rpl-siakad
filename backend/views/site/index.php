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
<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-user-graduate"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Mahasiswa</span>
                <span class="info-box-number"><?= $counts['mahasiswa'] ?? 0 ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-chalkboard-teacher"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Dosen</span>
                <span class="info-box-number"><?= $counts['dosen'] ?? 0 ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-book"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Mata Kuliah</span>
                <span class="info-box-number"><?= $counts['mataKuliah'] ?? 0 ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-clipboard-check"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">KRS Menunggu</span>
                <span class="info-box-number"><?= $counts['krsMenunggu'] ?? 0 ?></span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-clock mr-1"></i>Jadwal Perkuliahan Terbaru</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>Mata Kuliah</th>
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
                            <tr><td colspan="5" class="text-center text-muted">Belum ada jadwal.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list mr-1"></i>KRS Terbaru</h3>
            </div>
            <div class="card-body p-0">
                <ul class="products-list product-list-in-card pl-2 pr-2">
                    <?php foreach ($krsTerbaru as $k): ?>
                        <li class="item">
                            <div class="product-info">
                                <span class="product-title">
                                    <?= Html::encode($k->mahasiswa->nama ?? '-') ?>
                                    <span class="badge badge-<?= $k->status === Krs::STATUS_APPROVED ? 'success' : ($k->status === Krs::STATUS_SUBMITTED ? 'warning' : 'secondary') ?> float-right"><?= Html::encode($k->statusLabel) ?></span>
                                </span>
                                <span class="product-description"><?= Html::encode($k->nomor) ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                    <?php if (empty($krsTerbaru)): ?>
                        <li class="item"><span class="text-muted">Belum ada KRS.</span></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="card-footer text-center">
                <?= Html::a('Lihat Semua KRS', ['krs/index'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            </div>
        </div>
    </div>
</div>

<?php if ($tahunAktif !== null): ?>
<div class="row">
    <div class="col-12">
        <div class="callout callout-info">
            <h5><i class="fas fa-calendar-alt"></i> Tahun Ajaran Aktif</h5>
            <p class="mb-0"><?= Html::encode($tahunAktif->nama . ' - Semester ' . $tahunAktif->semester) ?></p>
        </div>
    </div>
</div>
<?php endif; ?>
