<?php
/**
 * Order Detail View (Admin)
 */

require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    header('Location: ' . BASE_PATH . '/admin/orders.php');
    exit;
}

$pageTitle = 'Order Details';
$pageClass = 'orders';
$message = '';
$messageType = '';

// Get order information first
$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT o.*, u.name as user_name, u.email as user_email 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    closeDBConnection($conn);
    header('Location: ' . BASE_PATH . '/admin/orders.php');
    exit;
}

// Handle order deletion (only for cancelled orders)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order'])) {
    if ($order['status'] === 'cancelled') {
        // Delete order items first
        $stmt = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->close();
        
        // Delete order
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            closeDBConnection($conn);
            header('Location: ' . BASE_PATH . '/admin/orders.php?message=deleted');
            exit;
        } else {
            $message = 'Failed to delete order';
            $messageType = 'error';
        }
        $stmt->close();
    } else {
        $message = 'Only cancelled orders can be deleted';
        $messageType = 'error';
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $valid_statuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];
    
    if (in_array($new_status, $valid_statuses)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        
        if ($stmt->execute()) {
            $message = 'Order status updated successfully';
            $messageType = 'success';
            $order['status'] = $new_status;
        } else {
            $message = 'Update failed';
            $messageType = 'error';
        }
        
        $stmt->close();
    }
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

include __DIR__ . '/../includes/admin_header.php';
?>

<main class="admin-main">
    <div class="container">
        <div class="admin-page-header">
            <h1>Order Details #<?php echo $order_id; ?></h1>
            <div>
                <?php if ($order['status'] === 'cancelled'): ?>
                    <form method="POST" action="" style="display: inline; margin-right: 0.5rem;" 
                          onsubmit="return confirm('Are you sure you want to delete this cancelled order? This action cannot be undone.');">
                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                        <button type="submit" name="delete_order" class="btn btn-danger">Delete Order</button>
                    </form>
                <?php endif; ?>
                <a href="<?php echo BASE_PATH; ?>/admin/orders.php" class="btn btn-secondary">Back to Orders</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo escape($message); ?>
            </div>
        <?php endif; ?>

        <div class="order-detail-admin">
            <!-- Order Information -->
            <div class="admin-section">
                <h2>Order Information</h2>
                <table class="info-table">
                    <tr>
                        <th>Order ID:</th>
                        <td>#<?php echo $order['id']; ?></td>
                    </tr>
                    <tr>
                        <th>User:</th>
                        <td><?php echo escape($order['user_name']); ?> (<?php echo escape($order['user_email']); ?>)</td>
                    </tr>
                    <tr>
                        <th>Order Date:</th>
                        <td><?php echo date('Y-m-d H:i:s', strtotime($order['created_at'])); ?></td>
                    </tr>
                    <tr>
                        <th>Order Status:</th>
                        <td>
                            <form method="POST" action="" class="inline-form">
                                <select name="status" class="status-select">
                                    <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="paid" <?php echo $order['status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                                    <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update Status</button>
                            </form>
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

            <!-- Order Items -->
            <div class="admin-section">
                <h2>Order Items</h2>
                <table class="admin-table">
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
                                                     class="admin-thumbnail product-img">
                                            <?php else: ?>
                                                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM2Yzc1N2QiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj7lm77niYfliqDovb3lpLHotKU8L3RleHQ+PC9zdmc+" 
                                                     alt="Product Image" 
                                                     class="admin-thumbnail product-img">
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
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
