<?php

/** @var yii\web\View $this */
/** @var common\models\Mahasiswa $mhs */
/** @var common\models\Presensi[] $presensi */

use yii\helpers\Html;

$this->title = 'Presensi';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="check-square" class="mr-1"></i>Riwayat Presensi</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mata Kuliah</th>
                    <th>Pertemuan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($presensi as $p): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= Html::encode($p->jadwal->mataKuliah->nama ?? '-') ?></td>
                        <td><?= Html::encode($p->pertemuan_ke) ?></td>
                        <td><?= Html::encode($p->tanggal) ?></td>
                        <td>
                            <?php $badge = match ($p->status) {
                                'hadir' => 'success',
                                'izin' => 'info',
                                'sakit' => 'warning',
                                default => 'danger',
                            }; ?>
                            <span class="badge badge-<?= $badge ?>"><?= Html::encode($p->statusLabel) ?></span>
                        </td>
                        <td><?= Html::encode($p->keterangan ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($presensi)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data presensi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
