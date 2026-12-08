<?php
$title = 'Project Matcher';
$description = 'Find examples of Jean Michel Mugabe’s work by skill or job description using local semantic or keyword matching.';
$projects = require __DIR__ . '/includes/projects-data.php';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="wrap">
  <header class="page-intro"><p class="kicker"><span></span>Portfolio tool</p><h1>Project matcher<span class="period">.</span></h1><p>Enter a few skills or paste a job description to find relevant projects. Your text stays in your browser.</p></header>
  <div class="tool-layout">
    <section aria-label="Match projects">
      <form id="ai-form">
        <fieldset><legend>Search mode</legend><div class="radio-row"><label><input type="radio" name="mode" value="explore" checked> Explore projects</label><label><input type="radio" name="mode" value="match"> Match a job description</label></div></fieldset>
        <label class="field-label" for="ai-question">Skills, interests, or job description</label>
        <textarea id="ai-question" name="question" rows="5" minlength="8" maxlength="4000" required aria-describedby="ai-hint" placeholder="For example, Java desktop applications with MIDI input"></textarea>
        <p class="hint" id="ai-hint">The semantic matcher downloads a language model on first use. Keyword matching works immediately.</p>
        <div class="actions"><button class="button" type="submit" id="ai-submit">Find matching projects</button><button class="button secondary" type="button" id="ai-basic">Quick keyword match</button></div>
      </form>
      <noscript><p>The matcher requires JavaScript. <a href="projects.php">Browse the project notes</a>.</p></noscript>
      <p id="ai-status" class="hint" role="status" aria-live="polite"></p>
    </section>
    <aside><h2>Try an example</h2>
      <div class="examples"><button class="ai-example" type="button" data-mode="explore" data-question="Java desktop applications with user interfaces, music and automated testing">Java and music</button><button class="ai-example" type="button" data-mode="explore" data-question="Scientific Python applications, astronomy, physics and REST APIs">Astronomy and Python</button><button class="ai-example" type="button" data-mode="match" data-question="Junior software developer role requiring PHP, SQL, debugging, Git and backend development">Junior developer role</button></div>
      <p class="hint">Semantic matching uses Transformers.js and a model from Hugging Face to compare your text with my project descriptions.</p>
    </aside>
  </div>
  <section id="ai-result" aria-labelledby="ai-result-title" hidden><h2 id="ai-result-title">Recommended work</h2><p id="ai-method"></p><div id="ai-results-grid"></div>
    <div class="resource-links"><a class="line-link" href="projects.php">All project notes</a><a class="line-link" href="about.php">Experience and background</a></div>
  </section>
</main>
<script type="application/json" id="project-catalog"><?= json_encode($projects, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
<script type="module" src="assets/js/ai.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
