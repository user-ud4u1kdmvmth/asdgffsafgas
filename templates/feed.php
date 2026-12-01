<header class="main__head">
  <div>
    <h1 class="title"><?= e($heading) ?> <span><?= num($count) ?></span></h1>
    <p class="sub">
      <?php if ($filtered): ?>
        <a href="<?= url('/') ?>"><?= icon('arrow-left', 12) ?>Все материалы</a>
      <?php elseif ($updated !== null): ?>
        Обновлено <?= date_ru($updated) ?>
      <?php endif ?>
    </p>
  </div>
  <form class="search" id="search" role="search" action="<?= url('/') ?>" method="get">
    <?php if ($category !== null): ?>
      <input type="hidden" name="category" value="<?= e($category['slug']) ?>">
    <?php endif ?>
    <?php if ($tag !== null): ?>
      <input type="hidden" name="tag" value="<?= e($tag['slug']) ?>">
    <?php endif ?>
    <label class="sr" for="q">Поиск по материалам</label>
    <?= icon('magnifying-glass', 14) ?>
    <input id="q" name="q" type="search" value="<?= e($search) ?>" placeholder="Поиск" maxlength="80" autocomplete="off">
  </form>
</header>

<?php if ($lead !== null): ?>
  <article class="lead">
    <div class="lead__media">
      <img src="<?= e(media($lead['cover_path'])) ?>" alt="" width="<?= (int) $lead['cover_width'] ?>" height="<?= (int) $lead['cover_height'] ?>" fetchpriority="high" decoding="async">
    </div>
    <div class="lead__body">
      <p class="row__rubric">
        <a href="<?= url('/', ['category' => $lead['category_slug']]) ?>"><?= e($lead['category_name']) ?></a>
        <time datetime="<?= date_ru($lead['published_at'], 'iso') ?>"><?= date_ru($lead['published_at'], 'short') ?></time>
      </p>
      <h2 class="lead__title"><a href="<?= url('/post/' . $lead['slug']) ?>"><?= e($lead['title']) ?></a></h2>
      <p class="lead__excerpt"><?= e($lead['excerpt']) ?></p>
      <p class="meta">
        <span><?= icon('eye', 14) ?><span class="sr">Просмотров: </span><?= num($lead['views']) ?></span>
        <span><?= icon('heart', 14) ?><span class="sr">Нравится: </span><?= num($lead['likes_count']) ?></span>
      </p>
    </div>
  </article>
<?php endif ?>

<?php if ($posts !== []): ?>
  <div class="river">
    <?php foreach ($posts as $post): ?>
      <?= partial('partials/row', ['post' => $post]) ?>
    <?php endforeach ?>
  </div>
<?php elseif ($lead === null): ?>
  <div class="empty">
    <h2 class="empty__title"><?= $search !== '' ? 'По запросу ничего не найдено' : 'Здесь пока нет материалов' ?></h2>
    <p><?= $search !== '' ? 'Проверьте написание или попробуйте другое слово' : 'Загляните в другие рубрики' ?></p>
    <a class="btn" href="<?= url('/') ?>">Все материалы</a>
  </div>
<?php endif ?>

<?= partial('partials/pager', ['page' => $page, 'pages' => $pages, 'path' => '/', 'query' => $query]) ?>
