<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Rekap Presensi';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="check-square" class="mr-1"></i>Rekap Presensi Mahasiswa</h3>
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
                    'value' => fn ($p) => $p->mahasiswa->nim ?? '-',
                ],
                [
                    'attribute' => 'mahasiswa_id',
                    'label' => 'Mahasiswa',
                    'value' => fn ($p) => $p->mahasiswa->nama ?? '-',
                ],
                [
                    'attribute' => 'jadwal_id',
                    'label' => 'Mata Kuliah',
                    'value' => fn ($p) => $p->jadwal->mataKuliah->nama ?? '-',
                ],
                'pertemuan_ke',
                'tanggal',
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($p) {
                        $badge = match ($p->status) {
                            'hadir' => 'success',
                            'izin' => 'info',
                            'sakit' => 'warning',
                            default => 'danger',
                        };

                        return '<span class="badge badge-' . $badge . '">' . Html::encode($p->statusLabel) . '</span>';
                    },
                ],
            ],
            'summaryOptions' => ['class' => 'summary mb-2'],
            'pager' => ['class' => 'yii\bootstrap4\LinkPager'],
        ]); ?>
    </div>
</div>
