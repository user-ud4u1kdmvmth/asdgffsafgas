<!doctype html>
<html lang="ru"<?= theme() !== '' ? ' data-theme="' . theme() . '"' : '' ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> — Седьмой поток</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<main class="bare">
  <div class="empty empty--page">
    <p class="empty__code"><?= (int) $status ?></p>
    <h1 class="empty__title"><?= e($title) ?></h1>
    <p><?= e($text) ?></p>
    <a class="btn btn--primary" href="<?= url('/') ?>">На главную</a>
  </div>
</main>
</body>
</html>
