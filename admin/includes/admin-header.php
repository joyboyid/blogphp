<?php
/**
 * Admin Header (shared)
 */
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdmin();

$admin = getCurrentAdmin($pdo);
$current = basename($_SERVER['PHP_SELF']);
$section = basename(dirname($_SERVER['PHP_SELF']));

if ($section === 'admin') $section = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' • ' : '' ?>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <style>
        .admin-sidebar a { transition: all .1s; }
        .admin-sidebar a.active, .admin-sidebar a:hover { background-color: #1e2937; color: #fff; }
        .ql-container { min-height: 280px; font-size: 15px; }
        .post-content img { max-width: 100%; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-900 text-white hidden lg:flex flex-col">
            <div class="p-6 flex items-center gap-x-3 border-b border-slate-700">
                <div class="w-8 h-8 bg-blue-500 rounded-2xl flex items-center justify-center">
                    <span class="font-black">B</span>
                </div>
                <div>
                    <div class="font-bold">BlogPHP</div>
                    <div class="text-[10px] text-blue-400 -mt-1">ADMIN</div>
                </div>
            </div>
            
            <div class="admin-sidebar flex-1 p-3 text-sm">
                <a href="/admin/" class="flex items-center gap-x-3 px-4 py-2.5 rounded-2xl mb-1 <?= $section === 'dashboard' ? 'active' : '' ?>">
                    <span>📊</span> <span>Dashboard</span>
                </a>
                <a href="/admin/post/" class="flex items-center gap-x-3 px-4 py-2.5 rounded-2xl mb-1 <?= $section === 'post' ? 'active' : '' ?>">
                    <span>📝</span> <span>Postingan</span>
                </a>
                <a href="/admin/category/" class="flex items-center gap-x-3 px-4 py-2.5 rounded-2xl mb-1 <?= $section === 'category' ? 'active' : '' ?>">
                    <span>🏷️</span> <span>Kategori</span>
                </a>
                <a href="/admin/comment/" class="flex items-center gap-x-3 px-4 py-2.5 rounded-2xl mb-1 <?= $section === 'comment' ? 'active' : '' ?>">
                    <span>💬</span> <span>Komentar</span>
                    <?php 
                    $pending = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
                    if ($pending > 0): ?>
                        <span class="ml-auto bg-red-500 text-[10px] px-1.5 rounded"><?= $pending ?></span>
                    <?php endif; ?>
                </a>
            </div>
            
            <div class="p-4 border-t border-slate-700">
                <div class="text-xs px-4 text-slate-400">Masuk sebagai</div>
                <div class="font-medium px-4 py-1"><?= sanitize($admin['username']) ?></div>
                <div class="px-4 mt-3">
                    <a href="/admin/logout.php" class="block text-xs px-3 py-1.5 text-center bg-slate-800 hover:bg-red-600 hover:text-white rounded-xl transition">Logout</a>
                </div>
                <a href="/" class="mt-2 block text-center text-xs text-slate-400 hover:text-white">← Kembali ke Website</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Topbar -->
            <div class="h-14 bg-white border-b px-6 flex items-center justify-between lg:justify-end">
                <div class="lg:hidden font-semibold">Admin Panel</div>
                <div class="flex items-center gap-x-3 text-sm">
                    <span class="hidden sm:inline text-slate-500">Halo, <strong><?= sanitize($admin['full_name'] ?? $admin['username']) ?></strong></span>
                    <a href="/admin/post/add.php" class="inline-flex px-4 py-1.5 text-xs bg-blue-600 text-white rounded-2xl font-semibold hover:bg-blue-700">+ Tulis Baru</a>
                </div>
            </div>
            
            <div class="p-6 flex-1">
                <?php if ($flash = getFlashMessage('success')): ?>
                    <div class="mb-5 bg-emerald-100 text-emerald-700 border border-emerald-200 px-4 py-2.5 rounded-2xl text-sm"><?= sanitize($flash) ?></div>
                <?php endif; ?>
                <?php if ($flash = getFlashMessage('error')): ?>
                    <div class="mb-5 bg-red-100 text-red-700 px-4 py-2.5 rounded-2xl text-sm"><?= sanitize($flash) ?></div>
                <?php endif; ?>
                
                <!-- Content from pages continues here -->
