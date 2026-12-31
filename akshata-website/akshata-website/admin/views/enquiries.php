<?php $rows = q('SELECT * FROM enquiries ORDER BY id DESC LIMIT 300')->fetchAll(); ?>
<h1>Enquiries</h1>
<?php if (!$rows): ?><p class="empty">No enquiries yet. Messages from your booking form will appear here.</p><?php endif ?>
<ul class="mail"><?php foreach ($rows as $r): $d = preg_replace('/\D/', '', $r['phone']); $wa = ltrim($d, '0'); if (strlen($wa) === 10) $wa = '91' . $wa; ?>
<li<?= $r['is_read'] ? '' : ' class="new"' ?>><p><b><?= e($r['name']) ?></b><?= $r['is_read'] ? '' : ' <em>New</em>' ?><span><?= date('j M Y, g:i a', $r['created']) ?></span></p>
<p><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $r['phone'])) ?>"><?= e($r['phone']) ?></a> &nbsp; <a href="https://wa.me/<?= $wa ?>" target="_blank" rel="noopener">Reply on WhatsApp</a></p>
<?php if ($r['interest'] !== ''): ?><p>Interested in: <?= e($r['interest']) ?></p><?php endif ?><?php if ($r['event_date'] !== ''): ?><p>Event date: <?= date('l, j F Y', strtotime($r['event_date'])) ?></p><?php endif ?>
<?= paras($r['message']) ?>
<form method="post" class="acts"><?= token_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="b" name="do" value="enquiry_read"><?= $r['is_read'] ? 'Mark as new' : 'Mark as done' ?></button><button class="b bad" name="do" value="enquiry_delete" data-sure="Press again to delete">Delete</button></form></li><?php endforeach ?></ul>
