<?php
/**
 * Helper Functions
 */

require_once __DIR__ . '/../config/paths.php';
require_once __DIR__ . '/../config/db.php';

session_start();

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Require user login, redirect to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_PATH . '/public/login.php');
        exit;
    }
}

/**
 * Require admin permission, redirect if not admin
 */
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . BASE_PATH . '/public/index.php');
        exit;
    }
}

/**
 * Get current logged in user information
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getDBConnection();
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("SELECT id, name, email, address, phone, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    $stmt->close();
    closeDBConnection($conn);
    
    return $user;
}

/**
 * Escape HTML output to prevent XSS attacks
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Format price display
 */
function formatPrice($price) {
    return '¥' . number_format($price, 2, '.', '');
}

/**
 * Get shopping cart
 */
function getCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

/**
 * Add product to cart
 */
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

/**
 * Update cart item quantity
 */
function updateCartItem($product_id, $quantity) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if ($quantity <= 0) {
        removeFromCart($product_id);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

/**
 * Remove product from cart
 */
function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

/**
 * Clear shopping cart
 */
function clearCart() {
    $_SESSION['cart'] = [];
}

/**
 * Get total number of items in cart
 */
function getCartItemCount() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    
    $count = 0;
    foreach ($_SESSION['cart'] as $quantity) {
        $count += $quantity;
    }
    
    return $count;
}

/**
 * Get cart total amount
 */
function getCartTotal() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $conn = getDBConnection();
    $total = 0;
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $total += $row['price'] * $quantity;
        }
        $stmt->close();
    }
    
    closeDBConnection($conn);
    return $total;
}

/**
 * Get cart items details (for display)
 */
function getCartItems() {
    $cart = getCart();
    if (empty($cart)) {
        return [];
    }
    
    $conn = getDBConnection();
    $items = [];
    
    foreach ($cart as $product_id => $quantity) {
        $stmt = $conn->prepare("SELECT id, name, price, image, stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $row['quantity'] = $quantity;
            $row['subtotal'] = $row['price'] * $quantity;
            $items[] = $row;
        }
        $stmt->close();
    }
    
    closeDBConnection($conn);
    return $items;
}

/**
 * Validate image upload
 */
function validateImageUpload($file) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'message' => 'Only JPG, PNG, GIF formats are supported'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File size cannot exceed 5MB'];
    }
    
    return ['success' => true];
}

/**
 * Upload product image
 */
function uploadProductImage($file, $product_id = null) {
    $uploadDir = __DIR__ . '/../assets/images/products/';
    
    // Ensure upload directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $validation = validateImageUpload($file);
    if (!$validation['success']) {
        return $validation;
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = ($product_id ? 'product_' . $product_id : 'product_' . time()) . '_' . uniqid() . '.' . $ext;
    $filepath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'File save failed'];
}

