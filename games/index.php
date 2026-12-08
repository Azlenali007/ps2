<?php
/**
 * Games Library Page
 */
require_once __DIR__ . '/../core/init.php';

$games = GameManager::getAllPublished();
$pageTitle = "Game Library - PS2 Gaming Portal";

include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-8 space-y-8">
    <div class="bg-gray-900 p-6 rounded-2xl border border-gray-800 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-white">PS2 Game Library</h1>
            <p class="text-sm text-gray-400 mt-1">Explore all available PlayStation 2 game titles.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach ($games as $game): ?>
            <?php include __DIR__ . '/../includes/game-card.php'; ?>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
