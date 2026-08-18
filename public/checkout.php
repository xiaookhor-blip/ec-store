<?php
/**
 * Checkout Page
 */

require_once __DIR__ . '/../includes/functions.php';

// Require login
requireLogin();

$pageTitle = 'Checkout';
$pageClass = 'checkout';
$error = '';
$success = '';

// Check if cart is empty
$cartItems = getCartItems();
if (empty($cartItems)) {
    header('Location: ' . BASE_PATH . '/public/cart.php');
    exit;
}

// Get user information
$user = getCurrentUser();

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = trim($_POST['shipping_address'] ?? '');
    $shipping_phone = trim($_POST['shipping_phone'] ?? '');
    
    // Validate input
    if (empty($shipping_address)) {
        $error = 'Please enter shipping address';
    } elseif (empty($shipping_phone)) {
        $error = 'Please enter phone number';
    } else {
        // Re-fetch cart items (ensure data is fresh)
        $cartItems = getCartItems();
        
        // Check stock
        $conn = getDBConnection();
        $allInStock = true;
        foreach ($cartItems as $item) {
            $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
            $stmt->bind_param("i", $item['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();
            
            if (!$product || $product['stock'] < $item['quantity']) {
                $allInStock = false;
                $error = "Insufficient stock for product \"{$item['name']}\"";
                break;
            }
        }
        
        if ($allInStock) {
            // Begin transaction
            $conn->begin_transaction();
            
            try {
                // Calculate total amount
                $totalAmount = getCartTotal();
                
                // Create order
                $stmt = $conn->prepare("
                    INSERT INTO orders (user_id, total_amount, shipping_address, shipping_phone, status) 
                    VALUES (?, ?, ?, ?, 'pending')
                ");
                $stmt->bind_param("idss", $user['id'], $totalAmount, $shipping_address, $shipping_phone);
                $stmt->execute();
                $order_id = $conn->insert_id;
                $stmt->close();
                
                // Create order items and update stock
                foreach ($cartItems as $item) {
                    // Insert order item
                    $stmt = $conn->prepare("
                        INSERT INTO order_items (order_id, product_id, quantity, price) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                    $stmt->execute();
                    $stmt->close();
                    
                    // Update product stock
                    $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                    $stmt->bind_param("ii", $item['quantity'], $item['id']);
                    $stmt->execute();
                    $stmt->close();
                }
                
                // Commit transaction
                $conn->commit();
                
                // Clear cart
                clearCart();
                
                // Update user address and phone (if empty)
                if (empty($user['address']) || empty($user['phone'])) {
                    $stmt = $conn->prepare("UPDATE users SET address = ?, phone = ? WHERE id = ?");
                    $stmt->bind_param("ssi", $shipping_address, $shipping_phone, $user['id']);
                    $stmt->execute();
                    $stmt->close();
                }
                
                closeDBConnection($conn);
                
                // Redirect to order success page or user profile
                header('Location: ' . BASE_PATH . '/public/profile.php?order_success=' . $order_id);
                exit;
                
            } catch (Exception $e) {
                // Rollback transaction
                $conn->rollback();
                $error = 'Order creation failed, please try again';
            }
            
            closeDBConnection($conn);
        }
    }
}

$cartTotal = getCartTotal();

include __DIR__ . '/../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <h1>Checkout</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo escape($error); ?></div>
        <?php endif; ?>

        <div class="checkout-layout">
            <!-- Order Summary -->
            <div class="checkout-summary">
                <h2>Order Summary</h2>
                <div class="order-items-summary">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="order-item-summary">
                            <div class="item-info">
                                <span class="item-name"><?php echo escape($item['name']); ?></span>
                                <span class="item-quantity">x<?php echo $item['quantity']; ?></span>
                            </div>
                            <span class="item-price"><?php echo formatPrice($item['subtotal']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-total">
                    <strong>Total: <?php echo formatPrice($cartTotal); ?></strong>
                </div>
            </div>

            <!-- Shipping Information Form -->
            <div class="checkout-form-container">
                <h2>Shipping Information</h2>
                <form method="POST" action="" class="checkout-form">
                    <div class="form-group">
                        <label for="shipping_address">Shipping Address *</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" required><?php 
                            echo escape($shipping_address ?? $user['address'] ?? ''); 
                        ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="shipping_phone">Phone Number *</label>
                        <input type="tel" id="shipping_phone" name="shipping_phone" 
                               value="<?php echo escape($_POST['shipping_phone'] ?? $user['phone'] ?? ''); ?>" 
                               required>
                    </div>
                    
                    <div class="checkout-actions">
                        <a href="<?php echo BASE_PATH; ?>/public/cart.php" class="btn btn-secondary">Back to Cart</a>
                        <button type="submit" class="btn btn-primary btn-large">Place Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
