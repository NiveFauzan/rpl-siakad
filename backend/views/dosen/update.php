<?php

/** @var yii\web\View $this */
/** @var common\models\Dosen $model */

$this->title = 'Ubah Dosen: ' . $model->nama;
$this->params['breadcrumbs'][] = ['label' => 'Dosen', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
