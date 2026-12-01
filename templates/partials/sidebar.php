<?php

use App\Core\Auth;
use App\Core\Config;

$user = $shell['user'];
$current = static fn (string $key): string => $nav === $key ? ' aria-current="page"' : '';
?>
<aside class="side">
  <div class="side__top">
    <a class="logo" href="<?= url('/') ?>">
      <img src="<?= asset('img/logo-96.png') ?>" width="32" height="32" alt="">
      <span><?= e(Config::get('name')) ?></span>
    </a>
    <form class="theme" method="post" action="<?= url('/theme') ?>" data-theme-form data-cookie-path="<?= e(Config::get('base_path', '') . '/') ?>">
      <?= csrf_field() ?>
      <button class="icon-button theme__dark" type="submit" name="theme" value="dark" aria-label="Включить тёмную тему"><?= icon('moon') ?></button>
      <button class="icon-button theme__light" type="submit" name="theme" value="light" aria-label="Включить светлую тему"><?= icon('sun') ?></button>
    </form>
    <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="side-menu">
      <?= icon('bars') ?><span class="sr">Меню</span>
    </button>
  </div>

  <nav class="side__nav side__nav--rubrics" aria-label="Рубрики">
    <h2 class="side__label">Рубрики</h2>
    <a href="<?= url('/') ?>"<?= $current('all') ?>>
      <?= icon('table-cells-large') ?><span>Все материалы</span><i><?= num($shell['total']) ?></i>
    </a>
    <?php foreach ($shell['categories'] as $item): ?>
      <a href="<?= url('/', ['category' => $item['slug']]) ?>"<?= $current('category:' . $item['slug']) ?>>
        <?= icon($item['icon']) ?><span><?= e($item['name']) ?></span><i><?= num($item['posts_count']) ?></i>
      </a>
    <?php endforeach ?>
  </nav>

  <div class="side__menu" id="side-menu" data-menu>
    <?php if ($shell['tags'] !== []): ?>
      <nav class="side__nav" aria-label="Темы">
        <h2 class="side__label">Темы</h2>
        <?php foreach ($shell['tags'] as $item): ?>
          <a href="<?= url('/', ['tag' => $item['slug']]) ?>"<?= $current('tag:' . $item['slug']) ?>>
            <?= icon('hashtag', 14) ?><span><?= e($item['name']) ?></span><i><?= num($item['posts_count']) ?></i>
          </a>
        <?php endforeach ?>
      </nav>
    <?php endif ?>

    <?php if (Auth::hasRole('editor')): ?>
      <nav class="side__nav" aria-label="Управление">
        <h2 class="side__label">Управление</h2>
        <a href="<?= url('/manage/posts') ?>"<?= $current('manage:posts') ?>>
          <?= icon('file-lines') ?><span><?= Auth::hasRole('admin') ? 'Все материалы' : 'Мои материалы' ?></span>
        </a>
        <?php if (Auth::hasRole('admin')): ?>
          <a href="<?= url('/manage/categories') ?>"<?= $current('manage:categories') ?>>
            <?= icon('layer-group') ?><span>Рубрики</span>
          </a>
          <a href="<?= url('/manage/comments') ?>"<?= $current('manage:comments') ?>>
            <?= icon('comments') ?><span>Комментарии</span>
          </a>
          <a href="<?= url('/manage/users') ?>"<?= $current('manage:users') ?>>
            <?= icon('users') ?><span>Пользователи</span>
          </a>
        <?php endif ?>
      </nav>
    <?php endif ?>

    <div class="side__account">
      <?php if ($user === null): ?>
        <a class="btn btn--primary" href="<?= url('/register') ?>">Регистрация</a>
        <a class="btn" href="<?= url('/login') ?>"><?= icon('right-to-bracket', 14) ?>Войти</a>
      <?php else: ?>
        <a class="side__user" href="<?= url('/account') ?>"<?= $current('account') ?>>
          <b><?= e($user['name']) ?></b>
          <?= icon('gear', 14) ?>
          <span><?= e(role_label($user['role'])) ?></span>
        </a>
        <?php if (Auth::hasRole('editor')): ?>
          <a class="btn btn--primary" href="<?= url('/manage/posts/new') ?>"><?= icon('plus', 14) ?>Новый материал</a>
        <?php endif ?>
        <form method="post" action="<?= url('/logout') ?>">
          <?= csrf_field() ?>
          <button class="btn" type="submit"><?= icon('right-from-bracket', 14) ?>Выйти</button>
        </form>
      <?php endif ?>
    </div>

    <p class="side__legal">
      <?= e(Config::get('legal')) ?>
      <a href="<?= e(Config::get('vk')) ?>" rel="noopener"><?= icon('vk', 14, 'brands') ?>ВКонтакте</a>
      <a href="<?= url('/feed.xml') ?>"><?= icon('rss', 14) ?>RSS</a>
    </p>
  </div>
</aside>
