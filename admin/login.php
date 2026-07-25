<?php
/**
 * Admin Login
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if (isAdminLoggedIn()) {
    header('Location: /admin/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } elseif (loginAdmin($pdo, $username, $password)) {
        header('Location: /admin/');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin • BlogPHP Native</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .login-bg { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-sm">
        <div class="flex justify-center mb-8">
            <div class="flex items-center gap-x-3">
                <div class="w-11 h-11 bg-white rounded-2xl flex items-center justify-center">
                    <span class="text-slate-900 font-black text-3xl">B</span>
                </div>
                <div class="text-white">
                    <div class="font-bold text-2xl tracking-tight">BlogPHP</div>
                    <div class="text-xs text-blue-400 -mt-1">ADMIN PANEL</div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 shadow-2xl rounded-3xl p-8">
            <h1 class="text-2xl font-semibold text-center mb-6 text-slate-800">Masuk ke Admin</h1>

            <?php if ($error): ?>
                <div class="mb-5 text-sm bg-red-100 text-red-700 px-4 py-3 rounded-2xl"><?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label class="text-xs font-medium block mb-1.5 text-slate-600">Username</label>
                    <input type="text" name="username" required autofocus
                           class="w-full border px-4 py-3 rounded-2xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="admin">
                </div>
                <div>
                    <label class="text-xs font-medium block mb-1.5 text-slate-600">Password</label>
                    <input type="password" name="password" required
                           class="w-full border px-4 py-3 rounded-2xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="••••••••">
                </div>
                <button type="submit" 
                        class="w-full py-3 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 transition text-white font-semibold rounded-2xl text-sm mt-2">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t text-xs text-center text-slate-500">
                Default: <span class="font-mono bg-slate-100 px-1 rounded">admin / admin123</span><br>
                <span class="text-red-500">Ganti password setelah login pertama!</span>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="/" class="text-xs text-slate-400 hover:text-slate-200">← Kembali ke website</a>
        </div>
    </div>
</body>
</html>
