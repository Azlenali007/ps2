<?php
/**
 * Game Card Component
 */
if (!isset($game)) return;
?>
<div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden group hover:border-indigo-600 transition duration-300 shadow-xl flex flex-col">
    <div class="aspect-[3/4] relative overflow-hidden bg-gray-950">
        <img src="<?php echo htmlspecialchars($game['cover_image'] ?? SITE_URL . '/assets/images/default-cover.webp'); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        <span class="absolute top-3 left-3 bg-indigo-600 text-white text-xs font-semibold px-2.5 py-1 rounded-full uppercase"><?php echo htmlspecialchars($game['category_name'] ?? 'Action'); ?></span>
    </div>
    <div class="p-5 flex flex-col flex-grow justify-between">
        <div>
            <h3 class="text-lg font-bold text-white group-hover:text-indigo-400 transition"><?php echo htmlspecialchars($game['title']); ?></h3>
            <p class="text-xs text-gray-400 mt-1"><?php echo htmlspecialchars($game['developer'] ?? 'Developer'); ?> (<?php echo htmlspecialchars($game['release_year'] ?? '2004'); ?>)</p>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-800 flex items-center justify-between">
            <span class="text-xs text-gray-400"><?php echo number_format($game['play_count'] ?? 0); ?> plays</span>
            <a href="<?php echo SITE_URL; ?>/games/details.php?slug=<?php echo htmlspecialchars($game['slug']); ?>" class="bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-md shadow-indigo-600/30 flex items-center gap-1.5">
                Play Now
            </a>
        </div>
    </div>
</div>
