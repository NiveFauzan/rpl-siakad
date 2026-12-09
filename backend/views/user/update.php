<?php

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = 'Ubah Pengguna: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Pengguna', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

echo $this->render('_form', ['model' => $model]);
