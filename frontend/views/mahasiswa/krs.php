<?php

/** @var yii\web\View $this */
/** @var common\models\Mahasiswa $mhs */
/** @var common\models\Krs|null $krs */
/** @var common\models\Jadwal[] $jadwalTersedia */
/** @var common\models\TahunAjaran|null $tahunAktif */

use yii\helpers\Html;
use common\models\Krs;

$this->title = 'Pengisian KRS';
$this->params['breadcrumbs'][] = $this->title;

$selectedIds = [];
if ($krs !== null) {
    foreach ($krs->krsDetails as $d) {
        $selectedIds[$d->jadwal_id] = true;
    }
}
$totalSks = $krs ? $krs->getTotalSks() : 0;
?>
<?php if ($tahunAktif === null): ?>
    <div class="callout callout-warning">
        <h5><i class="fas fa-exclamation-triangle"></i> Tidak ada tahun ajaran aktif</h5>
        <p>Silakan hubungi bagian akademik untuk mengaktifkan tahun ajaran.</p>
    </div>
<?php else: ?>

<div class="row">
    <div class="col-md-4">
        <div class="card card-success card-outline">
            <div class="card-header"><h3 class="card-title">KRS Saya</h3></div>
            <div class="card-body">
                <p>
                    <strong><?= Html::encode($krs->nomor ?? '-') ?></strong><br>
                    <?= Html::encode($tahunAktif->label) ?> · Semester <?= Html::encode($mhs->semester) ?><br>
                    <?php $badge = match ($krs->status) {
                        Krs::STATUS_APPROVED => 'success',
                        Krs::STATUS_SUBMITTED => 'warning',
                        Krs::STATUS_REJECTED => 'danger',
                        default => 'secondary',
                    }; ?>
                    Status: <span class="badge badge-<?= $badge ?>"><?= Html::encode($krs->statusLabel) ?></span>
                </p>
                <h4>Total: <?= $totalSks ?> SKS</h4>

                <?php if (in_array($krs->status, [Krs::STATUS_DRAFT, Krs::STATUS_REJECTED], true)): ?>
                    <?= Html::a('<i class="fas fa-paper-plane"></i> Ajukan KRS', ['submit'], ['class' => 'btn btn-success btn-block', 'data-method' => 'post', 'data-confirm' => 'Ajukan KRS untuk diverifikasi?']) ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title">Mata Kuliah Terpilih</h3></div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if ($krs && count($krs->krsDetails) > 0): ?>
                        <?php foreach ($krs->krsDetails as $d): $j = $d->jadwal; ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= Html::encode($j->mataKuliah->kode ?? '') ?></strong>
                                    <?= Html::encode($j->mataKuliah->nama ?? '-') ?>
                                    <small class="text-muted d-block"><?= Html::encode($j->hari . ' ' . $j->jam) ?> · <?= Html::encode($j->ruang) ?></small>
                                </div>
                                <?php if (in_array($krs->status, [Krs::STATUS_DRAFT, Krs::STATUS_REJECTED], true)): ?>
                                    <?= Html::a('<i class="fas fa-trash"></i>', ['hapus-matkul', 'jadwal_id' => $j->id], ['class' => 'btn btn-danger btn-sm', 'data-method' => 'post', 'data-confirm' => 'Hapus mata kuliah ini?']) ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-muted">Belum ada mata kuliah dipilih.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Mata Kuliah Tersedia</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Dosen</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Ruang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jadwalTersedia as $j): ?>
                            <tr>
                                <td><?= Html::encode($j->mataKuliah->kode) ?></td>
                                <td><?= Html::encode($j->mataKuliah->nama) ?></td>
                                <td><?= Html::encode($j->mataKuliah->sks) ?></td>
                                <td><?= Html::encode($j->dosen->nama ?? '-') ?></td>
                                <td><?= Html::encode($j->hari) ?></td>
                                <td><?= Html::encode($j->jam) ?></td>
                                <td><?= Html::encode($j->ruang) ?></td>
                                <td>
                                    <?php if (isset($selectedIds[$j->id])): ?>
                                        <span class="badge badge-success">Dipilih</span>
                                    <?php elseif (in_array($krs->status, [Krs::STATUS_DRAFT, Krs::STATUS_REJECTED], true)): ?>
                                        <?= Html::a('<i class="fas fa-plus"></i> Ambil', ['tambah-matkul', 'jadwal_id' => $j->id], ['class' => 'btn btn-primary btn-sm', 'data-method' => 'post']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($jadwalTersedia)): ?>
                            <tr><td colspan="8" class="text-center text-muted">Tidak ada mata kuliah tersedia.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>
