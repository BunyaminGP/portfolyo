<?php
$pageTitle = 'Ana Sayfa';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero" aria-label="Giriş">
        <div class="hero-media" aria-hidden="true"></div>
        <div class="hero-inner">
            <p class="eyebrow"><?php echo e($profile['location']); ?></p>
            <h1><?php echo e($profile['name']); ?></h1>
            <p class="role"><?php echo e($profile['role']); ?></p>
            <p class="hero-copy"><?php echo e($profile['summary']); ?></p>
            <div class="hero-actions">
                <a class="button primary" href="projects.php">Projeleri gör</a>
                <a class="button secondary" href="<?php echo e($profile['github']); ?>" target="_blank" rel="noreferrer">GitHub</a>
            </div>
        </div>
    </section>

    <section class="section-shell section-block">
        <div class="section-heading">
            <p class="eyebrow">Portfolyo</p>
            <h2>Öğrendiklerimi ve denediklerimi burada parça parça topluyorum.</h2>
        </div>
        <div class="link-card-grid">
            <a class="link-card" href="projects.php">
                <span>01</span>
                <h3>Yaptıklarım</h3>
                <p>Mobil uygulama fikirleri, Python çalışmaları ve öğrenirken ortaya çıkan işler.</p>
            </a>
            <a class="link-card" href="skills.php">
                <span>02</span>
                <h3>Yeteneklerim</h3>
                <p>Şu an elimde olan diller, araçlar ve biraz daha kurcalamak istediğim alanlar.</p>
            </a>
            <a class="link-card" href="about.php">
                <span>03</span>
                <h3>Ben Kimim</h3>
                <p>Karabük, bilgisayar mühendisliği ve yazılımı öğrenme sürecimin kısa hali.</p>
            </a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
