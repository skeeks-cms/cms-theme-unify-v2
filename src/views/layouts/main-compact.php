<?php
/**
 * Страница без шапки, подвала и всплывающих окон сайта: её открывают в небольшом окне (вход для приложения).
 * Окно cookie стоит в потоке страницы и не закрывает кнопки.
 */
use yii\helpers\Html;

/* @var $this \yii\web\View */
/* @var $content string */
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="<?= $this->theme->htmlCssClass ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="sx-compact-layout">
<?php $this->beginBody() ?>
<main><?= $content ?></main>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
