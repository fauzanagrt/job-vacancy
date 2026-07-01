<?php
/**
 * admin/delete.php
 * Proses penghapusan lowongan kerja.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        try {
            $job = $conn->prepare('DELETE FROM jobs WHERE id = ?');
            $job->bind_param('i', $id);
            $job->execute();
            $job->close();

            header('Location: ' . baseUrl('admin/index.php') . '?message=Lowongan kerja berhasil dihapus.&type=success');
            exit;
        } catch (Throwable $e) {
            header('Location: ' . baseUrl('admin/index.php') . '?message=Gagal menghapus lowongan kerja.&type=danger');
            exit;
        }
    }
}

header('Location: ' . baseUrl('admin/index.php') . '?message=Permintaan tidak valid.&type=danger');
exit;
