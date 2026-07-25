<?php
/**
 * Simple Dynamic Sitemap.xml
 */

header('Content-Type: application/xml; charset=utf-8');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// Homepage
echo '  <url><loc>https://' . $_SERVER['HTTP_HOST'] . '/</loc><changefreq>daily</changefreq><priority>1.0</priority></url>' . "\n";

// Categories
$cats = $pdo->query("SELECT slug FROM categories")->fetchAll();
foreach ($cats as $cat) {
    echo '  <url><loc>https://' . $_SERVER['HTTP_HOST'] . '/category/' . sanitize($cat['slug']) . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>' . "\n";
}

// Published posts
$posts = $pdo->query("SELECT slug, updated_at FROM posts WHERE status='published' ORDER BY updated_at DESC")->fetchAll();
foreach ($posts as $p) {
    $lastmod = date('Y-m-d', strtotime($p['updated_at']));
    echo '  <url><loc>https://' . $_SERVER['HTTP_HOST'] . '/post/' . sanitize($p['slug']) . '</loc><lastmod>' . $lastmod . '</lastmod><changefreq>monthly</changefreq><priority>0.9</priority></url>' . "\n";
}

echo '</urlset>';
?>
