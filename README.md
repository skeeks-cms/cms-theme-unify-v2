Theme unify for skeeks cms projects
=====================

[![Latest Stable Version](https://poser.pugx.org/skeeks/cms-theme-unify-v2/v/stable.png)](https://packagist.org/packages/skeeks/cms-theme-unify-v2)
[![Total Downloads](https://poser.pugx.org/skeeks/cms-theme-unify-v2/downloads.png)](https://packagist.org/packages/skeeks/cms-theme-unify-v2)

Installation
------------

The preferred way to install this extension is through [composer](http://getcomposer.org/download/).

Either run

```
php composer.phar require --prefer-dist skeeks/cms-theme-unify-v2 "^0.0.1"
```

or add

```
"skeeks/cms-theme-unify-v2": "^0.0.1"
```


How to use
----------

How to use for SkeekS CMS
----------

Header and footer
----------

`src/views/header.php` and `src/views/footer.php` first ask the core for a header or a footer brought by a package (`Yii::$app->skeeks->siteArea('header')`,
templates of the site of `skeeks/cms-site-blocks`) and only then look at the settings of the theme, `custom` included. No package, no template or an older core — the output is
the same as before, byte for byte. A project with its own `header.php` keeps it until the file asks the same way.

Next to the choice of the header and the footer the settings say whose they are now, when a package has something to say (`Yii::$app->skeeks->siteAreaNotes('header')`).
The default of `UnifyTheme::$logo` is the logo of SkeekS: `skeeks/cms-site-blocks` takes it for «not set». Change the default only together with `SiteLogos::STANDARD` there.

Test: `php -d short_open_tag=1 tests/site-area.php`.

Links
----------
* [Github](https://github.com/skeeks-cms/cms-theme-unify-v2)
* [Changelog](https://github.com/skeeks-cms/cms-theme-unify-v2/blob/master/CHANGELOG.md)
* [Issues](https://github.com/skeeks-cms/cms-theme-unify-v2/issues)
* [Packagist](https://packagist.org/packages/skeeks/cms-theme-unify-v2)

___

> [![skeeks!](https://skeeks.com/img/logo/logo-no-title-80px.png)](https://skeeks.com)  
<i>SkeekS CMS (Yii2) — fast, simple, effective!</i>  
[skeeks.com](https://skeeks.com) | [cms.skeeks.com](https://cms.skeeks.com)

