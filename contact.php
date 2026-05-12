<?php
$pageTitle = 'İletişim';
$activePage = 'contact';
require __DIR__ . '/includes/header.php';
?>

<main>
    <section class="contact-band">
        <div class="section-shell contact-layout">
            <div>
                <p class="eyebrow">Bana Ulaş</p>
                <h1>Bir proje, staj veya fikir için konuşabiliriz.</h1>
                <p class="contact-copy">
                    Mobil uygulama, Python, yapay zeka veya öğrenci projeleri hakkında yazabilirsiniz.
                    En hızlı dönüş için mail ya da LinkedIn daha iyi olur.
                </p>
                <div class="contact-links" aria-label="İletişim bağlantıları">
                    <a href="mailto:<?php echo e($profile['email']); ?>">
                        <span>Mail</span>
                        <?php echo e($profile['email']); ?>
                    </a>
                    <a href="<?php echo e($profile['linkedin']); ?>" target="_blank" rel="noreferrer">
                        <span>LinkedIn</span>
                        linkedin.com/in/bunyamingp
                    </a>
                    <a href="<?php echo e($profile['github']); ?>" target="_blank" rel="noreferrer">
                        <span>GitHub</span>
                        github.com/BunyaminGP
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
