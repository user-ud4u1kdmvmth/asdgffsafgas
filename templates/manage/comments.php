<header class="main__head">
  <div>
    <h1 class="title">Комментарии <span><?= num($total) ?></span></h1>
    <p class="sub">Сначала новые, по всем материалам</p>
  </div>
</header>

<?php if ($comments === []): ?>
  <div class="empty">
    <h2 class="empty__title">Комментариев пока нет</h2>
    <p>Здесь появятся комментарии читателей ко всем материалам</p>
  </div>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Комментарий</th>
          <th scope="col">Автор</th>
          <th scope="col">Дата</th>
          <th scope="col"><span class="sr">Действия</span></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($comments as $comment): ?>
          <tr>
            <td>
              <span class="table__clamp"><?= e($comment['body']) ?></span>
              <span class="table__sub">К материалу <a href="<?= url('/post/' . $comment['post_slug']) ?>#comment-<?= (int) $comment['id'] ?>">«<?= e($comment['post_title']) ?>»</a></span>
            </td>
            <td>
              <?= e($comment['user_name']) ?>
              <span class="table__sub"><?= e($comment['user_email']) ?></span>
            </td>
            <td class="table__mono"><?= date_ru($comment['created_at'], 'stamp') ?></td>
            <td class="table__actions">
              <form method="post" action="<?= url('/comments/' . $comment['id'] . '/delete') ?>" data-confirm="Комментарий пользователя <?= e($comment['user_name']) ?> будет удалён без возможности восстановления" data-confirm-action="Удалить комментарий">
                <?= csrf_field() ?>
                <input type="hidden" name="back" value="manage">
                <button class="icon-button icon-button--danger" type="submit" aria-label="Удалить комментарий пользователя <?= e($comment['user_name']) ?>"><?= icon('trash-can', 14) ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <?= partial('partials/pager', ['page' => $page, 'pages' => $pages, 'path' => '/manage/comments', 'query' => []]) ?>
<?php endif ?>
