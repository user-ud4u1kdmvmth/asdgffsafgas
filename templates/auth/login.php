<div class="auth">
  <h1 class="title">Вход</h1>
  <p class="auth__lede">Для комментариев и отметок «Нравится»</p>
  <form class="form" method="post" action="<?= url('/login') ?>">
    <?= csrf_field() ?>
    <div class="field">
      <label for="email">Электронная почта</label>
      <input id="email" name="email" type="email" value="<?= e(old('email')) ?>" autocomplete="email" required autofocus<?= field_attrs('email') ?>>
      <?= field_error('email') ?>
    </div>
    <div class="field">
      <label for="password">Пароль</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn--primary btn--block" type="submit"><?= icon('right-to-bracket', 14) ?>Войти</button>
  </form>
  <p class="auth__alt">Нет аккаунта? <a href="<?= url('/register') ?>">Зарегистрироваться</a></p>
</div>
