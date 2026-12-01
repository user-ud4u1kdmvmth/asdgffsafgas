<header class="main__head">
  <div>
    <h1 class="title">Аккаунт</h1>
    <p class="sub"><?= e($user['email']) ?>, <?= e(mb_strtolower(role_label($user['role']))) ?> с <?= date_ru($user['created_at']) ?></p>
  </div>
</header>

<div class="account">
  <section class="panel" aria-labelledby="profile-title">
    <h2 class="panel__title" id="profile-title">Имя</h2>
    <form class="form" method="post" action="<?= url('/account/profile') ?>">
      <?= csrf_field() ?>
      <div class="field">
        <label for="name">Как вас показывать в комментариях</label>
        <input id="name" name="name" type="text" value="<?= e(old('name', $user['name'])) ?>" maxlength="60" autocomplete="name" required<?= field_attrs('name') ?>>
        <?= field_error('name') ?>
      </div>
      <button class="btn btn--primary" type="submit">Сохранить имя</button>
    </form>
  </section>

  <section class="panel" id="password" aria-labelledby="password-title">
    <h2 class="panel__title" id="password-title">Пароль</h2>
    <form class="form" method="post" action="<?= url('/account/password') ?>">
      <?= csrf_field() ?>
      <div class="field">
        <label for="current_password">Текущий пароль</label>
        <input id="current_password" name="current_password" type="password" autocomplete="current-password" required<?= field_attrs('current_password') ?>>
        <?= field_error('current_password') ?>
      </div>
      <div class="field">
        <label for="new_password">Новый пароль</label>
        <input id="new_password" name="password" type="password" minlength="8" autocomplete="new-password" required<?= field_attrs('password') ?>>
        <p class="hint">Не короче 8 знаков</p>
        <?= field_error('password') ?>
      </div>
      <div class="field">
        <label for="password_confirmation">Новый пароль ещё раз</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required<?= field_attrs('password_confirmation') ?>>
        <?= field_error('password_confirmation') ?>
      </div>
      <button class="btn btn--primary" type="submit">Сменить пароль</button>
    </form>
  </section>
</div>
