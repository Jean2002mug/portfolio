<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="theme-color" content="#f9f8f4">
  <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | Jean Michel Mugabe</title>
  <link rel="icon" href="assets/monogram.svg" type="image/svg+xml">
  <link rel="preload" href="assets/fonts/hedvig-letters-serif.woff2" as="font" type="font/woff2" crossorigin>
  <style><?php readfile(__DIR__ . '/../style.css'); ?></style>
</head>
<body id="top">
  <a class="skip" href="#main">Skip to content</a>
  <?php require __DIR__ . '/nav.php'; ?>
