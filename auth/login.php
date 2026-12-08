<?php
/**
 * User Login Page
 */
require_once __DIR__ . '/../core/init.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (Auth::login($email, $password)) {
        redirect(SITE_URL . '/user/dashboard.php');
    } else {
        $error = 'Invalid email or password, or account is blocked.';
    }
}

$pageTitle = "Login - PS2 Gaming Portal";
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-gray-900 border border-gray-800 rounded-3xl p-8 shadow-2xl space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-2xl font-extrabold text-white">Welcome Back</h1>
            <p class="text-sm text-gray-400">Sign in to your PS2 Gaming Portal account</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-xl text-sm"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-400 mb-1">Email Address</label>
                <input type="email" name="email" required class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-400 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-600">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-xl shadow-lg transition">Sign In</button>
        </form>

        <p class="text-center text-xs text-gray-400">Don't have an account? <a href="<?php echo SITE_URL; ?>/auth/register.php" class="text-indigo-400 font-semibold hover:underline">Register here</a></p>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
