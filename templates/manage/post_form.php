<?php
$editing = $post !== null;
$action = $editing ? url('/manage/posts/' . $post['id']) : url('/manage/posts');
$status = old('status', $post['status'] ?? 'draft');
$selected = (int) old('category_id', $post['category_id'] ?? 0);
$cover = $post['cover_path'] ?? null;
?>
<header class="main__head">
  <div>
    <h1 class="title"><?= $editing ? 'Редактирование' : 'Новый материал' ?></h1>
    <p class="sub"><a href="<?= url('/manage/posts') ?>"><?= icon('arrow-left', 12) ?>К списку материалов</a></p>
  </div>
  <?php if ($editing): ?>
    <a class="btn" href="<?= url('/post/' . $post['slug']) ?>"><?= icon('eye', 14) ?>Открыть на сайте</a>
  <?php endif ?>
</header>

<form class="form editor" method="post" action="<?= $action ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="editor__main">
    <div class="field">
      <label for="title">Заголовок</label>
      <input id="title" name="title" type="text" value="<?= e(old('title', $post['title'] ?? '')) ?>" maxlength="200" required<?= field_attrs('title') ?>>
      <?= field_error('title') ?>
    </div>
    <div class="field">
      <label for="excerpt">Анонс <span class="field__optional">необязательно</span></label>
      <textarea id="excerpt" name="excerpt" rows="3" maxlength="400"<?= field_attrs('excerpt') ?>><?= e(old('excerpt', $post['excerpt'] ?? '')) ?></textarea>
      <p class="hint">Одно-два предложения для ленты. Если оставить пустым, возьмём начало текста</p>
      <?= field_error('excerpt') ?>
    </div>
    <div class="field">
      <label for="body">Текст</label>
      <textarea id="body" name="body" rows="18" required<?= field_attrs('body') ?>><?= e(old('body', $post['body'] ?? '')) ?></textarea>
      <p class="hint">Пустая строка начинает новый абзац. Строка с «## » в начале — подзаголовок, с «- » — пункт списка, с «1. » — нумерованный пункт. Ссылки с https:// становятся активными</p>
      <?= field_error('body') ?>
    </div>
  </div>

  <div class="editor__side">
    <fieldset class="field">
      <legend>Статус</legend>
      <label class="choice"><input type="radio" name="status" value="draft"<?= $status !== 'published' ? ' checked' : '' ?>><span>Черновик</span></label>
      <label class="choice"><input type="radio" name="status" value="published"<?= $status === 'published' ? ' checked' : '' ?>><span>Опубликован</span></label>
    </fieldset>
    <div class="field">
      <label for="category_id">Рубрика</label>
      <select id="category_id" name="category_id" required<?= field_attrs('category_id') ?>>
        <option value="">Выберите рубрику</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= (int) $category['id'] ?>"<?= $selected === (int) $category['id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
        <?php endforeach ?>
      </select>
      <?= field_error('category_id') ?>
    </div>
    <div class="field">
      <label for="tags">Темы <span class="field__optional">необязательно</span></label>
      <input id="tags" name="tags" type="text" value="<?= e(old('tags', $tags)) ?>"<?= field_attrs('tags') ?>>
      <p class="hint">Через запятую, до 8. Например: Спорт, Футбол</p>
      <?= field_error('tags') ?>
    </div>
    <div class="field">
      <label for="cover">Обложка <span class="field__optional">необязательно</span></label>
      <div class="cover<?= $cover !== null ? ' has-image' : '' ?>" data-cover>
        <img data-cover-image<?= $cover !== null ? ' src="' . e(media($post['cover_thumb'] ?? $cover)) . '"' : ' hidden' ?> alt="">
        <p class="cover__empty" data-cover-empty<?= $cover !== null ? ' hidden' : '' ?>><?= icon('image', 20) ?>Обложка не выбрана</p>
      </div>
      <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" data-cover-input data-max-bytes="<?= $limitBytes ?>"<?= field_attrs('cover') ?>>
      <p class="hint">JPEG, PNG или WebP, до <?= $limit ?> МБ, от 320 пикселей по каждой стороне</p>
      <p class="field__error" data-cover-error hidden></p>
      <?= field_error('cover') ?>
      <?php if ($cover !== null): ?>
        <label class="choice"><input type="checkbox" name="remove_cover" value="1"><span>Убрать обложку</span></label>
      <?php endif ?>
    </div>
    <div class="editor__actions">
      <button class="btn btn--primary btn--block" type="submit">Сохранить</button>
      <a class="btn btn--block" href="<?= url('/manage/posts') ?>">Отмена</a>
    </div>
  </div>
</form>

<?php if ($editing): ?>
  <form class="danger-zone" method="post" action="<?= url('/manage/posts/' . $post['id'] . '/delete') ?>" data-confirm="Материал «<?= e($post['title']) ?>» будет удалён вместе с обложкой и комментариями" data-confirm-action="Удалить материал">
    <?= csrf_field() ?>
    <p>Удаление нельзя отменить</p>
    <button class="btn btn--danger-quiet" type="submit"><?= icon('trash-can', 14) ?>Удалить материал</button>
  </form>
<?php endif ?>
