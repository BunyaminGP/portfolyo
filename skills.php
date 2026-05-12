<?php
$pageTitle = 'Yetenekler';
$activePage = 'skills';
require __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="section-shell">
            <p class="eyebrow">Yetenekler</p>
            <h1>Kullandığım diller, araçlar ve gelişim alanlarım.</h1>
            <p>Temel programlama, web geliştirme, mobil uygulama ve yapay zeka tarafında çalışıyorum.</p>
        </div>
    </section>

    <section class="skills-band">
        <div class="section-shell">
            <div class="skills-grid">
                <?php foreach ($skills as $group => $items): ?>
                    <article class="skill-panel">
                        <h3><?php echo e($group); ?></h3>
                        <ul>
                            <?php foreach ($items as $item): ?>
                                <li><?php echo e($item); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
