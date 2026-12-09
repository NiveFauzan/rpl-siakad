<?php

/** @var yii\web\View $this */
/** @var common\models\Prodi[] $prodis */

use yii\helpers\Html;

$this->title = 'Rekap Mahasiswa per Program Studi';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <?php foreach ($prodis as $prodi): ?>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= Html::encode($prodi->nama) ?> (<?= Html::encode($prodi->jenjang) ?>)</h3>
                </div>
                <div class="card-body">
                    <h1 class="text-center"><?= count($prodi->mahasiswas) ?></h1>
                    <p class="text-center text-muted mb-0">Mahasiswa</p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
