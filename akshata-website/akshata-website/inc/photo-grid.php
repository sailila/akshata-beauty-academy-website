<div class="grid" data-lightbox>
<?php foreach ($photos as $p): ?>
  <a href="<?= e(photo_src($p['photo'])) ?>" data-album="<?= e($p['album']) ?>" data-caption="<?= e($p['caption']) ?>"><img src="<?= e(photo_src($p['photo'])) ?>" alt="<?= e($p['caption'] !== '' ? $p['caption'] : ($p['album'] !== '' ? $p['album'] : 'Makeup by ' . setting('business_name'))) ?>" loading="lazy"></a>
<?php endforeach ?>
</div>
