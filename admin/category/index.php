<?php
// ==================== EARLY BOOTSTRAP (no HTML output yet) ====================
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$pageTitle = 'Kelola Kategori';

// ==================== ALL LOGIC FIRST ====================

$error = '';
$success = '';

// Add or Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'CSRF token invalid.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $id = (int)($_POST['id'] ?? 0);

        if (empty($name)) {
            $error = 'Nama kategori wajib diisi.';
        } else {
            $slug = generateSlug($name, $pdo, 'categories', $id ?: null);

            if ($id > 0) {
                // Update
                $stmt = $pdo->prepare("UPDATE categories SET name=?, slug=?, description=? WHERE id=?");
                $stmt->execute([$name, $slug, $description, $id]);
                setFlashMessage('success', 'Kategori berhasil diperbarui.');
            } else {
                // Create
                $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
                $stmt->execute([$name, $slug, $description]);
                setFlashMessage('success', 'Kategori berhasil ditambahkan.');
            }
            header('Location: /admin/category/');
            exit;
        }
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id) {
        // Check if used by posts
        $check = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
        $check->execute([$id]);
        if ($check->fetchColumn() > 0) {
            setFlashMessage('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh postingan.');
        } else {
            $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
            setFlashMessage('success', 'Kategori dihapus.');
        }
    }
    header('Location: /admin/category/');
    exit;
}

// Get all
$categories = $pdo->query("
    SELECT c.*, COUNT(p.id) AS post_count 
    FROM categories c 
    LEFT JOIN posts p ON p.category_id = c.id 
    GROUP BY c.id 
    ORDER BY c.name
")->fetchAll();

// Edit form data
$editCat = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editCat = $stmt->fetch();
}

// ==================== NOW INCLUDE HEADER ====================
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="max-w-4xl">
    <h1 class="text-2xl font-bold mb-6">Kategori</h1>

    <div class="grid md:grid-cols-5 gap-6">
        <!-- Form -->
        <div class="md:col-span-2 bg-white p-5 border rounded-3xl h-fit">
            <h3 class="font-semibold mb-4"><?= $editCat ? 'Edit Kategori' : 'Tambah Kategori Baru' ?></h3>
            
            <?php if ($error): ?>
                <div class="text-sm mb-3 bg-red-100 text-red-700 p-3 rounded-2xl"><?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <?= csrfField() ?>
                <?php if ($editCat): ?>
                    <input type="hidden" name="id" value="<?= $editCat['id'] ?>">
                <?php endif; ?>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-medium block mb-1">Nama Kategori</label>
                        <input type="text" name="name" required value="<?= sanitize($editCat['name'] ?? '') ?>" class="w-full px-4 py-2 border rounded-2xl text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-medium block mb-1">Deskripsi</label>
                        <textarea name="description" class="w-full px-4 py-2 border rounded-2xl text-sm" rows="2"><?= sanitize($editCat['description'] ?? '') ?></textarea>
                    </div>
                    <button class="w-full bg-blue-600 text-white py-2.5 rounded-2xl text-sm font-semibold">
                        <?= $editCat ? 'Perbarui Kategori' : 'Tambah Kategori' ?>
                    </button>
                </div>
            </form>

            <?php if ($editCat): ?>
                <a href="/admin/category/" class="mt-3 block text-xs text-center text-blue-600">Batal Edit</a>
            <?php endif; ?>
        </div>

        <!-- List -->
        <div class="md:col-span-3">
            <div class="bg-white rounded-3xl border overflow-hidden">
                <?php if (empty($categories)): ?>
                    <div class="p-8 text-sm text-center text-slate-400">Belum ada kategori.</div>
                <?php else: ?>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-xs">
                                <th class="text-left px-5 py-3">Nama</th>
                                <th class="text-left px-3 py-3">Slug</th>
                                <th class="px-3 py-3 text-center">Jumlah Post</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td class="px-5 py-3 font-medium"><?= sanitize($cat['name']) ?></td>
                                    <td class="px-3 py-3 text-xs text-slate-500"><?= sanitize($cat['slug']) ?></td>
                                    <td class="px-3 py-3 text-center text-xs">
                                        <span class="px-2.5 py-px bg-slate-100 rounded"><?= (int)$cat['post_count'] ?></span>
                                    </td>
                                    <td class="px-5 py-3 text-xs text-right space-x-3">
                                        <a href="?edit=<?= $cat['id'] ?>" class="text-blue-600">Edit</a>
                                        <a href="?delete=<?= $cat['id'] ?>" onclick="return confirm('Hapus kategori ini?')" class="text-red-500">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
