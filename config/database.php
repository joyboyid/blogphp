<?php
/**
 * Database Configuration - PDO Connection
 * Blog PHP Native
 */

$host = '127.0.0.1';           // Gunakan 127.0.0.1 (bukan localhost) agar pakai TCP, bukan socket
$dbname = 'blogphpnative';
$username = 'root';
$password = 'imroot';           // GANTI dengan password root MariaDB kamu!

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );
} catch (PDOException $e) {
    // In production: log error instead of showing message
    die('Koneksi database gagal: ' . $e->getMessage());
}

// Helper function to get PDO instance (optional singleton style)
function getDB() {
    global $pdo;
    return $pdo;
}
?>
