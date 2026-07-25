<?php
// ==================== EARLY BOOTSTRAP (no HTML output yet) ====================
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$pageTitle = 'Kelola Postingan';

// ==================== ALL LOGIC FIRST ====================

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_post'])) {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'CSRF token tidak valid.');
    } else {
        $postId = (int)$_POST['post_id'];
        
        // Get image first to delete file
        $stmt = $pdo->prepare("SELECT featured_image FROM posts WHERE id = ?");
        $stmt->execute([$postId]);
        $img = $stmt->fetchColumn();
        
        $del = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        if ($del->execute([$postId])) {
            if ($img) deleteFeaturedImage($img);
            setFlashMessage('success', 'Postingan berhasil dihapus.');
        }
    }
    header('Location: /admin/post/');
    exit;
}

$filter = $_GET['status'] ?? 'all';
$where = '';
if ($filter === 'published') $where = "WHERE status = 'published'";
elseif ($filter === 'draft') $where = "WHERE status = 'draft'";

$stmt = $pdo->query("SELECT p.*, c.name AS cat_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id $where ORDER BY p.created_at DESC");
$posts = $stmt->fetchAll();

// ==================== NOW INCLUDE HEADER ====================
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="max-w-6xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Semua Postingan</h1>
        <a href="/admin/post/add.php" class="px-5 py-2 bg-blue-600 text-white text-sm rounded-2xl font-semibold hover:bg-blue-700">+ Tulis Baru</a>
    </div>

    <!-- Filter Tabs -->
    <div class="flex gap-x-1 mb-4 text-sm">
        <a href="?status=all" class="px-4 py-1.5 rounded-2xl <?= $filter==='all' ? 'bg-white shadow font-medium' : 'hover:bg-white' ?>">Semua</a>
        <a href="?status=published" class="px-4 py-1.5 rounded-2xl <?= $filter==='published' ? 'bg-white shadow font-medium' : 'hover:bg-white' ?>">Published</a>
        <a href="?status=draft" class="px-4 py-1.5 rounded-2xl <?= $filter==='draft' ? 'bg-white shadow font-medium' : 'hover:bg-white' ?>">Draft</a>
    </div>

    <div class="bg-white border rounded-3xl overflow-hidden">
        <?php if (empty($posts)): ?>
            <div class="p-8 text-center text-slate-500">Tidak ada postingan.</div>
        <?php else: ?>
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-xs">Judul</th>
                        <th class="px-4 py-3 font-semibold text-xs">Kategori</th>
                        <th class="px-4 py-3 font-semibold text-xs">Status</th>
                        <th class="px-4 py-3 font-semibold text-xs">Tanggal</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($posts as $post): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3 font-medium">
                                <a href="/admin/post/edit.php?id=<?= $post['id'] ?>" class="hover:text-blue-600">
                                    <?= sanitize($post['title']) ?>
                                </a>
                                <div class="text-[10px] text-slate-400">/post/<?= sanitize($post['slug']) ?></div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500"><?= sanitize($post['cat_name'] ?? '-') ?></td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-3 py-0.5 rounded-full <?= $post['status'] === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                                    <?= ucfirst($post['status']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500"><?= formatDate($post['created_at']) ?></td>
                            <td class="px-6 py-3 text-right text-xs whitespace-nowrap">
                                <a href="/post/<?= sanitize($post['slug']) ?>" target="_blank" class="text-blue-600 hover:underline mr-3">Lihat</a>
                                <a href="/admin/post/edit.php?id=<?= $post['id'] ?>" class="text-emerald-600 hover:underline mr-3">Edit</a>
                                <form method="POST" class="inline" onsubmit="return confirm('Yakin hapus postingan ini?')">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="delete_post" value="1">
                                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                    <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
