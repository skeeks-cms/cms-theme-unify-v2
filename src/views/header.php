<?php
/**
 * @link https://cms.skeeks.com/
 * @copyright Copyright (c) 2010 SkeekS
 * @license https://cms.skeeks.com/license/
 * @author Semenov Alexander <semenov@skeeks.com>
 */
/* @var $this yii\web\View */
?>

<? if ($this->theme->header === 'custom') : ?>
    <?= \Yii::$app->skeeks->trustedHtml($this->theme->header_custom_html); ?>
<? elseif (\Yii::$app->mobileDetect->isMobile) : ?>
    <?= $this->render('@app/views/headers/header-mobile'); ?>
<? else : ?>
    <?php \skeeks\cms\themes\unify\assets\components\UnifyThemeHeaderAsset::register($this); ?>
    <?= $this->render('@app/views/headers/header-' . $this->theme->header); ?>
<? endif; ?>
