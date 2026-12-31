<?php
require __DIR__ . '/inc/boot.php';
$page = 'index'; $title = '';
$services = items('service'); $courses = items('course'); $reviews = items('review');
$photos = array_slice(items('photo'), 0, 7);
$pans = array_slice($services, 0, 6);
require __DIR__ . '/inc/header.php'; ?>

<section class="hero">
  <div class="wrap hero-in">
    <div class="hero-copy">
      <h1><?= e(setting('hero_title')) ?></h1>
      <div class="lead"><?= paras(setting('hero_text')) ?></div>
      <p class="actions"><a class="btn" href="contact.php">Book a date</a><a class="btn ghost" href="academy.php">See the courses</a></p>
    </div>
    <?php if ($pans): ?>
    <div class="compact" data-palette>
      <div class="mirror">
        <?php foreach ($pans as $i => $s): ?>
        <figure id="look-<?= $s['id'] ?>"<?= $i ? ' hidden' : '' ?>>
          <?= picture($s['photo'], $s['name'], isset($s['shade']) ? $s['shade'] : '', $i > 0) ?>
          <figcaption><?= e($s['name']) ?></figcaption>
        </figure>
        <?php endforeach ?>
      </div>
      <div class="pans" role="group" aria-label="Choose a look">
        <?php foreach ($pans as $i => $s): ?>
        <button type="button" class="pan" style="--shade:<?= e(shade($s['shade'] ?? '')) ?>" aria-pressed="<?= $i ? 'false' : 'true' ?>" aria-controls="look-<?= $s['id'] ?>" aria-label="<?= e($s['name']) ?>" title="<?= e($s['name']) ?>"></button>
        <?php endforeach ?>
      </div>
    </div>
    <?php endif ?>
  </div>
</section>

<?php if ($services): ?>
<section class="band">
  <div class="wrap split">
    <div class="side"><h2>What you can book</h2><p><a class="more" href="services.php">All services in detail</a></p></div>
    <ul class="menu-list">
      <?php foreach ($services as $s): ?>
      <li style="--shade:<?= e(shade($s['shade'] ?? '')) ?>">
        <a href="services.php#s<?= $s['id'] ?>"><span class="dab" aria-hidden="true"></span><span class="nm"><?= e($s['name']) ?></span><span class="pr"><?= e($s['price'] !== '' ? $s['price'] : 'Ask for price') ?></span></a>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>
<?php endif ?>

<?php if ($photos): ?>
<section class="band tight">
  <div class="wrap"><div class="row-head"><h2>Recent work</h2><a class="more" href="gallery.php">Open the gallery</a></div>
  <?php require __DIR__ . '/inc/photo-grid.php' ?></div>
</section>
<?php endif ?>

<section class="academy">
  <div class="wrap split">
    <div class="side">
      <h2><?= e(setting('academy_title')) ?></h2>
      <?= paras(setting('academy_text')) ?>
      <p><a class="btn sun" href="academy.php">See the courses</a></p>
    </div>
    <ul class="course-list">
      <?php foreach ($courses as $c): ?>
      <li><h3><?= e($c['name']) ?></h3><?= paras($c['text']) ?><?php if ($c['duration'] !== ''): ?><p class="meta"><?= e($c['duration']) ?></p><?php endif ?></li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<section class="band about">
  <div class="wrap about-in">
    <div class="portrait"><?= picture(setting('about_photo'), setting('about_title'), '#e0527c') ?></div>
    <div><h2><?= e(setting('about_title')) ?></h2><?= paras(setting('about_text')) ?></div>
  </div>
</section>

<?php if ($reviews): ?>
<section class="band reviews">
  <div class="wrap"><h2>What clients say</h2>
    <div class="quotes"><?php foreach ($reviews as $r): ?>
      <blockquote><?= paras($r['text']) ?><footer><b><?= e($r['name']) ?></b><?php if ($r['note'] !== ''): ?><br><?= e($r['note']) ?><?php endif ?></footer></blockquote>
    <?php endforeach ?></div>
  </div>
</section>
<?php endif ?>

<section class="closing"><div class="wrap"><h2>Have a date in mind?</h2><p>Send it to us and we will tell you if it is free.</p><p><a class="btn" href="contact.php">Book a date</a></p></div></section>
<?php require __DIR__ . '/inc/footer.php';
