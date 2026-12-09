<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Rekap Nilai';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="bar-chart-3" class="mr-1"></i>Rekap Nilai Mahasiswa</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover text-nowrap'],
            'layout' => "{items}\n{pager}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'mahasiswa_id',
                    'label' => 'NIM',
                    'value' => fn ($n) => $n->mahasiswa->nim ?? '-',
                ],
                [
                    'attribute' => 'mahasiswa_id',
                    'label' => 'Mahasiswa',
                    'value' => fn ($n) => $n->mahasiswa->nama ?? '-',
                ],
                [
                    'attribute' => 'mata_kuliah_id',
                    'label' => 'Mata Kuliah',
                    'value' => fn ($n) => $n->mataKuliah->nama ?? '-',
                ],
                [
                    'attribute' => 'dosen_id',
                    'label' => 'Dosen',
                    'value' => fn ($n) => $n->dosen->nama ?? '-',
                ],
                'nilai_angka',
                'nilai_huruf',
            ],
            'summaryOptions' => ['class' => 'summary mb-2'],
            'pager' => ['class' => 'yii\bootstrap4\LinkPager'],
        ]); ?>
    </div>
</div>
