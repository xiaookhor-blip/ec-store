<?php
/**
 * Admin Page Footer
 */
?>

    <footer class="admin-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Admin Panel. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="<?php echo BASE_PATH; ?>/assets/js/main.js"></script>
    <?php if (isset($extraJS)): ?>
        <?php echo $extraJS; ?>
    <?php endif; ?>
</body>
</html>

