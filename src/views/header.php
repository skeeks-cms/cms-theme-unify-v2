<?php
/**
 * @link https://cms.skeeks.com/
 * @copyright Copyright (c) 2010 SkeekS
 * @license https://cms.skeeks.com/license/
 * @author Semenov Alexander <semenov@skeeks.com>
 */
/* @var $this yii\web\View */

//Шапка от пакета (шаблон сайта) главнее настроек темы; со старым ядром и без пакета вывод прежний
$area = method_exists(\Yii::$app->skeeks, 'siteArea') ? \Yii::$app->skeeks->siteArea('header') : null;
if ($area !== null) {
    echo $area;
    return;
}
?>

<? if ($this->theme->header === 'custom') : ?>
    <?= \Yii::$app->skeeks->trustedHtml($this->theme->header_custom_html); ?>
<? elseif (\Yii::$app->mobileDetect->isMobile) : ?>
    <?= $this->render('@app/views/headers/header-mobile'); ?>
<? else : ?>
    <?php \skeeks\cms\themes\unify\assets\components\UnifyThemeHeaderAsset::register($this); ?>
    <?= $this->render('@app/views/headers/header-' . $this->theme->header); ?>
<? endif; ?>
