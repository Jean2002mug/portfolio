<?php
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$links = ['index.php' => 'Home', 'projects.php' => 'Projects', 'about.php' => 'About', 'ai.php' => 'Project matcher', 'hobbies.php' => 'Hobbies', 'contact.php' => 'Contact'];
?>
<header class="masthead">
  <div class="wrap nav-inner">
    <a class="brand" href="index.php"><span class="monogram" aria-hidden="true">JM</span>Jean Michel Mugabe</a>
    <button class="menu-toggle" type="button" hidden aria-expanded="false" aria-controls="main-nav">Menu</button>
    <nav id="main-nav" aria-label="Main navigation">
      <?php foreach ($links as $url => $label): ?>
        <a href="<?= $url ?>" <?= $currentPage === $url ? 'aria-current="page"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<script><?php readfile(__DIR__ . '/../assets/js/menu.js'); ?></script>
