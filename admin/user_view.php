<?php
/**
 * User Detail View (Admin)
 */

require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id <= 0) {
    header('Location: ' . BASE_PATH . '/admin/users.php');
    exit;
}

$pageTitle = 'User Details';
$pageClass = 'users';
$message = '';
$messageType = '';

// Get user information
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    closeDBConnection($conn);
    header('Location: ' . BASE_PATH . '/admin/users.php');
    exit;
}

// Get user statistics
$stats = [
    'total_orders' => $conn->query("SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id")->fetch_assoc()['count'],
    'total_spent' => $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE user_id = $user_id AND status IN ('paid', 'shipped', 'completed')")->fetch_assoc()['total'],
    'pending_orders' => $conn->query("SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id AND status = 'pending'")->fetch_assoc()['count']
];

// Get user orders
$stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 20
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
closeDBConnection($conn);

include __DIR__ . '/../includes/admin_header.php';
?>

<main class="admin-main">
    <div class="container">
        <div class="admin-page-header">
            <h1>User Details #<?php echo $user_id; ?></h1>
            <a href="<?php echo BASE_PATH; ?>/admin/users.php" class="btn btn-secondary">Back to Users</a>
        </div>

        <div class="user-detail-admin">
            <!-- User Information -->
            <div class="admin-section">
                <h2>User Information</h2>
                <table class="info-table">
                    <tr>
                        <th>User ID:</th>
                        <td>#<?php echo $user['id']; ?></td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td><?php echo escape($user['name']); ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo escape($user['email']); ?></td>
                    </tr>
                    <tr>
                        <th>Role:</th>
                        <td>
                            <span class="role-badge role-<?php echo $user['role']; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?php echo escape($user['phone'] ?? 'Not provided'); ?></td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td><?php echo escape($user['address'] ?? 'Not provided'); ?></td>
                    </tr>
                    <tr>
                        <th>Registered:</th>
                        <td><?php echo date('Y-m-d H:i:s', strtotime($user['created_at'])); ?></td>
                    </tr>
                </table>
            </div>

            <!-- User Statistics -->
            <div class="admin-section">
                <h2>User Statistics</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Orders</h3>
                        <p class="stat-number"><?php echo $stats['total_orders']; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Spent</h3>
                        <p class="stat-number"><?php echo formatPrice($stats['total_spent']); ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Pending Orders</h3>
                        <p class="stat-number"><?php echo $stats['pending_orders']; ?></p>
                    </div>
                </div>
            </div>

            <!-- User Orders -->
            <div class="admin-section">
                <h2>User Orders</h2>
                <?php if (empty($orders)): ?>
                    <p>No orders yet</p>
                <?php else: ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Order Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo formatPrice($order['total_amount']); ?></td>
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
                                    <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_PATH; ?>/admin/order_view.php?id=<?php echo $order['id']; ?>" 
                                           class="btn btn-sm btn-primary">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<style>
.role-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.875rem;
    font-weight: 500;
}

.role-badge.role-admin {
    background-color: #dc3545;
    color: white;
}

.role-badge.role-user {
    background-color: #28a745;
    color: white;
}
</style>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>

