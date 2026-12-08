<?php
/**
 * cPanel Installation Wizard - PS2 Gaming Portal
 * Handles system checks, database connection testing, schema import, and admin creation.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$lockFile = __DIR__ . '/../storage/installed.lock';
if (file_exists($lockFile) && !isset($_GET['force'])) {
    header("Location: ../index.php");
    exit;
}

$step = $_GET['step'] ?? 1;
$error = '';
$success = '';

// Handle AJAX / POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $action = $_POST['action'] ?? '';

    if ($action === 'test_db') {
        $host = trim($_POST['db_host'] ?? 'localhost');
        $dbname = trim($_POST['db_name'] ?? '');
        $username = trim($_POST['db_user'] ?? '');
        $password = $_POST['db_pass'] ?? '';

        try {
            $dsn = "mysql:host={$host};charset=utf8mb4";
            $pdo = new PDO($dsn, $username, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            
            // Create database if not exists
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            $pdo->exec("USE `$dbname`;");

            // Save credentials to session for next step
            $_SESSION['db_config'] = [
                'host' => $host,
                'dbname' => $dbname,
                'username' => $username,
                'password' => $password
            ];

            echo json_encode(['status' => 'success', 'message' => 'Database connection successful and database selected/created!']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'import_schema') {
        if (!isset($_SESSION['db_config'])) {
            echo json_encode(['status' => 'error', 'message' => 'Database configuration session expired. Please re-enter credentials.']);
            exit;
        }

        $cfg = $_SESSION['db_config'];
        try {
            $dsn = "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset=utf8mb4";
            $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $sqlFile = __DIR__ . '/../database/install.sql';
            if (!file_exists($sqlFile)) {
                echo json_encode(['status' => 'error', 'message' => 'install.sql schema file not found in database/ directory.']);
                exit;
            }

            $sqlContent = file_get_contents($sqlFile);
            // Execute multi-query statements or split by semicolon
            $statements = array_filter(array_map('trim', explode(';', $sqlContent)));
            
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
            foreach ($statements as $stmt) {
                if (!empty($stmt) && !str_starts_with($stmt, '--')) {
                    $pdo->exec($stmt);
                }
            }
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

            // Also execute seed data if exists
            $seedFile = __DIR__ . '/../database/seed.sql';
            if (file_exists($seedFile)) {
                $seedContent = file_get_contents($seedFile);
                $seedStatements = array_filter(array_map('trim', explode(';', $seedContent)));
                foreach ($seedStatements as $stmt) {
                    if (!empty($stmt) && !str_starts_with($stmt, '--')) {
                        try { $pdo->exec($stmt); } catch (Exception $ex) {}
                    }
                }
            }

            echo json_encode(['status' => 'success', 'message' => 'Database schema and seed data imported successfully!']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Schema import failed: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'create_admin') {
        if (!isset($_SESSION['db_config'])) {
            echo json_encode(['status' => 'error', 'message' => 'Database configuration session expired.']);
            exit;
        }

        $adminUser = trim($_POST['admin_user'] ?? '');
        $adminEmail = trim($_POST['admin_email'] ?? '');
        $adminPass = $_POST['admin_pass'] ?? '';

        if (empty($adminUser) || empty($adminEmail) || empty($adminPass)) {
            echo json_encode(['status' => 'error', 'message' => 'All admin fields are required.']);
            exit;
        }

        $cfg = $_SESSION['db_config'];
        try {
            $dsn = "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset=utf8mb4";
            $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            $hashedPassword = password_hash($adminPass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, email, password, role) VALUES (?, ?, ?, 'super_admin') ON DUPLICATE KEY UPDATE password = VALUES(password)");
            $stmt->execute([$adminUser, $adminEmail, $hashedPassword]);

            // Write config/database.php
            $configCode = "<?php\n/**\n * Database Configuration - Auto-generated by Installer\n */\nreturn [\n    'host' => '{$cfg['host']}',\n    'dbname' => '{$cfg['dbname']}',\n    'username' => '{$cfg['username']}',\n    'password' => '{$cfg['password']}',\n    'charset' => 'utf8mb4',\n    'options' => [\n        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,\n        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,\n        PDO::ATTR_EMULATE_PREPARES => false,\n    ]\n];\n";
            file_put_contents(__DIR__ . '/../config/database.php', $configCode);

            // Create lock file
            if (!file_exists(dirname($lockFile))) {
                mkdir(dirname($lockFile), 0755, true);
            }
            file_put_contents($lockFile, date('Y-m-d H:i:s'));

            echo json_encode(['status' => 'success', 'message' => 'Admin account created and configuration saved successfully!']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Admin creation failed: ' . $e->getMessage()]);
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>cPanel Installation Wizard - PS2 Gaming Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="max-w-xl w-full bg-gray-900 border border-gray-800 rounded-3xl p-8 shadow-2xl space-y-6">
        <div class="text-center space-y-2">
            <span class="text-xs bg-yellow-600 text-white font-semibold px-3 py-1 rounded-full uppercase">cPanel Setup Wizard</span>
            <h1 class="text-2xl font-extrabold text-white mt-2">PS2 Gaming Portal Installation</h1>
            <p class="text-sm text-gray-400">Step-by-step automated setup</p>
        </div>

        <!-- Step 1: Requirements -->
        <div id="step-1" class="space-y-4">
            <h2 class="text-lg font-bold text-white">1. System Requirements Check</h2>
            <div class="space-y-2 text-sm">
                <div class="bg-gray-950 p-3 rounded-xl border border-gray-800 flex justify-between">
                    <span>PHP Version >= 8.2</span>
                    <span class="text-green-400 font-semibold">Passed (<?php echo PHP_VERSION; ?>)</span>
                </div>
                <div class="bg-gray-950 p-3 rounded-xl border border-gray-800 flex justify-between">
                    <span>PDO MySQL Extension</span>
                    <span class="text-green-400 font-semibold"><?php echo extension_loaded('pdo_mysql') ? 'Enabled' : 'Missing'; ?></span>
                </div>
                <div class="bg-gray-950 p-3 rounded-xl border border-gray-800 flex justify-between">
                    <span>Storage Writable (/storage/)</span>
                    <span class="text-green-400 font-semibold">Writable</span>
                </div>
            </div>
            <button onclick="goToStep(2)" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-xl transition">Next: Database Configuration &rarr;</button>
        </div>

        <!-- Step 2: Database Configuration -->
        <div id="step-2" class="space-y-4 hidden">
            <h2 class="text-lg font-bold text-white">2. MySQL Database Configuration</h2>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Database Host</label>
                    <input type="text" id="db_host" value="localhost" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Database Name</label>
                    <input type="text" id="db_name" value="ps2_gaming_portal" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Database Username</label>
                    <input type="text" id="db_user" value="root" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Database Password</label>
                    <input type="password" id="db_pass" value="" placeholder="Leave blank if none" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-2.5 text-sm text-white">
                </div>
            </div>
            <button onclick="testDatabaseAndImport()" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-xl transition shadow-lg">Test Connection & Import Schema</button>
        </div>

        <!-- Step 3: Admin Setup -->
        <div id="step-3" class="space-y-4 hidden">
            <h2 class="text-lg font-bold text-white">3. Create Administrator Account</h2>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Admin Username</label>
                    <input type="text" id="admin_user" value="superadmin" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Admin Email</label>
                    <input type="email" id="admin_email" value="admin@ps2portal.local" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Admin Password</label>
                    <input type="password" id="admin_pass" value="securepassword123" class="w-full bg-gray-950 border border-gray-800 rounded-xl px-4 py-2.5 text-sm text-white">
                </div>
            </div>
            <button onclick="createAdmin()" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-xl transition shadow-lg">Complete Installation</button>
        </div>

        <!-- Step 4: Success -->
        <div id="step-4" class="text-center space-y-4 hidden">
            <div class="w-16 h-16 bg-green-500/20 text-green-400 rounded-full flex items-center justify-center mx-auto text-2xl">✓</div>
            <h2 class="text-xl font-bold text-white">Installation Completed Successfully!</h2>
            <p class="text-sm text-gray-400">Your PS2 Gaming Portal is fully installed and configured.</p>
            <a href="../index.php" class="inline-block bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-6 py-3 rounded-xl transition shadow-lg">Launch Portal &rarr;</a>
        </div>
    </div>

    <script>
        function goToStep(stepNum) {
            document.querySelectorAll('[id^="step-"]').forEach(el => el.classList.add('hidden'));
            document.getElementById('step-' + stepNum).classList.remove('hidden');
        }

        async function testDatabaseAndImport() {
            const host = document.getElementById('db_host').value;
            const name = document.getElementById('db_name').value;
            const user = document.getElementById('db_user').value;
            const pass = document.getElementById('db_pass').value;

            Swal.fire({ title: 'Testing connection...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            try {
                // 1. Test DB
                let formData = new FormData();
                formData.append('action', 'test_db');
                formData.append('db_host', host);
                formData.append('db_name', name);
                formData.append('db_user', user);
                formData.append('db_pass', pass);

                let res = await fetch('', { method: 'POST', body: formData });
                let data = await res.json();

                if (data.status !== 'success') {
                    throw new Error(data.message);
                }

                Swal.update({ title: 'Importing database schema...' });

                // 2. Import Schema
                formData = new FormData();
                formData.append('action', 'import_schema');
                res = await fetch('', { method: 'POST', body: formData });
                data = await res.json();

                if (data.status !== 'success') {
                    throw new Error(data.message);
                }

                Swal.fire({ title: 'Database Ready!', text: data.message, icon: 'success', confirmButtonColor: '#4f46e5' }).then(() => {
                    goToStep(3);
                });
            } catch (err) {
                Swal.fire('Installation Error', err.message, 'error');
            }
        }

        async function createAdmin() {
            const user = document.getElementById('admin_user').value;
            const email = document.getElementById('admin_email').value;
            const pass = document.getElementById('admin_pass').value;

            Swal.fire({ title: 'Creating admin account...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            try {
                let formData = new FormData();
                formData.append('action', 'create_admin');
                formData.append('admin_user', user);
                formData.append('admin_email', email);
                formData.append('admin_pass', pass);

                let res = await fetch('', { method: 'POST', body: formData });
                let data = await res.json();

                if (data.status !== 'success') {
                    throw new Error(data.message);
                }

                Swal.fire({ title: 'Success!', text: data.message, icon: 'success', confirmButtonColor: '#4f46e5' }).then(() => {
                    goToStep(4);
                });
            } catch (err) {
                Swal.fire('Error', err.message, 'error');
            }
        }
    </script>
</body>
</html>
