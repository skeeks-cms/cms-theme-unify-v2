<?php
/**
 * @link https://cms.skeeks.com/
 * @copyright Copyright (c) 2010 SkeekS
 * @license https://cms.skeeks.com/license/
 */

namespace skeeks\cms\themes\unify\widgets;

use skeeks\cms\cmsWidgets\treeMenu\TreeMenuCmsWidget;
use skeeks\cms\models\CmsComponentSettings;
use skeeks\cms\models\CmsTree;
use yii\base\Event;
use yii\base\Widget;
use yii\caching\TagDependency;

/**
 * Меню подвала готовым HTML: разделы и виды меню не читаются на каждой странице.
 *
 * Хранится только то, что у всех посетителей одинаково: меню гостя, выведенное штатными видами темы. Свой вид в проекте может отмечать открытый раздел
 * или зависеть от посетителя, поэтому с ним порядок прежний. Сбрасывает правка раздела, настроек меню и сайта; изменение мимо моделей видно через
 * десять минут.
 */
class FooterMenus
{
    const VIEW = '@app/views/widgets/TreeMenuCmsWidget/';

    /**
     * @param \yii\web\View $view
     * @param int $count сколько меню выводит $render
     * @param callable $render печатает меню
     * @return string
     */
    public static function html($view, $count, callable $render)
    {
        if (!self::isCommon($view)) {
            return self::capture($render);
        }
        $cache = \Yii::$app->cache;
        $site = \Yii::$app->skeeks->site;
        $key = [__METHOD__, $site->id, \Yii::$app->language, \Yii::$app->id, \Yii::getAlias('@webroot'), \Yii::$app->urlManager->hostInfo, \Yii::$app->urlManager->baseUrl];
        $html = $cache->get($key);
        if ($html === false) {
            $dependency = new TagDependency(['tags' => [
                (new CmsTree())->getTableCacheTag(), (new CmsComponentSettings())->getTableCacheTag(), $site->getCacheTag(),
                TreeMenuCmsWidget::class, 'menu-footer-2', 'menu-footer-3',
            ]]);
            // Метки — до чтения разделов. Изменились за это время — не хранить: старое меню легло бы под новую метку.
            $dependency->evaluateDependency($cache);
            $before = $dependency->data;
            $html = self::capture($render);
            $dependency->evaluateDependency($cache);
            // Меню, которое не вывелось из-за ошибки, помнить нельзя.
            if ($dependency->data === $before && substr_count($html, 'sx-footer-menu') === $count) {
                $cache->set($key, $html, 600, $dependency);
            }
        }

        return $html;
    }

    private static function capture(callable $render)
    {
        ob_start();
        try {
            $render();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        return ob_get_clean();
    }

    /** Штатное ли меню у этого посетителя. */
    private static function isCommon($view)
    {
        if (!\Yii::$app->user->isGuest || !$view->theme || \Yii::$container->has(TreeMenuCmsWidget::class)
            || Event::hasHandlers(TreeMenuCmsWidget::class, Widget::EVENT_INIT)
            || Event::hasHandlers(TreeMenuCmsWidget::class, Widget::EVENT_BEFORE_RUN) || Event::hasHandlers(TreeMenuCmsWidget::class, Widget::EVENT_AFTER_RUN)) {
            return false;
        }
        $own = realpath(dirname(__DIR__).'/views/widgets/TreeMenuCmsWidget');
        foreach (['menu-footer', '_one-footer'] as $name) {
            $file = realpath($view->theme->applyTo(\Yii::getAlias(self::VIEW).$name.'.php'));
            if (!$file || dirname($file) !== $own) {
                return false;
            }
        }

        return true;
    }
}
