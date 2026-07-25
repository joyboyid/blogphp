<?php
// ==================== EARLY BOOTSTRAP (no HTML output yet) ====================
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();   // will redirect to login if not authenticated

$pageTitle = 'Moderasi Komentar';

// ==================== ALL LOGIC FIRST ====================

// Handle actions (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'CSRF token tidak valid.');
    } else {
        $action = $_POST['action'] ?? '';
        $commentId = (int)($_POST['comment_id'] ?? 0);

        if ($commentId) {
            if ($action === 'approve') {
                $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?")->execute([$commentId]);
                setFlashMessage('success', 'Komentar disetujui.');
            } elseif ($action === 'spam') {
                $pdo->prepare("UPDATE comments SET status = 'spam' WHERE id = ?")->execute([$commentId]);
                setFlashMessage('success', 'Komentar ditandai sebagai spam.');
            } elseif ($action === 'delete') {
                $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$commentId]);
                setFlashMessage('success', 'Komentar dihapus.');
            }
        }
    }
    header('Location: /admin/comment/');
    exit;
}

// Filters & Data loading
$filter = $_GET['status'] ?? 'pending';
$where = "WHERE c.status = ?";
$params = [$filter];

if ($filter === 'all') {
    $where = '';
    $params = [];
}

$stmt = $pdo->prepare("
    SELECT c.*, p.title AS post_title, p.slug AS post_slug
    FROM comments c
    JOIN posts p ON c.post_id = p.id
    $where
    ORDER BY c.created_at DESC
");
$stmt->execute($params);
$comments = $stmt->fetchAll();

// Count per status
$counts = [
    'pending' => $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn(),
    'approved' => $pdo->query("SELECT COUNT(*) FROM comments WHERE status='approved'")->fetchColumn(),
    'spam' => $pdo->query("SELECT COUNT(*) FROM comments WHERE status='spam'")->fetchColumn(),
];

// ==================== NOW INCLUDE HEADER (starts HTML output) ====================
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="max-w-6xl">
    <h1 class="text-2xl font-bold mb-5">Komentar</h1>

    <div class="flex gap-x-1 mb-4 text-sm">
        <a href="?status=pending" class="<?= $filter === 'pending' ? 'bg-white shadow px-4 py-1 rounded-2xl font-medium' : 'px-4 py-1 hover:bg-white rounded-2xl' ?>">Pending (<?= $counts['pending'] ?>)</a>
        <a href="?status=approved" class="<?= $filter === 'approved' ? 'bg-white shadow px-4 py-1 rounded-2xl font-medium' : 'px-4 py-1 hover:bg-white rounded-2xl' ?>">Approved (<?= $counts['approved'] ?>)</a>
        <a href="?status=spam" class="<?= $filter === 'spam' ? 'bg-white shadow px-4 py-1 rounded-2xl font-medium' : 'px-4 py-1 hover:bg-white rounded-2xl' ?>">Spam (<?= $counts['spam'] ?>)</a>
        <a href="?status=all" class="<?= $filter === 'all' ? 'bg-white shadow px-4 py-1 rounded-2xl font-medium' : 'px-4 py-1 hover:bg-white rounded-2xl' ?>">Semua</a>
    </div>

    <div class="bg-white border rounded-3xl overflow-hidden">
        <?php if (empty($comments)): ?>
            <div class="p-8 text-center text-slate-500">Tidak ada komentar pada filter ini.</div>
        <?php else: ?>
            <div class="divide-y text-sm">
                <?php foreach ($comments as $c): ?>
                    <div class="px-6 py-4 flex flex-col md:flex-row md:items-start gap-x-6">
                        <div class="flex-1">
                            <div class="flex items-center gap-3">
                                <span class="font-semibold"><?= sanitize($c['author_name']) ?></span>
                                <a href="mailto:<?= sanitize($c['author_email']) ?>" class="text-xs text-blue-500"><?= sanitize($c['author_email']) ?></a>
                                <span class="text-xs px-2 py-px bg-slate-100 rounded text-slate-500"><?= $c['status'] ?></span>
                            </div>
                            <div class="mt-1.5 leading-snug text-slate-700"><?= nl2br(sanitize($c['content'])) ?></div>
                            <div class="text-xs mt-2 text-slate-400">
                                Pada: <a href="/post/<?= sanitize($c['post_slug']) ?>#comments" target="_blank" class="hover:underline"><?= sanitize($c['post_title']) ?></a>
                                • <?= formatDate($c['created_at'], 'd M Y H:i') ?>
                            </div>
                        </div>
                        <div class="mt-3 md:mt-0 flex-shrink-0 flex gap-2 text-xs">
                            <?php if ($c['status'] !== 'approved'): ?>
                                <form method="POST"><input type="hidden" name="action" value="approve"><input type="hidden" name="comment_id" value="<?= $c['id'] ?>"><?= csrfField() ?>
                                    <button class="px-4 py-1 rounded-2xl bg-emerald-600 text-white">Approve</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($c['status'] !== 'spam'): ?>
                                <form method="POST"><input type="hidden" name="action" value="spam"><input type="hidden" name="comment_id" value="<?= $c['id'] ?>"><?= csrfField() ?>
                                    <button class="px-4 py-1 rounded-2xl bg-amber-500 text-white">Spam</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" onsubmit="return confirm('Hapus komentar?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                                <?= csrfField() ?>
                                <button class="px-3 py-1 rounded-2xl border text-red-600 hover:bg-red-50">Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
