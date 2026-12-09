<?php

/** @var yii\web\View $this */
/** @var common\models\LoginForm $model */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Login Admin & Kaprodi';
?>
<div class="login-box">
    <div class="login-logo">
        <a href="<?= Yii::$app->homeUrl ?>"><b>SIA</b>KAD</a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Panel Admin Akademik & Kaprodi</p>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

            <?= $form->field($model, 'username', ['options' => ['class' => 'form-group']])
                ->textInput(['autofocus' => true, 'placeholder' => 'Username'])
                ->label(false) ?>

            <?= $form->field($model, 'password', ['options' => ['class' => 'form-group']])
                ->passwordInput(['placeholder' => 'Password'])
                ->label(false) ?>

            <div class="row">
                <div class="col-8">
                    <?= $form->field($model, 'rememberMe')->checkbox() ?>
                </div>
                <div class="col-4">
                    <?= Html::submitButton('Masuk', ['class' => 'btn btn-primary btn-block', 'name' => 'login-button']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="mb-1 mt-3 text-muted small">
                Mahasiswa & Dosen silakan login di <a href="http://localhost/rpl-siakad/frontend/web/">portal akademik</a>.
            </p>
        </div>
    </div>
</div>
