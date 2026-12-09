<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<section class="content">
    <div class="error-page">
        <h2 class="headline text-danger"><?= Html::encode(isset($exception->statusCode) ? $exception->statusCode : 500) ?></h2>
        <div class="error-content">
            <h3><i data-lucide="triangle-alert" class="text-danger"></i> <?= Html::encode($name) ?></h3>
            <p><?= nl2br(Html::encode($message)) ?></p>
            <p><a href="<?= Yii::$app->homeUrl ?>" class="btn btn-primary">Kembali ke Beranda</a></p>
        </div>
    </div>
</section>
