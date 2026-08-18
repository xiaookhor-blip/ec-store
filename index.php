<?php
/**
 * Default Entry Point
 * 
 * When accessing http://localhost/, this file will be automatically loaded
 * This file redirects to the frontend home page
 */

require_once __DIR__ . '/config/paths.php';

// Redirect to frontend home page
header('Location: ' . BASE_PATH . '/public/index.php');
exit;

