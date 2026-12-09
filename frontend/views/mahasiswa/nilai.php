<?php

/** @var yii\web\View $this */
/** @var common\models\Mahasiswa $mhs */
/** @var common\models\Nilai[] $nilai */
/** @var float $ipk */

use yii\helpers\Html;

$this->title = 'Nilai';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-graduation-cap"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">IPK</span>
                <span class="info-box-number"><?= Html::encode($ipk) ?></span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="bar-chart-3" class="mr-1"></i>Hasil Studi</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen</th>
                    <th>Nilai Angka</th>
                    <th>Nilai Huruf</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($nilai as $n): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= Html::encode($n->mataKuliah->kode ?? '-') ?></td>
                        <td><?= Html::encode($n->mataKuliah->nama ?? '-') ?></td>
                        <td><?= Html::encode($n->mataKuliah->sks ?? '-') ?></td>
                        <td><?= Html::encode($n->dosen->nama ?? '-') ?></td>
                        <td><?= Html::encode($n->nilai_angka ?? '-') ?></td>
                        <td><span class="badge badge-info"><?= Html::encode($n->nilai_huruf ?? '-') ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($nilai)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Belum ada nilai.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
