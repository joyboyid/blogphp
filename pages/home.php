<?php
/**
 * Home Page - List of Latest Published Posts (with Pagination)
 */

$perPage = 6;
$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($currentPage - 1) * $perPage;

// Count total published posts
$totalStmt = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'");
$totalPosts = $totalStmt->fetchColumn();

$pagination = paginate($totalPosts, $perPage, $currentPage);

// Fetch latest published posts with category
$stmt = $pdo->prepare("
    SELECT p.id, p.title, p.slug, p.excerpt, p.featured_image, p.created_at, 
           c.name AS category_name, c.slug AS category_slug
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Hero / Welcome -->
    <div class="mb-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold tracking-tight mb-3">Blog Sederhana</h1>
        <p class="text-lg text-slate-600 dark:text-slate-400 max-w-xl mx-auto">
            Dibuat dengan PHP Native, MySQL, Quill.js, dan Tailwind CSS. 
            Ringan, cepat, dan mudah dikembangkan.
        </p>
    </div>

    <!-- Posts Grid -->
    <?php if (empty($posts)): ?>
        <div class="text-center py-16">
            <p class="text-xl text-slate-500">Belum ada postingan yang dipublikasikan.</p>
            <a href="/admin/post/add.php" class="inline-block mt-4 text-blue-600 dark:text-blue-400">Buat postingan pertama di Admin →</a>
        </div>
    <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($posts as $post): ?>
                <article class="card bg-white dark:bg-slate-800 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 flex flex-col">
                    <?php if ($post['featured_image']): ?>
                        <a href="/post/<?= sanitize($post['slug']) ?>" class="block aspect-video bg-slate-100 dark:bg-slate-700 overflow-hidden">
                            <img src="/assets/uploads/<?= sanitize($post['featured_image']) ?>" 
                                 alt="<?= sanitize($post['title']) ?>" 
                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </a>
                    <?php else: ?>
                        <a href="/post/<?= sanitize($post['slug']) ?>" class="block aspect-video bg-gradient-to-br from-slate-200 to-slate-300 dark:from-slate-700 dark:to-slate-800 flex items-center justify-center">
                            <span class="text-slate-400 dark:text-slate-500 text-sm">Tidak ada gambar</span>
                        </a>
                    <?php endif; ?>
                    
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center gap-x-2 mb-2 text-xs">
                            <?php if ($post['category_name']): ?>
                                <a href="/category/<?= sanitize($post['category_slug']) ?>" 
                                   class="inline-block px-3 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 font-medium">
                                    <?= sanitize($post['category_name']) ?>
                                </a>
                            <?php endif; ?>
                            <span class="text-slate-400">•</span>
                            <time class="text-slate-500 dark:text-slate-400"><?= timeAgo($post['created_at']) ?></time>
                        </div>
                        
                        <h2 class="font-semibold text-xl leading-snug mb-2">
                            <a href="/post/<?= sanitize($post['slug']) ?>" class="hover:text-blue-600 dark:hover:text-blue-400">
                                <?= sanitize($post['title']) ?>
                            </a>
                        </h2>
                        
                        <p class="text-slate-600 dark:text-slate-400 text-sm flex-1 line-clamp-3">
                            <?= sanitize($post['excerpt'] ?: getExcerpt($post['excerpt'] ?: '', 25)) ?>
                        </p>
                        
                        <div class="mt-4 pt-3 border-t dark:border-slate-700 flex justify-between items-center text-xs">
                            <a href="/post/<?= sanitize($post['slug']) ?>" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">Baca selengkapnya →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pagination['total'] > 1): ?>
            <div class="flex items-center justify-center gap-x-2 mt-10">
                <?php if ($pagination['has_prev']): ?>
                    <a href="?page=<?= $pagination['prev_page'] ?>" 
                       class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-600 hover:bg-white dark:hover:bg-slate-800 text-sm">← Sebelumnya</a>
                <?php endif; ?>

                <div class="px-4 py-2 text-sm text-slate-500 dark:text-slate-400">
                    Halaman <?= $pagination['current'] ?> dari <?= $pagination['total'] ?>
                </div>

                <?php if ($pagination['has_next']): ?>
                    <a href="?page=<?= $pagination['next_page'] ?>" 
                       class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-600 hover:bg-white dark:hover:bg-slate-800 text-sm">Berikutnya →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
