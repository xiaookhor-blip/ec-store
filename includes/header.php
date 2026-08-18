<?php
/**
 * Public Page Header
 */

if (!defined('INCLUDED')) {
    define('INCLUDED', true);
    require_once __DIR__ . '/functions.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? escape($pageTitle) . ' - ' : ''; ?>EC Store</title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/assets/css/page-styles.css">
</head>
<body class="<?php echo isset($pageClass) ? 'page-' . $pageClass : ''; ?>">
    <?php include __DIR__ . '/navbar.php'; ?>

