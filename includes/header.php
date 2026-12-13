<?php
/**
 * Shared navigation header for authenticated CP School pages.
 */
$topics = $topics ?? require __DIR__ . '/../data/topics.php';
$basePath = $basePath ?? '.';
$activeNav = $activePage ?? '';
$showNavSearch = $showSearch ?? false;
?>
<header class="site-header">
    <nav class="navbar navbar-expand-xl" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand cp-brand" href="<?php echo e(asset_url('home.php', $basePath)); ?>" aria-label="CP School Home">
                <span class="cp-logo-mark">&lt;/&gt;</span>
                <span class="cp-logo-text">CP <span>School</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-xl-auto">
                    <?php foreach ($topics as $t): ?>
                        <li class="nav-item">
                            <a class="nav-link<?php echo $activeNav === $t['slug'] ? ' active' : ''; ?>" href="<?php echo e(asset_url('pages/' . $t['slug'] . '.php', $basePath)); ?>">
                                <?php echo e($t['navLabel']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="nav-tools">
                    <?php if ($showNavSearch): ?>
                        <form class="nav-search" role="search" id="global-search-form">
                            <input type="search" id="global-search-input" placeholder="Search topic or algorithm..." aria-label="Search topics and algorithms">
                            <button type="submit" aria-label="Search"><i class="fas fa-search" aria-hidden="true"></i></button>
                        </form>
                    <?php endif; ?>

                    <div class="nav-auth">
                        <span class="user-pill" title="Logged in as <?php echo $userName; ?>">
                            <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                            <span class="user-pill__name"><?php echo $userName; ?></span>
                        </span>
                        <a class="btn-outline-cp" href="<?php echo e(asset_url('auth/logout.php', $basePath)); ?>">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                            <span>Log Out</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
