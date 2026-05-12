    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> <?php echo e($profile['name']); ?></p>
        <p>El ile kodlandı. Hâlâ öğreniyorum.</p>
    </footer>
    <script>
        const revealItems = document.querySelectorAll('main > section:not(.hero), .project-card, .skill-panel');

        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            revealItems.forEach((item) => {
                item.classList.add('reveal');
                revealObserver.observe(item);
            });
        }
    </script>
</body>
</html>
