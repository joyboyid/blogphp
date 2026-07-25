<?php
/**
 * Category Page - Posts by Category Slug
 */

if (!isset($params['slug'])) {
    header('Location: /category');
    exit;
}

$slug = $params['slug'];

// Get category
$stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = 'Kategori: ' . $category['name'];
$metaDescription = $category['description'] ?? 'Semua artikel dalam kategori ' . $category['name'];

// Pagination
$perPage = 9;
$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($currentPage - 1) * $perPage;

// Count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ? AND status = 'published'");
$countStmt->execute([$category['id']]);
$total = $countStmt->fetchColumn();
$pagination = paginate($total, $perPage, $currentPage);

// Posts
$stmt = $pdo->prepare("
    SELECT p.id, p.title, p.slug, p.excerpt, p.featured_image, p.created_at
    FROM posts p
    WHERE p.category_id = ? AND p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute([$category['id']]);
$posts = $stmt->fetchAll();
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="uppercase text-blue-600 dark:text-blue-400 tracking-[1.5px] text-xs font-semibold mb-1">KATEGORI</div>
        <h1 class="text-3xl font-bold"><?= sanitize($category['name']) ?></h1>
        <?php if ($category['description']): ?>
            <p class="mt-2 text-slate-600 dark:text-slate-400 max-w-2xl"><?= sanitize($category['description']) ?></p>
        <?php endif; ?>
    </div>

    <?php if (empty($posts)): ?>
        <div class="py-12 bg-white dark:bg-slate-800 rounded-2xl border text-center">
            <p class="text-slate-500">Belum ada artikel di kategori ini.</p>
        </div>
    <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($posts as $post): ?>
                <a href="/post/<?= sanitize($post['slug']) ?>" class="card group block bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden">
                    <?php if ($post['featured_image']): ?>
                        <div class="aspect-[16/9] overflow-hidden bg-slate-100">
                            <img src="/assets/uploads/<?= sanitize($post['featured_image']) ?>" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="">
                        </div>
                    <?php endif; ?>
                    <div class="p-5">
                        <div class="text-xs text-slate-500 mb-1.5"><?= timeAgo($post['created_at']) ?></div>
                        <h3 class="font-semibold leading-snug group-hover:text-blue-600 transition"><?= sanitize($post['title']) ?></h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 line-clamp-2">
                            <?= sanitize($post['excerpt'] ?: getExcerpt($post['content'] ?? '', 22)) ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($pagination['total'] > 1): ?>
            <div class="flex justify-center mt-10 gap-2 text-sm">
                <?php if ($pagination['has_prev']): ?>
                    <a href="?page=<?= $pagination['prev_page'] ?>" class="px-4 py-2 border rounded-xl">← Sebelumnya</a>
                <?php endif; ?>
                <span class="px-4 py-2 text-slate-400">Hal <?= $pagination['current'] ?> / <?= $pagination['total'] ?></span>
                <?php if ($pagination['has_next']): ?>
                    <a href="?page=<?= $pagination['next_page'] ?>" class="px-4 py-2 border rounded-xl">Berikutnya →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
