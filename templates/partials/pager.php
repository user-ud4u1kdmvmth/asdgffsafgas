<?php
if ($pages <= 1) {
    return;
}
$link = static fn (int $number): string => url($path, $query + ['page' => $number > 1 ? $number : null]);
$numbers = array_unique(array_filter(
    [1, $page - 1, $page, $page + 1, $pages],
    static fn (int $number): bool => $number >= 1 && $number <= $pages
));
sort($numbers);
$previous = 0;
?>
<nav class="pager" aria-label="Страницы">
  <?php if ($page > 1): ?>
    <a class="pager__step" href="<?= e($link($page - 1)) ?>" rel="prev"><?= icon('arrow-left', 14) ?>Назад</a>
  <?php else: ?>
    <span class="pager__step" aria-disabled="true"><?= icon('arrow-left', 14) ?>Назад</span>
  <?php endif ?>
  <ol>
    <?php foreach ($numbers as $number): ?>
      <?php if ($number - $previous > 1): ?>
        <li aria-hidden="true">…</li>
      <?php endif ?>
      <li><a href="<?= e($link($number)) ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><span class="sr">Страница </span><?= $number ?></a></li>
      <?php $previous = $number ?>
    <?php endforeach ?>
  </ol>
  <?php if ($page < $pages): ?>
    <a class="pager__step" href="<?= e($link($page + 1)) ?>" rel="next">Дальше<?= icon('arrow-right', 14) ?></a>
  <?php else: ?>
    <span class="pager__step" aria-disabled="true">Дальше<?= icon('arrow-right', 14) ?></span>
  <?php endif ?>
</nav>
