<?php if ($podcast !== null): ?>
  <article class="panel panel--quote">
    <p class="panel__label">
      <?= icon('microphone', 14) ?>Подкаст
      <time datetime="<?= date_ru($podcast['published_at'], 'iso') ?>"><?= date_ru($podcast['published_at'], 'short') ?></time>
    </p>
    <h2 class="panel__quote"><a href="<?= url('/post/' . $podcast['slug']) ?>"><?= e($podcast['title']) ?></a></h2>
    <p class="panel__text"><?= e($podcast['excerpt']) ?></p>
    <a class="more" href="<?= url('/', ['category' => 'podcasts']) ?>">Все подкасты<?= icon('arrow-right', 14) ?></a>
  </article>
<?php endif ?>

<section class="panel" aria-labelledby="stats-title">
  <h2 class="panel__title" id="stats-title">Седьмой поток в цифрах</h2>
  <dl class="stats">
    <div><dt><?= plural((int) $stats['posts'], 'материал', 'материала', 'материалов') ?></dt><dd><?= num($stats['posts']) ?></dd></div>
    <div><dt><?= plural((int) $stats['views'], 'просмотр', 'просмотра', 'просмотров') ?></dt><dd><?= num($stats['views']) ?></dd></div>
    <div><dt><?= plural((int) $stats['likes'], 'отметка «Нравится»', 'отметки «Нравится»', 'отметок «Нравится»') ?></dt><dd><?= num($stats['likes']) ?></dd></div>
  </dl>
</section>

<?php if ($popular !== []): ?>
  <section class="panel" aria-labelledby="popular-title">
    <h2 class="panel__title" id="popular-title">Читают чаще всего</h2>
    <ol class="rank">
      <?php $top = max(1, (int) $popular[0]['views']) ?>
      <?php foreach ($popular as $item): ?>
        <li>
          <a href="<?= url('/post/' . $item['slug']) ?>"><?= e($item['title']) ?></a>
          <span class="rank__num"><?= num($item['views']) ?></span>
          <?= bar($item['views'] / $top) ?>
        </li>
      <?php endforeach ?>
    </ol>
  </section>
<?php endif ?>

<?php if ($afisha !== []): ?>
  <section class="panel" aria-labelledby="afisha-title">
    <h2 class="panel__title" id="afisha-title">Афиша</h2>
    <ul class="afisha">
      <?php foreach ($afisha as $item): ?>
        <li>
          <a href="<?= url('/post/' . $item['slug']) ?>">
            <img src="<?= e(media($item['cover_thumb'])) ?>" alt="" width="56" height="76" loading="lazy" decoding="async">
            <span>
              <b><?= e($item['title']) ?></b>
              <time datetime="<?= date_ru($item['published_at'], 'iso') ?>"><?= date_ru($item['published_at'], 'short') ?></time>
            </span>
          </a>
        </li>
      <?php endforeach ?>
    </ul>
  </section>
<?php endif ?>
