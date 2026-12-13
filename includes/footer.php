<?php
/**
 * Shared footer for authenticated CP School pages.
 */
$topics = $topics ?? require __DIR__ . '/../data/topics.php';
$basePath = $basePath ?? '.';
?>
<footer class="site-footer">
    <div class="container site-footer__inner">
        <a class="cp-brand" href="<?php echo e(asset_url('home.php', $basePath)); ?>">
            <span class="cp-logo-mark">&lt;/&gt;</span>
            <span class="cp-logo-text">CP <span>School</span></span>
        </a>
        <nav class="site-footer__links" aria-label="Footer navigation">
            <?php foreach ($topics as $t): ?>
                <a href="<?php echo e(asset_url('pages/' . $t['slug'] . '.php', $basePath)); ?>"><?php echo e($t['navLabel']); ?></a>
            <?php endforeach; ?>
            <a href="<?php echo e(asset_url('auth/logout.php', $basePath)); ?>">Log Out</a>
        </nav>
        <p class="site-footer__copy">&copy; 2026 CP School. Signed in as <?php echo $userName; ?>.</p>
    </div>
</footer>
