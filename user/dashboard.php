<?php
/**
 * User Dashboard
 */
require_once __DIR__ . '/../core/init.php';

if (!Auth::check()) {
    redirect(SITE_URL . '/auth/login.php');
}

$user = Auth::user();
$pageTitle = "User Dashboard - PS2 Gaming Portal";
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-12 space-y-8">
    <div class="bg-gradient-to-r from-indigo-900 to-purple-900 p-8 rounded-3xl text-white shadow-xl flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex items-center gap-6">
            <div class="w-20 h-20 bg-gray-800 border-2 border-indigo-400 rounded-2xl flex items-center justify-center text-3xl font-extrabold shadow-lg">
                <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
            </div>
            <div>
                <h1 class="text-3xl font-extrabold">Welcome back, <?php echo htmlspecialchars($user['username']); ?></h1>
                <p class="text-indigo-200 text-sm mt-1">Email: <?php echo htmlspecialchars($user['email']); ?> • Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="<?php echo SITE_URL; ?>/auth/logout.php" class="bg-red-600/80 hover:bg-red-600 px-6 py-3 rounded-xl text-sm font-semibold transition shadow-lg">Logout</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
