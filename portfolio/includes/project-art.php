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
<?php else: ?>
  <?php $art = ['pytest' => 'pytest.png', 'publishing' => 'AP data.webp', 'attendify' => 'Attendify_forum_logo.jpg']; ?>
  <div class="work-art other-art art-<?= $id ?>"><img src="assets/images/<?= $art[$id] ?>" alt="" loading="lazy"></div>
<?php endif; ?>
