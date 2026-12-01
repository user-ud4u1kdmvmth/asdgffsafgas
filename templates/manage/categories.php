<?php

use App\Core\Session;

$error = Session::error('category');
?>
<header class="main__head">
  <div>
    <h1 class="title">Рубрики <span><?= count($categories) ?></span></h1>
    <p class="sub">Порядок задаёт место рубрики в боковом меню</p>
  </div>
</header>

<div class="table-wrap">
  <table class="table table--forms">
    <thead>
      <tr>
        <th scope="col">Название</th>
        <th scope="col">Адрес</th>
        <th scope="col">Значок</th>
        <th scope="col">Порядок</th>
        <th scope="col" class="table__num">Материалы</th>
        <th scope="col"><span class="sr">Действия</span></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $category): ?>
        <?php $form = 'category-' . (int) $category['id'] ?>
        <tr>
          <td><label class="sr" for="<?= $form ?>-name">Название</label><input form="<?= $form ?>" id="<?= $form ?>-name" name="name" type="text" value="<?= e($category['name']) ?>" maxlength="40" required></td>
          <td><label class="sr" for="<?= $form ?>-slug">Адрес</label><input form="<?= $form ?>" id="<?= $form ?>-slug" name="slug" type="text" value="<?= e($category['slug']) ?>" maxlength="60" pattern="[a-z0-9]+(-[a-z0-9]+)*" required></td>
          <td>
            <label class="sr" for="<?= $form ?>-icon">Значок</label>
            <span class="icon-select"><?= icon($category['icon']) ?>
              <select form="<?= $form ?>" id="<?= $form ?>-icon" name="icon">
                <?php foreach ($icons as $name => $label): ?>
                  <option value="<?= e($name) ?>"<?= $category['icon'] === $name ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach ?>
              </select>
            </span>
          </td>
          <td><label class="sr" for="<?= $form ?>-position">Порядок</label><input form="<?= $form ?>" id="<?= $form ?>-position" class="input--short" name="position" type="number" value="<?= (int) $category['position'] ?>" min="0" max="999" required></td>
          <td class="table__num"><?= num($category['all_count']) ?></td>
          <td class="table__actions">
            <form id="<?= $form ?>" method="post" action="<?= url('/manage/categories/' . $category['id']) ?>">
              <?= csrf_field() ?>
              <button class="btn btn--sm" type="submit">Сохранить</button>
            </form>
            <form method="post" action="<?= url('/manage/categories/' . $category['id'] . '/delete') ?>" data-confirm="Рубрика «<?= e($category['name']) ?>» будет удалена" data-confirm-action="Удалить рубрику">
              <?= csrf_field() ?>
              <button class="icon-button icon-button--danger" type="submit" aria-label="Удалить рубрику «<?= e($category['name']) ?>»"><?= icon('trash-can', 14) ?></button>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<section class="panel panel--form" id="new-category" aria-labelledby="new-category-title">
  <h2 class="panel__title" id="new-category-title">Новая рубрика</h2>
  <form class="form form--inline" method="post" action="<?= url('/manage/categories') ?>">
    <?= csrf_field() ?>
    <div class="field">
      <label for="new-name">Название</label>
      <input id="new-name" name="name" type="text" value="<?= e(old('name')) ?>" maxlength="40" required>
    </div>
    <div class="field">
      <label for="new-slug">Адрес <span class="field__optional">необязательно</span></label>
      <input id="new-slug" name="slug" type="text" value="<?= e(old('slug')) ?>" maxlength="60" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="science">
    </div>
    <div class="field">
      <label for="new-icon">Значок</label>
      <select id="new-icon" name="icon">
        <?php foreach ($icons as $name => $label): ?>
          <option value="<?= e($name) ?>"<?= old('icon', 'newspaper') === $name ? ' selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach ?>
      </select>
    </div>
    <div class="field field--short">
      <label for="new-position">Порядок</label>
      <input id="new-position" name="position" type="number" value="<?= e(old('position', count($categories) + 1)) ?>" min="0" max="999" required>
    </div>
    <button class="btn btn--primary" type="submit"><?= icon('plus', 14) ?>Добавить</button>
  </form>
  <?php if ($error !== null): ?>
    <p class="field__error"><?= icon('triangle-exclamation', 12) ?><?= e($error) ?></p>
  <?php else: ?>
    <p class="hint">Адрес — латиницей, он попадает в ссылку. Если оставить пустым, составим из названия</p>
  <?php endif ?>
</section>
