<?php
/**
 * Path Configuration
 *
 * BASE_PATH is now auto-detected from where the project actually sits
 * on disk relative to the web server's document root. That means the
 * exact same code works whether the project is deployed in a subfolder
 * (e.g. http://localhost/ecmc/) or at the domain root
 * (e.g. https://yourdomain.com/) - no manual editing needed per environment.
 *
 * If auto-detection ever gets it wrong for your setup, you can override
 * it by uncommenting the line below and setting it manually instead.
 */

// define('BASE_PATH', '/ecmc'); // <-- manual override (uncomment if needed)

if (!defined('BASE_PATH')) {
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT'])
        ? rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/')
        : '';
    $projectRoot = rtrim(str_replace('\\', '/', dirname(__DIR__)), '/');

    $basePath = '';
    if ($documentRoot !== '' && strpos($projectRoot, $documentRoot) === 0) {
        $basePath = substr($projectRoot, strlen($documentRoot));
    }

    define('BASE_PATH', $basePath);
}

// Module paths
define('PUBLIC_PATH', BASE_PATH . '/public');
define('ADMIN_PATH', BASE_PATH . '/admin');
define('ASSETS_PATH', BASE_PATH . '/assets');
define('INCLUDES_PATH', BASE_PATH . '/includes');

// Asset paths
define('CSS_PATH', ASSETS_PATH . '/css');
define('JS_PATH', ASSETS_PATH . '/js');
define('IMAGES_PATH', ASSETS_PATH . '/images');
define('PRODUCT_IMAGES_PATH', IMAGES_PATH . '/products');

// Helper function: Generate URL
function url($path) {
    return BASE_PATH . '/' . ltrim($path, '/');
}

// Helper function: Generate asset URL
function asset($path) {
    return ASSETS_PATH . '/' . ltrim($path, '/');
}

