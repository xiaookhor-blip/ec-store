<?php
/**
 * Order Detail Page
 */

require_once __DIR__ . '/../includes/functions.php';

// Require login
requireLogin();

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    header('Location: ' . BASE_PATH . '/public/profile.php');
    exit;
}

// Get order information
$user = getCurrentUser();
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user['id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    header('Location: ' . BASE_PATH . '/public/profile.php');
    exit;
}

// Get order items
$stmt = $conn->prepare("
    SELECT oi.*, p.name as product_name, p.image 
    FROM order_items oi 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$orderItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
closeDBConnection($conn);

$pageTitle = 'Order Details #' . $order_id;
$pageClass = 'profile';

include __DIR__ . '/../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <h1>Order Details #<?php echo $order_id; ?></h1>

        <div class="order-detail">
            <div class="order-info-section">
                <h2>Order Information</h2>
                <table class="info-table">
                    <tr>
                        <th>Order ID:</th>
                        <td>#<?php echo $order['id']; ?></td>
                    </tr>
                    <tr>
                        <th>Order Date:</th>
                        <td><?php echo date('Y-m-d H:i:s', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <tr>
                        <th>Order Status:</th>
                        <td>
                            <span class="order-status status-<?php echo $order['status']; ?>">
                                <?php
                                $statusMap = [
                                    'pending' => 'Pending',
                                    'paid' => 'Paid',
                                    'shipped' => 'Shipped',
                                    'completed' => 'Completed',
                                    'cancelled' => 'Cancelled'
                                ];
                                echo $statusMap[$order['status']] ?? $order['status'];
                                ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Shipping Address:</th>
                        <td><?php echo escape($order['shipping_address'] ?? 'Not provided'); ?></td>
                    </tr>
                    <tr>
                        <th>Phone Number:</th>
                        <td><?php echo escape($order['shipping_phone'] ?? 'Not provided'); ?></td>
                    </tr>
                    <tr>
                        <th>Total Amount:</th>
                        <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                    </tr>
                </table>
            </div>

            <div class="order-items-section">
                <h2>Order Items</h2>
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                            <tr>
                                <td>
                                    <div class="order-item-info">
                                        <div class="order-item-image">
                                            <?php if ($item['image']): ?>
                                                <img src="<?php echo BASE_PATH; ?>/assets/images/products/<?php echo escape($item['image']); ?>" 
                                                     alt="<?php echo escape($item['product_name']); ?>"
                                                     class="product-img">
                                            <?php else: ?>
                                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2Yzc1N2QiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7lm77niYfliqDovb3lpLHotKU8L3RleHQ+PC9zdmc+" 
                                                     alt="Product Image" 
                                                     class="product-img">
                                            <?php endif; ?>
                                        </div>
                                        <span><?php echo escape($item['product_name']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo formatPrice($item['price']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total:</strong></td>
                            <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="order-actions">
                <a href="<?php echo BASE_PATH; ?>/public/profile.php" class="btn btn-secondary">Back to Orders</a>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
