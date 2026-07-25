<?php
// ==================== EARLY BOOTSTRAP ====================
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$pageTitle = 'Edit Postingan';

// All logic first
$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: /admin/post/');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    setFlashMessage('error', 'Postingan tidak ditemukan.');
    header('Location: /admin/post/');
    exit;
}

$categories = getAllCategories($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'CSRF token tidak valid.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['draft', 'published']) ? $_POST['status'] : 'draft';
        $excerpt = trim($_POST['excerpt'] ?? '');

        if (empty($title) || empty($content) || !$categoryId) {
            $error = 'Judul, konten, dan kategori wajib diisi.';
        } else {
            $imageFilename = $post['featured_image'];

            // Handle new image upload (replace old)
            if (!empty($_FILES['featured_image']['name'])) {
                $uploadResult = uploadFeaturedImage($_FILES['featured_image']);
                if ($uploadResult === 'error_type') {
                    $error = 'Format gambar tidak valid.';
                } elseif ($uploadResult === 'error_size') {
                    $error = 'Ukuran gambar maksimal 2MB.';
                } elseif ($uploadResult) {
                    // Delete old image
                    if ($imageFilename) deleteFeaturedImage($imageFilename);
                    $imageFilename = $uploadResult;
                }
            }

            // Remove image checkbox
            if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
                if ($imageFilename) {
                    deleteFeaturedImage($imageFilename);
                    $imageFilename = null;
                }
            }

            if (!$error) {
                $newSlug = generateSlug($title, $pdo, 'posts', $id);

                $update = $pdo->prepare("
                    UPDATE posts SET 
                        title = ?, slug = ?, content = ?, excerpt = ?, 
                        featured_image = ?, category_id = ?, status = ?, updated_at = NOW()
                    WHERE id = ?
                ");
                $update->execute([
                    $title, $newSlug, $content, $excerpt ?: getExcerpt($content, 35),
                    $imageFilename, $categoryId, $status, $id
                ]);

                setFlashMessage('success', 'Postingan berhasil diperbarui.');
                header('Location: /admin/post/edit.php?id=' . $id);
                exit;
            }
        }
    }
}
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="max-w-4xl">
    <div class="mb-4 flex justify-between items-center">
        <div>
            <a href="/admin/post/" class="text-sm text-blue-600">← Daftar Postingan</a>
            <h1 class="text-2xl font-bold">Edit Postingan</h1>
        </div>
        <a href="/post/<?= sanitize($post['slug']) ?>" target="_blank" class="text-xs px-3 py-1.5 bg-white border rounded-2xl">Lihat di Website →</a>
    </div>

    <?php if ($error): ?>
        <div class="mb-5 bg-red-100 text-red-700 px-5 py-3 rounded-2xl text-sm"><?= sanitize($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <?= csrfField() ?>

        <div class="bg-white p-6 rounded-3xl border space-y-5">
            <div>
                <label class="block text-xs font-semibold mb-1.5">JUDUL</label>
                <input type="text" name="title" value="<?= sanitize($post['title']) ?>" required class="w-full text-xl border px-5 py-3 rounded-2xl">
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">KATEGORI</label>
                    <select name="category_id" required class="w-full border px-4 py-2.5 rounded-2xl text-sm">
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $post['category_id'] == $c['id'] ? 'selected' : '' ?>>
                                <?= sanitize($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">STATUS</label>
                    <select name="status" class="w-full border px-4 py-2.5 rounded-2xl text-sm">
                        <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    </select>
                </div>
            </div>

            <!-- Image Management -->
            <div>
                <label class="block text-xs font-semibold mb-1.5">GAMBAR UNGGULAN</label>
                
                <?php if ($post['featured_image']): ?>
                    <div class="mb-3 flex gap-4 items-center">
                        <img src="/assets/uploads/<?= sanitize($post['featured_image']) ?>" class="w-32 h-20 object-cover rounded-xl border" alt="">
                        <div>
                            <label class="flex items-center gap-x-2 text-sm">
                                <input type="checkbox" name="remove_image" value="1" class="w-4 h-4">
                                <span class="text-red-600">Hapus gambar ini</span>
                            </label>
                        </div>
                    </div>
                <?php endif; ?>

                <input type="file" name="featured_image" accept="image/*" class="text-sm">
                <div class="text-[10px] text-slate-400">Upload gambar baru untuk mengganti (maks 2MB)</div>
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1.5">EXCERPT</label>
                <textarea name="excerpt" class="w-full border px-4 py-2 rounded-2xl text-sm" rows="2"><?= sanitize($post['excerpt']) ?></textarea>
            </div>
        </div>

        <!-- Quill -->
        <div class="bg-white p-6 rounded-3xl border">
            <label class="block text-xs font-semibold mb-2">KONTEN</label>
            <input type="hidden" name="content" id="content">
            <div id="editor" class="quill-container bg-white rounded-2xl border" style="min-height: 340px;"></div>
        </div>

        <div class="flex items-center gap-x-3">
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-2xl text-sm">Simpan Perubahan</button>
            <a href="/admin/post/" class="px-5 py-3 border rounded-2xl text-sm">Batal</a>
            
            <form method="POST" action="/admin/post/" class="ml-auto" onsubmit="return confirm('Hapus postingan ini?')">
                <?= csrfField() ?>
                <input type="hidden" name="delete_post" value="1">
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <button type="submit" class="text-sm text-red-500 hover:text-red-700">Hapus Postingan</button>
            </form>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['blockquote', 'code-block'],
                ['link', 'image'],
                [{ 'color': [] }, { 'background': [] }],
                ['clean']
            ]
        }
    });

    // Load existing content
    quill.root.innerHTML = <?= json_encode($post['content']) ?>;

    document.querySelector('form').addEventListener('submit', function() {
        document.getElementById('content').value = quill.root.innerHTML;
    });
</script>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
