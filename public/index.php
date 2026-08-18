<?php
/**
 * Home Page
 */

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Home';
$pageClass = 'index';

// Get featured products (latest 8 products)
$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.stock > 0 
    ORDER BY p.created_at DESC 
    LIMIT 8
");
$stmt->execute();
$featuredProducts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
closeDBConnection($conn);

include __DIR__ . '/../includes/header.php';
?>

<main class="main-content">
    <!-- Hero/Banner Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1>Welcome to EC Store</h1>
                <p>Discover quality products and enjoy shopping</p>
                <a href="<?php echo BASE_PATH; ?>/public/shop.php" class="btn btn-primary btn-large">Shop Now</a>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="container">
            <h2 class="section-title">Featured Products</h2>
            <div class="products-grid">
                <?php if (empty($featuredProducts)): ?>
                    <p>No products available</p>
                <?php else: ?>
                    <?php foreach ($featuredProducts as $product): ?>
                        <div class="product-card">
                            <a href="<?php echo BASE_PATH; ?>/public/product.php?id=<?php echo $product['id']; ?>">
                                <div class="product-image">
                                    <?php if ($product['image']): ?>
                                        <img src="<?php echo BASE_PATH; ?>/assets/images/products/<?php echo escape($product['image']); ?>" 
                                             alt="<?php echo escape($product['name']); ?>"
                                             class="product-img">
                                    <?php else: ?>
                                        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2Yzc1N2QiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7lm77niYfliqDovb3lpLHotKU8L3RleHQ+PC9zdmc+" 
                                             alt="Product Image" 
                                             class="product-img">
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <h3 class="product-name"><?php echo escape($product['name']); ?></h3>
                                    <p class="product-category"><?php echo escape($product['category_name']); ?></p>
                                    <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                                    <?php if ($product['stock'] <= 0): ?>
                                        <span class="stock-badge out-of-stock">Out of Stock</span>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="text-center" style="margin-top: 2rem;">
                <a href="<?php echo BASE_PATH; ?>/public/shop.php" class="btn btn-secondary">View More Products</a>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

