<?php
/**
 * ECHO-GLANCE — Footer Include
 * Scripts and closing HTML tags
 */
?>

    <!-- Footer branding -->
    <footer class="main-footer" style="text-align: center; padding: var(--space-lg); color: var(--color-text-light); font-size: 0.75rem; margin-left: 260px;">
        <p>© 2026 <strong>ECHO-GLANCE</strong> — Dual-Layer Eye Blink Messenger · KMIPN 2026</p>
    </footer>

    <?php if (isset($pageScripts)): ?>
        <?php foreach ($pageScripts as $script): ?>
            <script src="<?php echo e($script); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
