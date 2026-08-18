<?php
/**
 * Shopping Cart Page
 */

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Shopping Cart';
$pageClass = 'cart';
$message = '';
$messageType = '';

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantities'] as $product_id => $quantity) {
            updateCartItem($product_id, intval($quantity));
        }
        $message = 'Cart updated successfully';
        $messageType = 'success';
    } elseif (isset($_POST['remove_item'])) {
        $product_id = intval($_POST['product_id']);
        removeFromCart($product_id);
        $message = 'Item removed from cart';
        $messageType = 'success';
    }
}

// Get cart items
$cartItems = getCartItems();
$cartTotal = getCartTotal();

include __DIR__ . '/../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <h1>Shopping Cart</h1>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo escape($message); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <p>Your cart is empty</p>
                <a href="<?php echo BASE_PATH; ?>/public/shop.php" class="btn btn-primary">Go Shopping</a>
            </div>
        <?php else: ?>
            <form method="POST" action="" class="cart-form">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td class="cart-item-info">
                                    <div class="cart-item-image">
                                        <?php if ($item['image']): ?>
                                            <img src="<?php echo BASE_PATH; ?>/assets/images/products/<?php echo escape($item['image']); ?>" 
                                                 alt="<?php echo escape($item['name']); ?>"
                                                 class="product-img">
                                        <?php else: ?>
                                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2Yzc1N2QiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7lm77niYfliqDovb3lpLHotKU8L3RleHQ+PC9zdmc+" 
                                                 alt="Product Image" 
                                                 class="product-img">
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <a href="<?php echo BASE_PATH; ?>/public/product.php?id=<?php echo $item['id']; ?>" 
                                           class="cart-item-name">
                                            <?php echo escape($item['name']); ?>
                                        </a>
                                        <?php if ($item['stock'] < $item['quantity']): ?>
                                            <p class="stock-warning">Insufficient stock (Only <?php echo $item['stock']; ?> available)</p>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="cart-item-price"><?php echo formatPrice($item['price']); ?></td>
                                <td>
                                    <input type="number" 
                                           name="quantities[<?php echo $item['id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" 
                                           max="<?php echo $item['stock']; ?>"
                                           class="quantity-input-small">
                                </td>
                                <td class="cart-item-subtotal"><?php echo formatPrice($item['subtotal']); ?></td>
                                <td>
                                    <button type="submit" 
                                            name="remove_item" 
                                            value="<?php echo $item['id']; ?>"
                                            formaction=""
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to remove this item?')">
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total:</strong></td>
                            <td colspan="2" class="cart-total">
                                <strong><?php echo formatPrice($cartTotal); ?></strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="cart-actions">
                    <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                    <a href="<?php echo BASE_PATH; ?>/public/shop.php" class="btn btn-secondary">Continue Shopping</a>
                    <a href="<?php echo BASE_PATH; ?>/public/checkout.php" class="btn btn-primary">Checkout</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
