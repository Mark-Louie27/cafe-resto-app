<?php
// Load configuration
require_once '../app/config/constants.php';

// Get requested URL
$request = $_SERVER['REQUEST_URI'];
$script = $_SERVER['SCRIPT_NAME'];
$basePath = dirname($script);

// Remove base path from request
if ($basePath !== '/') {
    $request = substr($request, strlen($basePath));
}

// Remove query string
$request = explode('?', $request)[0];

// Simple routing
$routes = [
    '/' => 'views/index.php',
    '/login' => 'views/auth/login.php',
    '/register' => 'views/auth/register.php',
    '/logout' => 'app/controllers/AuthController.php?action=logout',
    '/dashboard' => 'app/controllers/DashboardController.php',
    '/menu' => 'app/controllers/MenuController.php',
    '/cart' => 'app/controllers/CartController.php',
    '/orders' => 'app/controllers/OrderController.php',
    '/profile' => 'app/controllers/ProfileController.php',

    // Admin routes
    '/admin/dashboard' => 'app/controllers/AdminController.php?action=dashboard',
    '/admin/users' => 'app/controllers/AdminController.php?action=users',

    // Manager routes
    '/manager/dashboard' => 'app/controllers/ManagerController.php?action=dashboard',
    '/manager/inventory' => 'app/controllers/ManagerController.php?action=inventory',

    // Staff routes
    '/staff/dashboard' => 'app/controllers/StaffController.php?action=dashboard',
    '/staff/orders' => 'app/controllers/StaffController.php?action=orders',

    // API routes
    '/api/menu' => 'app/controllers/api/MenuApi.php',
    '/api/cart' => 'app/controllers/api/CartApi.php',
    '/api/orders' => 'app/controllers/api/OrderApi.php',
];

// Route the request
if (isset($routes[$request])) {
    require_once '../' . $routes[$request];
} else {
    // Check for dynamic routes (like /menu/123)
    $parts = explode('/', trim($request, '/'));

    if (count($parts) >= 2) {
        $controller = $parts[0];
        $action = $parts[1] ?? 'index';
        $id = $parts[2] ?? null;

        $controllerFile = "../app/controllers/" . ucfirst($controller) . "Controller.php";
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
        } else {
            http_response_code(404);
            include '../views/errors/404.php';
        }
    } else {
        http_response_code(404);
        include '../views/errors/404.php';
    }
}
