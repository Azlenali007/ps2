<?php
/**
 * Game Details Page
 */
require_once __DIR__ . '/../core/init.php';

$slug = $_GET['slug'] ?? '';
$game = GameManager::getBySlug($slug);

if (!$game) {
    redirect(SITE_URL . '/games/index.php');
}

$pageTitle = htmlspecialchars($game['title']) . " - PS2 Gaming Portal";
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="bg-gray-900 border border-gray-800 rounded-3xl p-8 grid grid-cols-1 md:grid-cols-3 gap-8 shadow-2xl">
        <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-gray-950 border border-gray-800">
            <img src="<?php echo htmlspecialchars($game['cover_image'] ?? SITE_URL . '/assets/images/default-cover.webp'); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="w-full h-full object-cover">
        </div>
        <div class="md:col-span-2 space-y-6">
            <span class="bg-indigo-600 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase"><?php echo htmlspecialchars($game['category_name'] ?? 'Action'); ?></span>
            <h1 class="text-4xl font-extrabold text-white"><?php echo htmlspecialchars($game['title']); ?></h1>
            <p class="text-gray-300 leading-relaxed"><?php echo nl2br(htmlspecialchars($game['description'])); ?></p>
            
            <div class="grid grid-cols-2 gap-4 py-4 border-y border-gray-800 text-sm">
                <div><span class="text-gray-400">Developer:</span> <span class="text-white font-semibold"><?php echo htmlspecialchars($game['developer']); ?></span></div>
                <div><span class="text-gray-400">Release Year:</span> <span class="text-white font-semibold"><?php echo htmlspecialchars($game['release_year']); ?></span></div>
                <div><span class="text-gray-400">Publisher:</span> <span class="text-white font-semibold"><?php echo htmlspecialchars($game['publisher']); ?></span></div>
                <div><span class="text-gray-400">Total Plays:</span> <span class="text-white font-semibold"><?php echo number_format($game['play_count']); ?></span></div>
            </div>

            <div class="flex gap-4 pt-4">
                <?php if (Auth::check()): ?>
                    <a href="<?php echo SITE_URL; ?>/player/index.php?game_id=<?php echo $game['id']; ?>" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-4 rounded-xl shadow-lg transition flex items-center gap-3">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M6 4l12 6-12 6V4z"/></svg> Play Game Now
                    </a>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/auth/login.php?redirect=games/details.php?slug=<?php echo $slug; ?>" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-4 rounded-xl shadow-lg transition flex items-center gap-3">
                        Login to Play
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
