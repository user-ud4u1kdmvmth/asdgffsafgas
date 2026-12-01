<?php

use App\Core\Config;
use App\Services\Shell;

$shell = Shell::data();
$wide = $wide ?? false;
$nav = $nav ?? '';
$theme = theme();
$pageTitle = $title ?? Config::get('name');
$pageDescription = ($description ?? '') !== '' ? $description : Config::get('description');
$noindex = $noindex ?? $wide;
$image = ($ogImage ?? '') !== '' ? $ogImage : absolute_url('/assets/img/logo-512.png');
?>
<!doctype html>
<html lang="ru"<?= $theme !== '' ? ' data-theme="' . $theme . '"' : '' ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<?php if ($noindex): ?>
<meta name="robots" content="noindex">
<?php elseif (isset($canonical)): ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<?php endif ?>
<meta property="og:site_name" content="<?= e(Config::get('name')) ?>">
<meta property="og:locale" content="ru_RU">
<meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDescription) ?>">
<meta property="og:image" content="<?= e($image) ?>">
<?php if (($published ?? null) !== null): ?>
<meta property="article:published_time" content="<?= e($published) ?>">
<?php endif ?>
<meta name="twitter:card" content="<?= ($ogImage ?? '') !== '' ? 'summary_large_image' : 'summary' ?>">
<link rel="alternate" type="application/rss+xml" title="<?= e(Config::get('name')) ?>" href="<?= url('/feed.xml') ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?= asset('img/logo-32.png') ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= asset('img/logo-192.png') ?>">
<link rel="apple-touch-icon" href="<?= asset('img/logo-192.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500&amp;family=Geist+Mono:wght@400;500&amp;display=swap">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<script src="<?= asset('js/app.js') ?>" defer></script>
</head>
<body>
<a class="skip" href="#main">К содержанию</a>
<div class="shell<?= $wide ? ' shell--wide' : '' ?>">
<?= partial('partials/sidebar', ['shell' => $shell, 'nav' => $nav]) ?>
<main id="main" class="main">
<?= partial('partials/flash') ?>
<?= $content ?>
</main>
<?php if (!$wide): ?>
<aside class="rail" aria-label="Дополнительно">
<?= $rail ?? '' ?>
</aside>
<?php endif ?>
</div>
<dialog class="dialog" id="confirm-dialog" aria-labelledby="confirm-title">
  <form method="dialog">
    <h2 class="dialog__title" id="confirm-title">Подтвердите действие</h2>
    <p class="dialog__text" data-confirm-text></p>
    <div class="dialog__actions">
      <button class="btn" value="cancel" autofocus>Отмена</button>
      <button class="btn btn--danger" value="confirm" data-confirm-accept>Удалить</button>
    </div>
  </form>
</dialog>
</body>
</html>
