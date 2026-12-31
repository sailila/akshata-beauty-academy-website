<?php
require __DIR__ . '/inc/boot.php';
$page = 'gallery'; $title = 'Gallery';
$photos = items('photo');
$albums = array_values(array_unique(array_filter(array_column($photos, 'album'), 'strlen')));
$insta = web_url(setting('instagram'), 'https://www.instagram.com/');
require __DIR__ . '/inc/header.php'; ?>
<section class="page-head"><div class="wrap"><h1>Gallery</h1>
<?php if (count($albums) > 1): ?><div class="filters" role="group" aria-label="Show"><button type="button" data-filter="" aria-pressed="true">All</button><?php foreach ($albums as $a): ?><button type="button" data-filter="<?= e($a) ?>" aria-pressed="false"><?= e($a) ?></button><?php endforeach ?></div><?php endif ?>
</div></section>
<section class="band tight"><div class="wrap">
<?php if ($photos): require __DIR__ . '/inc/photo-grid.php'; else: ?>
  <p class="lead">Photos of our work are on their way.<?php if ($insta): ?> Until then, <a href="<?= e($insta) ?>" target="_blank" rel="noopener">see us on Instagram</a>.<?php endif ?></p>
<?php endif ?>
</div></section>
<?php require __DIR__ . '/inc/footer.php';
