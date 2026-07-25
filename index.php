<?php
/**
 * Front Controller - BlogPHP Native
 * All public requests are routed here via .htaccess
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Start session for flash messages etc.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Parse request path
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = trim($requestUri, '/');

// Default to home
if (empty($requestUri) || $requestUri === 'index.php') {
    $route = 'home';
    $params = [];
} else {
    $segments = explode('/', $requestUri);
    
    // Possible routes:
    // post/slug-here
    // category/slug
    // about
    // search?q=...
    // category (list all categories)
    
    if ($segments[0] === 'post' && isset($segments[1])) {
        $route = 'post';
        $params['slug'] = $segments[1];
    } elseif ($segments[0] === 'category' && isset($segments[1])) {
        $route = 'category';
        $params['slug'] = $segments[1];
    } elseif ($segments[0] === 'category') {
        $route = 'category-list';
    } elseif ($segments[0] === 'about') {
        $route = 'about';
    } elseif ($segments[0] === 'search') {
        $route = 'search';
    } elseif ($segments[0] === 'sitemap.xml') {
        $route = 'sitemap';
    } else {
        $route = '404';
    }
}

// Include header (sets $pdo, etc.)
$pageTitle = 'Beranda';
$metaDescription = null;

// Route handling
switch ($route) {
    case 'home':
        $pageTitle = 'Beranda';
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/pages/home.php';
        require __DIR__ . '/includes/footer.php';
        break;

    case 'post':
        require __DIR__ . '/pages/post.php'; // This file handles header/footer itself
        break;

    case 'category':
        $pageTitle = 'Kategori';
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/pages/category.php';
        require __DIR__ . '/includes/footer.php';
        break;

    case 'category-list':
        $pageTitle = 'Semua Kategori';
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/pages/category-list.php';
        require __DIR__ . '/includes/footer.php';
        break;

    case 'about':
        $pageTitle = 'Tentang Kami';
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/pages/about.php';
        require __DIR__ . '/includes/footer.php';
        break;

    case 'search':
        $pageTitle = 'Pencarian';
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/pages/search.php';
        require __DIR__ . '/includes/footer.php';
        break;

    case 'sitemap':
        require __DIR__ . '/pages/sitemap.php';
        break;

    default:
        http_response_code(404);
        $pageTitle = 'Halaman Tidak Ditemukan';
        require __DIR__ . '/includes/header.php';
        require __DIR__ . '/pages/404.php';
        require __DIR__ . '/includes/footer.php';
        break;
}
?>
