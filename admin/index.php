<?php
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/admin-header.php';

$stats = getDashboardStats($pdo);
?>

<div class="max-w-5xl">
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 border">
            <div class="text-slate-500 text-xs tracking-widest">TOTAL POSTINGAN</div>
            <div class="text-3xl font-bold mt-1"><?= $stats['total_posts'] ?></div>
            <div class="text-xs mt-1 text-emerald-600"><?= $stats['published_posts'] ?> published • <?= $stats['draft_posts'] ?> draft</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border">
            <div class="text-slate-500 text-xs tracking-widest">KATEGORI</div>
            <div class="text-3xl font-bold mt-1"><?= $stats['total_categories'] ?></div>
        </div>
        <div class="bg-white rounded-2xl p-5 border">
            <div class="text-slate-500 text-xs tracking-widest">KOMENTAR</div>
            <div class="text-3xl font-bold mt-1"><?= $stats['total_comments'] ?></div>
            <div class="text-xs mt-1 text-amber-600"><?= $stats['pending_comments'] ?> menunggu persetujuan</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border">
            <div class="text-slate-500 text-xs tracking-widest">STATUS</div>
            <div class="mt-3">
                <a href="/admin/post/" class="block text-sm px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-2xl text-center">Kelola Postingan</a>
                <a href="/admin/comment/" class="block mt-2 text-sm px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-2xl text-center">Moderasi Komentar</a>
            </div>
        </div>
    </div>

    <!-- Latest Posts -->
    <div class="bg-white border rounded-2xl">
        <div class="px-5 py-4 border-b font-semibold flex items-center justify-between">
            <span>Postingan Terbaru</span>
            <a href="/admin/post/" class="text-xs font-normal text-blue-600">Lihat Semua →</a>
        </div>
        <div class="divide-y">
            <?php if (empty($stats['latest_posts'])): ?>
                <div class="px-5 py-6 text-sm text-slate-500">Belum ada postingan.</div>
            <?php else: ?>
                <?php foreach ($stats['latest_posts'] as $p): ?>
                    <div class="px-5 py-3 flex items-center justify-between hover:bg-slate-50">
                        <div class="flex items-center gap-x-3">
                            <span class="px-2 py-px text-xs rounded-full <?= $p['status'] === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                            <a href="/admin/post/edit.php?id=<?= $p['id'] ?>" class="font-medium hover:underline"><?= sanitize($p['title']) ?></a>
                        </div>
                        <div class="text-xs text-slate-400"><?= timeAgo($p['created_at']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
