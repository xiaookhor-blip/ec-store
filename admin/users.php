<?php
/**
 * Users Management
 */

require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pageTitle = 'Users';
$pageClass = 'users';
$message = '';
$messageType = '';

// Get filter parameter
$role_filter = isset($_GET['role']) ? $_GET['role'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$conn = getDBConnection();
$where = [];
$params = [];
$types = "";

if ($role_filter !== 'all') {
    $where[] = "u.role = ?";
    $params[] = $role_filter;
    $types .= "s";
}

if (!empty($search)) {
    $where[] = "(u.name LIKE ? OR u.email LIKE ?)";
    $searchParam = "%{$search}%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "ss";
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Get user statistics
$stats = [
    'total_users' => $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'],
    'total_admins' => $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")->fetch_assoc()['count'],
    'buyers' => $conn->query("SELECT COUNT(DISTINCT user_id) as count FROM orders")->fetch_assoc()['count'],
    'users_with_orders' => $conn->query("
        SELECT COUNT(DISTINCT u.id) as count 
        FROM users u 
        INNER JOIN orders o ON u.id = o.user_id 
        WHERE u.role = 'user'
    ")->fetch_assoc()['count']
];

// Get user list with order statistics
$query = "SELECT u.*, 
          COUNT(DISTINCT o.id) as order_count,
          COALESCE(SUM(CASE WHEN o.status IN ('paid', 'shipped', 'completed') THEN o.total_amount ELSE 0 END), 0) as total_spent
          FROM users u 
          LEFT JOIN orders o ON u.id = o.user_id 
          $whereClause
          GROUP BY u.id
          ORDER BY u.created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
closeDBConnection($conn);

include __DIR__ . '/../includes/admin_header.php';
?>

<main class="admin-main">
    <div class="container">
        <h1>Users Management</h1>

        <!-- Statistics Cards -->
        <div class="stats-grid" style="margin-bottom: 2rem;">
            <div class="stat-card">
                <h3>Total Users</h3>
                <p class="stat-number"><?php echo $stats['total_users']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Admins</h3>
                <p class="stat-number"><?php echo $stats['total_admins']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Buyers (Users with Orders)</h3>
                <p class="stat-number"><?php echo $stats['buyers']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Active Buyers</h3>
                <p class="stat-number"><?php echo $stats['users_with_orders']; ?></p>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-bar" style="margin-bottom: 1rem;">
            <form method="GET" action="" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                <div>
                    <label for="role" style="margin-right: 0.5rem;">Filter by Role:</label>
                    <select name="role" id="role" onchange="this.form.submit()">
                        <option value="all" <?php echo $role_filter === 'all' ? 'selected' : ''; ?>>All Users</option>
                        <option value="user" <?php echo $role_filter === 'user' ? 'selected' : ''; ?>>Users Only</option>
                        <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Admins Only</option>
                    </select>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <input type="text" name="search" placeholder="Search by name or email..." 
                           value="<?php echo escape($search); ?>" style="width: 100%; padding: 0.5rem;">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($search || $role_filter !== 'all'): ?>
                    <a href="<?php echo BASE_PATH; ?>/admin/users.php" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($users)): ?>
            <p>No users found</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo escape($user['name']); ?></td>
                            <td><?php echo escape($user['email']); ?></td>
                            <td>
                                <span class="role-badge role-<?php echo $user['role']; ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td><?php echo escape($user['phone'] ?? '-'); ?></td>
                            <td>
                                <?php if ($user['order_count'] > 0): ?>
                                    <a href="<?php echo BASE_PATH; ?>/admin/orders.php?user_id=<?php echo $user['id']; ?>" 
                                       class="order-count-link">
                                        <?php echo $user['order_count']; ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: #999;">0</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($user['total_spent'] > 0): ?>
                                    <strong><?php echo formatPrice($user['total_spent']); ?></strong>
                                <?php else: ?>
                                    <span style="color: #999;">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="<?php echo BASE_PATH; ?>/admin/user_view.php?id=<?php echo $user['id']; ?>" 
                                   class="btn btn-sm btn-primary">View Details</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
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

.order-count-link {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
}

.order-count-link:hover {
    text-decoration: underline;
}
</style>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>

