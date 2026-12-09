<?php

/** @var yii\web\View $this */
/** @var common\models\Jadwal $model */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->mataKuliah->nama ?? 'Jadwal';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Perkuliahan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Jadwal</h3>
        <div class="card-tools">
            <?= Html::a('<i class="fas fa-edit"></i> Ubah', ['update', 'id' => $model->id], ['class' => 'btn btn-warning btn-sm']) ?>
            <?= Html::a('<i class="fas fa-trash"></i> Hapus', ['delete', 'id' => $model->id], ['class' => 'btn btn-danger btn-sm', 'data-method' => 'post', 'data-confirm' => 'Yakin hapus data ini?']) ?>
        </div>
    </div>
    <div class="card-body">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                ['attribute' => 'mata_kuliah_id', 'value' => $model->mataKuliah->nama ?? '-'],
                ['attribute' => 'dosen_id', 'value' => $model->dosen->nama ?? '-'],
                ['attribute' => 'tahun_ajaran_id', 'value' => $model->tahunAjaran->label ?? '-'],
                'kelas',
                'hari',
                'jam',
                'ruang',
                'kapasitas',
            ],
        ]) ?>
    </div>
</div>
