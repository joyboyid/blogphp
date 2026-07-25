    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 mt-auto">
        <div class="max-w-6xl mx-auto px-4 py-10">
            <div class="grid md:grid-cols-3 gap-8 text-sm">
                <div>
                    <div class="flex items-center gap-x-2 mb-3">
                        <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white text-sm font-bold">B</span>
                        </div>
                        <span class="font-semibold">BlogPHP Native</span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">
                        Blog sederhana yang dibuat dengan PHP Native, MySQL, Quill.js, dan Tailwind CSS.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-3">Navigasi</h4>
                    <div class="space-y-1.5 text-slate-600 dark:text-slate-400">
                        <a href="/" class="block hover:text-blue-600 dark:hover:text-blue-400">Beranda</a>
                        <a href="/about" class="block hover:text-blue-600 dark:hover:text-blue-400">Tentang Kami</a>
                        <a href="/category" class="block hover:text-blue-600 dark:hover:text-blue-400">Semua Kategori</a>
                        <a href="/admin/" class="block hover:text-blue-600 dark:hover:text-blue-400">Admin Panel</a>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold mb-3">Bonus</h4>
                    <div class="space-y-1.5 text-slate-600 dark:text-slate-400">
                        <a href="/sitemap.xml" class="block hover:text-blue-600 dark:hover:text-blue-400">Sitemap XML</a>
                        <a href="https://github.com" target="_blank" class="block hover:text-blue-600 dark:hover:text-blue-400">Source Code</a>
                        <span class="block text-xs text-slate-400 mt-4">Dibuat dengan ❤️ untuk pembelajaran</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t dark:border-slate-700 text-center text-xs text-slate-500 dark:text-slate-400">
                &copy; <?= date('Y') ?> BlogPHP Native — Dibuat 100% dengan PHP + MySQL (tanpa framework)
            </div>
        </div>
    </footer>

    <!-- Dark Mode Script -->
    <script>
        (function() {
            const html = document.documentElement;
            const toggleBtn = document.getElementById('darkModeToggle');
            
            // Load saved preference or system preference
            function initDarkMode() {
                const saved = localStorage.getItem('theme');
                if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    html.classList.add('dark');
                } else {
                    html.classList.remove('dark');
                }
            }
            
            initDarkMode();
            
            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    html.classList.toggle('dark');
                    const isDark = html.classList.contains('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                });
            }
            
            // Mobile menu
            const mobileBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        })();
    </script>

    <!-- Quill.js (only load on admin post pages) -->
    <?php if (isset($loadQuill) && $loadQuill): ?>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <?php endif; ?>
</body>
</html>
