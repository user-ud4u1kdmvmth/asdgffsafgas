<header class="main__head">
  <div>
    <h1 class="title"><?= $all ? 'Все материалы' : 'Мои материалы' ?> <span><?= num($total) ?></span></h1>
    <p class="sub"><?= $all ? 'Опубликованные и черновики всех авторов' : 'Опубликованные и черновики' ?></p>
  </div>
  <a class="btn btn--primary" href="<?= url('/manage/posts/new') ?>"><?= icon('plus', 14) ?>Новый материал</a>
</header>

<?php if ($posts === []): ?>
  <div class="empty">
    <h2 class="empty__title">Материалов пока нет</h2>
    <p>Создайте первый: он сохранится как черновик, пока вы его не опубликуете</p>
    <a class="btn btn--primary" href="<?= url('/manage/posts/new') ?>"><?= icon('plus', 14) ?>Новый материал</a>
  </div>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Материал</th>
          <th scope="col">Рубрика</th>
          <?php if ($all): ?><th scope="col">Автор</th><?php endif ?>
          <th scope="col">Статус</th>
          <th scope="col">Дата</th>
          <th scope="col" class="table__num">Просмотры</th>
          <th scope="col"><span class="sr">Действия</span></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($posts as $post): ?>
          <tr>
            <th scope="row"><a href="<?= url('/post/' . $post['slug']) ?>"><?= e($post['title']) ?></a></th>
            <td><?= e($post['category_name']) ?></td>
            <?php if ($all): ?><td><?= e($post['author_name']) ?></td><?php endif ?>
            <td><span class="status status--<?= $post['status'] ?>"><?= $post['status'] === 'published' ? 'Опубликован' : 'Черновик' ?></span></td>
            <td class="table__mono"><?= date_ru($post['published_at'] ?? $post['created_at'], 'short') ?></td>
            <td class="table__num"><?= num($post['views']) ?></td>
            <td class="table__actions">
              <a class="icon-button" href="<?= url('/manage/posts/' . $post['id'] . '/edit') ?>" aria-label="Редактировать «<?= e($post['title']) ?>»"><?= icon('pen', 14) ?></a>
              <form method="post" action="<?= url('/manage/posts/' . $post['id'] . '/delete') ?>" data-confirm="Материал «<?= e($post['title']) ?>» будет удалён вместе с обложкой и комментариями" data-confirm-action="Удалить материал">
                <?= csrf_field() ?>
                <button class="icon-button icon-button--danger" type="submit" aria-label="Удалить «<?= e($post['title']) ?>»"><?= icon('trash-can', 14) ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <?= partial('partials/pager', ['page' => $page, 'pages' => $pages, 'path' => '/manage/posts', 'query' => []]) ?>
<?php endif ?>
