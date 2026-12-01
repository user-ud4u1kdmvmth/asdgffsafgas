<?php

use App\Core\Session;

$flash = Session::flashed();
if ($flash === null) {
    return;
}
$icons = ['success' => 'circle-check', 'error' => 'triangle-exclamation', 'info' => 'circle-info'];
$type = isset($icons[$flash['type']]) ? $flash['type'] : 'info';
?>
<p class="alert alert--<?= $type ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
  <?= icon($icons[$type]) ?><span><?= e($flash['message']) ?></span>
</p>
