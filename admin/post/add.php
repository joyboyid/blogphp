<?php
// ==================== EARLY BOOTSTRAP ====================
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$pageTitle = 'Tulis Postingan Baru';

// All logic first
$categories = getAllCategories($pdo);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan tidak valid. Coba lagi.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $content = $_POST['content'] ?? ''; // HTML from Quill
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['draft', 'published']) ? $_POST['status'] : 'draft';
        $excerpt = trim($_POST['excerpt'] ?? '');

        if (empty($title) || empty($content) || !$categoryId) {
            $error = 'Judul, konten, dan kategori wajib diisi.';
        } else {
            // Upload image if provided
            $imageFilename = null;
            if (!empty($_FILES['featured_image']['name'])) {
                $uploadResult = uploadFeaturedImage($_FILES['featured_image']);
                if ($uploadResult === 'error_type') {
                    $error = 'Format gambar harus JPG, PNG, WEBP, atau GIF.';
                } elseif ($uploadResult === 'error_size') {
                    $error = 'Ukuran gambar maksimal 2MB.';
                } elseif ($uploadResult) {
                    $imageFilename = $uploadResult;
                }
            }

            if (!$error) {
                $slug = generateSlug($title, $pdo, 'posts');
                
                $stmt = $pdo->prepare("
                    INSERT INTO posts (title, slug, content, excerpt, featured_image, category_id, user_id, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $title, $slug, $content, $excerpt ?: getExcerpt($content, 35), 
                    $imageFilename, $categoryId, $_SESSION['admin_id'], $status
                ]);

                $newId = $pdo->lastInsertId();
                setFlashMessage('success', 'Postingan berhasil dibuat.');
                header('Location: /admin/post/edit.php?id=' . $newId);
                exit;
            }
        }
    }
}
 
require __DIR__ . '/../includes/admin-header.php';
?>

<div class="max-w-4xl">
    <div class="mb-5">
        <a href="/admin/post/" class="text-sm text-blue-600">← Kembali ke daftar postingan</a>
        <h1 class="text-2xl font-bold mt-1">Tulis Postingan Baru</h1>
    </div>

    <?php if ($error): ?>
        <div class="mb-4 bg-red-100 text-red-700 px-5 py-3 rounded-2xl text-sm"><?= sanitize($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <?= csrfField() ?>

        <div class="bg-white p-6 rounded-3xl border space-y-5">
            <!-- Title -->
            <div>
                <label class="block text-xs font-semibold mb-1.5 text-slate-600">JUDUL POSTINGAN</label>
                <input type="text" name="title" value="<?= sanitize($_POST['title'] ?? '') ?>" required
                       class="w-full text-xl border px-5 py-3 rounded-2xl focus:ring focus:ring-blue-200" placeholder="Judul artikel yang menarik...">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Category -->
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-slate-600">KATEGORI</label>
                    <select name="category_id" required class="w-full border rounded-2xl px-4 py-2.5 text-sm">
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $c['id']) ? 'selected' : '' ?>>
                                <?= sanitize($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-semibold mb-1.5 text-slate-600">STATUS</label>
                    <select name="status" class="w-full border rounded-2xl px-4 py-2.5 text-sm">
                        <option value="published">Published (Publik)</option>
                        <option value="draft" <?= (($_POST['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft (Disimpan)</option>
                    </select>
                </div>
            </div>

            <!-- Featured Image -->
            <div>
                <label class="block text-xs font-semibold mb-1.5 text-slate-600">GAMBAR UNGGULAN (Opsional, maks. 2MB)</label>
                <input type="file" name="featured_image" accept="image/jpeg,image/png,image/webp,image/gif" 
                       class="w-full text-sm file:mr-4 file:py-2 file:px-5 file:rounded-2xl file:border-0 file:bg-slate-100 file:text-sm">
                <p class="text-[10px] text-slate-400 mt-1">Format yang didukung: JPG, PNG, WEBP, GIF</p>
            </div>

            <!-- Excerpt -->
            <div>
                <label class="block text-xs font-semibold mb-1.5 text-slate-600">EXCERPT / RINGKASAN (Opsional)</label>
                <textarea name="excerpt" rows="2" class="w-full border px-4 py-2.5 rounded-2xl text-sm" placeholder="Ringkasan singkat..."><?= sanitize($_POST['excerpt'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- Quill Editor -->
        <div class="bg-white p-6 rounded-3xl border">
            <label class="block text-xs font-semibold mb-2 text-slate-600">KONTEN ARTIKEL</label>
            
            <!-- Hidden textarea for form submission -->
            <input type="hidden" name="content" id="content">
            
            <!-- Quill Container -->
            <div id="editor" class="quill-container bg-white rounded-2xl border min-h-[320px]"></div>
            <p class="text-xs text-slate-400 mt-2">Gunakan toolbar untuk formatting. Gambar bisa disisipkan via toolbar Image.</p>
        </div>

        <div class="flex gap-3">
            <button type="submit" name="submit" value="1" 
                    class="px-8 py-3 bg-blue-600 hover:bg-blue-700 transition text-white font-semibold rounded-2xl text-sm">
                Simpan Postingan
            </button>
            <a href="/admin/post/" class="px-6 py-3 rounded-2xl border text-sm flex items-center">Batal</a>
        </div>
    </form>
</div>

<!-- Quill Initialization -->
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
        },
        placeholder: 'Tulis konten artikel Anda di sini...'
    });

    // Set initial content if editing or error
    <?php if (!empty($_POST['content'])): ?>
    quill.root.innerHTML = <?= json_encode($_POST['content']) ?>;
    <?php endif; ?>

    // On submit, copy Quill content to hidden input
    document.querySelector('form').addEventListener('submit', function(e) {
        const contentInput = document.getElementById('content');
        contentInput.value = quill.root.innerHTML;
        
        // Optional: prevent empty content
        if (!quill.getText().trim()) {
            alert('Konten tidak boleh kosong!');
            e.preventDefault();
        }
    });
</script>

<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
