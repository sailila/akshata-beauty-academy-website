<h1>Text and contact details</h1>
<p>Empty contact fields stay hidden on the website.</p>
<form method="post" enctype="multipart/form-data" class="fields"><?= token_field() ?>
<?php foreach (setting_groups() as $g => $fields): ?><fieldset id="<?= e(str_replace(' ', '-', $g)) ?>"><legend><?= e($g) ?></legend>
<?php foreach ($fields as $k => $f) { $val = setting($k); $name = $k; include __DIR__ . '/field.php'; } ?></fieldset><?php endforeach ?>
<div class="save"><button class="b main" name="do" value="settings">Save changes</button></div></form>
