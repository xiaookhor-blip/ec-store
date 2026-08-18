<?php
/**
 * User Logout
 */

require_once __DIR__ . '/../includes/functions.php';

// Clear all session data
session_unset();
session_destroy();

// Redirect to home page
header('Location: ' . BASE_PATH . '/public/index.php');
exit;

