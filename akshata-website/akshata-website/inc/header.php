<?php /* Expects $page and $title. */
$name = setting('business_name');
$full = $title === '' ? $name . ' | ' . setting('tagline') : $title . ' | ' . $name;
$nav = ['index' => 'Home', 'services' => 'Services', 'academy' => 'Academy', 'gallery' => 'Gallery'];
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full) ?></title>
<meta name="description" content="<?= e(setting('tagline') . '. ' . setting('hero_text')) ?>">
<meta property="og:title" content="<?= e($full) ?>">
<meta property="og:description" content="<?= e(setting('hero_text')) ?>">
<meta name="theme-color" content="#f3bfcb">
<link rel="icon" href="assets/icon.svg" type="image/svg+xml">
<link rel="preload" href="assets/fonts/rozha-one-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/style.css?v=<?= filemtime(ROOT . '/assets/style.css') ?>">
</head>
<body class="page-<?= e($page) ?>">
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <div class="wrap top-in">
    <a class="brand" href="index.php"><?php if (setting('logo') !== ''): ?><img src="<?= e(photo_src(setting('logo'))) ?>" alt="<?= e($name) ?>"><?php else: ?><?= e($name) ?><?php endif ?></a>
    <button class="menu" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
    <nav id="nav" aria-label="Main">
      <?php foreach ($nav as $k => $label): ?><a href="<?= $k ?>.php"<?= $k === $page ? ' aria-current="page"' : '' ?>><?= $label ?></a><?php endforeach ?>
      <a class="btn" href="contact.php"<?= $page === 'contact' ? ' aria-current="page"' : '' ?>>Book a date</a>
    </nav>
  </div>
</header>
<main id="main">
