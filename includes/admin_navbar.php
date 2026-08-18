<?php
/**
 * Admin Navigation Bar
 */

if (!defined('INCLUDED')) {
    require_once __DIR__ . '/functions.php';
}

// Work out which top-level nav item should be highlighted as "active"
$currentPageClass = isset($pageClass) ? $pageClass : '';
$activeSection = '';
if ($currentPageClass === 'dashboard') {
    $activeSection = 'dashboard';
} elseif (strpos($currentPageClass, 'product') === 0) {
    $activeSection = 'products';
} elseif ($currentPageClass === 'categories') {
    $activeSection = 'categories';
} elseif ($currentPageClass === 'orders') {
    $activeSection = 'orders';
} elseif ($currentPageClass === 'users') {
    $activeSection = 'users';
}

function adminNavClass($section, $activeSection) {
    return $section === $activeSection ? 'is-active' : '';
}
?>

<nav class="admin-navbar">
    <div class="container admin-navbar-inner">
        <div class="admin-nav-brand">
            <a href="<?php echo BASE_PATH; ?>/admin/dashboard.php">
                <span class="admin-nav-logo">A</span>
                <span>Admin Panel</span>
            </a>
        </div>
        <ul class="admin-nav-menu">
            <li><a class="<?php echo adminNavClass('dashboard', $activeSection); ?>" href="<?php echo BASE_PATH; ?>/admin/dashboard.php">Dashboard</a></li>
            <li><a class="<?php echo adminNavClass('users', $activeSection); ?>" href="<?php echo BASE_PATH; ?>/admin/users.php">Users</a></li>
            <li><a class="<?php echo adminNavClass('products', $activeSection); ?>" href="<?php echo BASE_PATH; ?>/admin/products.php">Products</a></li>
            <li><a class="<?php echo adminNavClass('categories', $activeSection); ?>" href="<?php echo BASE_PATH; ?>/admin/categories.php">Categories</a></li>
            <li><a class="<?php echo adminNavClass('orders', $activeSection); ?>" href="<?php echo BASE_PATH; ?>/admin/orders.php">Orders</a></li>
        </ul>
        <div class="admin-nav-actions">
            <a href="<?php echo BASE_PATH; ?>/public/index.php" target="_blank" class="admin-nav-btn admin-nav-btn-view">
                View Site
            </a>
            <a href="<?php echo BASE_PATH; ?>/admin/logout.php" class="admin-nav-btn admin-nav-btn-logout">
                Logout
            </a>
        </div>
    </div>
</nav>
