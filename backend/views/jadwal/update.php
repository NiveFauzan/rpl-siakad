<?php

/** @var yii\web\View $this */
/** @var common\models\Jadwal $model */

$this->title = 'Ubah Jadwal';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Perkuliahan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
