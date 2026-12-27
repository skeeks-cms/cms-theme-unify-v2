<?php
// Первая строка views/header.php и views/footer.php: шапка от пакета главнее настроек темы, а без неё и со старым ядром вывод прежний. База не нужна.
define('YII_ENABLE_ERROR_HANDLER', false);
define('YII_DEBUG', false);
error_reporting(E_ALL & ~E_DEPRECATED);
$vendor = (getenv('SKEEKS_APP_ROOT') ?: '/app').'/vendor';
require $vendor.'/autoload.php';
require $vendor.'/yiisoft/yii2/Yii.php';
if (!ini_get('short_open_tag')) {
    exit("Нужен -d short_open_tag=1: виды темы написаны с «<?»\n");
}

/** Ядро с точкой и старое ядро, в котором её нет. */
class OldCore extends yii\base\Component { public function trustedHtml($html) { return (string) $html; } }
class NewCore extends OldCore { public $answer; public $asked = []; public function siteArea(string $area): ?string { $this->asked[] = $area; return $this->answer; } }
$app = new yii\console\Application(['id' => 'site-area-test', 'basePath' => __DIR__, 'vendorPath' => $vendor, 'extensions' => [], 'components' => ['skeeks' => ['class' => OldCore::class]]]);

$failed = false;
$check = function ($ok, string $name) use (&$failed) {
    echo ($ok ? 'ok    ' : 'FAIL  ').$name."\n";
    $failed = $failed || !$ok;
};
/** Вид темы, как его исполняет yii\base\View; $view — то, что в нём $this. */
$show = function (string $area, ?string $answer, bool $isOld = false) use ($app) {
    $app->set('skeeks', $isOld ? new OldCore : new NewCore(['answer' => $answer]));
    $view = new class { public $theme; public function run(string $file) { ob_start(); require $file; return ob_get_clean(); } };
    $view->theme = (object) [$area => 'custom', $area.'_custom_html' => "<b>\r\nсвоя</b>"];

    return $view->run(dirname(__DIR__)."/src/views/$area.php");
};
foreach (['header' => "\n    <b>\r\nсвоя</b>", 'footer' => "    <b>\r\nсвоя</b>"] as $area => $custom) {
    $old = $show($area, null, true);
    $check(str_replace("\r", '', $old) === str_replace("\r", '', $custom), "$area: старое ядро — вывод прежний");
    $check($show($area, null) === $old, "$area: пакета нет или ответ null — тот же, байт в байт");
    $check($show($area, '<p>шаблон</p>') === '<p>шаблон</p>', "$area: шаблон главнее настройки custom и выводится как есть");
    $check($app->skeeks->asked === [$area], "$area: спрашивают один раз");
}

exit($failed ? 1 : 0);
