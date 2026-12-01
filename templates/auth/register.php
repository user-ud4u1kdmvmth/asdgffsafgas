<div class="auth">
  <h1 class="title">Регистрация</h1>
  <p class="auth__lede">Читать материалы можно и без аккаунта</p>
  <form class="form" method="post" action="<?= url('/register') ?>">
    <?= csrf_field() ?>
    <div class="field">
      <label for="name">Имя</label>
      <input id="name" name="name" type="text" value="<?= e(old('name')) ?>" maxlength="60" autocomplete="name" required autofocus<?= field_attrs('name') ?>>
      <p class="hint">Так вас увидят в комментариях. Например: Полина, 10 «А»</p>
      <?= field_error('name') ?>
    </div>
    <div class="field">
      <label for="email">Электронная почта</label>
      <input id="email" name="email" type="email" value="<?= e(old('email')) ?>" maxlength="190" autocomplete="email" required<?= field_attrs('email') ?>>
      <?= field_error('email') ?>
    </div>
    <div class="field">
      <label for="password">Пароль</label>
      <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required<?= field_attrs('password') ?>>
      <p class="hint">Не короче 8 знаков</p>
      <?= field_error('password') ?>
    </div>
    <div class="field">
      <label for="password_confirmation">Пароль ещё раз</label>
      <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required<?= field_attrs('password_confirmation') ?>>
      <?= field_error('password_confirmation') ?>
    </div>
    <button class="btn btn--primary btn--block" type="submit">Создать аккаунт</button>
  </form>
  <p class="auth__alt">Уже есть аккаунт? <a href="<?= url('/login') ?>">Войти</a></p>
</div>
