<?php
/**
 * Full-width trusted HTML page without theme content wrappers.
 *
 * @var $this yii\web\View
 * @var $model \skeeks\cms\models\CmsTree
 */
?>
<?= \Yii::$app->skeeks->trustedHtml($model->description_full); ?>
