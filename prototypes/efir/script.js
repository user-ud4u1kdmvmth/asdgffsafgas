(function () {
  var toggle = document.querySelector('[data-menu-toggle]');
  var menu = document.querySelector('[data-menu]');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = menu.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open);
    });
  }

  var chips = document.querySelectorAll('[data-filter]');
  var items = document.querySelectorAll('[data-cat]');
  var empty = document.querySelector('[data-empty]');
  chips.forEach(function (chip) {
    chip.addEventListener('click', function (event) {
      event.preventDefault();
      var cat = chip.getAttribute('data-filter');
      var shown = 0;
      var feed = document.querySelector('[data-feed]');
      if (feed) feed.toggleAttribute('data-filtered', cat !== 'all');
      chips.forEach(function (c) { c.setAttribute('aria-current', c === chip ? 'true' : 'false'); });
      items.forEach(function (item) {
        var match = cat === 'all' || item.getAttribute('data-cat') === cat;
        item.hidden = !match;
        if (match) shown += 1;
      });
      if (empty) empty.hidden = shown > 0;
    });
  });

  document.querySelectorAll('img').forEach(function (image) {
    function retry() {
      image.removeEventListener('error', retry);
      setTimeout(function () { image.srcset = image.srcset; image.src = image.src; }, 1500);
    }
    if (image.complete && image.naturalWidth === 0) retry();
    else image.addEventListener('error', retry);
  });

  document.querySelectorAll('[data-like]').forEach(function (button) {
    button.addEventListener('click', function () {
      var count = button.querySelector('[data-like-count]');
      var on = button.getAttribute('aria-pressed') !== 'true';
      button.setAttribute('aria-pressed', on);
      count.textContent = Number(count.textContent.replace(/\D/g, '')) + (on ? 1 : -1);
    });
  });
})();
