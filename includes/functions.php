<?php
/**
 * Helper Functions - Blog PHP Native
 * Reusable functions for the entire application
 */

// =====================================================
// SLUG & STRING UTILITIES
// =====================================================

/**
 * Generate URL-friendly slug from string
 */
function generateSlug($string, $pdo = null, $table = 'posts', $excludeId = null) {
    // Remove HTML tags and special chars
    $string = strip_tags($string);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    $slug = preg_replace('/-+/', '-', $slug); // Remove duplicate dashes
    $slug = trim($slug, '-');

    if (empty($slug)) {
        $slug = 'untitled-' . time();
    }

    // Make unique if PDO provided
    if ($pdo) {
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $sql = "SELECT id FROM {$table} WHERE slug = :slug";
            if ($excludeId) {
                $sql .= " AND id != :excludeId";
            }
            $stmt = $pdo->prepare($sql);
            $params = ['slug' => $slug];
            if ($excludeId) {
                $params['excludeId'] = $excludeId;
            }
            $stmt->execute($params);

            if (!$stmt->fetch()) {
                break; // Slug is unique
            }
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
    }

    return $slug;
}

/**
 * Clean and sanitize string for output (XSS protection)
 */
function sanitize($string) {
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

/**
 * Create excerpt from content (strip tags + limit words)
 */
function getExcerpt($content, $limit = 30) {
    $text = strip_tags($content);
    $words = explode(' ', $text);
    if (count($words) > $limit) {
        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }
    return $text;
}

/**
 * Format date in Indonesian style
 */
function formatDate($date, $format = 'd F Y') {
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $day = date('d', $timestamp);
    $month = $months[(int)date('m', $timestamp)];
    $year = date('Y', $timestamp);
    $time = date('H:i', $timestamp);

    if ($format === 'd F Y') {
        return "$day $month $year";
    } elseif ($format === 'd F Y H:i') {
        return "$day $month $year $time";
    }
    return date($format, $timestamp);
}

/**
 * Time ago (relative time)
 */
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) return 'baru saja';
    if ($diff < 3600) return floor($diff / 60) . ' menit lalu';
    if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
    if ($diff < 604800) return floor($diff / 86400) . ' hari lalu';

    return formatDate($datetime);
}

// =====================================================
// CSRF PROTECTION
// =====================================================

/**
 * Generate CSRF token and store in session
 */
function generateCsrfToken() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCsrfToken($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

/**
 * Get hidden CSRF input field (for forms)
 */
function csrfField() {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . sanitize($token) . '">';
}

// =====================================================
// AUTHENTICATION
// =====================================================

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Require admin login (redirect if not)
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: /admin/login.php');
        exit;
    }
}

/**
 * Get current admin user data
 */
function getCurrentAdmin($pdo) {
    if (!isAdminLoggedIn()) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT id, username, email, full_name FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}

/**
 * Login admin
 */
function loginAdmin($pdo, $username, $password) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        return true;
    }
    return false;
}

/**
 * Logout admin
 */
function logoutAdmin() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

// =====================================================
// FILE UPLOAD (Featured Image)
// =====================================================

/**
 * Upload featured image with validation
 * Returns filename on success, false on failure
 */
function uploadFeaturedImage($file, $uploadDir = 'assets/uploads/') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Resolve to absolute path for reliability (works regardless of CWD)
    if (!str_starts_with($uploadDir, '/')) {
        $base = dirname(__DIR__);
        $uploadDir = $base . '/' . ltrim($uploadDir, '/');
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    // Validate type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        return 'error_type';
    }

    // Validate size
    if ($file['size'] > $maxSize) {
        return 'error_size';
    }

    // Generate safe unique filename
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '', pathinfo($file['name'], PATHINFO_FILENAME));
    $filename = $safeName . '-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);

    $destination = rtrim($uploadDir, '/') . '/' . $filename;

    // Ensure directory exists with proper permissions
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }
    chmod($uploadDir, 0775);

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }

    return false;
}

/**
 * Delete featured image file
 */
function deleteFeaturedImage($filename, $uploadDir = 'assets/uploads/') {
    if (empty($filename)) return false;

    // Resolve to absolute path
    if (!str_starts_with($uploadDir, '/')) {
        $base = dirname(__DIR__);
        $uploadDir = $base . '/' . ltrim($uploadDir, '/');
    }

    $path = rtrim($uploadDir, '/') . '/' . basename($filename);
    if (file_exists($path)) {
        return unlink($path);
    }
    return false;
}

// =====================================================
// DATABASE HELPERS
// =====================================================

/**
 * Get all categories (for dropdowns and nav)
 */
function getAllCategories($pdo) {
    $stmt = $pdo->query("SELECT id, name, slug FROM categories ORDER BY name ASC");
    return $stmt->fetchAll();
}

/**
 * Get single post by slug (public)
 */
function getPostBySlug($pdo, $slug) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name, c.slug AS category_slug, u.full_name AS author
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN users u ON p.user_id = u.id
        WHERE p.slug = ? AND p.status = 'published'
        LIMIT 1
    ");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

/**
 * Get related posts
 */
function getRelatedPosts($pdo, $postId, $categoryId, $limit = 3) {
    $stmt = $pdo->prepare("
        SELECT id, title, slug, featured_image, created_at
        FROM posts
        WHERE category_id = ? AND id != ? AND status = 'published'
        ORDER BY created_at DESC
        LIMIT ?
    ");
    $stmt->execute([$categoryId, $postId, $limit]);
    return $stmt->fetchAll();
}

/**
 * Get approved comments for a post
 */
function getApprovedComments($pdo, $postId) {
    $stmt = $pdo->prepare("
        SELECT * FROM comments 
        WHERE post_id = ? AND status = 'approved' 
        ORDER BY created_at ASC
    ");
    $stmt->execute([$postId]);
    return $stmt->fetchAll();
}

// =====================================================
// PAGINATION
// =====================================================

/**
 * Simple pagination helper
 */
function paginate($total, $perPage, $currentPage) {
    $totalPages = ceil($total / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));

    return [
        'current' => $currentPage,
        'total' => $totalPages,
        'per_page' => $perPage,
        'from' => ($currentPage - 1) * $perPage + 1,
        'to' => min($currentPage * $perPage, $total),
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
        'prev_page' => $currentPage - 1,
        'next_page' => $currentPage + 1
    ];
}

// =====================================================
// REDIRECT & MESSAGES
// =====================================================

function redirect($url) {
    header("Location: $url");
    exit;
}

function setFlashMessage($key, $message) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'][$key] = $message;
}

function getFlashMessage($key) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

// =====================================================
// ADMIN DASHBOARD STATS
// =====================================================

function getDashboardStats($pdo) {
    $stats = [];

    $stats['total_posts'] = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    $stats['published_posts'] = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
    $stats['draft_posts'] = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='draft'")->fetchColumn();
    $stats['total_categories'] = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $stats['pending_comments'] = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
    $stats['total_comments'] = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();

    // Latest posts
    $stmt = $pdo->query("SELECT id, title, slug, status, created_at FROM posts ORDER BY created_at DESC LIMIT 5");
    $stats['latest_posts'] = $stmt->fetchAll();

    return $stats;
}
?>
