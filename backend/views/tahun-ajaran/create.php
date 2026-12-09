<?php

/** @var yii\web\View $this */
/** @var common\models\TahunAjaran $model */

$this->title = 'Tambah Tahun Ajaran';
$this->params['breadcrumbs'][] = ['label' => 'Tahun Ajaran', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
