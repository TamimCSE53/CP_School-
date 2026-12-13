<?php
/**
 * Shared topic page renderer.
 * Expects $topicSlug to be defined before requiring this file.
 */
$basePath = '..';
$topics = require __DIR__ . '/../data/topics.php';

if (empty($topicSlug) || !isset($topics[$topicSlug])) {
    header('Location: ../home.php');
    exit();
}

$topic = $topics[$topicSlug];
$activePage = $topic['slug'];
$pageTitle = $topic['cardTitle'] . ' — CP School';
$pageDescription = $topic['cardSummary'];
$pageCss = 'assets/css/topic.css';

require_once __DIR__ . '/auth-guard.php';
?>
<!DOCTYPE html>
<html lang="en" data-base="..">
<?php require __DIR__ . '/head.php'; ?>
<body>
    <?php require __DIR__ . '/header.php'; ?>

    <main class="topic-page">
        <div class="container">
            <nav class="topic-breadcrumb" aria-label="Breadcrumb">
                <a href="../home.php">Home</a>
                <span aria-hidden="true">/</span>
                <span><?php echo e($topic['cardTitle']); ?></span>
            </nav>

            <section class="topic-hero">
                <div class="topic-hero__media">
                    <img src="<?php echo e(asset_url($topic['image'], $basePath)); ?>" alt="<?php echo e($topic['imageAlt']); ?>">
                </div>
                <div class="topic-hero__content">
                    <span class="topic-badge">Track <?php echo e($topic['trackLabel']); ?></span>
                    <h1><?php echo e($topic['title']); ?></h1>
                    <?php foreach ($topic['description'] as $paragraph): ?>
                        <p><?php echo $paragraph; ?></p>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="curriculum-block">
                <div class="curriculum-block__header">
                    <div>
                        <h2>Table of Contents</h2>
                        <p class="source-note"><?php echo e($topic['sourceNote']); ?></p>
                    </div>
                    <input type="search" class="lesson-filter" id="lesson-filter" placeholder="<?php echo e($topic['filterPlaceholder']); ?>" aria-label="Filter lessons">
                </div>

                <?php
                $sections = $topic['sections'];
                $useTwoCol = ($topic['columns'] ?? 1) === 2 && count($sections) > 1;
                ?>

                <?php if ($useTwoCol): ?>
                    <?php
                    $splitAt = (int) ceil(count($sections) / 2);
                    if (count($sections) === 4) {
                        $splitAt = 3; // Segment Tree + Fenwick + Trie on left, Binary Tree/BST on right
                    }
                    $leftSections = array_slice($sections, 0, $splitAt);
                    $rightSections = array_slice($sections, $splitAt);
                    ?>
                    <div class="lesson-two-col">
                        <div class="lesson-section">
                            <?php foreach ($leftSections as $idx => $sec): ?>
                                <h3<?php echo $idx > 0 ? ' class="mt-4"' : ''; ?>><?php echo e($sec['heading']); ?></h3>
                                <ol class="lesson-list">
                                    <?php foreach ($sec['lessons'] as $lesson): ?>
                                        <li>
                                            <a href="<?php echo e($lesson['url']); ?>" target="_blank" rel="noopener noreferrer">
                                                <?php echo e($lesson['title']); ?>
                                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endforeach; ?>
                        </div>
                        <div class="lesson-section">
                            <?php foreach ($rightSections as $idx => $sec): ?>
                                <h3<?php echo $idx > 0 ? ' class="mt-4"' : ''; ?>><?php echo e($sec['heading']); ?></h3>
                                <ol class="lesson-list">
                                    <?php foreach ($sec['lessons'] as $lesson): ?>
                                        <li>
                                            <a href="<?php echo e($lesson['url']); ?>" target="_blank" rel="noopener noreferrer">
                                                <?php echo e($lesson['title']); ?>
                                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($sections as $sec): ?>
                        <div class="lesson-section">
                            <h3><?php echo e($sec['heading']); ?></h3>
                            <ol class="lesson-list<?php echo ($topic['columns'] ?? 1) === 2 ? ' lesson-list--columns' : ''; ?>">
                                <?php foreach ($sec['lessons'] as $lesson): ?>
                                    <li>
                                        <a href="<?php echo e($lesson['url']); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php echo e($lesson['title']); ?>
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

            <nav class="topic-pager" aria-label="Topic navigation">
                <?php if ($topic['prev']): ?>
                    <a href="<?php echo e($topic['prev']['slug']); ?>.php" class="pager-btn">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Prev: <?php echo e($topic['prev']['label']); ?>
                    </a>
                <?php else: ?>
                    <a href="../home.php" class="pager-btn">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Home
                    </a>
                <?php endif; ?>

                <?php if ($topic['next']): ?>
                    <a href="<?php echo e($topic['next']['slug']); ?>.php" class="pager-btn pager-btn--next">
                        Next: <?php echo e($topic['next']['label']); ?> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                <?php else: ?>
                    <a href="../home.php" class="pager-btn pager-btn--next">
                        Back to Home <i class="fa-solid fa-house" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
