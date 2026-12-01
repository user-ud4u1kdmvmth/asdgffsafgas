<?php
$portrait = is_portrait($post);
?>
<article class="row">
  <time class="row__date" datetime="<?= date_ru($post['published_at'], 'iso') ?>"><?= date_ru($post['published_at'], 'short') ?></time>
  <div class="row__body">
    <p class="row__rubric"><a href="<?= url('/', ['category' => $post['category_slug']]) ?>"><?= e($post['category_name']) ?></a></p>
    <h2 class="row__title"><a href="<?= url('/post/' . $post['slug']) ?>"><?= e($post['title']) ?></a></h2>
    <?php if ($post['excerpt'] !== ''): ?>
      <p class="row__excerpt"><?= e($post['excerpt']) ?></p>
    <?php endif ?>
    <p class="meta">
      <span><?= icon('eye', 14) ?><span class="sr">Просмотров: </span><?= num($post['views']) ?></span>
      <span><?= icon('heart', 14) ?><span class="sr">Нравится: </span><?= num($post['likes_count']) ?></span>
    </p>
  </div>
  <?php if ($post['cover_thumb'] !== null): ?>
    <div class="row__thumb<?= $portrait ? ' row__thumb--portrait' : '' ?>">
      <img src="<?= e(media($post['cover_thumb'])) ?>" alt="" width="168" height="112" loading="lazy" decoding="async">
    </div>
  <?php endif ?>
</article>
