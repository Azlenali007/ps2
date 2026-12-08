<?php
/**
 * Admin Dashboard
 */
require_once __DIR__ . '/../core/init.php';

if (!AdminAuth::check()) {
    redirect(SITE_URL . '/admin/login.php');
}

$admin = AdminAuth::admin();
$db = Database::getInstance()->getConnection();

$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalGames = $db->query("SELECT COUNT(*) FROM games")->fetchColumn();
$totalPlaySessions = $db->query("SELECT SUM(play_count) FROM games")->fetchColumn() ?: 0;
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - PS2 Gaming Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 border-r border-gray-800 p-6 flex flex-col justify-between hidden md:flex">
        <div class="space-y-6">
            <div class="flex items-center space-x-3">
                <span class="text-lg font-extrabold text-purple-400">PS2 ADMIN</span>
            </div>
            <nav class="space-y-1">
                <a href="#" class="block px-4 py-2.5 rounded-xl bg-purple-600 text-white font-semibold text-sm">Dashboard</a>
                <a href="<?php echo SITE_URL; ?>/admin/logout.php" class="block px-4 py-2.5 rounded-xl text-red-400 hover:bg-gray-800 text-sm font-semibold">Logout</a>
            </nav>
        </div>
    </aside>

    <main class="flex-grow p-8 space-y-8 overflow-y-auto">
        <div class="flex justify-between items-center bg-gray-900 border border-gray-800 p-6 rounded-2xl">
            <div>
                <h1 class="text-3xl font-extrabold text-white">Admin Control Center</h1>
                <p class="text-sm text-gray-400 mt-1">Logged in as <?php echo htmlspecialchars($admin['username']); ?> (<?php echo $admin['role']; ?>)</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl">
                <p class="text-sm text-gray-400 font-medium">Total Registered Users</p>
                <p class="text-3xl font-extrabold text-white mt-2"><?php echo number_format($totalUsers); ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl">
                <p class="text-sm text-gray-400 font-medium">Active Game ISOs</p>
                <p class="text-3xl font-extrabold text-white mt-2"><?php echo number_format($totalGames); ?></p>
            </div>
            <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl">
                <p class="text-sm text-gray-400 font-medium">Total Game Plays</p>
                <p class="text-3xl font-extrabold text-white mt-2"><?php echo number_format($totalPlaySessions); ?></p>
            </div>
        </div>
    </main>
</body>
</html>
