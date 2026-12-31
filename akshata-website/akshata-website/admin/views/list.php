<?php $t = $types[$type]; $rows = items($type, false); ?>
<div class="head"><h1><?= e($t['many']) ?></h1><a class="b main" href="index.php?p=edit&amp;type=<?= $type ?>">Add a <?= e($t['one']) ?></a></div>
<p><?= e($t['help']) ?></p>
<?php if (!$rows): ?><p class="empty">Nothing here yet. Add your first <?= e($t['one']) ?> with the button above.</p><?php endif ?>
<ul class="rows"><?php foreach ($rows as $n => $r): ?><li id="i<?= $r['id'] ?>">
<?php if ($t['photo']): ?><?php if ($r['photo'] !== ''): ?><img src="../<?= e(photo_src($r['photo'])) ?>" alt=""><?php else: ?><span class="blank"<?= isset($r['shade']) ? ' style="background:' . e(shade($r['shade'])) . '"' : '' ?>></span><?php endif ?><?php endif ?>
<div class="grow"><b><?= e($r['name']) ?></b><?php if (!$r['visible']): ?> <em>Hidden</em><?php endif ?><br><?= e(mb_strimwidth($r['text'], 0, 90, '…')) ?></div>
<form method="post" action="index.php?p=list&amp;type=<?= $type ?>"><?= token_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="do" value="move">
<button class="b" name="dir" value="up" aria-label="Move <?= e($r['name']) ?> up"<?= $n === 0 ? ' disabled' : '' ?>>Up</button><button class="b" name="dir" value="down" aria-label="Move <?= e($r['name']) ?> down"<?= $n === count($rows) - 1 ? ' disabled' : '' ?>>Down</button>
<a class="b" href="index.php?p=edit&amp;type=<?= $type ?>&amp;id=<?= $r['id'] ?>" aria-label="Edit <?= e($r['name']) ?>">Edit</a></form></li><?php endforeach ?></ul>
