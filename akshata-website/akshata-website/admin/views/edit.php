<?php $t = $types[$type]; $r = isset($_GET['id']) ? item($_GET['id']) : null; if ($r && $r['type'] !== $type) $r = null; ?>
<p><a href="index.php?p=list&amp;type=<?= $type ?>">Back to <?= e(strtolower($t['many'])) ?></a></p>
<h1><?= $r ? 'Edit ' : 'Add a ' ?><?= e($t['one']) ?></h1>
<form method="post" enctype="multipart/form-data" class="fields" action="index.php?p=list&amp;type=<?= $type ?>"><?= token_field() ?><input type="hidden" name="type" value="<?= $type ?>"><input type="hidden" name="id" value="<?= $r ? $r['id'] : '' ?>">
<fieldset><?php foreach ($t['fields'] as $name => $f) { $val = $r && isset($r[$name]) ? $r[$name] : ''; include __DIR__ . '/field.php'; }
if ($t['photo']) { $name = 'photo'; $f = ['Photo', 'image', 'Large phone photos are made smaller for you.']; $val = $r ? $r['photo'] : ''; include __DIR__ . '/field.php'; } ?>
<label class="check"><input type="checkbox" name="visible" value="1"<?= !$r || $r['visible'] ? ' checked' : '' ?>> Show on the website</label></fieldset>
<div class="save"><button class="b main" name="do" value="item">Save <?= e($t['one']) ?></button></div></form>
<?php if ($r): ?><form method="post" action="index.php?p=list&amp;type=<?= $type ?>" class="danger"><?= token_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="b bad" name="do" value="delete" data-sure="Press again to delete">Delete this <?= e($t['one']) ?></button></form><?php endif ?>
