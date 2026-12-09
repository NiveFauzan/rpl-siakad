<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $cari */

use yii\helpers\Html;
use yii\grid\GridView;
use hail812\adminlte3\yii\grid\ActionColumn;

$this->title = 'Dosen';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="presentation" class="mr-1"></i>Data Dosen</h3>
        <div class="card-tools">
            <?= Html::a('<i class="fas fa-plus"></i> Tambah', ['create'], ['class' => 'btn btn-success btn-sm']) ?>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-4">
                <form method="get" class="form-inline">
                    <div class="input-group input-group-sm">
                        <input type="text" name="cari" value="<?= Html::encode($cari) ?>" class="form-control" placeholder="Cari NIDN / nama...">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover text-nowrap'],
            'layout' => "{items}\n{pager}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'nidn',
                [
                    'attribute' => 'nama',
                    'value' => fn ($d) => $d->namaLengkap,
                ],
                [
                    'attribute' => 'prodi_id',
                    'value' => fn ($d) => $d->prodi->nama ?? '-',
                ],
                'email',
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
