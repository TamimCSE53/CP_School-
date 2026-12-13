<?php
/**
 * Shared HTML <head> partial.
 * Expects: $pageTitle, optional $pageDescription, $basePath, $pageCss, $isAuthPage.
 */
require_once __DIR__ . '/helpers.php';

$basePath = $basePath ?? '.';
$isAuth = $isAuthPage ?? false;
$titleText = $pageTitle ?? 'CP School';
$descText = $pageDescription ?? 'CP School — Learn Competitive Programming, C, C++ STL, Number Theory, Graph Theory, Trees, and Dynamic Programming.';

$versionedAsset = static function (string $relPath) use ($basePath): string {
    $full = __DIR__ . '/../' . ltrim($relPath, '/');
    $ver = file_exists($full) ? (string) filemtime($full) : '1';
    return asset_url($relPath, $basePath) . '?v=' . $ver;
};
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo e($descText); ?>">
    <title><?php echo e($titleText); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php if (!$isAuth): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <?php if ($isAuth): ?>
        <link rel="stylesheet" href="<?php echo e($versionedAsset('assets/css/auth.css')); ?>">
    <?php else: ?>
        <link rel="stylesheet" href="<?php echo e($versionedAsset('assets/css/main.css')); ?>">
        <?php if (!empty($pageCss)): ?>
            <link rel="stylesheet" href="<?php echo e($versionedAsset($pageCss)); ?>">
        <?php endif; ?>
        <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script defer src="<?php echo e($versionedAsset('assets/js/main.js')); ?>"></script>
    <?php endif; ?>
</head>
