<?php
/**
 * Router for PHP Built-in Development Server
 * 
 * This file emulates .htaccess + front controller behavior so that
 * clean URLs work when you run:
 * 
 *     php -S 127.0.0.1:1234 -t . router.php
 * 
 * It allows:
 *   - /post/slug-here
 *   - /category/teknologi
 *   - /about
 *   - /search?q=...
 *   - Admin panel (/admin/, /admin/post/, etc.)
 * 
 * Static files (CSS, JS, images, uploads) are still served directly.
 */

// Get requested path
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Normalize: remove trailing slash for file checks (but keep original for routing)
$checkPath = rtrim($uri, '/');
$fullPath = __DIR__ . $checkPath;

// 1. If this is a real FILE (CSS, JS, images, uploads, or admin/*.php), serve it directly.
if (is_file($fullPath)) {
    // For PHP files (especially in /admin/), execute them directly
    if (str_ends_with($fullPath, '.php')) {
        require $fullPath;
        exit;
    }
    // For everything else (images, css, etc.), let the built-in server handle it
    return false;
}

// 2. If this is a DIRECTORY that contains an index.php (e.g. /admin/, /admin/post/)
if (is_dir($fullPath) && is_file($fullPath . '/index.php')) {
    require $fullPath . '/index.php';
    exit;
}

// 3. If requesting the root with trailing slash, just require the main index
if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    exit;
}

// 4. Everything else (clean URLs like /post/xxx, /category/yyy, /search, /about, ...)
require __DIR__ . '/index.php';
?>
