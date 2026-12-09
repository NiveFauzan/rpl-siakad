<?php

/** @var yii\web\View $this */
/** @var common\models\Krs $model */

use yii\helpers\Html;
use common\models\Krs;

$this->title = 'Detail KRS ' . $model->nomor;
$this->params['breadcrumbs'][] = ['label' => 'Verifikasi KRS', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$badge = match ($model->status) {
    Krs::STATUS_APPROVED => 'success',
    Krs::STATUS_SUBMITTED => 'warning',
    Krs::STATUS_REJECTED => 'danger',
    default => 'secondary',
};
?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i data-lucide="clipboard-list" class="mr-1"></i>Rincian Mata Kuliah</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Dosen</th>
                            <th>Hari/Jam</th>
                            <th>Ruang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; $totalSks = 0; foreach ($model->krsDetails as $detail): $j = $detail->jadwal; $totalSks += $j->mataKuliah->sks ?? 0; ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= Html::encode($j->mataKuliah->kode ?? '-') ?></td>
                                <td><?= Html::encode($j->mataKuliah->nama ?? '-') ?></td>
                                <td><?= Html::encode($j->mataKuliah->sks ?? '-') ?></td>
                                <td><?= Html::encode($j->dosen->nama ?? '-') ?></td>
                                <td><?= Html::encode($j->hari . ' ' . $j->jam) ?></td>
                                <td><?= Html::encode($j->ruang) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($model->krsDetails)): ?>
                            <tr><td colspan="7" class="text-center text-muted">Belum ada mata kuliah dipilih.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi KRS</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-5">Nomor</dt>
                    <dd class="col-sm-7"><?= Html::encode($model->nomor) ?></dd>
                    <dt class="col-sm-5">Mahasiswa</dt>
                    <dd class="col-sm-7"><?= Html::encode($model->mahasiswa->nama ?? '-') ?></dd>
                    <dt class="col-sm-5">NIM</dt>
                    <dd class="col-sm-7"><?= Html::encode($model->mahasiswa->nim ?? '-') ?></dd>
                    <dt class="col-sm-5">Program Studi</dt>
                    <dd class="col-sm-7"><?= Html::encode($model->mahasiswa->prodi->nama ?? '-') ?></dd>
                    <dt class="col-sm-5">Tahun Ajaran</dt>
                    <dd class="col-sm-7"><?= Html::encode($model->tahunAjaran->label ?? '-') ?></dd>
                    <dt class="col-sm-5">Semester</dt>
                    <dd class="col-sm-7"><?= Html::encode($model->semester) ?></dd>
                    <dt class="col-sm-5">Total SKS</dt>
                    <dd class="col-sm-7"><strong><?= $totalSks ?> SKS</strong></dd>
                    <dt class="col-sm-5">Status</dt>
                    <dd class="col-sm-7"><span class="badge badge-<?= $badge ?>"><?= Html::encode($model->statusLabel) ?></span></dd>
                </dl>
            </div>
            <div class="card-footer">
                <?php if (in_array($model->status, [Krs::STATUS_SUBMITTED, Krs::STATUS_REJECTED, Krs::STATUS_DRAFT], true)): ?>
                    <?= Html::a('<i class="fas fa-check"></i> Setujui', ['approve', 'id' => $model->id], ['class' => 'btn btn-success btn-block', 'data-method' => 'post', 'data-confirm' => 'Setujui KRS ini?']) ?>
                <?php endif; ?>
                <?php if ($model->status === Krs::STATUS_SUBMITTED): ?>
                    <?= Html::a('<i class="fas fa-times"></i> Tolak', ['reject', 'id' => $model->id], ['class' => 'btn btn-danger btn-block', 'data-method' => 'post', 'data-confirm' => 'Tolak KRS ini?']) ?>
                <?php endif; ?>
                <?= Html::a('<i class="fas fa-arrow-left"></i> Kembali', ['index'], ['class' => 'btn btn-default btn-block']) ?>
            </div>
        </div>
    </div>
</div>
