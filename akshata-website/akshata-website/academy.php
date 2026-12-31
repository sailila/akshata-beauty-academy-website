<?php
require __DIR__ . '/inc/boot.php';
$page = 'academy'; $title = 'Academy';
require __DIR__ . '/inc/header.php'; ?>
<section class="page-head dark"><div class="wrap"><h1><?= e(setting('academy_title')) ?></h1><div class="lead"><?= paras(setting('academy_text')) ?></div></div></section>
<?php if (setting('academy_photo') !== ''): ?><div class="wrap wide-pic"><?= picture(setting('academy_photo'), 'A class at the academy', '', false) ?></div><?php endif ?>
<div class="wrap courses">
<?php foreach (items('course') as $c): $learn = lines($c['learn']); ?>
  <article class="course" id="c<?= $c['id'] ?>">
    <div>
      <h2><?= e($c['name']) ?></h2><?= paras($c['text']) ?>
      <dl><?php if ($c['duration'] !== ''): ?><div><dt>Duration</dt><dd><?= e($c['duration']) ?></dd></div><?php endif ?>
      <div><dt>Fee</dt><dd><?= e($c['fee'] !== '' ? $c['fee'] : 'Ask for fees') ?></dd></div></dl>
      <p><a class="btn" href="contact.php?for=<?= $c['id'] ?>">Ask about this course</a></p>
    </div>
    <div>
      <?php if ($c['photo'] !== ''): ?><div class="course-pic"><?= picture($c['photo'], $c['name']) ?></div><?php endif ?>
      <?php if ($learn): ?><h3>What you will learn</h3><ul class="learn"><?php foreach ($learn as $l): ?><li><?= e($l) ?></li><?php endforeach ?></ul><?php endif ?>
    </div>
  </article>
<?php endforeach ?>
</div>
<?php require __DIR__ . '/inc/footer.php';
