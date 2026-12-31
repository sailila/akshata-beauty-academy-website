<?php
require __DIR__ . '/auth.php';
if (signed_in()) go('index.php');
$row = admin_row();
$error = ''; $user = post('username', 60);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    if (!token_ok()) $error = 'This page was open too long. Try again.';
    elseif (!$row) {                                   // first visit: create the admin account
        if (strlen($user) < 3) $error = 'Choose a username with at least 3 characters.';
        elseif (strlen($pass) < 10) $error = 'Choose a password with at least 10 characters.';
        elseif (strlen($pass) > 72) $error = 'Choose a password with at most 72 characters.';
        elseif ($pass !== (isset($_POST['again']) ? $_POST['again'] : '')) $error = 'The two passwords do not match.';
        else {
            q('INSERT OR IGNORE INTO admin (id, username, hash) VALUES (1, ?, ?)', [$user, password_hash($pass, PASSWORD_DEFAULT)]);
            $row = admin_row();
            if ($row['username'] === $user && password_verify($pass, $row['hash'])) { sign_in($row); flash('Your admin account is ready. Start with "Text and contact details", then add your photos.'); go('index.php'); }
            $error = 'An account was already created. Sign in with it.';
        }
    } elseif (too_many_attempts()) $error = 'Too many wrong attempts. Wait 15 minutes, then try again.';
    else {
        $ok = password_verify($pass, $row['hash']);
        if ($ok && hash_equals(mb_strtolower($row['username']), mb_strtolower($user))) {
            q('DELETE FROM attempts WHERE ip = ?', [$_SERVER['REMOTE_ADDR']]);
            sign_in($row); go('index.php');
        }
        q('INSERT INTO attempts VALUES (?, ?)', [$_SERVER['REMOTE_ADDR'], time()]);
        $error = 'The username or password is wrong.';
    }
}
admin_page_start($row ? 'Sign in' : 'Create your account'); ?>
<main class="gate"><h1><?= $row ? 'Sign in' : 'Create your admin account' ?></h1>
<?php if (!$row): ?><p>You only do this once. Write the password down somewhere safe.</p><?php endif ?>
<?php admin_flash(); if ($error): ?><p class="note bad" role="alert"><?= e($error) ?></p><?php endif ?>
<form method="post"><?= token_field() ?>
<label>Username<input name="username" autocomplete="username" required value="<?= e($user) ?>"></label>
<label>Password<?php if (!$row): ?><small>At least 10 characters</small><?php endif ?><input type="password" name="password" required autocomplete="<?= $row ? 'current' : 'new' ?>-password"></label>
<?php if (!$row): ?><label>Password again<input type="password" name="again" required autocomplete="new-password"></label><?php endif ?>
<button class="b main"><?= $row ? 'Sign in' : 'Create account' ?></button></form>
<p><a href="../index.php">Back to the website</a></p></main></body></html>
