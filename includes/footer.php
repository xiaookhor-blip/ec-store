<?php
/**
 * Public Page Footer
 */
?>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Us</h3>
                    <p>EC Store is an e-commerce platform focused on providing quality products to customers.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="<?php echo BASE_PATH; ?>/public/index.php">Home</a></li>
                        <li><a href="<?php echo BASE_PATH; ?>/public/shop.php">Shop</a></li>
                        <li><a href="<?php echo BASE_PATH; ?>/public/login.php">Login</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p>Customer Service: 400-123-4567</p>
                    <p>Email: service@ecmc.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> EC Store. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo BASE_PATH; ?>/assets/js/main.js"></script>
    <?php if (isset($extraJS)): ?>
        <?php echo $extraJS; ?>
    <?php endif; ?>
</body>
</html>

