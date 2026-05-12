<?php
$pageTitle = 'Projeler';
$activePage = 'projects';
require __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero">
        <div class="section-shell">
            <p class="eyebrow">Projeler</p>
            <h1>Mobil uygulama tarafında geliştirdiğim işler.</h1>
            <p>Yayında olan, kapalı testte ilerleyen ve geliştirme süreci devam eden projelerim.</p>
        </div>
    </section>

    <section class="section-shell section-block">
        <div class="project-grid">
            <?php foreach ($projects as $project): ?>
                <article class="project-card">
                    <div>
                        <p class="project-category"><?php echo e($project['category']); ?></p>
                        <h3><?php echo e($project['title']); ?></h3>
                        <p><?php echo e($project['description']); ?></p>
                        <dl class="project-meta">
                            <div>
                                <dt>Durum</dt>
                                <dd><?php echo e($project['status']); ?></dd>
                            </div>
                            <div>
                                <dt>Rolüm</dt>
                                <dd><?php echo e($project['role']); ?></dd>
                            </div>
                        </dl>
                    </div>
                    <ul class="tag-list" aria-label="<?php echo e($project['title']); ?> teknolojileri">
                        <?php foreach ($project['tags'] as $tag): ?>
                            <li><?php echo e($tag); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if (!empty($project['links'])): ?>
                        <div class="project-links" aria-label="<?php echo e($project['title']); ?> bağlantıları">
                            <?php foreach ($project['links'] as $link): ?>
                                <a href="<?php echo e($link['url']); ?>" target="_blank" rel="noreferrer">
                                    <?php echo e($link['label']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
