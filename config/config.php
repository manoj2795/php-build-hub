<?php

/**
 * Database Configuration
 */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'apk_distribution_portal');

/**
 * App Configuration
 */
define('APPROOT', dirname(__DIR__));
define('APP_NAME', 'BuildHub');
define('APP_URL', 'http://localhost/projects/buildhub');
define('UPLOAD_PATH', __DIR__ . '/../uploads/projects');

/**
 * Error Reporting
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Session Start
 */
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }
