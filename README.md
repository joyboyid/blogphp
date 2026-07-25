# BlogPHP Native — Simple & Complete PHP Blog

Blog sederhana tapi lengkap menggunakan **PHP Native** (tanpa framework) + MySQL, Tailwind CSS (Play CDN), dan **Quill.js** sebagai WYSIWYG editor.

## Fitur

### Frontend Publik
- Home dengan daftar postingan terbaru + pagination
- Halaman detail post dengan slug URL yang cantik (`/post/judul-artikel`)
- Halaman Kategori (`/category/nama-kategori`)
- Halaman Tentang Kami (About Us)
- Fitur pencarian postingan
- Responsive modern design (Tailwind)
- Dark mode (toggle + localStorage + prefers-color-scheme)
- Related posts di halaman detail
- Komentar (form publik → pending, kemudian dimoderasi admin)
- Meta SEO dasar + sitemap.xml dinamis

### Backend Admin
- Login dengan session + `password_hash()`
- CRUD Postingan lengkap (judul, slug otomatis, Quill editor, featured image, kategori, draft/publish)
- CRUD Kategori
- Manajemen Komentar: Approve / Spam / Hapus
- Dashboard ringkas dengan statistik
- CSRF protection di semua form admin

## Teknologi
- PHP 8+ (PDO + Prepared Statements)
- MySQL / MariaDB
- Tailwind CSS via Play CDN
- Quill.js 2 (modern WYSIWYG editor)
- Clean URLs via `.htaccess`

## Struktur Folder
```
.
├── admin/
│   ├── includes/          # Admin header + footer
│   ├── post/              # list, add, edit
│   ├── category/
│   ├── comment/
│   ├── login.php
│   └── logout.php
├── assets/
│   ├── css/
│   ├── js/
│   └── uploads/           # Featured images
├── config/
│   └── database.php
├── includes/
│   ├── functions.php      # Semua helper functions
│   ├── header.php
│   └── footer.php
├── pages/                 # Frontend pages (home, post, category, about, search, sitemap, 404)
├── index.php              # Front controller / router
├── .htaccess
├── database.sql
└── README.md
```

## Cara Instalasi (Step-by-Step)

### 1. Persiapan
- Pastikan Anda punya **PHP 8+** dan **MySQL/MariaDB**
- Web server (Apache/Nginx) yang mendukung `.htaccess` (Apache direkomendasikan)
- Buat folder project Anda (misal `blogphpnative`)

### 2. Database
1. Buka `phpMyAdmin` atau client MySQL Anda
2. Import file [database.sql](database.sql)
3. Atau jalankan perintah:
   ```bash
   mysql -u root -p < database.sql
   ```

### 3. Konfigurasi Database
Buka file `config/database.php` dan sesuaikan:
```php
$host = 'localhost';
$dbname = 'blogphpnative';
$username = 'root';
$password = ''; // ganti sesuai
```

### 4. Konfigurasi Web Server
Letakkan folder project ini di root document (contoh: `htdocs/blogphpnative` atau `/var/www/blog`).

**Penting:** Pastikan **mod_rewrite** aktif di Apache.

### 5. Hak Akses Upload
Pastikan folder `assets/uploads` writable:
```bash
chmod 755 assets/uploads
# atau di Windows: pastikan user web server punya write permission
```

### 6. Login Admin Pertama Kali
- Buka `http://localhost/blogphpnative/admin/login.php`
- Default credentials:
  - **Username:** `admin`
  - **Password:** `admin123`
- **WAJIB** ganti password setelah login pertama!

### 7. Selesai
- Akses website: `http://localhost/blogphpnative/`
- Akses admin: `http://localhost/blogphpnative/admin/`

## Cara Menggunakan Quill.js

Quill.js sudah diintegrasikan dengan sempurna di halaman `add.php` dan `edit.php`.

**Toolbar lengkap yang tersedia:**
- Heading (H1, H2, H3)
- Bold, Italic, Underline, Strike
- Ordered & Bullet list
- Blockquote & Code block
- Link & Image upload (inline)
- Color & Background color
- Clean formatting

**Integrasi di file:**
- Quill CSS & JS dimuat via CDN (lihat `includes/header.php` dan `admin/post/add.php`)
- Konten Quill disimpan sebagai HTML ke kolom `content` di database.
- Pada public view, konten langsung di-echo dengan class `.post-content` (styling sudah disediakan).

Jika ingin menggunakan Quill di halaman custom, cukup:
```html
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<div id="editor"></div>
<script>
  const quill = new Quill('#editor', { theme: 'snow' });
</script>
```

## Tips Pengembangan

1. **Ganti Password Admin**
   - Login admin → buat user baru atau ubah password langsung di database (gunakan `password_hash()`).

2. **Featured Image**
   - Maksimal 2MB
   - Validasi MIME + ekstensi
   - Otomatis rename file unik

3. **Slug Otomatis**
   - Fungsi `generateSlug()` di `includes/functions.php` sudah menjamin unique slug.

4. **CSRF**
   - Semua form admin menggunakan `csrfField()` + `verifyCsrfToken()`.

5. **Produksi**
   - Matikan error display
   - Ganti kredensial database
   - Aktifkan HTTPS
   - Pertimbangkan kompilasi Tailwind (bukan Play CDN)

## Bonus yang Sudah Diimplementasikan
- ✅ Dark Mode
- ✅ Related Posts
- ✅ Meta SEO dasar (title & description)
- ✅ Sitemap.xml dinamis (`/sitemap.xml`)
- ✅ robots.txt
- ✅ Responsive + Mobile menu
- ✅ Pagination
- ✅ Flash messages
- ✅ Time ago + format tanggal Indonesia

## Lisensi & Catatan
Proyek ini dibuat untuk keperluan pembelajaran dan portofolio.

Selamat mencoba dan semoga bermanfaat!

---
Dibuat dengan ❤️ menggunakan PHP Native.
```
