<?php
require_once '../../app/config/constants.php';
$auth = new Auth();

// Redirect if already logged in
if ($auth->isLoggedIn()) {
    header('Location: ' . APP_URL . '/dashboard');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!$session->validateCSRFToken($csrf_token)) {
        $error = "Invalid CSRF token. Please try again.";
    } else {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];

        if ($auth->login($email, $password)) {
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        } else {
            $error = "Invalid email or password";
        }
    }
}

$pageTitle = 'Login - CafeResto';
$currentPage = 'login';
$csrf_token = $session->generateCSRFToken();

ob_start();
?>
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-lg bg-primary-600">
                <span class="text-white font-bold text-xl">CR</span>
            </div>
            <h2 class="mt-6 text-center text-3xl font-bold text-gray-900">
                Sign in to your account
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Or <a href="<?= APP_URL ?>/register" class="font-medium text-primary-600 hover:text-primary-500">create a new account</a>
            </p>
        </div>

        <div class="card">
            <?php if ($error): ?>
                <div class="alert-error mb-4">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert-success mb-4">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form class="space-y-6" method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                <div>
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" name="email" type="email" required
                        class="form-input" placeholder="you@example.com">
                </div>

                <div>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" name="password" type="password" required
                        class="form-input" placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember_me" type="checkbox"
                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="remember_me" class="ml-2 block text-sm text-gray-900">
                            Remember me
                        </label>
                    </div>

                    <div class="text-sm">
                        <a href="<?= APP_URL ?>/forgot-password" class="font-medium text-primary-600 hover:text-primary-500">
                            Forgot your password?
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full btn-primary">
                        Sign in
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Demo Accounts</span>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-3">
                    <div class="text-sm bg-gray-50 p-3 rounded-md">
                        <p class="font-semibold">Admin:</p>
                        <p>Email: admin@caferesto.com</p>
                        <p>Pass: admin123</p>
                    </div>
                    <div class="text-sm bg-gray-50 p-3 rounded-md">
                        <p class="font-semibold">Customer:</p>
                        <p>Email: customer@caferesto.com</p>
                        <p>Pass: customer123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include '../../views/layouts/header.php';
echo $content;
include '../../views/layouts/footer.php';
?>