<?php
/* Admin panel. All changes arrive here as POST requests and are checked before anything is saved. */
require __DIR__ . '/auth.php';
$ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']);
if (!signed_in()) {
    if ($ajax) { http_response_code(401); exit('You have been signed out. Sign in again.'); }
    go('login.php');
}
$types = item_types();
$p = isset($_GET['p']) && is_string($_GET['p']) ? $_GET['p'] : 'home';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $back = 'index.php?' . http_build_query(array_filter(['p' => $p, 'type' => isset($_GET['type']) ? $_GET['type'] : '', 'id' => isset($_GET['id']) ? $_GET['id'] : ''], 'is_string'));
    if (!token_ok()) {
        $m = !$_POST && !empty($_SERVER['CONTENT_LENGTH']) ? 'That upload was larger than your hosting allows. Use fewer or smaller photos.' : 'Nothing was saved because the page was open too long. Try again.';
        if ($ajax) { http_response_code(400); exit($m); }
        flash($m, false); go($back);
    }
    $do = post('do'); $id = (int)post('id'); $it = $id ? item($id) : null;

    if ($do === 'signout') { $_SESSION = []; session_destroy(); go('login.php'); }

    if ($do === 'settings') {
        $problems = 0;
        foreach (setting_groups() as $fields) foreach ($fields as $k => $f) {
            if ($f[1] === 'image') {
                try {
                    if (has_file($k)) { $new = save_photo($_FILES[$k]); drop_photo(setting($k)); save_setting($k, $new); }
                    elseif (post('remove_' . $k)) { drop_photo(setting($k)); save_setting($k, ''); }
                } catch (RuntimeException $x) { $problems++; flash($f[0] . ': ' . $x->getMessage(), false); }
            } elseif (isset($_POST[$k])) save_setting($k, post($k));
        }
        flash($problems ? 'Your text was saved.' : 'Changes saved. They are live on your website.');
        go('index.php?p=content');
    }

    if ($do === 'item') {
        $type = post('type');
        if (!isset($types[$type]) || ($it && $it['type'] !== $type)) go('index.php');
        $data = [];
        foreach ($types[$type]['fields'] as $k => $f) $data[$k] = $f[1] === 'color' ? shade(post($k)) : post($k);
        $label = $data['name'] !== '' ? $data['name'] : $types[$type]['one'];
        $photo = $it ? $it['photo'] : '';
        try {
            if ($types[$type]['photo']) {
                if (has_file('photo')) { $new = save_photo($_FILES['photo']); drop_photo($photo); $photo = $new; }
                elseif (post('remove_photo')) { drop_photo($photo); $photo = ''; }
            }
            flash('Saved "' . $label . '".');
        } catch (RuntimeException $x) { flash('The text was saved, but not the photo. ' . $x->getMessage(), false); }
        $json = json_encode($data, JSON_UNESCAPED_UNICODE); $vis = post('visible') ? 1 : 0;
        if ($it) q('UPDATE items SET data = ?, photo = ?, visible = ? WHERE id = ?', [$json, $photo, $vis, $id]);
        else q('INSERT INTO items (type, data, photo, visible, sort) SELECT ?, ?, ?, ?, COALESCE(MAX(sort), 0) + 1 FROM items WHERE type = ?', [$type, $json, $photo, $vis, $type]);
        go('index.php?p=list&type=' . $type);
    }

    if ($do === 'upload') {   // gallery: the browser sends photos one at a time
        try {
            if (!has_file('photo')) throw new RuntimeException('Choose at least one photo.');
            $name = save_photo($_FILES['photo']);
            q('INSERT INTO items (type, data, photo, sort) SELECT ?, ?, ?, COALESCE(MIN(sort), 1) - 1 FROM items WHERE type = ?', ['photo', json_encode(['caption' => '', 'album' => post('album', 60)], JSON_UNESCAPED_UNICODE), $name, 'photo']);
            if ($ajax) exit('ok');
            flash('Photo added.');
        } catch (RuntimeException $x) {
            if ($ajax) { http_response_code(422); exit($x->getMessage()); }
            flash($x->getMessage(), false);
        }
        go('index.php?p=gallery');
    }

    if ($do === 'photo' && $it && $it['type'] === 'photo') {
        q('UPDATE items SET data = ? WHERE id = ?', [json_encode(['caption' => post('caption', 200), 'album' => post('album', 60)], JSON_UNESCAPED_UNICODE), $id]);
        flash('Photo details saved.');
        go('index.php?p=gallery#i' . $id);
    }

    if ($do === 'move' && $it) {
        $ids = array_column(items($it['type'], false), 'id');
        $a = array_search($it['id'], $ids); $b = $a + (post('dir') === 'up' ? -1 : 1);
        if (isset($ids[$b])) { $t = $ids[$a]; $ids[$a] = $ids[$b]; $ids[$b] = $t; }
        db()->beginTransaction();
        foreach ($ids as $n => $x) q('UPDATE items SET sort = ? WHERE id = ?', [$n + 1, $x]);
        db()->commit();
        go(($it['type'] === 'photo' ? 'index.php?p=gallery' : 'index.php?p=list&type=' . $it['type']) . '#i' . $id);
    }

    if ($do === 'delete' && $it) {
        q('DELETE FROM items WHERE id = ?', [$id]); drop_photo($it['photo']);
        flash($it['type'] === 'photo' ? 'Photo deleted.' : 'Deleted "' . $it['name'] . '".');
        go($it['type'] === 'photo' ? 'index.php?p=gallery' : 'index.php?p=list&type=' . $it['type']);
    }

    if ($do === 'enquiry_read') { q('UPDATE enquiries SET is_read = 1 - is_read WHERE id = ?', [$id]); go('index.php?p=enquiries'); }
    if ($do === 'enquiry_delete') { q('DELETE FROM enquiries WHERE id = ?', [$id]); flash('Enquiry deleted.'); go('index.php?p=enquiries'); }

    if ($do === 'password') {
        $row = admin_row(); $new = isset($_POST['new']) && is_string($_POST['new']) ? $_POST['new'] : '';
        if (too_many_attempts()) flash('Too many wrong attempts. Wait 15 minutes, then try again.', false);
        elseif (!password_verify(isset($_POST['current']) && is_string($_POST['current']) ? $_POST['current'] : '', $row['hash'])) { q('INSERT INTO attempts VALUES (?, ?)', [$_SERVER['REMOTE_ADDR'], time()]); flash('Your current password is wrong.', false); }
        elseif (strlen($new) < 10 || strlen($new) > 72) flash('Choose a new password with 10 to 72 characters.', false);
        elseif ($new !== (isset($_POST['again']) ? $_POST['again'] : '')) flash('The two new passwords do not match.', false);
        else { q('UPDATE admin SET hash = ? WHERE id = 1', [password_hash($new, PASSWORD_DEFAULT)]); sign_in(admin_row()); flash('Password changed. Other devices have been signed out.'); }
        go('index.php?p=password');
    }
    go($back);
}

$views = ['home', 'content', 'gallery', 'list', 'edit', 'enquiries', 'password'];
if (!in_array($p, $views, true)) $p = 'home';
$type = isset($_GET['type']) && is_string($_GET['type']) && isset($types[$_GET['type']]) ? $_GET['type'] : 'service';
$unread = (int)q('SELECT COUNT(*) FROM enquiries WHERE is_read = 0')->fetchColumn();
$menu = [
    ['index.php', 'Overview', $p === 'home'],
    ['index.php?p=enquiries', 'Enquiries' . ($unread ? " ($unread new)" : ''), $p === 'enquiries'],
    ['index.php?p=content', 'Text and contact details', $p === 'content'],
    ['index.php?p=gallery', 'Gallery photos', $p === 'gallery'],
];
foreach ($types as $k => $t) $menu[] = ['index.php?p=list&type=' . $k, $t['many'], in_array($p, ['list', 'edit'], true) && $type === $k];
$menu[] = ['index.php?p=password', 'Password', $p === 'password'];

admin_page_start('Admin'); ?>
<header class="bar"><b><?= e(setting('business_name')) ?></b><span><a href="../index.php" target="_blank" rel="noopener">View website</a>
<form method="post"><?= token_field() ?><button class="linkish" name="do" value="signout">Sign out</button></form></span></header>
<div class="shell"><nav aria-label="Admin"><?php foreach ($menu as $m): ?><a href="<?= e($m[0]) ?>"<?= $m[2] ? ' aria-current="page"' : '' ?>><?= e($m[1]) ?></a><?php endforeach ?></nav>
<main><?php admin_flash(); require __DIR__ . '/views/' . $p . '.php' ?></main></div>
<script src="../assets/admin.js?v=<?= filemtime(ROOT . '/assets/admin.js') ?>"></script></body></html>
