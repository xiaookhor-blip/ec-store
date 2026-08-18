<?php
/**
 * Orders Management
 */

require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pageTitle = 'Orders';
$pageClass = 'orders';
$message = '';
$messageType = '';

// Handle order deletion (only for cancelled orders)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order'])) {
    $order_id = intval($_POST['order_id']);
    
    $conn = getDBConnection();
    
    // Check if order exists and is cancelled
    $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    $stmt->close();
    
    if (!$order) {
        $message = 'Order not found';
        $messageType = 'error';
    } elseif ($order['status'] !== 'cancelled') {
        $message = 'Only cancelled orders can be deleted';
        $messageType = 'error';
    } else {
        // Delete order items first (due to foreign key constraint)
        $stmt = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->close();
        
        // Delete order
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        
        if ($stmt->execute()) {
            $message = 'Order deleted successfully';
            $messageType = 'success';
        } else {
            $message = 'Failed to delete order';
            $messageType = 'error';
        }
        $stmt->close();
    }
    
    closeDBConnection($conn);
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$user_id_filter = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

// Build query
$conn = getDBConnection();
$where = [];
$params = [];
$types = "";

if ($status_filter !== 'all') {
    $where[] = "o.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

if ($user_id_filter > 0) {
    $where[] = "o.user_id = ?";
    $params[] = $user_id_filter;
    $types .= "i";
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Get order list
$query = "SELECT o.*, u.name as user_name, u.email as user_email 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          $whereClause
          ORDER BY o.created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
closeDBConnection($conn);

include __DIR__ . '/../includes/admin_header.php';
?>

<main class="admin-main">
    <div class="container">
        <h1>Orders</h1>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo escape($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($user_id_filter > 0): ?>
            <?php
            $conn = getDBConnection();
            $userStmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
            $userStmt->bind_param("i", $user_id_filter);
            $userStmt->execute();
            $filterUser = $userStmt->get_result()->fetch_assoc();
            $userStmt->close();
            closeDBConnection($conn);
            ?>
            <?php if ($filterUser): ?>
                <div class="alert alert-info" style="margin-bottom: 1rem;">
                    <strong>Filtered by User:</strong> <?php echo escape($filterUser['name']); ?> (<?php echo escape($filterUser['email']); ?>)
                    <a href="<?php echo BASE_PATH; ?>/admin/orders.php<?php echo $status_filter !== 'all' ? '?status=' . $status_filter : ''; ?>" style="margin-left: 1rem;">Clear User Filter</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Status Filter -->
        <div class="filter-bar">
            <a href="<?php echo BASE_PATH; ?>/admin/orders.php<?php echo $user_id_filter > 0 ? '?user_id=' . $user_id_filter : ''; ?>" 
               class="filter-link <?php echo $status_filter === 'all' ? 'active' : ''; ?>">
                All
            </a>
            <a href="<?php echo BASE_PATH; ?>/admin/orders.php?status=pending<?php echo $user_id_filter > 0 ? '&user_id=' . $user_id_filter : ''; ?>" 
               class="filter-link <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">
                Pending
            </a>
            <a href="<?php echo BASE_PATH; ?>/admin/orders.php?status=paid<?php echo $user_id_filter > 0 ? '&user_id=' . $user_id_filter : ''; ?>" 
               class="filter-link <?php echo $status_filter === 'paid' ? 'active' : ''; ?>">
                Paid
            </a>
            <a href="<?php echo BASE_PATH; ?>/admin/orders.php?status=shipped<?php echo $user_id_filter > 0 ? '&user_id=' . $user_id_filter : ''; ?>" 
               class="filter-link <?php echo $status_filter === 'shipped' ? 'active' : ''; ?>">
                Shipped
            </a>
            <a href="<?php echo BASE_PATH; ?>/admin/orders.php?status=completed<?php echo $user_id_filter > 0 ? '&user_id=' . $user_id_filter : ''; ?>" 
               class="filter-link <?php echo $status_filter === 'completed' ? 'active' : ''; ?>">
                Completed
            </a>
            <a href="<?php echo BASE_PATH; ?>/admin/orders.php?status=cancelled<?php echo $user_id_filter > 0 ? '&user_id=' . $user_id_filter : ''; ?>" 
               class="filter-link <?php echo $status_filter === 'cancelled' ? 'active' : ''; ?>">
                Cancelled
            </a>
        </div>

        <?php if (empty($orders)): ?>
            <p>No orders yet</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User</th>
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
                            <td>
                                <?php echo escape($order['user_name']); ?><br>
                                <small><?php echo escape($order['user_email']); ?></small>
                            </td>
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
                                   class="btn btn-sm btn-primary">View Details</a>
                                <?php if ($order['status'] === 'cancelled'): ?>
                                    <form method="POST" action="" style="display: inline; margin-left: 0.5rem;" 
                                          onsubmit="return confirm('Are you sure you want to delete this cancelled order? This action cannot be undone.');">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <button type="submit" name="delete_order" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
