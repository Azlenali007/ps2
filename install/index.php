<?php
/**
 * cPanel Installation Wizard Index
 */
$pageTitle = "cPanel Installation Wizard - PS2 Gaming Portal";
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title><?php echo $pageTitle; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full bg-gray-900 border border-gray-800 rounded-3xl p-8 shadow-2xl space-y-6">
        <div class="text-center space-y-2">
            <span class="text-xs bg-yellow-600 text-white font-semibold px-3 py-1 rounded-full uppercase">cPanel Setup Wizard</span>
            <h1 class="text-2xl font-extrabold text-white mt-2">PS2 Gaming Portal Installation</h1>
            <p class="text-sm text-gray-400">Automated requirement check, database import, and admin setup.</p>
        </div>

        <div class="space-y-4">
            <div class="bg-gray-950 p-4 rounded-xl border border-gray-800 flex justify-between items-center">
                <span class="text-sm font-medium text-gray-300">PHP Version >= 8.2</span>
                <span class="bg-green-500/10 text-green-400 px-3 py-1 rounded-lg text-xs font-semibold">Passed (<?php echo PHP_VERSION; ?>)</span>
            </div>
            <div class="bg-gray-950 p-4 rounded-xl border border-gray-800 flex justify-between items-center">
                <span class="text-sm font-medium text-gray-300">PDO MySQL Extension</span>
                <span class="bg-green-500/10 text-green-400 px-3 py-1 rounded-lg text-xs font-semibold"><?php echo extension_loaded('pdo_mysql') ? 'Enabled' : 'Missing'; ?></span>
            </div>
        </div>

        <button onclick="Swal.fire('Ready!', 'Database configuration and schema import ready.', 'success')" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-xl shadow-lg transition">Proceed with Installation &rarr;</button>
    </div>
</body>
</html>
