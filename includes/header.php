<?php
require_once __DIR__ . '/data.php';

$pageTitle = $pageTitle ?? 'Portfolyo';
$activePage = $activePage ?? 'home';
$navItems = [
    'home' => ['label' => 'Ana Sayfa', 'url' => 'index.php'],
    'projects' => ['label' => 'Yaptıklarım', 'url' => 'projects.php'],
    'skills' => ['label' => 'Yeteneklerim', 'url' => 'skills.php'],
    'about' => ['label' => 'Ben Kimim', 'url' => 'about.php'],
    'contact' => ['label' => 'Bana Ulaş', 'url' => 'contact.php'],
];
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo e($profile['name']); ?> portfolyo sitesi">
    <title><?php echo e($pageTitle); ?> | <?php echo e($profile['name']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Ana sayfa">
            <span><?php echo e($profile['name']); ?></span>
        </a>
        <nav class="nav" aria-label="Ana navigasyon">
            <?php foreach ($navItems as $key => $item): ?>
                <a class="<?php echo $activePage === $key ? 'active' : ''; ?>" href="<?php echo e($item['url']); ?>">
                    <?php echo e($item['label']); ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>
