<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'cafe_resto');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application Configuration
define('APP_NAME', 'CafeResto');
define('APP_URL', 'http://localhost/cafe-resto-app/public');
define('APP_PATH', dirname(dirname(__DIR__)));

// Upload Paths
define('UPLOAD_PATH', APP_PATH . '/public/uploads');
define('MENU_UPLOAD_PATH', UPLOAD_PATH . '/menu-items');
define('PROFILE_UPLOAD_PATH', UPLOAD_PATH . '/profile-pics');

// Security
define('SESSION_TIMEOUT', 3600); // 1 hour
define('CSRF_TOKEN_EXPIRY', 1800); // 30 minutes

// Default Settings
define('DEFAULT_TAX_RATE', 0.10); // 10%
define('DEFAULT_CURRENCY', '₱'); // Philippine Peso

// Create upload directories if they don't exist
if (!file_exists(MENU_UPLOAD_PATH)) mkdir(MENU_UPLOAD_PATH, 0777, true);
if (!file_exists(PROFILE_UPLOAD_PATH)) mkdir(PROFILE_UPLOAD_PATH, 0777, true);

// Start session with security settings
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_TIMEOUT,
        'path' => '/',
        'domain' => '',
        'secure' => false, // Set to true in production with HTTPS
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

// Auto-load classes
spl_autoload_register(function ($class) {
    $prefix = '';
    $base_dir = APP_PATH . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Include helper functions
require_once APP_PATH . '/app/helpers/functions.php';
