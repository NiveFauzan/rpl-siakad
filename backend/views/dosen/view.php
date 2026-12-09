<?php

/** @var yii\web\View $this */
/** @var common\models\Dosen $model */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->nama;
$this->params['breadcrumbs'][] = ['label' => 'Dosen', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Dosen</h3>
        <div class="card-tools">
            <?= Html::a('<i class="fas fa-edit"></i> Ubah', ['update', 'id' => $model->id], ['class' => 'btn btn-warning btn-sm']) ?>
            <?= Html::a('<i class="fas fa-trash"></i> Hapus', ['delete', 'id' => $model->id], ['class' => 'btn btn-danger btn-sm', 'data-method' => 'post', 'data-confirm' => 'Yakin hapus data ini?']) ?>
        </div>
    </div>
    <div class="card-body">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'nidn',
                ['attribute' => 'nama', 'value' => $model->namaLengkap],
                ['attribute' => 'prodi_id', 'value' => $model->prodi->nama ?? '-'],
                ['attribute' => 'jenis_kelamin', 'value' => $model->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'],
                'alamat',
                'telepon',
                'email',
            ],
        ]) ?>
    </div>
</div>
