<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\helpers\Html;
use yii\grid\GridView;
use hail812\adminlte3\yii\grid\ActionColumn;

$this->title = 'Tahun Ajaran';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="calendar-days" class="mr-1"></i>Data Tahun Ajaran</h3>
        <div class="card-tools">
            <?= Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], ['class' => 'btn btn-success btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover text-nowrap'],
            'layout' => "{items}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'nama',
                'semester',
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => fn ($t) => $t->status === 'aktif'
                        ? '<span class="badge badge-success">Aktif</span>'
                        : '<span class="badge badge-secondary">Nonaktif</span>',
                ],
                [
                    'class' => ActionColumn::class,
                    'header' => 'Aksi',
                    'template' => '{update} {delete}',
                ],
            ],
            'summaryOptions' => ['class' => 'summary mb-2'],
            'pager' => ['class' => 'yii\bootstrap4\LinkPager'],
        ]); ?>
    </div>
</div>
