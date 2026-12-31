</main>
<footer class="foot">
  <div class="wrap foot-in">
    <div>
      <p class="foot-name"><?= e(setting('business_name')) ?></p>
      <p><?= e(setting('tagline')) ?></p>
    </div>
    <?php if (setting('phone') . setting('email') . setting('address') !== ''): ?>
    <div>
      <?php if (setting('phone') !== ''): ?><p><a href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p><?php endif ?>
      <?php if (setting('email') !== ''): ?><p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p><?php endif ?>
      <?= paras(setting('address')) ?>
    </div>
    <?php endif ?>
    <?php $social = array_filter(['Instagram' => web_url(setting('instagram'), 'https://www.instagram.com/'), 'Facebook' => web_url(setting('facebook')), 'YouTube' => web_url(setting('youtube'))]);
    if ($social): ?><div><?php foreach ($social as $label => $url): ?><p><a href="<?= e($url) ?>" rel="noopener" target="_blank"><?= $label ?></a></p><?php endforeach ?></div><?php endif ?>
  </div>
  <p class="wrap small">© <?= date('Y') ?> <?= e(setting('business_name')) ?></p>
</footer>
<?php if ($wa = whatsapp_url('Hello, I found your website and would like to know more.')): ?><a class="wa" href="<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp us</a><?php endif ?>
<script src="assets/site.js?v=<?= filemtime(ROOT . '/assets/site.js') ?>" defer></script>
</body>
</html>
