<?php

use App\Core\Auth;

?>
<header class="main__head">
  <div>
    <h1 class="title">Пользователи <span><?= num($total) ?></span></h1>
    <p class="sub">Редактор создаёт и правит свои материалы. Читатель комментирует и отмечает</p>
  </div>
</header>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">Имя</th>
        <th scope="col">Почта</th>
        <th scope="col">Регистрация</th>
        <th scope="col" class="table__num">Материалы</th>
        <th scope="col">Роль</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
        <tr>
          <th scope="row"><?= e($user['name']) ?></th>
          <td><?= e($user['email']) ?></td>
          <td class="table__mono"><?= date_ru($user['created_at'], 'short') ?></td>
          <td class="table__num"><?= num($user['posts_count']) ?></td>
          <td>
            <?php if ($user['role'] === 'admin' || (int) $user['id'] === Auth::id()): ?>
              <span class="status status--published"><?= e(role_label($user['role'])) ?></span>
            <?php else: ?>
              <form class="role-form" method="post" action="<?= url('/manage/users/' . $user['id'] . '/role') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="page" value="<?= $page ?>">
                <label class="sr" for="role-<?= (int) $user['id'] ?>">Роль пользователя <?= e($user['name']) ?></label>
                <select id="role-<?= (int) $user['id'] ?>" name="role">
                  <option value="user"<?= $user['role'] === 'user' ? ' selected' : '' ?>>Читатель</option>
                  <option value="editor"<?= $user['role'] === 'editor' ? ' selected' : '' ?>>Редактор</option>
                </select>
                <button class="btn btn--sm" type="submit">Сохранить</button>
              </form>
            <?php endif ?>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>
<?= partial('partials/pager', ['page' => $page, 'pages' => $pages, 'path' => '/manage/users', 'query' => []]) ?>
