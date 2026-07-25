<?php
/**
 * All Categories Page
 */

$stmt = $pdo->query("
    SELECT c.*, COUNT(p.id) AS post_count 
    FROM categories c
    LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published'
    GROUP BY c.id
    ORDER BY c.name ASC
");
$categories = $stmt->fetchAll();
?>

<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold mb-2">Semua Kategori</h1>
    <p class="text-slate-600 dark:text-slate-400 mb-8">Jelajahi artikel berdasarkan kategori</p>

    <?php if (empty($categories)): ?>
        <p class="text-slate-500">Belum ada kategori.</p>
    <?php else: ?>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
            <?php foreach ($categories as $cat): ?>
                <a href="/category/<?= sanitize($cat['slug']) ?>" class="block p-6 bg-white dark:bg-slate-800 border dark:border-slate-700 rounded-2xl hover:border-blue-400 transition group">
                    <div class="font-semibold text-xl group-hover:text-blue-600"><?= sanitize($cat['name']) ?></div>
                    <?php if ($cat['description']): ?>
                        <p class="text-sm mt-1 text-slate-500 line-clamp-2"><?= sanitize($cat['description']) ?></p>
                    <?php endif; ?>
                    <div class="mt-3 text-xs font-medium text-blue-600 dark:text-blue-400">
                        <?= (int)$cat['post_count'] ?> artikel →
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
