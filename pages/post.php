<?php
/**
 * Post Detail Page - Slug-based + Comments
 */

if (!isset($params['slug'])) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$slug = $params['slug'];
$post = getPostBySlug($pdo, $slug);

if (!$post) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Handle comment submission
$commentError = null;
$commentSuccess = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $authorName = trim($_POST['author_name'] ?? '');
    $authorEmail = trim($_POST['author_email'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($authorName) || empty($authorEmail) || empty($content)) {
        $commentError = 'Semua field wajib diisi.';
    } elseif (!filter_var($authorEmail, FILTER_VALIDATE_EMAIL)) {
        $commentError = 'Email tidak valid.';
    } elseif (strlen($content) < 5) {
        $commentError = 'Komentar terlalu pendek.';
    } else {
        // Insert as pending
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, author_name, author_email, content, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$post['id'], $authorName, $authorEmail, $content]);
        $commentSuccess = 'Komentar Anda berhasil dikirim dan sedang menunggu persetujuan admin.';
    }
}

// Get approved comments
$comments = getApprovedComments($pdo, $post['id']);

// Get related posts
$relatedPosts = getRelatedPosts($pdo, $post['id'], $post['category_id'], 3);

// SEO
$pageTitle = $post['title'];
$metaDescription = $post['excerpt'] ?: getExcerpt($post['content'], 20);

require __DIR__ . '/../includes/header.php';
?>

<div class="max-w-3xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6 text-slate-500 dark:text-slate-400 flex items-center gap-x-2">
        <a href="/" class="hover:text-blue-600">Beranda</a>
        <span>→</span>
        <?php if ($post['category_slug']): ?>
            <a href="/category/<?= sanitize($post['category_slug']) ?>" class="hover:text-blue-600"><?= sanitize($post['category_name']) ?></a>
            <span>→</span>
        <?php endif; ?>
        <span class="text-slate-400">Artikel</span>
    </nav>

    <article>
        <!-- Featured Image -->
        <?php if ($post['featured_image']): ?>
            <div class="mb-8 rounded-2xl overflow-hidden border dark:border-slate-700 shadow-sm">
                <img src="/assets/uploads/<?= sanitize($post['featured_image']) ?>" 
                     alt="<?= sanitize($post['title']) ?>" class="w-full h-auto object-cover">
            </div>
        <?php endif; ?>

        <!-- Header -->
        <header class="mb-8">
            <div class="flex items-center gap-x-3 text-sm mb-3">
                <?php if ($post['category_name']): ?>
                    <a href="/category/<?= sanitize($post['category_slug']) ?>" 
                       class="px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full text-xs font-medium">
                        <?= sanitize($post['category_name']) ?>
                    </a>
                <?php endif; ?>
                <span class="text-slate-400">•</span>
                <time class="text-slate-500"><?= formatDate($post['created_at'], 'd F Y') ?></time>
                <?php if ($post['author']): ?>
                    <span class="text-slate-400">•</span>
                    <span class="text-slate-500">Oleh <?= sanitize($post['author']) ?></span>
                <?php endif; ?>
            </div>
            
            <h1 class="text-4xl font-bold tracking-tight leading-tight"><?= sanitize($post['title']) ?></h1>
        </header>

        <!-- Content -->
        <div class="post-content prose prose-slate dark:prose-invert max-w-none text-[15.5px] leading-relaxed">
            <?= $post['content'] ?>
        </div>
    </article>

    <!-- Related Posts -->
    <?php if (!empty($relatedPosts)): ?>
        <div class="mt-14">
            <h3 class="font-semibold mb-4 text-lg">Artikel Terkait</h3>
            <div class="grid md:grid-cols-3 gap-4">
                <?php foreach ($relatedPosts as $rp): ?>
                    <a href="/post/<?= sanitize($rp['slug']) ?>" class="block p-4 rounded-xl border dark:border-slate-700 hover:bg-white dark:hover:bg-slate-800 transition">
                        <?php if ($rp['featured_image']): ?>
                            <img src="/assets/uploads/<?= sanitize($rp['featured_image']) ?>" class="w-full h-28 object-cover rounded-lg mb-3" alt="">
                        <?php endif; ?>
                        <div class="font-medium text-sm leading-snug line-clamp-2"><?= sanitize($rp['title']) ?></div>
                        <div class="text-[11px] text-slate-500 mt-1"><?= timeAgo($rp['created_at']) ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Comments Section -->
    <div class="mt-16 border-t dark:border-slate-700 pt-8" id="comments">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-semibold text-lg">Komentar (<?= count($comments) ?>)</h3>
            <span class="text-xs px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-full">Menunggu moderasi</span>
        </div>

        <?php if ($commentSuccess): ?>
            <div class="mb-6 bg-emerald-100 dark:bg-emerald-900/30 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
                <?= sanitize($commentSuccess) ?>
            </div>
        <?php endif; ?>
        <?php if ($commentError): ?>
            <div class="mb-6 bg-red-100 dark:bg-red-900/30 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                <?= sanitize($commentError) ?>
            </div>
        <?php endif; ?>

        <!-- Comment Form -->
        <form method="POST" class="mb-10 bg-white dark:bg-slate-800 border dark:border-slate-700 p-5 rounded-2xl">
            <input type="hidden" name="submit_comment" value="1">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-medium block mb-1.5">Nama</label>
                    <input type="text" name="author_name" required 
                           class="w-full px-4 py-2.5 rounded-xl border dark:bg-slate-700 dark:border-slate-600 text-sm" placeholder="Nama Anda">
                </div>
                <div>
                    <label class="text-xs font-medium block mb-1.5">Email</label>
                    <input type="email" name="author_email" required 
                           class="w-full px-4 py-2.5 rounded-xl border dark:bg-slate-700 dark:border-slate-600 text-sm" placeholder="email@anda.com">
                </div>
            </div>
            <div class="mt-4">
                <label class="text-xs font-medium block mb-1.5">Komentar Anda</label>
                <textarea name="content" rows="3" required 
                          class="w-full px-4 py-3 rounded-xl border dark:bg-slate-700 dark:border-slate-600 text-sm resize-y min-h-[92px]" 
                          placeholder="Tulis komentar Anda di sini..."></textarea>
            </div>
            <div class="flex justify-between items-center mt-3">
                <p class="text-xs text-slate-400">Komentar akan ditampilkan setelah disetujui admin.</p>
                <button type="submit" 
                        class="px-5 py-2 text-sm bg-blue-600 hover:bg-blue-700 transition text-white font-medium rounded-xl">
                    Kirim Komentar
                </button>
            </div>
        </form>

        <!-- Comments List -->
        <?php if (empty($comments)): ?>
            <p class="text-sm text-slate-500 italic">Belum ada komentar yang disetujui. Jadilah yang pertama!</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($comments as $comment): ?>
                    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 rounded-2xl">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <span class="font-semibold"><?= sanitize($comment['author_name']) ?></span>
                                <span class="text-slate-400 text-xs ml-2"><?= formatDate($comment['created_at'], 'd M Y') ?></span>
                            </div>
                        </div>
                        <div class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                            <?= nl2br(sanitize($comment['content'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
