<?php if ($id === 'sightreading'): ?>
  <div class="work-art score-art" aria-hidden="true"><div class="score-sheet"><span>Sightreading practice</span><div class="score-crop"><img src="assets/images/sightreading.jpg" alt="" loading="lazy" width="1493" height="776"></div></div></div>
<?php elseif ($id === 'gravity'): ?>
  <div class="work-art gravity-art" aria-hidden="true"><span class="equation">F = G <span>m₁m₂</span> / r²</span><div class="orbits"><i></i><i></i><i></i><b></b></div></div>
<?php elseif ($id === 'csv-parser'): ?>
  <div class="work-art parser-art" aria-hidden="true"><div class="code-paper"><span class="code-file">csv.h</span><pre><b>typedef struct</b> record_t {
   <em>int</em> num_fields;
   <em>int</em> *field_lengths;
   <em>char</em> **fields;
} record_t;</pre></div></div>
<?php elseif (!empty($project['image'])): ?>
  <div class="work-art other-art art-<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>">
    <img src="assets/images/<?= rawurlencode($project['image']) ?>" alt="" loading="lazy">
  </div>
<?php elseif ($id === 'matoslog'): ?>
  <div class="work-art log-art" aria-hidden="true">
    <div class="log-sheet"><span>Workout log</span><strong>Back squat</strong>
      <div>Set 01 <b>40 kg × 8</b></div><div>Set 02 <b>40 kg × 8</b></div>
    </div>
  </div>
<?php else: ?>
  <div class="work-art type-art" aria-hidden="true">
    <div><span><?= htmlspecialchars($project['kind'], ENT_QUOTES, 'UTF-8') ?></span>
      <strong><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></strong>
    </div>
  </div>
<?php endif; ?>
