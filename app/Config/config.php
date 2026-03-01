<?php
// Application configuration

// Base URL detection (adjust if needed)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUrl = rtrim($protocol . '://' . $host . $scriptDir, '/');
define('BASE_URL', $baseUrl === $protocol . '://' . $host ? $baseUrl : $baseUrl);

// Database (set your credentials)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_NAME', 'u707201887_cybotronix');
define('DB_USER', 'u707201887_cybotronix_use');
define('DB_PASS', 'Admin@123cybotronix');

define('APP_DEBUG', true);

// Mail notifications
define('MAIL_ENABLED', false);
define('MAIL_TO', 'info@example.com');
define('MAIL_FROM', 'no-reply@example.com');

// File uploads
define('UPLOAD_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'uploads');
if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0775, true);
}

// Security
define('SESSION_NAME', 'cybotronix_admin');
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
