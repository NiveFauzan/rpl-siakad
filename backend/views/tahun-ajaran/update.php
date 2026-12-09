<?php

/** @var yii\web\View $this */
/** @var common\models\TahunAjaran $model */

$this->title = 'Ubah Tahun Ajaran: ' . $model->nama;
$this->params['breadcrumbs'][] = ['label' => 'Tahun Ajaran', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
