<?php $rows = items('photo', false); $albums = array_unique(array_merge(['Bridal', 'Engagement', 'Haldi and mehendi', 'Party', 'Student work'], array_filter(array_column($rows, 'album'), 'strlen'))); ?>
<h1>Gallery photos</h1>
<datalist id="albums"><?php foreach ($albums as $a): ?><option value="<?= e($a) ?>"><?php endforeach ?></datalist>
<form method="post" enctype="multipart/form-data" class="fields" data-upload><?= token_field() ?><input type="hidden" name="do" value="upload">
<fieldset><legend>Add photos</legend>
<label class="field">Photos<small>You can choose many at once. JPG, PNG or WebP. Please post clients' faces only with their permission.</small><input type="file" name="photo" accept="image/*" multiple required></label>
<label class="field">Album<small>Optional. Visitors can filter the gallery by album. Pick one or type your own.</small><input type="text" name="album" list="albums" maxlength="60"></label>
<button class="b main">Upload photos</button><div class="progress" role="status"></div></fieldset></form>
<h2><?= count($rows) ?> <?= count($rows) === 1 ? 'photo' : 'photos' ?></h2>
<?php if ($rows): ?><p>The first seven also appear on your home page.</p><?php endif ?>
<ul class="photos"><?php foreach ($rows as $n => $r): ?><li id="i<?= $r['id'] ?>"><img src="../<?= e(photo_src($r['photo'])) ?>" alt="<?= e($r['caption']) ?>" loading="lazy">
<form method="post"><?= token_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
<label>Caption<input type="text" name="caption" maxlength="200" value="<?= e($r['caption']) ?>"></label><label>Album<input type="text" name="album" list="albums" maxlength="60" value="<?= e($r['album']) ?>"></label>
<div class="acts"><button class="b main" name="do" value="photo">Save</button><button class="b bad" name="do" value="delete" data-sure="Press again">Delete</button></div></form>
<form method="post" class="acts"><?= token_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="do" value="move"><button class="b" name="dir" value="up"<?= $n === 0 ? ' disabled' : '' ?>>Earlier</button><button class="b" name="dir" value="down"<?= $n === count($rows) - 1 ? ' disabled' : '' ?>>Later</button></form></li><?php endforeach ?></ul>
