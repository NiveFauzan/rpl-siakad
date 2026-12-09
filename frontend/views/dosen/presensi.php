<?php

/** @var yii\web\View $this */
/** @var common\models\Dosen $dosen */
/** @var common\models\Jadwal[] $jadwalList */
/** @var common\models\Mahasiswa[] $mahasiswaList */
/** @var common\models\Presensi[] $presensiExisting */
/** @var int $jadwalId */
/** @var int $pertemuan */
/** @var string $tanggal */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use common\models\Presensi;

$this->title = 'Input Presensi';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="check-square" class="mr-1"></i>Input Presensi</h3>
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
            <label class="mr-2">Pertemuan:</label>
            <input type="number" name="pertemuan_ke" value="<?= $pertemuan ?>" min="1" class="form-control mr-2" style="width:80px" onchange="this.form.submit()">
            <label class="mr-2">Tanggal:</label>
            <input type="date" name="tanggal" value="<?= Html::encode($tanggal) ?>" class="form-control" onchange="this.form.submit()">
        </form>

        <?php if ($jadwalId > 0 && !empty($mahasiswaList)): ?>
            <?php $form = ActiveForm::begin(); ?>
            <?= Html::hiddenInput('jadwal_id', $jadwalId) ?>
            <?= Html::hiddenInput('pertemuan_ke', $pertemuan) ?>
            <?= Html::hiddenInput('tanggal', $tanggal) ?>

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswaList as $m): $existing = $presensiExisting[$m->id] ?? null; ?>
                        <tr>
                            <td><?= Html::encode($m->nim) ?></td>
                            <td><?= Html::encode($m->nama) ?></td>
                            <td style="width:180px">
                                <select name="status[<?= $m->id ?>]" class="form-control form-control-sm">
                                    <?php foreach (Presensi::statusLabels() as $value => $label): ?>
                                        <option value="<?= $value ?>" <?= $existing && $existing->status === $value ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="keterangan[<?= $m->id ?>]" class="form-control form-control-sm" value="<?= Html::encode($existing->keterangan ?? '') ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?= Html::submitButton('<i class="fas fa-save"></i> Simpan Presensi', ['class' => 'btn btn-success']) ?>
            <?php ActiveForm::end(); ?>
        <?php elseif ($jadwalId > 0): ?>
            <div class="callout callout-info">Belum ada mahasiswa terdaftar pada jadwal ini.</div>
        <?php else: ?>
            <div class="callout callout-info">Pilih jadwal untuk mulai menginput presensi.</div>
        <?php endif; ?>
    </div>
</div>
