(function () {
  'use strict';

  var toggle = document.querySelector('[data-menu-toggle]');
  var menu = document.querySelector('[data-menu]');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = menu.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
    });
  }

  var themeForm = document.querySelector('[data-theme-form]');
  if (themeForm) {
    themeForm.addEventListener('submit', function (event) {
      var value = event.submitter ? event.submitter.value : '';
      if (value !== 'dark' && value !== 'light') {
        return;
      }
      event.preventDefault();
      document.documentElement.setAttribute('data-theme', value);
      document.cookie = 'theme=' + value + '; Path=' + themeForm.dataset.cookiePath + '; Max-Age=31536000; SameSite=Lax'
        + (location.protocol === 'https:' ? '; Secure' : '');
      var next = themeForm.querySelector('button[value="' + (value === 'dark' ? 'light' : 'dark') + '"]');
      if (next) {
        next.focus();
      }
    });
  }

  var dialog = document.getElementById('confirm-dialog');
  var pending = null;
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (form.dataset.confirmed === 'true') {
        return;
      }
      event.preventDefault();
      if (!dialog || typeof dialog.showModal !== 'function') {
        if (window.confirm(form.dataset.confirm)) {
          form.dataset.confirmed = 'true';
          form.submit();
        }
        return;
      }
      pending = form;
      dialog.querySelector('[data-confirm-text]').textContent = form.dataset.confirm;
      dialog.querySelector('[data-confirm-accept]').textContent = form.dataset.confirmAction || 'Удалить';
      dialog.returnValue = 'cancel';
      dialog.showModal();
    });
  });
  if (dialog) {
    dialog.addEventListener('click', function (event) {
      if (event.target === dialog) {
        dialog.close('cancel');
      }
    });
    dialog.addEventListener('close', function () {
      if (dialog.returnValue === 'confirm' && pending) {
        pending.dataset.confirmed = 'true';
        pending.submit();
      }
      pending = null;
    });
  }

  var input = document.querySelector('[data-cover-input]');
  var box = document.querySelector('[data-cover]');
  if (input && box) {
    var image = box.querySelector('[data-cover-image]');
    var empty = box.querySelector('[data-cover-empty]');
    var error = document.querySelector('[data-cover-error]');
    var original = image.getAttribute('src');
    var allowed = ['image/jpeg', 'image/png', 'image/webp'];
    var limit = Number(input.dataset.maxBytes);
    var current = null;

    var show = function (source) {
      if (current) {
        URL.revokeObjectURL(current);
        current = null;
      }
      if (source) {
        image.src = source;
      } else {
        image.removeAttribute('src');
      }
      image.hidden = !source;
      empty.hidden = Boolean(source);
      box.classList.toggle('has-image', Boolean(source));
    };

    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      var message = '';
      if (file && allowed.indexOf(file.type) === -1) {
        message = 'Допустимы только изображения JPEG, PNG и WebP';
      } else if (file && file.size > limit) {
        message = 'Файл больше ' + (limit / 1048576).toFixed(0) + ' МБ';
      }
      error.textContent = message;
      error.hidden = message === '';
      if (!file || message) {
        if (message) {
          input.value = '';
        }
        show(original);
        return;
      }
      show(null);
      current = URL.createObjectURL(file);
      image.src = current;
      image.hidden = false;
      empty.hidden = true;
      box.classList.add('has-image');
    });
  }
})();
