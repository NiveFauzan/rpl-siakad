<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\helpers\Html;
use yii\grid\GridView;
use hail812\adminlte3\yii\grid\ActionColumn;

$this->title = 'Jadwal Perkuliahan';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="clock" class="mr-1"></i>Data Jadwal Perkuliahan</h3>
        <div class="card-tools">
            <?= Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], ['class' => 'btn btn-success btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover text-nowrap'],
            'layout' => "{items}\n{pager}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'mata_kuliah_id',
                    'value' => fn ($j) => $j->mataKuliah->nama ?? '-',
                ],
                [
                    'attribute' => 'dosen_id',
                    'value' => fn ($j) => $j->dosen->nama ?? '-',
                ],
                'kelas',
                'hari',
                [
                    'attribute' => 'jam',
                    'label' => 'Jam',
                ],
                'ruang',
                [
                    'class' => ActionColumn::class,
                    'header' => 'Aksi',
                    'template' => '{view} {update} {delete}',
                ],
            ],
            'summaryOptions' => ['class' => 'summary mb-2'],
            'pager' => ['class' => 'yii\bootstrap4\LinkPager'],
        ]); ?>
    </div>
</div>
