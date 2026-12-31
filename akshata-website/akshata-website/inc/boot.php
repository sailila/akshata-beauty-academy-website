<?php
/* Shared setup: database, starter content and helper functions. */
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Kolkata');

define('ROOT', dirname(__DIR__));
define('UPLOADS', ROOT . '/uploads');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/** Escape text and turn blank lines into paragraphs. */
function paras($s) {
    $out = '';
    foreach (preg_split('/\R{2,}/', trim((string)$s)) as $p) {
        if ($p !== '') $out .= '<p>' . nl2br(e($p)) . '</p>';
    }
    return $out;
}

function lines($s) {
    return array_values(array_filter(array_map('trim', preg_split('/\R/', (string)$s)), 'strlen'));
}

function fatal_page($message) {
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><title>Setup problem</title><body style="font:18px/1.6 sans-serif;max-width:38em;margin:4em auto;padding:0 1em"><h1>The website cannot start</h1><p>' . e($message) . '</p>';
    exit;
}

/* ---------- database ---------- */
function db() {
    static $pdo = null;
    if ($pdo) return $pdo;
    if (!extension_loaded('pdo_sqlite')) {
        fatal_page('The PHP extension "pdo_sqlite" is switched off. Turn it on in your hosting control panel under PHP extensions, then reload.');
    }
    $dir = ROOT . '/data';
    $pointer = $dir . '/db-name.php';
    if (!is_file($pointer)) {
        // The database gets a random file name so nobody can guess its address.
        $name = 'site-' . bin2hex(random_bytes(12)) . '.sqlite';
        $h = @fopen($pointer, 'x');
        if ($h) {
            fwrite($h, "<?php return '" . $name . "';\n");
            fclose($h);
        } elseif (!is_file($pointer)) {
            fatal_page('The "data" folder is not writable. In your hosting File Manager, set the permissions of the "data" and "uploads" folders to 755 (or 775), then reload.');
        }
    }
    $name = include $pointer;
    if (!is_string($name)) { usleep(200000); $name = include $pointer; }
    if (!is_string($name)) fatal_page('The website is still being set up. Reload this page in a moment.');
    $pdo = new PDO('sqlite:' . $dir . '/' . $name);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA busy_timeout = 5000');
    if ((int)$pdo->query('PRAGMA user_version')->fetchColumn() < 1) install($pdo);
    return $pdo;
}

function install(PDO $pdo) {
    $pdo->exec('BEGIN IMMEDIATE');
    if ((int)$pdo->query('PRAGMA user_version')->fetchColumn() >= 1) { $pdo->exec('COMMIT'); return; }
    $pdo->exec('CREATE TABLE settings (name TEXT PRIMARY KEY, value TEXT NOT NULL)');
    $pdo->exec('CREATE TABLE items (id INTEGER PRIMARY KEY AUTOINCREMENT, type TEXT NOT NULL, data TEXT NOT NULL, photo TEXT NOT NULL DEFAULT \'\', sort INTEGER NOT NULL DEFAULT 0, visible INTEGER NOT NULL DEFAULT 1)');
    $pdo->exec('CREATE TABLE enquiries (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, phone TEXT, interest TEXT, event_date TEXT, message TEXT, ip TEXT, created INTEGER, is_read INTEGER DEFAULT 0)');
    $pdo->exec('CREATE TABLE admin (id INTEGER PRIMARY KEY CHECK (id = 1), username TEXT NOT NULL, hash TEXT NOT NULL)');
    $pdo->exec('CREATE TABLE attempts (ip TEXT, at INTEGER)');
    $ins = $pdo->prepare('INSERT INTO items (type, data, sort) VALUES (?, ?, ?)');
    foreach (starter_items() as $type => $rows) {
        foreach ($rows as $i => $row) $ins->execute([$type, json_encode($row, JSON_UNESCAPED_UNICODE), $i + 1]);
    }
    $pdo->exec('PRAGMA user_version = 1');
    $pdo->exec('COMMIT');
}

function q($sql, array $args = []) {
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st;
}

/* ---------- content that the admin panel edits ---------- */
function setting_groups() {
    // name => [label, input type, starter value, help]
    return [
        'Business' => [
            'business_name' => ['Business name', 'text', 'Akshata Makeup Artist', ''],
            'tagline'       => ['Short description', 'text', 'Professional Makeup Artist & Beauty Academy', 'Shown in the browser tab, in Google results and in the footer.'],
            'logo'          => ['Logo', 'image', '', 'Optional. Replaces the business name at the top of each page.'],
        ],
        'Home page' => [
            'hero_title' => ['Main heading', 'text', 'Bridal makeup that still looks like you', ''],
            'hero_text'  => ['Text under the heading', 'textarea', 'Book Akshata for your wedding, your function or your shoot. Or join the academy and learn to do it yourself.', ''],
        ],
        'About' => [
            'about_title' => ['Heading', 'text', 'Meet Akshata', ''],
            'about_text'  => ['Your story', 'textarea', "Akshata is a professional makeup artist and the teacher behind the academy. She works with brides, families and photographers, and trains students who want to do the same.\n\nEvery booking starts with a conversation about your skin, your outfit and how you like to look, so there are no surprises on the day.", 'Leave a blank line between paragraphs.'],
            'about_photo' => ['Your photo', 'image', '', 'A portrait (taller than it is wide) looks best.'],
        ],
        'Academy' => [
            'academy_title' => ['Heading', 'text', 'Learn makeup from a working artist', ''],
            'academy_text'  => ['Introduction', 'textarea', 'Classes are practical. You watch a technique, then you practise it with Akshata beside you.', ''],
            'academy_photo' => ['Academy photo', 'image', '', 'A class or student work. Wide photos look best.'],
        ],
        'Contact' => [
            'phone'     => ['Phone number', 'text', '', 'Example: 98765 43210'],
            'whatsapp'  => ['WhatsApp number', 'text', '', 'Adds a WhatsApp button to every page.'],
            'email'     => ['Email shown on the website', 'text', '', ''],
            'address'   => ['Studio address', 'textarea', '', ''],
            'map_link'  => ['Google Maps link', 'text', '', 'In Google Maps, press Share, copy the link and paste it here.'],
            'hours'     => ['Opening hours', 'textarea', '', 'One line for each, such as: Mon to Sat, 10 am to 7 pm'],
            'instagram' => ['Instagram', 'text', '', 'Your username or the full link.'],
            'facebook'  => ['Facebook page link', 'text', '', ''],
            'youtube'   => ['YouTube channel link', 'text', '', ''],
            'notify'    => ['Email new enquiries to', 'text', '', 'Optional and never shown on the website. Enquiries are always saved in this panel too.'],
        ],
    ];
}

function item_types() {
    return [
        'service' => [
            'one' => 'service', 'many' => 'Services', 'photo' => true,
            'help' => 'These are also the shades in the makeup palette on your home page. The palette shows the first six.',
            'fields' => [
                'name'  => ['Name', 'text', ''],
                'text'  => ['Description', 'textarea', ''],
                'price' => ['Price', 'text', 'Example: From ₹5,000. Leave empty to show "Ask for price".'],
                'shade' => ['Palette shade', 'color', 'The colour of this service in the palette.'],
            ],
        ],
        'course' => [
            'one' => 'course', 'many' => 'Courses', 'photo' => true, 'help' => 'Shown on the Academy page and on the home page.',
            'fields' => [
                'name'     => ['Course name', 'text', ''],
                'text'     => ['Description', 'textarea', ''],
                'learn'    => ['What students learn', 'textarea', 'One topic on each line.'],
                'duration' => ['Duration', 'text', 'Example: 4 weeks'],
                'fee'      => ['Fee', 'text', 'Leave empty to show "Ask for fees".'],
            ],
        ],
        'review' => [
            'one' => 'review', 'many' => 'Reviews', 'photo' => false,
            'help' => 'Add words your real clients have sent you, with their permission. The section stays hidden until you add one.',
            'fields' => [
                'text' => ['What they said', 'textarea', ''],
                'name' => ['Client name', 'text', ''],
                'note' => ['Occasion', 'text', 'Example: Bridal makeup, November 2026'],
            ],
        ],
    ];
}

function starter_items() {
    return [
        'service' => [
            ['name' => 'Bridal makeup', 'text' => 'Your wedding day look, planned with you beforehand and made to last through the ceremony, the photos and the hugs.', 'price' => '', 'shade' => '#a3123a'],
            ['name' => 'Engagement and reception', 'text' => 'A dressier, evening-ready look matched to your outfit and jewellery.', 'price' => '', 'shade' => '#7b2a6b'],
            ['name' => 'Haldi and mehendi', 'text' => 'Light, fresh makeup that suits daylight, bright colours and a lot of dancing.', 'price' => '', 'shade' => '#eda51f'],
            ['name' => 'Party and family makeup', 'text' => 'For sisters, mothers, friends and guests. Group bookings are welcome.', 'price' => '', 'shade' => '#e0527c'],
            ['name' => 'Photoshoot makeup', 'text' => 'Camera-ready makeup for portfolios, pre-wedding shoots and brand work.', 'price' => '', 'shade' => '#b5653f'],
            ['name' => 'Hairstyling and draping', 'text' => 'Hair, saree and dupatta draping, on their own or with your makeup.', 'price' => '', 'shade' => '#5a3327'],
        ],
        'course' => [
            ['name' => 'Professional makeup course', 'text' => 'For beginners who want to work as makeup artists. Starts with the basics and builds up to full bridal looks.', 'learn' => "Skin preparation and hygiene\nMatching foundation to Indian skin tones\nEye makeup\nBridal and party looks", 'duration' => '', 'fee' => ''],
            ['name' => 'Bridal makeup course', 'text' => 'For artists who already know the basics and want to take on brides.', 'learn' => "Bridal looks from start to finish\nLong-lasting base\nWorking with outfit and jewellery\nPlanning a wedding morning", 'duration' => '', 'fee' => ''],
            ['name' => 'Self-makeup class', 'text' => 'Learn to do your own makeup for work, functions and festivals, using products you own.', 'learn' => "An everyday look\nA festive look\nChoosing the right shades", 'duration' => '', 'fee' => ''],
        ],
    ];
}

function setting($name) {
    static $all = null;
    if ($all === null) {
        $all = [];
        foreach (setting_groups() as $fields) foreach ($fields as $k => $f) $all[$k] = $f[2];
        foreach (q('SELECT name, value FROM settings') as $r) $all[$r['name']] = $r['value'];
    }
    return isset($all[$name]) ? $all[$name] : '';
}

function save_setting($name, $value) {
    q('INSERT OR REPLACE INTO settings (name, value) VALUES (?, ?)', [$name, $value]);
}

/** Items of one type, in the order chosen in the admin panel. */
function items($type, $onlyVisible = true) {
    $out = [];
    foreach (q('SELECT * FROM items WHERE type = ?' . ($onlyVisible ? ' AND visible = 1' : '') . ' ORDER BY sort, id', [$type]) as $r) $out[] = unpack_item($r);
    return $out;
}
function item($id) {
    $r = q('SELECT * FROM items WHERE id = ?', [(int)$id])->fetch();
    return $r ? unpack_item($r) : null;
}
function unpack_item($r) {
    $d = json_decode($r['data'], true);
    return $r + (is_array($d) ? $d : []) + ['name' => '', 'text' => '', 'price' => '', 'learn' => '', 'duration' => '', 'fee' => '', 'note' => '', 'caption' => '', 'album' => ''];
}

/* ---------- links ---------- */
function shade($s) { return preg_match('/^#[0-9a-f]{6}$/i', (string)$s) ? $s : '#a3123a'; }

function web_url($s, $base = '') {
    $s = trim((string)$s);
    if ($s === '') return '';
    if (preg_match('~^https?://~i', $s)) return $s;
    if ($base && preg_match('/^@?([\w.\-]+)$/', $s, $m) && stripos($s, '.com') === false) return $base . $m[1];
    return preg_match('~^[\w\-]+(\.[\w\-]+)+(/|$)~', $s) ? 'https://' . $s : '';
}

function whatsapp_url($text = '') {
    $n = ltrim(preg_replace('/\D/', '', setting('whatsapp')), '0');
    if ($n === '') return '';
    if (strlen($n) === 10) $n = '91' . $n;
    return 'https://wa.me/' . $n . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function photo_src($file) { return 'uploads/' . rawurlencode($file); }

/** A photo, or a makeup swatch in the given shade while there is no photo yet. */
function picture($file, $alt, $shade = '#a3123a', $lazy = true) {
    if ($file !== '') return '<img src="' . e(photo_src($file)) . '" alt="' . e($alt) . '"' . ($lazy ? ' loading="lazy"' : '') . '>';
    return '<span class="smear" style="--shade:' . e(shade($shade)) . '" aria-hidden="true"></span>';
}
