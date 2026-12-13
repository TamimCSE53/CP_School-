<?php
$basePath = '.';
$activePage = 'home';
$showSearch = true;
$pageCss = 'assets/css/home.css';
require_once __DIR__ . '/includes/auth-guard.php';

$topics = require __DIR__ . '/data/topics.php';
$pageTitle = $userName . ' | CP School';

$searchIndex = [];
foreach ($topics as $t) {
    foreach ($t['sections'] as $sec) {
        foreach ($sec['lessons'] as $lesson) {
            $searchIndex[] = [
                'topic' => $t['cardTitle'],
                'title' => $lesson['title'],
                'section' => $sec['heading'],
                'url' => 'pages/' . $t['slug'] . '.php',
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-base=".">
<?php require __DIR__ . '/includes/head.php'; ?>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main>
        <section class="hero-carousel-section">
            <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active hero-slide">
                        <img src="assets/images/hero/slide-1.jpg" class="d-block w-100 hero-slide__img" alt="Competitive programming workspace">
                    </div>
                    <div class="carousel-item hero-slide">
                        <img src="assets/images/hero/slide-2.jpg" class="d-block w-100 hero-slide__img" alt="Algorithm study desk">
                    </div>
                    <div class="carousel-item hero-slide">
                        <img src="assets/images/hero/slide-3.jpg" class="d-block w-100 hero-slide__img" alt="Developers collaborating">
                    </div>
                </div>
                <div class="hero-overlay">
                    <div class="container hero-overlay__content">
                        <span class="hero-badge"><i class="fa-solid fa-terminal" aria-hidden="true"></i> Welcome back, <?php echo $userName; ?></span>
                        <h1>CP Learning &amp;<br><span>Algorithm Mastery</span></h1>
                        <p>CP School, a place of learning and delight, where algorithms and code take flight. Master C, C++ STL, Number Theory, Graph Theory, Trees, and Dynamic Programming.</p>
                        <div class="hero-cta">
                            <a href="#curriculum" class="btn-cp-primary">Explore Curriculum <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                            <a href="pages/cpp.php" class="btn-cp-ghost">Start C++ STL</a>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev" aria-label="Previous slide">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next" aria-label="Next slide">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </section>

        <section class="container search-results-section" id="search-results-section" hidden>
            <div class="search-results-header">
                <h2>Search Results</h2>
                <button type="button" class="btn-clear-search" id="clear-search">Clear</button>
            </div>
            <div class="search-results-grid" id="search-results-grid"></div>
        </section>

        <section class="curriculum-section" id="curriculum">
            <div class="container">
                <div class="section-heading">
                    <span class="section-eyebrow">STRUCTURED ROADMAP</span>
                    <h2>Core Competitive Programming Tracks</h2>
                    <p>Select a module below to read concepts and follow curated video lectures.</p>
                </div>

                <div class="topics-grid">
                    <?php foreach ($topics as $t): ?>
                        <a class="topic-card" href="<?php echo e('pages/' . $t['slug'] . '.php'); ?>">
                            <div class="topic-card__thumb">
                                <img src="<?php echo e($t['image']); ?>" alt="<?php echo e($t['imageAlt']); ?>" loading="lazy">
                            </div>
                            <div class="topic-card__body">
                                <span class="topic-tag"><?php echo e($t['trackLabel']); ?></span>
                                <h3><?php echo e($t['cardTitle']); ?></h3>
                                <p><?php echo e($t['cardSummary']); ?></p>
                                <span class="topic-meta"><?php echo e($t['meta']); ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <script id="curriculum-index" type="application/json"><?php echo json_encode($searchIndex, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
