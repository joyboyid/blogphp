<?php
/**
 * Site Header - Public & Admin
 * Includes Tailwind CSS via CDN + Dark mode + Navigation
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

$categories = [];
if (isset($pdo)) {
    $categories = getAllCategories($pdo);
}

$currentPage = basename($_SERVER['PHP_SELF']);
$isAdmin = isAdminLoggedIn();

// Determine if this is admin area
$isAdminArea = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' - ' : '' ?>BlogPHP Native</title>
    <meta name="description" content="<?= isset($metaDescription) ? sanitize($metaDescription) : 'Blog sederhana menggunakan PHP Native + MySQL dengan Quill.js dan Tailwind CSS.' ?>">
    
    <!-- Tailwind CSS Play CDN (Production: use proper build) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif']
                    }
                }
            }
        };
    </script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Quill.js CSS (for admin editor) -->
    <?php if ($isAdminArea): ?>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <?php endif; ?>
    
    <style>
        /* Additional nice styles */
        .post-content h2 { font-size: 1.5rem; font-weight: 700; margin-top: 1.5rem; margin-bottom: 0.75rem; }
        .post-content h3 { font-size: 1.25rem; font-weight: 600; margin-top: 1.25rem; margin-bottom: 0.5rem; }
        .post-content p { margin-bottom: 1rem; line-height: 1.75; }
        .post-content ul, .post-content ol { margin-left: 1.25rem; margin-bottom: 1rem; }
        .post-content a { color: #3b82f6; text-decoration: underline; }
        .post-content img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 1rem 0; }
        .post-content blockquote { border-left: 4px solid #64748b; padding-left: 1rem; font-style: italic; color: #64748b; margin: 1rem 0; }
        
        .dark .post-content a { color: #60a5fa; }
        .dark .post-content blockquote { color: #94a3b8; }

        .nav-link {
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            color: rgb(59 130 246);
        }
        .dark .nav-link:hover {
            color: rgb(96 165 250);
        }

        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }
        .dark .card:hover {
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.3), 0 4px 6px -4px rgb(0 0 0 / 0.3);
        }

        .quill-container {
            background: white;
        }
        .dark .quill-container .ql-container {
            background: #1e293b;
            color: #e2e8f0;
        }
        .dark .quill-container .ql-toolbar {
            background: #334155;
            border-color: #475569;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 min-h-screen flex flex-col">
    <!-- Top Navigation -->
    <nav class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-x-3">
                    <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-xl">B</span>
                    </div>
                    <div>
                        <span class="font-bold text-xl tracking-tight">BlogPHP</span>
                        <span class="text-blue-600 dark:text-blue-400 font-semibold">Native</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-x-1 text-sm">
                    <a href="/" class="nav-link px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 <?= $currentPage === 'index.php' && !$isAdminArea ? 'font-semibold text-blue-600 dark:text-blue-400' : '' ?>">Beranda</a>
                    
                    <!-- Categories Dropdown -->
                    <div class="relative group">
                        <button class="nav-link px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center gap-x-1">
                            Kategori
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute hidden group-hover:block pt-2 w-48 z-50">
                            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 py-1">
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <a href="/category/<?= sanitize($cat['slug']) ?>" class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-700">
                                            <?= sanitize($cat['name']) ?>
                                        </a>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="px-4 py-2 text-sm text-slate-500">Belum ada kategori</div>
                                <?php endif; ?>
                                <div class="border-t dark:border-slate-700 mt-1 pt-1">
                                    <a href="/category" class="block px-4 py-2 text-xs text-blue-600 dark:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-700">Lihat Semua Kategori →</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="/about" class="nav-link px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">Tentang Kami</a>
                    
                    <?php if ($isAdmin): ?>
                        <a href="/admin/" class="nav-link px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 ml-2">Admin Panel</a>
                        <a href="/admin/logout.php" class="text-sm px-3 py-1.5 text-red-600 hover:bg-red-50 dark:hover:bg-red-950 rounded-lg">Logout</a>
                    <?php endif; ?>
                </div>

                <!-- Search + Dark Mode + Mobile -->
                <div class="flex items-center gap-x-2">
                    <!-- Search Form -->
                    <form action="/search" method="GET" class="hidden sm:flex items-center">
                        <div class="relative">
                            <input type="text" name="q" placeholder="Cari artikel..." 
                                   class="w-56 bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 pl-9 pr-4 py-2 text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400"
                                   value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3.5 top-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </form>

                    <!-- Dark Mode Toggle -->
                    <button id="darkModeToggle" 
                            class="p-2.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                            aria-label="Toggle dark mode">
                        <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                        <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </button>

                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="md:hidden p-2.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-3">
            <div class="flex flex-col gap-y-1 text-sm">
                <a href="/" class="px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">Beranda</a>
                <a href="/about" class="px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">Tentang Kami</a>
                <a href="/category" class="px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700">Semua Kategori</a>
                
                <?php if ($isAdmin): ?>
                    <div class="border-t dark:border-slate-700 my-1"></div>
                    <a href="/admin/" class="px-4 py-2 rounded-lg bg-blue-600 text-white">Admin Panel</a>
                    <a href="/admin/logout.php" class="px-4 py-2 text-red-600">Logout</a>
                <?php endif; ?>
                
                <!-- Mobile Search -->
                <form action="/search" method="GET" class="mt-2">
                    <input type="text" name="q" placeholder="Cari artikel..." 
                           class="w-full bg-slate-100 dark:bg-slate-700 px-4 py-2.5 rounded-full text-sm border border-slate-200 dark:border-slate-600"
                           value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
                </form>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if ($flash = getFlashMessage('success')): ?>
        <div class="max-w-6xl mx-auto px-4 pt-4">
            <div class="bg-emerald-100 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 px-4 py-3 rounded-xl text-sm flex items-center gap-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                <?= sanitize($flash) ?>
            </div>
        </div>
    <?php endif; ?>
    <?php if ($flash = getFlashMessage('error')): ?>
        <div class="max-w-6xl mx-auto px-4 pt-4">
            <div class="bg-red-100 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl text-sm flex items-center gap-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                <?= sanitize($flash) ?>
            </div>
        </div>
    <?php endif; ?>

    <main class="flex-1">
        <!-- Content injected here -->
