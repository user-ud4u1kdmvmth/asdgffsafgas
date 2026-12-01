<section class="panel" aria-labelledby="facts-title">
  <h2 class="panel__title" id="facts-title">О материале</h2>
  <dl class="facts">
    <div><dt>Автор</dt><dd><?= e($post['author_name']) ?></dd></div>
    <?php if ($post['published_at'] !== null): ?>
      <div><dt>Опубликовано</dt><dd><time datetime="<?= date_ru($post['published_at'], 'iso') ?>"><?= date_ru($post['published_at'], 'full') ?></time></dd></div>
    <?php endif ?>
    <div><dt>Чтение</dt><dd><?= $minutes ?> мин</dd></div>
    <div><dt>Просмотры</dt><dd><?= num($post['views']) ?></dd></div>
    <div><dt>Нравится</dt><dd><?= num($post['likes_count']) ?></dd></div>
  </dl>
  <?php if ($canManage): ?>
    <a class="btn panel__action" href="<?= url('/manage/posts/' . $post['id'] . '/edit') ?>"><?= icon('pen', 14) ?>Редактировать</a>
  <?php endif ?>
</section>

<?php if ($related !== []): ?>
  <section class="panel" aria-labelledby="related-title">
    <h2 class="panel__title" id="related-title">Ещё в рубрике «<?= e($post['category_name']) ?>»</h2>
    <ul class="related">
      <?php foreach ($related as $item): ?>
        <li>
          <a href="<?= url('/post/' . $item['slug']) ?>">
            <b><?= e($item['title']) ?></b>
            <time datetime="<?= date_ru($item['published_at'], 'iso') ?>"><?= date_ru($item['published_at'], 'short') ?></time>
          </a>
        </li>
      <?php endforeach ?>
    </ul>
  </section>
<?php endif ?>
