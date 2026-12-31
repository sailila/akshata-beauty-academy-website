<?php $photoCount = count(items('photo', false)); $todo = [];
if (setting('phone') === '' && setting('whatsapp') === '') $todo[] = ['index.php?p=content#Contact', 'Add your phone and WhatsApp numbers', 'Visitors cannot call you until you do.'];
if (!$photoCount) $todo[] = ['index.php?p=gallery', 'Upload your first gallery photos', 'The gallery is empty.'];
$bare = count(array_filter(items('service'), function ($s) { return $s['photo'] === ''; }));
if ($bare) $todo[] = ['index.php?p=list&type=service', 'Add photos to your services', $bare . ' of them show a makeup swatch instead of a photo.'];
if (setting('about_photo') === '') $todo[] = ['index.php?p=content#About', 'Add your own photo and story', 'Shown on the home page.'];
$noFee = count(array_filter(items('course'), function ($c) { return $c['fee'] === '' || $c['duration'] === ''; }));
if ($noFee) $todo[] = ['index.php?p=list&type=course', 'Check your courses', $noFee . ' have no fee or duration yet.'];
?>
<h1>Overview</h1>
<?php if ($unread): ?><p class="note ok">You have <?= $unread ?> new <?= $unread === 1 ? 'enquiry' : 'enquiries' ?>. <a href="index.php?p=enquiries">Read <?= $unread === 1 ? 'it' : 'them' ?></a></p><?php endif ?>
<?php if ($todo): ?><h2>Still to do</h2><ul class="todo"><?php foreach ($todo as $t): ?><li><a href="<?= e($t[0]) ?>"><?= e($t[1]) ?></a><br><?= e($t[2]) ?></li><?php endforeach ?></ul>
<?php else: ?><p>Your website has everything it needs. Choose a page from the menu to change something.</p><?php endif ?>
