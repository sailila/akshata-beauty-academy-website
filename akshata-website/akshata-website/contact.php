<?php
require __DIR__ . '/inc/boot.php';
$page = 'contact'; $title = 'Contact and booking';
$v = ['name' => '', 'phone' => '', 'interest' => '', 'event_date' => '', 'message' => ''];
$err = []; $sent = false;

$options = ['Services' => array_column(items('service'), 'name'), 'Courses' => array_column(items('course'), 'name')];
if (isset($_GET['for']) && ($it = item($_GET['for'])) && in_array($it['type'], ['service', 'course'], true)) $v['interest'] = $it['name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = mb_substr(isset($_POST[$k]) && is_string($_POST[$k]) ? trim($_POST[$k]) : '', 0, $k === 'message' ? 3000 : 150);
    if ($v['name'] === '') $err['name'] = 'Enter your name.';
    $digits = strlen(preg_replace('/\D/', '', $v['phone']));
    if ($digits < 8 || $digits > 15) $err['phone'] = 'Enter a phone number we can call, such as 98765 43210.';
    if ($v['event_date'] !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $v['event_date']);
        if (!$d || $d->format('Y-m-d') !== $v['event_date']) $err['event_date'] = 'Choose the date from the calendar.';
    }
    $bot = !empty($_POST['website']);   // hidden field that only spam robots fill in
    $ip = $_SERVER['REMOTE_ADDR'];
    if (!$err && !$bot && q('SELECT COUNT(*) FROM enquiries WHERE ip = ? AND created > ?', [$ip, time() - 3600])->fetchColumn() >= 8) {
        $err['form'] = 'You have sent several enquiries already. Please call us, or try again in an hour.';
    }
    if (!$err) {
        if (!$bot) {
            q('INSERT INTO enquiries (name, phone, interest, event_date, message, ip, created) VALUES (?,?,?,?,?,?,?)', [$v['name'], $v['phone'], $v['interest'], $v['event_date'], $v['message'], $ip, time()]);
            $to = setting('notify');
            if (filter_var($to, FILTER_VALIDATE_EMAIL) && function_exists('mail')) {
                @mail($to, 'New website enquiry', "Name: {$v['name']}\nPhone: {$v['phone']}\nInterested in: {$v['interest']}\nDate: {$v['event_date']}\n\n{$v['message']}\n", "Content-Type: text/plain; charset=UTF-8");
            }
        }
        $sent = true;
    }
}
require __DIR__ . '/inc/header.php';
$bad = function ($k) use ($err) { return isset($err[$k]) ? ' aria-invalid="true" aria-describedby="e-' . $k . '"' : ''; };
$msg = function ($k) use ($err) { return isset($err[$k]) ? '<span class="err" id="e-' . $k . '">' . e($err[$k]) . '</span>' : ''; };
?>
<section class="page-head"><div class="wrap"><h1>Book a date</h1><p class="lead">Tell us what you need and when. We will call or message you back.</p></div></section>
<div class="wrap contact">
  <div>
  <?php if ($sent): ?>
    <div class="done" role="status"><h2>Enquiry sent</h2><p>Thank you, <?= e($v['name']) ?>. We will contact you on <?= e($v['phone']) ?>.</p>
    <?php if ($wa = whatsapp_url("Hello, I am {$v['name']}. I just sent an enquiry on your website" . ($v['interest'] !== '' ? " about {$v['interest']}" : '') . ($v['event_date'] !== '' ? " for " . date('j F Y', strtotime($v['event_date'])) : '') . '.')): ?><p>Want a faster reply?</p><p><a class="btn" href="<?= e($wa) ?>" target="_blank" rel="noopener">Message us on WhatsApp</a></p><?php endif ?></div>
  <?php else: ?>
    <form method="post" action="contact.php" class="form">
      <?php if ($err): ?><p class="err" role="alert"><?= e(isset($err['form']) ? $err['form'] : 'Your enquiry was not sent. Check the marked fields.') ?></p><?php endif ?>
      <label>Your name<input name="name" autocomplete="name" required maxlength="150" value="<?= e($v['name']) ?>"<?= $bad('name') ?>><?= $msg('name') ?></label>
      <label>Phone number<input name="phone" type="tel" autocomplete="tel" required maxlength="30" value="<?= e($v['phone']) ?>"<?= $bad('phone') ?>><?= $msg('phone') ?></label>
      <label>What would you like?<select name="interest"><option value="">Choose one, if you know</option>
        <?php foreach ($options as $g => $names): if (!$names) continue; ?><optgroup label="<?= $g ?>"><?php foreach ($names as $n): ?><option<?= $n === $v['interest'] ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach ?></optgroup><?php endforeach ?></select></label>
      <label>Event date, if you have one<input name="event_date" type="date" min="<?= date('Y-m-d') ?>" value="<?= e($v['event_date']) ?>"<?= $bad('event_date') ?>><?= $msg('event_date') ?></label>
      <label>Anything else we should know<textarea name="message" rows="5" maxlength="3000"><?= e($v['message']) ?></textarea></label>
      <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
      <button class="btn">Send enquiry</button>
    </form>
  <?php endif ?>
  </div>
  <aside>
    <?php if (setting('phone') !== ''): ?><h2>Call</h2><p><a href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p><?php endif ?>
    <?php if (setting('email') !== ''): ?><h2>Email</h2><p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p><?php endif ?>
    <?php $map = web_url(setting('map_link')); if (setting('address') !== '' || $map): ?><h2>Studio</h2><?= paras(setting('address')) ?><?php if ($map): ?><p><a href="<?= e($map) ?>" target="_blank" rel="noopener">Open in Google Maps</a></p><?php endif ?><?php endif ?>
    <?php if (setting('hours') !== ''): ?><h2>Hours</h2><?= paras(setting('hours')) ?><?php endif ?>
  </aside>
</div>
<?php require __DIR__ . '/inc/footer.php';
