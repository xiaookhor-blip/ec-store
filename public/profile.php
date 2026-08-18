<?php
/**
 * User Profile Page
 */

require_once __DIR__ . '/../includes/functions.php';

// Require login
requireLogin();

$pageTitle = 'Profile';
$pageClass = 'profile';
$user = getCurrentUser();
$message = '';
$messageType = '';

// Handle order success message
if (isset($_GET['order_success'])) {
    $message = 'Order submitted successfully! Order ID: ' . intval($_GET['order_success']);
    $messageType = 'success';
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($name)) {
        $message = 'Name cannot be empty';
        $messageType = 'error';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE users SET name = ?, address = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $address, $phone, $user['id']);
        
        if ($stmt->execute()) {
            $message = 'Profile updated successfully';
            $messageType = 'success';
            // Update current user info
            $user['name'] = $name;
            $user['address'] = $address;
            $user['phone'] = $phone;
        } else {
            $message = 'Update failed, please try again';
            $messageType = 'error';
        }
        
        $stmt->close();
        closeDBConnection($conn);
    }
}

// Get user orders
$conn = getDBConnection();
$stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 20
");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
closeDBConnection($conn);

include __DIR__ . '/../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <h1>Profile</h1>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo escape($message); ?>
            </div>
        <?php endif; ?>

        <div class="profile-layout">
            <!-- Personal Information -->
            <div class="profile-section">
                <h2>Personal Information</h2>
                <form method="POST" action="" class="profile-form">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" 
                               value="<?php echo escape($user['name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="<?php echo escape($user['email']); ?>" disabled>
                        <small>Email cannot be changed</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="3"><?php echo escape($user['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo escape($user['phone'] ?? ''); ?>">
                    </div>
                    
                    <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                </form>
            </div>

            <!-- Order History -->
            <div class="profile-section">
                <h2>Order History</h2>
                <?php if (empty($orders)): ?>
                    <p>No orders yet</p>
                <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($orders as $order): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <span class="order-id">Order #<?php echo $order['id']; ?></span>
                                    <span class="order-date"><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></span>
                                </div>
                                <div class="order-info">
                                    <p>Amount: <strong><?php echo formatPrice($order['total_amount']); ?></strong></p>
                                    <p>Status: 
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
                                    </p>
                                    <?php if ($order['shipping_address']): ?>
                                        <p>Address: <?php echo escape($order['shipping_address']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="order-actions">
                                    <a href="<?php echo BASE_PATH; ?>/public/order_detail.php?id=<?php echo $order['id']; ?>" 
                                       class="btn btn-sm btn-secondary">View Details</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
