<?php
/**
 * config/functions.php
 * Fungsi helper global: autentikasi, format data, upload, dan utilitas URL.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =============================================
   UTILITAS URL
   ============================================= */

/**
 * Mengembalikan base URL relatif dari file yang sedang dieksekusi.
 * Contoh: baseUrl('auth/login.php') → '/job-vacancy/auth/login.php'
 */
function baseUrl($path = '')
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    // Jika script berada di subfolder (admin, auth, config), naik satu tingkat
    $base = preg_replace('#/(admin|auth|config)$#', '', $scriptDir);
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

/* =============================================
   AUTENTIKASI & OTORISASI
   ============================================= */

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLoggedIn()
{
    if (!isLoggedIn()) {
        header('Location: ' . baseUrl('auth/login.php') . '?message=Silakan login terlebih dahulu.&type=warning');
        exit;
    }
}

function requireAdmin()
{
    requireLoggedIn();
    if (!isAdmin()) {
        header('Location: ' . baseUrl('index.php') . '?message=Akses ditolak. Halaman khusus Admin.&type=danger');
        exit;
    }
}

/* =============================================
   FORMAT & UTILITAS DATA
   ============================================= */

function formatRupiah($amount)
{
    if ($amount === null || $amount === '') return 'Negosiasi';
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function jenisLabel($jenis)
{
    return match ($jenis) {
        'Full Time'  => 'Full Time',
        'Part Time'  => 'Part Time',
        'Magang'     => 'Magang',
        'Kontrak'    => 'Kontrak',
        default      => 'Full Time',
    };
}

function jenisBadgeClass($jenis)
{
    return match ($jenis) {
        'Full Time'  => 'bg-success',
        'Part Time'  => 'bg-info',
        'Magang'     => 'bg-warning text-dark',
        'Kontrak'    => 'bg-primary',
        default      => 'bg-secondary',
    };
}

function isExpired($deadline)
{
    return strtotime($deadline) < strtotime(date('Y-m-d'));
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/* =============================================
   UPLOAD LOGO
   ============================================= */

function handleLogoUpload(array $file, array &$errors, ?string $existingPath = null): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        if ($existingPath !== null) {
            return $existingPath;
        }
        $errors[] = 'Logo perusahaan wajib diunggah.';
        return '';
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'Gagal mengunggah logo perusahaan.';
        return '';
    }

    $tmpName = $file['tmp_name'] ?? '';
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        $errors[] = 'File upload tidak valid.';
        return '';
    }

    $imageInfo = @getimagesize($tmpName);
    if ($imageInfo === false) {
        $errors[] = 'File yang diunggah harus berupa gambar.';
        return '';
    }

    $extension = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($extension, $allowedExtensions, true)) {
        $errors[] = 'Format gambar harus JPG, JPEG, PNG, WEBP, atau GIF.';
        return '';
    }

    // Menggunakan BASE_PATH agar upload selalu ke folder root project
    $uploadsDir = BASE_PATH . 'uploads' . DIRECTORY_SEPARATOR . 'logo';
    if (!is_dir($uploadsDir) && !mkdir($uploadsDir, 0777, true) && !is_dir($uploadsDir)) {
        $errors[] = 'Folder uploads tidak dapat dibuat.';
        return '';
    }

    $filename = 'logo-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destination = $uploadsDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($tmpName, $destination)) {
        $errors[] = 'Logo perusahaan gagal disimpan.';
        return '';
    }

    return 'uploads/logo/' . $filename;
}

/* =============================================
   UPLOAD CV (PDF)
   ============================================= */

function handleCvUpload(array $file, array &$errors): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'File CV (PDF) wajib diunggah.';
        return '';
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'Gagal mengunggah file CV.';
        return '';
    }

    $tmpName = $file['tmp_name'] ?? '';
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        $errors[] = 'File upload tidak valid.';
        return '';
    }

    $extension = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    if ($extension !== 'pdf') {
        $errors[] = 'Format CV wajib PDF.';
        return '';
    }

    // Menggunakan BASE_PATH agar upload selalu ke folder root project
    $uploadsDir = BASE_PATH . 'uploads' . DIRECTORY_SEPARATOR . 'cv';
    if (!is_dir($uploadsDir) && !mkdir($uploadsDir, 0777, true) && !is_dir($uploadsDir)) {
        $errors[] = 'Folder uploads tidak dapat dibuat.';
        return '';
    }

    $filename = 'cv-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.pdf';
    $destination = $uploadsDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($tmpName, $destination)) {
        $errors[] = 'CV gagal disimpan.';
        return '';
    }

    return 'uploads/cv/' . $filename;
}
