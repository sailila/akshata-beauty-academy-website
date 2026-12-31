<?php /* One input. Expects $name, $val and $f = [label, type, ..., help]. */ $help = end($f); $removeName = 'remove_' . $name; ?>
<?php if ($f[1] === 'image'): ?><div class="field"><label for="f-<?= e($name) ?>"><?= e($f[0]) ?><?php if ($help): ?><small><?= e($help) ?></small><?php endif ?></label>
<div class="pic"><img data-preview="f-<?= e($name) ?>" alt=""<?= $val !== '' ? ' src="../' . e(photo_src($val)) . '"' : ' hidden' ?>>
<div><input id="f-<?= e($name) ?>" type="file" name="<?= e($name) ?>" accept="image/*" data-shrink><?php if ($val !== ''): ?><label class="check"><input type="checkbox" name="<?= e($removeName) ?>" value="1"> Remove this photo</label><?php endif ?></div></div></div>
<?php else: ?><label class="field"><?= e($f[0]) ?><?php if ($help): ?><small><?= e($help) ?></small><?php endif ?>
<?php if ($f[1] === 'textarea'): ?><textarea name="<?= e($name) ?>" rows="4"><?= e($val) ?></textarea>
<?php elseif ($f[1] === 'color'): ?><input type="color" name="<?= e($name) ?>" value="<?= e(shade($val)) ?>">
<?php else: ?><input type="text" name="<?= e($name) ?>" value="<?= e($val) ?>"<?= $name === 'name' || $name === 'business_name' || $name === 'hero_title' ? ' required' : '' ?>><?php endif ?></label><?php endif ?>
