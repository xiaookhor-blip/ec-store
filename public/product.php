<?php
/**
 * Product Detail Page
 */

require_once __DIR__ . '/../includes/functions.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: ' . BASE_PATH . '/public/shop.php');
    exit;
}

$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ?
");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();
closeDBConnection($conn);

if (!$product) {
    header('Location: ' . BASE_PATH . '/public/shop.php');
    exit;
}

$pageTitle = $product['name'];
$pageClass = 'product';
$message = '';
$messageType = '';

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    if ($quantity <= 0) {
        $message = 'Quantity must be greater than 0';
        $messageType = 'error';
    } elseif ($product['stock'] < $quantity) {
        $message = 'Insufficient stock';
        $messageType = 'error';
    } else {
        addToCart($product_id, $quantity);
        $message = 'Product added to cart successfully';
        $messageType = 'success';
    }
}

include __DIR__ . '/../includes/header.php';
?>

<main class="main-content product-detail-page">
    <div class="container">
        <div class="product-detail">
            <!-- Back button and breadcrumb -->
            <div class="product-header-nav">
                <a href="javascript:history.back()" class="back-button">
                    <span class="back-icon">←</span>
                    <span>Back</span>
                </a>
                <nav class="breadcrumb">
                    <a href="<?php echo BASE_PATH; ?>/public/index.php">Home</a> / 
                    <a href="<?php echo BASE_PATH; ?>/public/shop.php">Shop</a> / 
                    <a href="<?php echo BASE_PATH; ?>/public/shop.php?category=<?php echo $product['category_id']; ?>">
                        <?php echo escape($product['category_name']); ?>
                    </a> / 
                    <span><?php echo escape($product['name']); ?></span>
                </nav>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?> product-alert">
                    <?php echo escape($message); ?>
                </div>
            <?php endif; ?>

            <div class="product-detail-content">
                <!-- Product Image -->
                <div class="product-image-container">
                    <div class="product-image-large">
                        <?php if ($product['image']): ?>
                            <img src="<?php echo BASE_PATH; ?>/assets/images/products/<?php echo escape($product['image']); ?>" 
                                 alt="<?php echo escape($product['name']); ?>"
                                 class="product-img"
                                 id="mainProductImage">
                        <?php else: ?>
                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2Yzc1N2QiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7lm77niYfliqDovb3lpLHotKU8L3RleHQ+PC9zdmc+" 
                                 alt="Product Image" 
                                 class="product-img"
                                 id="mainProductImage">
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="product-info-large">
                    <div class="product-header-info">
                        <div class="product-category-badge">
                            <a href="<?php echo BASE_PATH; ?>/public/shop.php?category=<?php echo $product['category_id']; ?>">
                                <?php echo escape($product['category_name']); ?>
                            </a>
                        </div>
                        <h1 class="product-title"><?php echo escape($product['name']); ?></h1>
                    </div>

                    <div class="product-price-section">
                        <p class="product-price-large"><?php echo formatPrice($product['price']); ?></p>
                        <div class="product-stock">
                            <?php if ($product['stock'] > 0): ?>
                                <span class="stock-badge in-stock">
                                    <span class="stock-icon">✓</span>
                                    In Stock (<?php echo $product['stock']; ?> available)
                                </span>
                            <?php else: ?>
                                <span class="stock-badge out-of-stock">
                                    <span class="stock-icon">✗</span>
                                    Out of Stock
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="product-actions-section">
                        <?php if ($product['stock'] > 0): ?>
                            <form method="POST" class="add-to-cart-form">
                                <div class="quantity-selector">
                                    <label for="quantity">Quantity</label>
                                    <div class="quantity-controls">
                                        <button type="button" class="quantity-btn minus" onclick="changeQuantity(-1)">-</button>
                                        <input type="number" id="quantity" name="quantity" 
                                               value="1" min="1" max="<?php echo $product['stock']; ?>" 
                                               class="quantity-input">
                                        <button type="button" class="quantity-btn plus" onclick="changeQuantity(1)">+</button>
                                    </div>
                                </div>
                                <button type="submit" name="add_to_cart" class="btn btn-primary btn-add-cart">
                                    <span class="btn-icon">🛒</span>
                                    <span>Add to Cart</span>
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-large btn-disabled" disabled>
                                <span>Out of Stock</span>
                            </button>
                        <?php endif; ?>
                    </div>

                    <div class="product-description">
                        <h3 class="description-title">
                            <span class="title-icon">📝</span>
                            Product Description
                        </h3>
                        <div class="description-content">
                            <p><?php echo nl2br(escape($product['description'] ?: 'No description available')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Quantity control
function changeQuantity(change) {
    const input = document.getElementById('quantity');
    let value = parseInt(input.value) || 1;
    const max = parseInt(input.getAttribute('max')) || 999;
    const min = parseInt(input.getAttribute('min')) || 1;
    
    value += change;
    if (value < min) value = min;
    if (value > max) value = max;
    
    input.value = value;
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
