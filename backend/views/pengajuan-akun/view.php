<?php

/** @var yii\web\View $this */
/** @var common\models\PengajuanAkun $model */

use yii\helpers\Html;
use common\models\PengajuanAkun;

$this->title = 'Detail Pengajuan Akun';
$this->params['breadcrumbs'][] = ['label' => 'Pengajuan Akun', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$badges = [
    PengajuanAkun::STATUS_PENDING => 'warning',
    PengajuanAkun::STATUS_APPROVED => 'success',
    PengajuanAkun::STATUS_REJECTED => 'danger',
];
$badge = $badges[$model->status] ?? 'secondary';
$master = $model->resolveMaster();
$masterLabel = $model->tipe === PengajuanAkun::TIPE_DOSEN ? 'NIDN' : 'NIM';
?>
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i data-lucide="user-plus" class="mr-1"></i>Data Pengajuan</h3>
                <div class="card-tools">
                    <span class="badge badge-<?= $badge ?>"><?= Html::encode($model->getStatusLabel()) ?></span>
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Jenis pemohon</dt>
                    <dd class="col-sm-8"><?= Html::encode($model->getTipeLabel()) ?></dd>

                    <dt class="col-sm-4"><?= Html::encode($masterLabel) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode($model->identitas) ?></dd>

                    <dt class="col-sm-4">Nama</dt>
                    <dd class="col-sm-8"><?= Html::encode($model->nama) ?></dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8"><?= Html::encode($model->email) ?></dd>

                    <dt class="col-sm-4">Username diminta</dt>
                    <dd class="col-sm-8"><?= Html::encode($model->username) ?></dd>

                    <dt class="col-sm-4">Diajukan</dt>
                    <dd class="col-sm-8"><?= Html::encode(Yii::$app->formatter->asDatetime($model->created_at, 'php:d M Y H:i')) ?></dd>

                    <?php if ($model->reviewed_at !== null): ?>
                        <dt class="col-sm-4">Diverifikasi</dt>
                        <dd class="col-sm-8">
                            <?= Html::encode($model->reviewer->nama ?? $model->reviewer->username ?? '-') ?>
                            · <?= Html::encode(Yii::$app->formatter->asDatetime($model->reviewed_at, 'php:d M Y H:i')) ?>
                        </dd>
                    <?php endif; ?>

                    <?php if ($model->catatan !== null && $model->catatan !== ''): ?>
                        <dt class="col-sm-4">Catatan</dt>
                        <dd class="col-sm-8"><?= nl2br(Html::encode($model->catatan)) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i data-lucide="database" class="mr-1"></i>Data Akademik Terkait</h3>
            </div>
            <div class="card-body">
                <?php if ($master === null): ?>
                    <p class="text-danger mb-0">Data akademik untuk identitas ini tidak ditemukan. Pengajuan tidak dapat disetujui.</p>
                <?php else: ?>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nama di master</dt>
                        <dd class="col-sm-8"><?= Html::encode($master->nama) ?></dd>

                        <dt class="col-sm-4">Program studi</dt>
                        <dd class="col-sm-8"><?= Html::encode($master->prodi->nama ?? '-') ?></dd>

                        <dt class="col-sm-4">Status akun</dt>
                        <dd class="col-sm-8">
                            <?= empty($master->user_id)
                                ? '<span class="badge badge-warning">Belum memiliki akun</span>'
                                : '<span class="badge badge-secondary">Sudah tertaut ke akun</span>' ?>
                        </dd>

                        <dt class="col-sm-4">Tautan</dt>
                        <dd class="col-sm-8">
                            <?= Html::a(
                                'Buka data ' . strtolower($model->getTipeLabel()),
                                $model->tipe === PengajuanAkun::TIPE_DOSEN
                                    ? ['dosen/view', 'id' => $master->id]
                                    : ['mahasiswa/view', 'id' => $master->id],
                                ['class' => 'btn btn-sm btn-default'],
                            ) ?>
                        </dd>
                    </dl>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Tindakan</h3>
            </div>
            <div class="card-body">
                <?php if ($model->isPending()): ?>
                    <p class="text-muted">
                        Menyetujui pengajuan akan membuat akun aktif dengan role
                        <strong><?= Html::encode($model->getTipeLabel()) ?></strong> dan menautkannya ke data akademik.
                    </p>

                    <?= Html::a(
                        '<i data-lucide="check" class="mr-1"></i> Setujui &amp; buat akun',
                        ['approve', 'id' => $model->id],
                        [
                            'class' => 'btn btn-success btn-block',
                            'data-method' => 'post',
                            'data-confirm' => 'Setujui pengajuan ini dan buat akun ' . $model->username . '?',
                        ],
                    ) ?>

                    <hr>

                    <?= Html::beginForm(['reject', 'id' => $model->id], 'post') ?>
                        <div class="form-group">
                            <label for="catatan-penolakan">Alasan penolakan</label>
                            <textarea id="catatan-penolakan" name="catatan" rows="3" class="form-control" placeholder="Minimal 10 karakter, jelaskan alasan penolakan"></textarea>
                        </div>
                        <?= Html::submitButton('<i data-lucide="x" class="mr-1"></i> Tolak pengajuan', ['class' => 'btn btn-danger btn-block']) ?>
                    <?= Html::endForm() ?>
                <?php else: ?>
                    <p class="mb-2">
                        Pengajuan ini sudah <strong><?= Html::encode(strtolower($model->getStatusLabel())) ?></strong>
                        <?php if ($model->reviewed_at !== null): ?>
                            pada <?= Html::encode(Yii::$app->formatter->asDatetime($model->reviewed_at, 'php:d M Y H:i')) ?>
                        <?php endif; ?>.
                    </p>
                    <p class="text-muted mb-3">Tidak ada tindakan lanjutan yang diperlukan.</p>
                <?php endif; ?>

                <?= Html::a('<i data-lucide="arrow-left" class="mr-1"></i> Kembali ke daftar', ['index'], ['class' => 'btn btn-default btn-block mt-2']) ?>
            </div>
        </div>
    </div>
</div>
