<?php

/** @var yii\web\View $this */
/** @var common\models\Prodi $model */

$this->title = 'Ubah Program Studi: ' . $model->nama;
$this->params['breadcrumbs'][] = ['label' => 'Program Studi', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
