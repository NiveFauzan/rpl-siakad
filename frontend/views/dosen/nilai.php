<?php

/** @var yii\web\View $this */
/** @var common\models\Dosen $dosen */
/** @var common\models\Jadwal[] $jadwalList */
/** @var common\models\Mahasiswa[] $mahasiswaList */
/** @var common\models\Nilai[] $nilaiExisting */
/** @var int $jadwalId */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Input Nilai';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="pen-line" class="mr-1"></i>Input Nilai</h3>
    </div>
    <div class="card-body">
        <form method="get" class="form-inline mb-3">
            <label class="mr-2">Mata Kuliah:</label>
            <select name="jadwal_id" class="form-control mr-2" onchange="this.form.submit()">
                <option value="">â€” Pilih jadwal â€”</option>
                <?php foreach ($jadwalList as $j): ?>
                    <option value="<?= $j->id ?>" <?= $jadwalId === $j->id ? 'selected' : '' ?>>
                        <?= Html::encode($j->mataKuliah->nama ?? $j->id) ?> (<?= Html::encode($j->kelas) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if ($jadwalId > 0 && !empty($mahasiswaList)): ?>
            <?php $form = ActiveForm::begin(); ?>
            <?= Html::hiddenInput('jadwal_id', $jadwalId) ?>

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th style="width:200px">Nilai Angka (0-100)</th>
                        <th>Nilai Huruf</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswaList as $m): $existing = $nilaiExisting[$m->id] ?? null; ?>
                        <tr>
                            <td><?= Html::encode($m->nim) ?></td>
                            <td><?= Html::encode($m->nama) ?></td>
                            <td>
                                <input type="number" name="nilai[<?= $m->id ?>]" class="form-control form-control-sm" min="0" max="100" step="0.01" value="<?= Html::encode($existing->nilai_angka ?? '') ?>">
                            </td>
                            <td>
                                <span class="badge badge-info"><?= Html::encode($existing->nilai_huruf ?? '-') ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?= Html::submitButton('<i class="fas fa-save"></i> Simpan Nilai', ['class' => 'btn btn-success']) ?>
            <?php ActiveForm::end(); ?>
        <?php elseif ($jadwalId > 0): ?>
            <div class="callout callout-info">Belum ada mahasiswa terdaftar pada jadwal ini.</div>
        <?php else: ?>
            <div class="callout callout-info">Pilih jadwal untuk mulai menginput nilai.</div>
        <?php endif; ?>
    </div>
</div>
