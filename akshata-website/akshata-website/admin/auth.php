<?php
/* Sign-in, security checks and photo handling for the admin panel. */
require dirname(__DIR__) . '/inc/boot.php';

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
session_name('akshata_admin');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
ini_set('session.use_strict_mode', '1');
session_start();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function go($url) { header('Location: ' . $url); exit; }
function flash($text, $ok = true) { $_SESSION['flash'][] = [$text, $ok]; }
function token() {
    if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(24));
    return $_SESSION['token'];
}
function token_field() { return '<input type="hidden" name="token" value="' . e(token()) . '">'; }
function token_ok() { return isset($_POST['token']) && is_string($_POST['token']) && hash_equals(token(), $_POST['token']); }
function post($k, $max = 10000) { return mb_substr(isset($_POST[$k]) && is_string($_POST[$k]) ? trim($_POST[$k]) : '', 0, $max); }

function admin_row() { return q('SELECT * FROM admin WHERE id = 1')->fetch(); }

/** Changing the password signs out every other device, because the stored mark no longer matches. */
function sign_in($row) {
    session_regenerate_id(true);
    $_SESSION['admin'] = hash('sha256', $row['hash']);
}
function signed_in() {
    $row = admin_row();
    return $row && !empty($_SESSION['admin']) && hash_equals(hash('sha256', $row['hash']), $_SESSION['admin']);
}
function too_many_attempts() {
    q('DELETE FROM attempts WHERE at < ?', [time() - 900]);
    return q('SELECT COUNT(*) FROM attempts WHERE ip = ?', [$_SERVER['REMOTE_ADDR']])->fetchColumn() >= 6;
}

/**
 * Save one uploaded photo. Returns the new file name, or throws with a message for the user.
 * The photo is redrawn at a sensible size, which also removes hidden data such as GPS location.
 */
function save_photo(array $f) {
    if (is_array($f['error'])) throw new RuntimeException('Choose one photo at a time.');
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) throw new RuntimeException('This photo is larger than your hosting allows. Use a smaller copy.');
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) throw new RuntimeException('The photo did not finish uploading. Try again.');
    $info = @getimagesize($f['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($types[$info[2]])) throw new RuntimeException('This file type cannot be used. Upload a JPG, PNG or WebP photo.');
    if ($info[0] * $info[1] > 40000000) throw new RuntimeException('This photo has too many pixels. Use a copy under 40 megapixels.');
    if (!is_writable(UPLOADS)) throw new RuntimeException('The "uploads" folder is not writable. Set its permissions to 755 or 775 in your hosting File Manager.');
    $base = date('Ymd') . '-' . bin2hex(random_bytes(8));

    if (!function_exists('imagecreatetruecolor')) {
        $name = $base . '.' . $types[$info[2]];
        if (!move_uploaded_file($f['tmp_name'], UPLOADS . '/' . $name)) throw new RuntimeException('The photo could not be saved.');
        return $name;
    }
    $mem = $info[0] * $info[1] * 5 + 64000000;
    @ini_set('memory_limit', (string)max($mem * 2, 256000000));
    $src = @imagecreatefromstring(file_get_contents($f['tmp_name']));
    if (!$src) throw new RuntimeException('This photo could not be read. It may be damaged.');
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $x = @exif_read_data($f['tmp_name']);
        $turn = [3 => 180, 6 => -90, 8 => 90];
        if (!empty($x['Orientation']) && isset($turn[$x['Orientation']])) $src = imagerotate($src, $turn[$x['Orientation']], 0);
    }
    $w = imagesx($src); $h = imagesy($src);
    $k = min(1, 1800 / max($w, $h));
    $nw = max(1, (int)round($w * $k)); $nh = max(1, (int)round($h * $k));
    $dst = imagecreatetruecolor($nw, $nh);
    imagealphablending($dst, false); imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    if (function_exists('imagewebp')) { $name = $base . '.webp'; $ok = imagewebp($dst, UPLOADS . '/' . $name, 82); }
    elseif ($info[2] === IMAGETYPE_PNG) { $name = $base . '.png'; $ok = imagepng($dst, UPLOADS . '/' . $name); }
    else { $name = $base . '.jpg'; $ok = imagejpeg($dst, UPLOADS . '/' . $name, 84); }
    if (!$ok) throw new RuntimeException('The photo could not be saved. Your hosting storage may be full.');
    return $name;
}
function has_file($k) { return isset($_FILES[$k]) && $_FILES[$k]['error'] !== UPLOAD_ERR_NO_FILE; }
function drop_photo($name) { if ($name !== '' && basename($name) === $name && is_file(UPLOADS . '/' . $name)) @unlink(UPLOADS . '/' . $name); }

function admin_page_start($title) {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>' . e($title) . ' | Admin</title><link rel="icon" href="../assets/icon.svg"><link rel="stylesheet" href="../assets/admin.css?v=' . filemtime(ROOT . '/assets/admin.css') . '"></head><body>';
}
function admin_flash() {
    foreach (isset($_SESSION['flash']) ? $_SESSION['flash'] : [] as $m) echo '<p class="note ' . ($m[1] ? 'ok' : 'bad') . '" role="' . ($m[1] ? 'status' : 'alert') . '">' . e($m[0]) . '</p>';
    unset($_SESSION['flash']);
}
