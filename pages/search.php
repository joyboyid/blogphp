<?php
/**
 * Search Results Page
 */

$q = trim($_GET['q'] ?? '');
$posts = [];
$total = 0;

if (strlen($q) >= 2) {
    $like = '%' . $q . '%';

    // Count
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE status='published' AND (title LIKE ? OR content LIKE ?)");
    $countStmt->execute([$like, $like]);
    $total = $countStmt->fetchColumn();

    // Results
    $stmt = $pdo->prepare("
        SELECT p.id, p.title, p.slug, p.excerpt, p.featured_image, p.created_at, c.name AS category_name, c.slug AS category_slug
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'published' AND (p.title LIKE ? OR p.content LIKE ?)
        ORDER BY p.created_at DESC
        LIMIT 20
    ");
    $stmt->execute([$like, $like]);
    $posts = $stmt->fetchAll();
}
?>

<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-1">Pencarian</h1>
    <p class="text-slate-500 mb-6">Hasil pencarian untuk: <strong>"<?= sanitize($q) ?>"</strong></p>

    <form action="/search" method="GET" class="mb-8 max-w-md">
        <div class="relative">
            <input type="text" name="q" value="<?= sanitize($q) ?>" placeholder="Ketik kata kunci..." 
                   class="w-full pl-10 border bg-white dark:bg-slate-800 dark:border-slate-700 px-4 py-3 rounded-2xl">
            <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-4 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
        </div>
    </form>

    <?php if (strlen($q) < 2): ?>
        <p class="text-sm text-slate-500">Masukkan minimal 2 karakter untuk mencari.</p>
    <?php elseif (empty($posts)): ?>
        <div class="bg-white dark:bg-slate-800 border rounded-2xl p-10 text-center">
            <p class="text-lg">Tidak ada hasil untuk pencarian Anda.</p>
            <p class="text-sm mt-1 text-slate-400">Coba kata kunci yang berbeda.</p>
        </div>
    <?php else: ?>
        <div class="text-sm mb-3 text-slate-500"><?= $total ?> hasil ditemukan</div>
        <div class="space-y-4">
            <?php foreach ($posts as $post): ?>
                <div class="bg-white dark:bg-slate-800 border rounded-2xl p-5 flex gap-5">
                    <?php if ($post['featured_image']): ?>
                        <a href="/post/<?= sanitize($post['slug']) ?>" class="flex-shrink-0 w-20 h-20 overflow-hidden rounded-xl border">
                            <img src="/assets/uploads/<?= sanitize($post['featured_image']) ?>" class="w-full h-full object-cover">
                        </a>
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <a href="/post/<?= sanitize($post['slug']) ?>" class="font-semibold text-lg leading-snug hover:text-blue-600">
                            <?= sanitize($post['title']) ?>
                        </a>
                        <div class="flex items-center gap-2 text-xs text-slate-500 mt-1 mb-2">
                            <?php if ($post['category_name']): ?>
                                <a href="/category/<?= sanitize($post['category_slug']) ?>"><?= sanitize($post['category_name']) ?></a>
                            <?php endif; ?>
                            <span>•</span>
                            <?= timeAgo($post['created_at']) ?>
                        </div>
                        <p class="text-sm text-slate-600 dark:text-slate-300 line-clamp-2">
                            <?= sanitize($post['excerpt'] ?: getExcerpt($post['content'], 28)) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
