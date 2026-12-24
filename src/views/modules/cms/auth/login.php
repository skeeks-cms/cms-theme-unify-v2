<?php
/**
 * @author Semenov Alexander <semenov@skeeks.com>
 * @link http://skeeks.com/
 * @copyright 2010 SkeekS (СкикС)
 * @date 25.03.2015
 */
/* @var $this yii\web\View */
/* @var $controller \frontend\controllers\AuthController */
$controller = $this->context;
\skeeks\cms\themes\unify\assets\components\UnifyThemeAuthAsset::register($this);
// Вход для приложения (skeeks/cms-oauth2-server, `for=app`): человек вернётся к запросу приложения, а не в кабинет.
// Адрес возврата берётся только из сеанса, из адреса страницы — лишь признак.
$isForApp = \Yii::$app->request->get('for') === 'app' && (string)\Yii::$app->getUser()->getReturnUrl('') !== '';
if ($isForApp) {
    $controller->layout = '@app/views/layouts/main-compact';
} else {
    \Yii::$app->getUser()->setReturnUrl(\Yii::$app->cms->afterAuthUrl);
}
?>
<?php if ($isForApp) : ?>
<section class="sx-auth-compact">
    <h1 class="sx-auth-compact__title">Вход</h1>
    <p class="sx-auth-compact__text">Учётная запись <?= \yii\helpers\Html::encode(\Yii::$app->request->hostName) ?>. После входа вы вернётесь в приложение.</p>
    <?= \skeeks\cms\themes\unify\widgets\auth\AuthWidget::widget() ?>
</section>
<?php return; endif; ?>
<section class="sx-auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-8 col-lg-5">
                <div class="sx-auth-wrapper">
                    <header class="text-center mb-4">
                        <h1 class="h2">Авторизация</h1>
                    </header>
                    <?php echo \skeeks\cms\themes\unify\widgets\auth\AuthWidget::widget(); ?>
                </div>
            </div>
        </div>
    </div>
</section>

