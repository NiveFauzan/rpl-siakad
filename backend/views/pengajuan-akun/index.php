<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $status */
/** @var array $counts */

use yii\helpers\Html;
use yii\grid\GridView;
use hail812\adminlte3\yii\grid\ActionColumn;
use common\models\PengajuanAkun;

$this->title = 'Pengajuan Akun';
$this->params['breadcrumbs'][] = $this->title;

$statusLabels = ['' => 'Semua Status'] + PengajuanAkun::statusLabels();
$badges = [
    PengajuanAkun::STATUS_PENDING => 'warning',
    PengajuanAkun::STATUS_APPROVED => 'success',
    PengajuanAkun::STATUS_REJECTED => 'danger',
];
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="user-plus" class="mr-1"></i>Pengajuan Akun Mahasiswa &amp; Dosen</h3>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4">
                <form method="get" class="form-inline">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <?php foreach ($statusLabels as $value => $label): ?>
                            <option value="<?= Html::encode($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= Html::encode($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="col-md-8 text-md-right">
                <span class="badge badge-warning">Menunggu: <?= (int) ($counts[PengajuanAkun::STATUS_PENDING] ?? 0) ?></span>
                <span class="badge badge-success">Disetujui: <?= (int) ($counts[PengajuanAkun::STATUS_APPROVED] ?? 0) ?></span>
                <span class="badge badge-danger">Ditolak: <?= (int) ($counts[PengajuanAkun::STATUS_REJECTED] ?? 0) ?></span>
            </div>
        </div>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover text-nowrap'],
            'layout' => "{items}\n{pager}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'tipe',
                    'label' => 'Jenis',
                    'format' => 'raw',
                    'value' => fn ($p) => '<span class="badge badge-info">' . Html::encode($p->getTipeLabel()) . '</span>',
                ],
                'identitas',
                'nama',
                'email',
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($p) use ($badges) {
                        $badge = $badges[$p->status] ?? 'secondary';

                        return '<span class="badge badge-' . $badge . '">' . Html::encode($p->getStatusLabel()) . '</span>';
                    },
                ],
                [
                    'attribute' => 'created_at',
                    'label' => 'Diajukan',
                    'value' => fn ($p) => Yii::$app->formatter->asDatetime($p->created_at, 'php:d M Y H:i'),
                ],
                [
                    'class' => ActionColumn::class,
                    'header' => 'Aksi',
                    'template' => '{view}',
                ],
            ],
            'summaryOptions' => ['class' => 'summary mb-2'],
            'pager' => ['class' => 'yii\bootstrap4\LinkPager'],
        ]); ?>
    </div>
</div>
