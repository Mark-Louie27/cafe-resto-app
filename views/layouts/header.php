<?php
$auth = new Auth();
$session = new Session();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'CafeResto - Restaurant Management' ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-gray-50 font-sans">
    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Logo -->
                    <a href="<?= APP_URL ?>" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-xl">CR</span>
                        </div>
                        <span class="text-xl font-bold text-gray-900 hidden md:inline">CafeResto</span>
                    </a>

                    <!-- Desktop Navigation -->
                    <?php if ($auth->isLoggedIn()): ?>
                        <div class="hidden md:ml-10 md:flex md:space-x-4">
                            <?php if ($auth->isAdmin() || $auth->isManager() || $auth->isStaff()): ?>
                                <a href="<?= APP_URL ?>/dashboard"
                                    class="px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage == 'dashboard') ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' ?>">
                                    Dashboard
                                </a>
                            <?php endif; ?>

                            <?php if ($auth->isCustomer()): ?>
                                <a href="<?= APP_URL ?>/menu"
                                    class="px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage == 'menu') ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' ?>">
                                    Menu
                                </a>
                                <a href="<?= APP_URL ?>/cart"
                                    class="px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage == 'cart') ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' ?>">
                                    Cart <span id="cart-count" class="ml-1 bg-primary-600 text-white text-xs rounded-full w-5 h-5 inline-flex items-center justify-center">0</span>
                                </a>
                                <a href="<?= APP_URL ?>/orders"
                                    class="px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage == 'orders') ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' ?>">
                                    My Orders
                                </a>
                            <?php endif; ?>

                            <!-- Admin/Manager Navigation -->
                            <?php if ($auth->isAdmin()): ?>
                                <a href="<?= APP_URL ?>/admin/users"
                                    class="px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage == 'users') ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' ?>">
                                    Users
                                </a>
                            <?php endif; ?>

                            <?php if ($auth->isManager() || $auth->isAdmin()): ?>
                                <a href="<?= APP_URL ?>/manager/inventory"
                                    class="px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage == 'inventory') ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' ?>">
                                    Inventory
                                </a>
                            <?php endif; ?>

                            <?php if ($auth->isStaff() || $auth->isManager()): ?>
                                <a href="<?= APP_URL ?>/staff/orders"
                                    class="px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage == 'staff-orders') ? 'bg-primary-100 text-primary-700' : 'text-gray-700 hover:bg-gray-100' ?>">
                                    Manage Orders
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right side -->
                <div class="flex items-center space-x-4">
                    <?php if ($auth->isLoggedIn()): ?>
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center space-x-2 focus:outline-none">
                                <div class="w-8 h-8 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center font-semibold">
                                    <?= strtoupper(substr($auth->getUser()['first_name'], 0, 1)) ?>
                                </div>
                                <span class="hidden md:inline text-sm font-medium text-gray-700">
                                    <?= htmlspecialchars($auth->getUser()['first_name']) ?>
                                </span>
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10">
                                <a href="<?= APP_URL ?>/profile"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Profile
                                </a>
                                <a href="<?= APP_URL ?>/settings"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Settings
                                </a>
                                <div class="border-t border-gray-100"></div>
                                <a href="<?= APP_URL ?>/logout"
                                    class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                    Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/login"
                            class="btn-secondary text-sm">
                            Login
                        </a>
                        <a href="<?= APP_URL ?>/register"
                            class="btn-primary text-sm">
                            Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if ($session->has('flash')): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <?php foreach (['success', 'error', 'info', 'warning'] as $type): ?>
                <?php if ($message = $session->getFlash($type)): ?>
                    <div class="alert-<?= $type ?> animate-fade-in">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>