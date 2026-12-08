<?php
/**
 * Dynamic XML Sitemap for PS2 Gaming Portal
 */
require_once __DIR__ . '/core/init.php';

header("Content-Type: application/xml; charset=utf-8");

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc><?php echo SITE_URL; ?></loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc><?php echo SITE_URL; ?>/games/index.php</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc><?php echo SITE_URL; ?>/auth/login.php</loc>
        <changefreq>monthly</changefreq>
        <priority>0.5</priority>
    </url>
    <url>
        <loc><?php echo SITE_URL; ?>/auth/register.php</loc>
        <changefreq>monthly</changefreq>
        <priority>0.5</priority>
    </url>
    <?php
    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT slug, updated_at FROM games WHERE status = 'published' ORDER BY id DESC LIMIT 100");
        while ($game = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<url>';
            echo '<loc>' . SITE_URL . '/games/details.php?slug=' . htmlspecialchars($game['slug']) . '</loc>';
            echo '<lastmod>' . date('Y-m-d', strtotime($game['updated_at'] ?? 'now')) . '</lastmod>';
            echo '<changefreq>weekly</changefreq>';
            echo '<priority>0.8</priority>';
            echo '</url>';
        }
    } catch (Exception $e) {
        // Fallback if db not ready
    }
    ?>
</urlset>
