<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;

\frontend\assets\DesignAsset::register($this);
$this->registerCssFile('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap');
$this->registerJsFile('https://unpkg.com/lucide@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJs(<<<JS
function initPasswordToggles() {
    if (window.lucide) {
        lucide.createIcons();
    }

    document.querySelectorAll('.login-password-toggle').forEach(function (button) {
        if (button.dataset.initialized === '1') {
            return;
        }
        button.dataset.initialized = '1';

        button.addEventListener('click', function () {
            var targetId = button.getAttribute('data-password-target');
            var input = document.getElementById(targetId);
            if (!input) {
                return;
            }

            var showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.classList.toggle('is-visible', showPassword);
            button.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            button.setAttribute('title', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            input.focus();
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPasswordToggles);
} else {
    initPasswordToggles();
}
JS, \yii\web\View::POS_END);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> · SIAKAD</title>
    <?php $this->head() ?>
</head>
<body class="hold-transition login-page<?= !empty($this->params['bodyClass']) ? ' ' . Html::encode($this->params['bodyClass']) : '' ?>">
<?php $this->beginBody() ?>
<?= $content ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
