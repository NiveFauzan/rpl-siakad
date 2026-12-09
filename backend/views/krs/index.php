<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $status */

use yii\helpers\Html;
use yii\grid\GridView;
use hail812\adminlte3\yii\grid\ActionColumn;
use common\models\Krs;

$this->title = 'Verifikasi KRS';
$this->params['breadcrumbs'][] = $this->title;

$statusLabels = ['' => 'Semua Status'] + Krs::statusLabels();
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="clipboard-check" class="mr-1"></i>Daftar KRS Mahasiswa</h3>
    </div>
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-4">
                <form method="get" class="form-inline">
                    <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                        <?php foreach ($statusLabels as $value => $label): ?>
                            <option value="<?= Html::encode($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= Html::encode($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover text-nowrap'],
            'layout' => "{items}\n{pager}",
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'nomor',
                [
                    'attribute' => 'mahasiswa_id',
                    'label' => 'Mahasiswa',
                    'value' => fn ($k) => $k->mahasiswa->nama ?? '-',
                ],
                [
                    'attribute' => 'mahasiswa_id',
                    'label' => 'NIM',
                    'value' => fn ($k) => $k->mahasiswa->nim ?? '-',
                ],
                [
                    'attribute' => 'tahun_ajaran_id',
                    'value' => fn ($k) => $k->tahunAjaran->label ?? '-',
                ],
                'semester',
                [
                    'attribute' => 'status',
                    'format' => 'raw',
                    'value' => function ($k) {
                        $badge = match ($k->status) {
                            Krs::STATUS_APPROVED => 'success',
                            Krs::STATUS_SUBMITTED => 'warning',
                            Krs::STATUS_REJECTED => 'danger',
                            default => 'secondary',
                        };

                        return '<span class="badge badge-' . $badge . '">' . Html::encode($k->statusLabel) . '</span>';
                    },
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
