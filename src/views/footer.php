<?
/**
 * @link https://cms.skeeks.com/
 * @copyright Copyright (c) 2010 SkeekS
 * @license https://cms.skeeks.com/license/
 * @author Semenov Alexander <semenov@skeeks.com>
 */
/* @var $this yii\web\View */

//Подвал от пакета (шаблон сайта) главнее настроек темы; со старым ядром и без пакета вывод прежний
$area = method_exists(\Yii::$app->skeeks, 'siteArea') ? \Yii::$app->skeeks->siteArea('footer') : null;
if ($area !== null) {
    echo $area;
    return;
}
?>
<? if ($this->theme->footer === 'custom') : ?>
    <?= \Yii::$app->skeeks->trustedHtml($this->theme->footer_custom_html); ?>
<? else : ?>
    <?= $this->render('@app/views/footers/footer-' . $this->theme->footer); ?>
<? endif; ?>
