<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\helpers\Html;
use yii\grid\GridView;
use hail812\adminlte3\yii\grid\ActionColumn;

$this->title = 'Pengguna';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="settings" class="mr-1"></i>Manajemen Pengguna</h3>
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
                'username',
                'nama',
                'email',
                [
                    'attribute' => 'role',
                    'label' => 'Role',
                    'format' => 'raw',
                    'value' => function ($u) {
                        $roles = $u->getRoleNames();
                        $labels = array_map(fn ($r) => '<span class="badge badge-info">' . Html::encode($r) . '</span>', $roles);

                        return implode(' ', $labels);
                    },
                ],
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => fn ($u) => $u->status === 10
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
