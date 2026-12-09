<?php

/** @var yii\web\View $this */
/** @var common\models\Prodi $model */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->nama;
$this->params['breadcrumbs'][] = ['label' => 'Program Studi', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Program Studi</h3>
        <div class="card-tools">
            <?= Html::a('<i class="fas fa-edit"></i> Ubah', ['update', 'id' => $model->id], ['class' => 'btn btn-warning btn-sm']) ?>
            <?= Html::a('<i class="fas fa-trash"></i> Hapus', ['delete', 'id' => $model->id], ['class' => 'btn btn-danger btn-sm', 'data-method' => 'post', 'data-confirm' => 'Yakin hapus data ini?']) ?>
        </div>
    </div>
    <div class="card-body">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                'kode',
                'nama',
                'jenjang',
            ],
        ]) ?>
    </div>
</div>
