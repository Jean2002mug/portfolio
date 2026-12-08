<?php
$title = 'Projects';
$description = 'Engineering notes, source code, and demos for Jean Michel Mugabe’s software projects and open-source work.';
$projects = require __DIR__ . '/includes/projects-data.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="wrap">
  <header class="page-intro"><p class="kicker"><span></span>Engineering portfolio</p><h1>Projects<span class="period">.</span></h1><p>Implementation notes, source code, and demos from my mobile, desktop, web, and data projects.</p><a class="line-link" href="ai.php">Find a project by skill</a></header>
  <div class="project-list">
    <?php foreach ($projects as $id => $project): ?>
      <article id="<?= $id ?>" class="project-entry">
        <?php require __DIR__ . '/includes/project-art.php'; ?>
        <div>
          <p class="meta"><?= $project['kind'] ?></p><h2><?= $project['title'] ?></h2>
          <p><?= $project['summary'] ?></p><p><?= $project['detail'] ?></p>
          <p class="stack"><?= $project['stack'] ?></p>
          <?php if ($project['links']): ?>
            <div class="resource-links">
              <?php foreach ($project['links'] as $label => $url): ?><a class="line-link" href="<?= $url ?>"><?= $label ?></a><?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
