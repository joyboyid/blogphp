<?php
/**
 * About Us / Tentang Kami Page
 */

$pageTitle = 'Tentang Kami';
$metaDescription = 'Tentang BlogPHP Native - Blog sederhana yang dibuat dengan PHP Native, MySQL, Quill.js, dan Tailwind CSS.';
?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold tracking-tight mb-4">Tentang Kami</h1>
        <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
            Blog sederhana yang dibuat untuk pembelajaran web development murni.
        </p>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
        <!-- About the Project -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-7">
            <h2 class="font-semibold text-xl mb-4 flex items-center gap-x-2">
                <span>📖</span> 
                <span>Proyek Ini</span>
            </h2>
            <div class="space-y-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                <p>
                    <strong>BlogPHP Native</strong> adalah sebuah website blog yang dibuat 100% menggunakan 
                    PHP Native (tanpa framework), MySQL, Tailwind CSS, dan Quill.js sebagai WYSIWYG editor.
                </p>
                <p>
                    Proyek ini dibuat sebagai contoh bagaimana membangun aplikasi web yang lengkap 
                    dan modern hanya dengan teknologi dasar. Cocok untuk siapa saja yang ingin 
                    memahami fundamental web development.
                </p>
            </div>
        </div>

        <!-- Technology Stack -->
        <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-7">
            <h2 class="font-semibold text-xl mb-4 flex items-center gap-x-2">
                <span>⚙️</span> 
                <span>Teknologi yang Digunakan</span>
            </h2>
            <ul class="space-y-2 text-sm">
                <li class="flex items-start gap-x-3">
                    <span class="font-medium w-28 text-blue-600 dark:text-blue-400">PHP Native</span>
                    <span class="text-slate-600 dark:text-slate-300">Tanpa framework, full control</span>
                </li>
                <li class="flex items-start gap-x-3">
                    <span class="font-medium w-28 text-blue-600 dark:text-blue-400">MySQL + PDO</span>
                    <span class="text-slate-600 dark:text-slate-300">Database dengan prepared statement</span>
                </li>
                <li class="flex items-start gap-x-3">
                    <span class="font-medium w-28 text-blue-600 dark:text-blue-400">Quill.js</span>
                    <span class="text-slate-600 dark:text-slate-300">WYSIWYG editor modern & ringan</span>
                </li>
                <li class="flex items-start gap-x-3">
                    <span class="font-medium w-28 text-blue-600 dark:text-blue-400">Tailwind CSS</span>
                    <span class="text-slate-600 dark:text-slate-300">Utility-first CSS framework</span>
                </li>
                <li class="flex items-start gap-x-3">
                    <span class="font-medium w-28 text-blue-600 dark:text-blue-400">Clean URL</span>
                    <span class="text-slate-600 dark:text-slate-300">.htaccess + Front Controller</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Why This Project -->
    <div class="mt-8 bg-gradient-to-br from-slate-50 to-white dark:from-slate-800 dark:to-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl p-7">
        <h2 class="font-semibold text-xl mb-3">Mengapa Proyek Ini Dibuat?</h2>
        <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
            Banyak developer pemula langsung melompat ke framework tanpa memahami dasar-dasarnya. 
            Proyek ini hadir untuk menunjukkan bahwa dengan pengetahuan fundamental yang kuat 
            (routing, PDO, session, file upload, CSRF, dll), kita bisa membangun aplikasi yang 
            cukup kompleks dan profesional tanpa bergantung pada framework besar.
        </p>
        <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">
            Cocok untuk belajar, portofolio, atau bahkan sebagai dasar untuk project yang lebih besar.
        </p>
    </div>

    <div class="mt-10 text-center">
        <a href="/" class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 transition text-white text-sm font-medium rounded-2xl">
            ← Kembali ke Beranda
        </a>
    </div>
</div>
<?php
// No footer include needed here because it's included by the main index.php through header/footer
?>