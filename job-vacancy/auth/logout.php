<?php
/**
 * auth/logout.php
 * Proses logout untuk menghapus sesi pengguna.
 */
require_once __DIR__ . '/../config/functions.php';

// Hapus semua data session
$_SESSION = [];

// Hancurkan session cookie jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

header('Location: ' . baseUrl('index.php') . '?message=Anda telah berhasil keluar.&type=success');
exit;
