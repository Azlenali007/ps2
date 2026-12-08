<?php
/**
 * PS2 Gaming Portal - Homepage
 */
require_once __DIR__ . '/core/init.php';

// Fetch featured games, trending games, categories
$db = Database::getInstance()->getConnection();
$featuredGames = [];
$trendingGames = [];
$categories = [];

try {
    $stmt = $db->query("SELECT g.*, c.name as category_name FROM games g LEFT JOIN categories c ON g.category_id = c.id WHERE g.status = 'published' AND g.is_featured = 1 ORDER BY g.id DESC LIMIT 6");
    $featuredGames = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $db->query("SELECT g.*, c.name as category_name FROM games g LEFT JOIN categories c ON g.category_id = c.id WHERE g.status = 'published' ORDER BY g.play_count DESC LIMIT 8");
    $trendingGames = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $db->query("SELECT c.*, COUNT(g.id) as game_count FROM categories c LEFT JOIN games g ON c.id = g.category_id GROUP BY c.id ORDER BY c.name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // Database might need installation
    if (!file_exists(__DIR__ . '/config/database.php') || !is_installed()) {
        header("Location: " . SITE_URL . "/install/");
        exit;
    }
}

$pageTitle = "PS2 Gaming Portal - Play Classic PlayStation 2 Games in Browser";
include __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner / Featured Carousel -->
<section class="relative bg-gradient-to-r from-purple-900 via-indigo-900 to-gray-900 text-white py-20 px-4 overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#6366f1_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="max-w-7xl mx-auto relative z-10 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-block bg-indigo-600 text-indigo-100 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider mb-4">Play! WebAssembly Engine</span>
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight mb-6">Experience Legendary PS2 Games Online</h1>
            <p class="text-lg text-gray-300 mb-8">Play classic PlayStation 2 games directly inside your web browser with our high-performance Play! WebAssembly engine. Server-side save states, high compatibility, and zero downloads required.</p>
            <div class="flex flex-wrap gap-4">
                <a href="<?php echo SITE_URL; ?>/games/index.php" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-4 rounded-xl shadow-lg transition flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Explore Game Library
                </a>
                <a href="<?php echo SITE_URL; ?>/auth/register.php" class="bg-gray-800 hover:bg-gray-700 text-gray-200 font-bold px-8 py-4 rounded-xl border border-gray-700 transition">
                    Create Free Account
                </a>
            </div>
        </div>
        <div class="relative">
            <div class="bg-gradient-to-tr from-purple-600 to-indigo-500 rounded-3xl p-1 shadow-2xl transform rotate-1 hover:rotate-0 transition duration-300">
                <div class="bg-gray-900 rounded-[22px] p-6 text-center">
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex space-x-2">
                            <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                            <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-mono">Play! v0.95 WASM</span>
                    </div>
                    <div class="bg-black rounded-xl aspect-video flex items-center justify-center relative overflow-hidden group shadow-inner">
                        <img src="<?php echo SITE_URL; ?>/assets/images/default-cover.webp" alt="PS2 Emulator" class="object-cover w-full h-full opacity-60 group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <div class="w-16 h-16 bg-indigo-600 text-white rounded-full flex items-center justify-center shadow-xl group-hover:scale-110 transition">
                                <svg class="w-8 h-8 ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M6 4l12 6-12 6V4z"/></svg>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-400 mt-4">Instant browser launch with 3 save slots per game</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-12 bg-gray-950 px-4">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-2">
            <span class="w-2 h-6 bg-indigo-500 rounded-full"></span> Browse Categories
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <?php foreach ($categories as $cat): ?>
                <a href="<?php echo SITE_URL; ?>/games/category.php?slug=<?php echo $cat['slug']; ?>" class="bg-gray-900 hover:bg-indigo-950 border border-gray-800 hover:border-indigo-600 p-4 rounded-xl text-center transition group">
                    <h3 class="text-white font-semibold group-hover:text-indigo-400 transition"><?php echo htmlspecialchars($cat['name']); ?></h3>
                    <p class="text-xs text-gray-400 mt-1"><?php echo $cat['game_count']; ?> Games</p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Trending Games Section -->
<section class="py-12 bg-gray-900 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                <span class="w-2 h-6 bg-purple-500 rounded-full"></span> Trending Games
            </h2>
            <a href="<?php echo SITE_URL; ?>/games/index.php" class="text-indigo-400 hover:text-indigo-300 text-sm font-semibold flex items-center gap-1">View All &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($trendingGames as $game): ?>
                <?php include __DIR__ . '/includes/game-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
