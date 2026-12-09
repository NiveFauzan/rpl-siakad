<?php

/** @var yii\web\View $this */
/** @var common\models\Mahasiswa $mhs */
/** @var common\models\Jadwal[] $jadwal */

use yii\helpers\Html;

$this->title = 'Jadwal Kuliah';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="clock" class="mr-1"></i>Jadwal Perkuliahan</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen</th>
                    <th>Ruang</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $j): ?>
                    <tr>
                        <td><?= Html::encode($j->hari) ?></td>
                        <td><?= Html::encode($j->jam) ?></td>
                        <td><?= Html::encode($j->mataKuliah->kode ?? '-') ?></td>
                        <td><?= Html::encode($j->mataKuliah->nama ?? '-') ?></td>
                        <td><?= Html::encode($j->mataKuliah->sks ?? '-') ?></td>
                        <td><?= Html::encode($j->dosen->nama ?? '-') ?></td>
                        <td><?= Html::encode($j->ruang) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($jadwal)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Belum ada jadwal. Lengkapi KRS terlebih dahulu.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
