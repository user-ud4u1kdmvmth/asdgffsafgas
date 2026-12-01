<?php

use App\Core\Auth;

$user = Auth::user();
$portrait = is_portrait($post);
$loginUrl = url('/login', ['next' => '/post/' . $post['slug']]);
?>
<article class="piece">
  <nav class="crumbs" aria-label="Навигация">
    <a href="<?= url('/') ?>">Все материалы</a>
    <a href="<?= url('/', ['category' => $post['category_slug']]) ?>"><?= e($post['category_name']) ?></a>
  </nav>
  <?php if (!$visible): ?>
    <p class="alert alert--info" role="status"><?= icon('circle-info') ?><span>Черновик. Материал видят только автор и администраторы</span></p>
  <?php endif ?>
  <h1 class="piece__title"><?= e($post['title']) ?></h1>
  <p class="piece__byline">
    <span><?= e($post['author_name']) ?></span>
    <?php if ($post['published_at'] !== null): ?>
      <time datetime="<?= date_ru($post['published_at'], 'iso') ?>"><?= date_ru($post['published_at'], 'full') ?></time>
    <?php endif ?>
    <span><?= icon('eye', 14) ?><span class="sr">Просмотров: </span><?= num($post['views']) ?></span>
  </p>

  <?php if ($post['cover_path'] !== null): ?>
    <figure class="piece__cover<?= $portrait ? ' piece__cover--portrait' : '' ?>">
      <img src="<?= e(media($post['cover_path'])) ?>" alt="" width="<?= (int) $post['cover_width'] ?>" height="<?= (int) $post['cover_height'] ?>" fetchpriority="high" decoding="async">
    </figure>
  <?php endif ?>

  <div class="prose">
<?= $html ?>
  </div>

  <?php if ($images !== []): ?>
    <div class="piece__gallery">
      <?php foreach ($images as $image): ?>
        <figure class="<?= $image['height'] > $image['width'] * 1.1 ? 'is-portrait' : '' ?>">
          <img src="<?= e(media($image['path'])) ?>" alt="" width="<?= (int) $image['width'] ?>" height="<?= (int) $image['height'] ?>" loading="lazy" decoding="async">
        </figure>
      <?php endforeach ?>
    </div>
  <?php endif ?>

  <footer class="piece__foot" id="actions">
    <img class="endmark" src="<?= asset('img/logo-96.png') ?>" width="24" height="24" alt="">
    <?php if ($tags !== []): ?>
      <ul class="tags">
        <?php foreach ($tags as $item): ?>
          <li><a href="<?= url('/', ['tag' => $item['slug']]) ?>">#<?= e($item['name']) ?></a></li>
        <?php endforeach ?>
      </ul>
    <?php endif ?>
    <div class="actions">
      <?php if ($user !== null && $visible): ?>
        <form method="post" action="<?= url('/post/' . $post['id'] . '/like') ?>">
          <?= csrf_field() ?>
          <button class="btn" type="submit" aria-pressed="<?= $liked ? 'true' : 'false' ?>">
            <?= icon('heart', 16, $liked ? 'solid' : 'regular') ?>Нравится <span><?= num($post['likes_count']) ?></span>
          </button>
        </form>
      <?php elseif ($visible): ?>
        <a class="btn" href="<?= e($loginUrl) ?>"><?= icon('heart', 16, 'regular') ?>Нравится <span><?= num($post['likes_count']) ?></span></a>
      <?php endif ?>
    </div>
  </footer>
</article>

<?php if ($visible): ?>
<section class="comments" id="comments" aria-labelledby="comments-title">
  <h2 class="comments__title" id="comments-title">Комментарии <span><?= count($comments) ?></span></h2>
  <?php if ($comments !== []): ?>
    <ol class="comments__list">
      <?php foreach ($comments as $comment): ?>
        <li id="comment-<?= (int) $comment['id'] ?>">
          <p class="comment__who">
            <b><?= e($comment['user_name']) ?></b>
            <?php if ($comment['user_role'] !== 'user'): ?>
              <span class="comment__role"><?= e(role_label($comment['user_role'])) ?></span>
            <?php endif ?>
            <time datetime="<?= date_ru($comment['created_at'], 'iso') ?>"><?= date_ru($comment['created_at'], 'stamp') ?></time>
          </p>
          <p class="comment__body"><?= nl2br(e($comment['body']), false) ?></p>
          <?php if ($user !== null && ((int) $comment['user_id'] === (int) $user['id'] || $user['role'] === 'admin')): ?>
            <form class="comment__delete" method="post" action="<?= url('/comments/' . $comment['id'] . '/delete') ?>" data-confirm="Комментарий будет удалён без возможности восстановления" data-confirm-action="Удалить комментарий">
              <?= csrf_field() ?>
              <button class="link-button" type="submit"><?= icon('trash-can', 12) ?>Удалить</button>
            </form>
          <?php endif ?>
        </li>
      <?php endforeach ?>
    </ol>
  <?php else: ?>
    <p class="comments__none">Комментариев пока нет</p>
  <?php endif ?>

  <?php if ($user !== null): ?>
    <form class="comments__form" id="comment-form" method="post" action="<?= url('/post/' . $post['id'] . '/comments') ?>">
      <?= csrf_field() ?>
      <div class="field">
        <label for="body">Ваш комментарий</label>
        <textarea id="body" name="body" rows="4" maxlength="2000" required<?= field_attrs('body') ?>><?= e(old('body')) ?></textarea>
        <?= field_error('body') ?>
      </div>
      <div class="comments__send">
        <p class="hint">Вы пишете как <?= e($user['name']) ?></p>
        <button type="submit" class="btn btn--primary"><?= icon('paper-plane', 14) ?>Отправить</button>
      </div>
    </form>
  <?php else: ?>
    <p class="comments__guest">
      <a href="<?= e($loginUrl) ?>">Войдите</a> или <a href="<?= url('/register', ['next' => '/post/' . $post['slug']]) ?>">зарегистрируйтесь</a>, чтобы оставить комментарий
    </p>
  <?php endif ?>
</section>
<?php endif ?>
