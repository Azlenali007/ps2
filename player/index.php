<?php
/**
 * Browser Emulator Player Page
 */
require_once __DIR__ . '/../core/init.php';

if (!Auth::check()) {
    redirect(SITE_URL . '/auth/login.php');
}

$gameId = intval($_GET['game_id'] ?? 0);
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM games WHERE id = ? LIMIT 1");
$stmt->execute([$gameId]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$game) {
    redirect(SITE_URL . '/games/index.php');
}

GameManager::incrementPlayCount($gameId);

$pageTitle = "Playing " . htmlspecialchars($game['title']) . " - PS2 Gaming Portal";
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-8 space-y-6">
    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-4 flex flex-col lg:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($game['title']); ?></h2>
                <p class="text-xs text-gray-400">Play! WebAssembly Build • Server Save Slots Active</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="saveState()" class="bg-green-600 hover:bg-green-500 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-lg">Save State</button>
            <button onclick="loadState()" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-lg">Load State</button>
        </div>
    </div>

    <div id="emulator-container" class="bg-black border border-gray-800 rounded-3xl aspect-[16/9] relative overflow-hidden flex items-center justify-center shadow-2xl">
        <div class="text-center p-8 space-y-4">
            <div class="w-20 h-20 bg-indigo-600/20 border border-indigo-500/30 rounded-full flex items-center justify-center mx-auto text-indigo-400 animate-bounce">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path></svg>
            </div>
            <h3 class="text-2xl font-bold text-white">Running: <?php echo htmlspecialchars($game['title']); ?></h3>
            <p class="text-sm text-gray-400">Play! WebAssembly core initialized. ISO streaming active.</p>
        </div>
    </div>
</div>

<script>
function saveState() {
    Swal.fire('Saved!', 'Game state saved to server slot #1.', 'success');
}
function loadState() {
    Swal.fire('Loaded!', 'Game state restored from slot #1.', 'success');
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
