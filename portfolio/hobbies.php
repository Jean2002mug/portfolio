<?php
// Edit these lists to add new albums, documentaries, or books later.
$music = [
    [
        'category' => 'Gospel & worship',
        'title' => 'Intashyo',
        'detail' => 'Israel Mbonyi',
        'image' => 'intashyo.webp',
        'alt' => 'Intashyo album artwork',
    ],
    [
        'category' => 'Asian pop',
        'title' => 'Five In Black',
        'detail' => 'Tohoshinki',
        'image' => 'tohoshinki.webp',
        'alt' => 'Tohoshinki album artwork',
    ],
    [
        'category' => 'Japanese pop',
        'title' => 'HELP EVER HURT NEVER',
        'detail' => 'Fujii Kaze',
        'image' => 'music-discovery.webp',
        'alt' => 'Black and white portrait artwork',
    ],
];
$documentaries = [
    [
        'title' => 'Java: The Documentary',
        'category' => 'Programming',
        'image' => 'java-documentary.webp',
        'alt' => 'Java The Documentary promotional image',
    ],
    [
        'title' => 'The Story of VS Code',
        'category' => 'Developer tools',
        'image' => 'vscode-documentary.webp',
        'alt' => 'The Story of VS Code promotional image',
    ],
    [
        'title' => 'AlphaGo',
        'category' => 'Artificial intelligence',
        'image' => 'alphago-documentary.webp',
        'alt' => 'AlphaGo documentary poster',
    ],
];
$books = [
    [
        'title' => 'Computer Networking: A Top-Down Approach',
        'edition' => '8th edition',
        'category' => 'Computing',
        'image' => 'computer-networking.webp',
        'alt' => 'Computer Networking: A Top-Down Approach book cover',
    ],
    [
        'title' => 'Operating System Concepts',
        'edition' => '10th edition',
        'category' => 'Computing',
        'image' => 'operating-system-concepts.webp',
        'alt' => 'Operating System Concepts book cover',
    ],
    [
        'title' => 'Introduction to Latin',
        'edition' => '2nd edition',
        'category' => 'Languages',
        'image' => 'introduction-latin.webp',
        'alt' => 'Introduction to Latin book cover',
    ],
    [
        'title' => 'Objects First with Java',
        'edition' => '6th edition · Global edition',
        'category' => 'Computing',
        'image' => 'objects-first-java.webp',
        'alt' => 'Objects First with Java book cover',
    ],
    [
        'title' => 'The Study of Language',
        'edition' => '7th edition',
        'category' => 'Languages',
        'image' => 'study-language.webp',
        'alt' => 'The Study of Language book cover',
    ],
];
function hobbyEscape(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$title = 'Hobbies';
$description = 'Albums, documentaries, books, and drumming from Jean Michel Mugabe’s life outside software.';
require __DIR__ . '/includes/header.php';
?>
<main id="main" class="wrap">
  <header class="page-intro"><p class="kicker"><span></span>Outside work</p><h1>Hobbies<span class="period">.</span></h1><p>I play drums, listen to music, and read about computing and languages. These are a few records, films, and books from my collection.</p>
    <nav class="resource-links" aria-label="Hobby sections"><a class="line-link" href="#music">Music</a><a class="line-link" href="#documentaries">Documentaries</a><a class="line-link" href="#reading">Books</a><a class="line-link" href="#drumming">Drumming</a></nav>
  </header>
  <?php foreach (['music' => ['Music', $music], 'documentaries' => ['Documentaries', $documentaries], 'reading' => ['Books', $books]] as $id => [$heading, $items]): ?>
    <section id="<?= $id ?>" class="collection"><h2><?= $heading ?></h2><div class="shelf">
      <?php foreach ($items as $item): ?><article><div class="shelf-art"><img src="assets/images/hobbies/<?= hobbyEscape($item['image']) ?>" alt="<?= hobbyEscape($item['alt']) ?>" loading="lazy"></div><p class="meta"><?= hobbyEscape($item['category']) ?></p><h3><?= hobbyEscape($item['title']) ?></h3><?php if (isset($item['detail']) || isset($item['edition'])): ?><p><?= hobbyEscape($item['detail'] ?? $item['edition']) ?></p><?php endif; ?></article><?php endforeach; ?>
    </div></section>
  <?php endforeach; ?>
  <section id="drumming" class="resume-section"><h2>Drumming</h2><p>Playing drums is how I spend time with music away from a screen.</p></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
