<?php
$title = 'Software Developer';
$description = 'Jean Michel Mugabe’s software portfolio, featuring an aircraft separation simulator, a Java sight-reading app, and a gravity calculator.';
$projects = require __DIR__ . '/includes/projects-data.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
  <section class="wrap hero" aria-labelledby="name">
    <div class="hero-copy">
      <p class="kicker"><span></span>Software developer</p>
      <h1 id="name">Jean Michel<br>Mugabe<span class="period">.</span></h1>
      <p class="hero-lead">I build software for music practice, scientific computing, and the web. I studied computer science and astronomy at Mount Allison University.</p>
      <div class="actions"><a class="button" href="projects.php">View projects</a><a class="button secondary" href="about.php">About me</a></div>
    </div>
    <div class="portrait-block">
      <div class="portrait-frame"><img src="assets/images/jean-michel.jpg" alt="Jean Michel Mugabe" width="850" height="850" fetchpriority="high"></div>
      <div class="portrait-links"><a href="https://github.com/Jean2002mug"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 .9a11.1 11.1 0 0 0-3.5 21.6c.55.1.76-.24.76-.54v-2.08c-3.09.67-3.74-1.31-3.74-1.31-.51-1.28-1.24-1.62-1.24-1.62-1.01-.69.08-.68.08-.68 1.12.08 1.7 1.15 1.7 1.15.99 1.69 2.59 1.2 3.22.92.1-.72.39-1.2.71-1.48-2.47-.28-5.06-1.23-5.06-5.48 0-1.21.43-2.2 1.14-2.98-.11-.28-.49-1.42.11-2.95 0 0 .93-.3 3.05 1.14a10.6 10.6 0 0 1 5.54 0c2.12-1.44 3.05-1.14 3.05-1.14.6 1.53.22 2.67.11 2.95.71.78 1.14 1.77 1.14 2.98 0 4.26-2.6 5.2-5.08 5.48.4.34.75 1.02.75 2.06v3.04c0 .3.2.65.76.54A11.1 11.1 0 0 0 12 .9Z"/></svg>GitHub</a><span></span><a href="https://www.linkedin.com/in/jean-mugabe-403383257"><b aria-hidden="true">in</b>LinkedIn</a></div>
    </div>
  </section>
  <section class="work-band">
    <div class="wrap">
      <div class="section-head"><h2>Selected projects<span class="period">.</span></h2><a class="line-link" href="projects.php">All projects</a></div>
      <div class="selected">
        <?php foreach (array_slice($projects, 0, 3) as $id => $project): ?>
          <article><a class="work-link" href="projects.php#<?= $id ?>">
            <?php require __DIR__ . '/includes/project-art.php'; ?>
            <p class="meta"><?= $project['kind'] ?></p><h3><?= $project['title'] ?></h3>
          </a><p><?= $project['summary'] ?></p></article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <div class="wrap matcher-strip"><div><h2>Looking for a particular skill?</h2><p>Match a technology or job description to examples of my work.</p></div><a class="button secondary" href="ai.php">Open project matcher</a></div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
