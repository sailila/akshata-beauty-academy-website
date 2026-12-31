<?php
require __DIR__ . '/inc/boot.php';
$page = 'services'; $title = 'Services';
require __DIR__ . '/inc/header.php'; ?>
<section class="page-head"><div class="wrap"><h1>Services</h1><p class="lead">Choose what you need, then send us your date.</p></div></section>
<div class="wrap entries">
<?php foreach (items('service') as $s): ?>
  <article class="entry" id="s<?= $s['id'] ?>">
    <div class="entry-pic"><?= picture($s['photo'], $s['name'], $s['shade'] ?? '') ?></div>
    <div><h2><?= e($s['name']) ?></h2><?= paras($s['text']) ?>
      <p class="price"><?= e($s['price'] !== '' ? $s['price'] : 'Ask for price') ?></p>
      <p><a class="btn" href="contact.php?for=<?= $s['id'] ?>">Book this</a></p></div>
  </article>
<?php endforeach ?>
</div>
<?php require __DIR__ . '/inc/footer.php';
