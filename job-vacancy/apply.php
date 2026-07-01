<?php
/**
 * apply.php
 * Halaman form lamaran kerja untuk pengunjung.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

// Pastikan pengguna sudah login
requireLoggedIn();

// Admin tidak boleh melamar pekerjaan
if (isAdmin()) {
    header('Location: ' . baseUrl('index.php') . '?message=Admin tidak dapat melamar pekerjaan.&type=warning');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM jobs WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$job) {
    header('Location: ' . baseUrl('index.php') . '?message=Lowongan kerja tidak ditemukan.&type=danger');
    exit;
}

if (isExpired($job['deadline'])) {
    header('Location: ' . baseUrl('detail.php?id=' . $id) . '&message=Lowongan kerja sudah ditutup.&type=warning');
    exit;
}

// Cek apakah sudah melamar
$stmtApp = $conn->prepare('SELECT id FROM applications WHERE job_id = ? AND user_id = ?');
$stmtApp->bind_param('ii', $id, $_SESSION['user_id']);
$stmtApp->execute();
if ($stmtApp->get_result()->num_rows > 0) {
    $stmtApp->close();
    header('Location: ' . baseUrl('detail.php?id=' . $id) . '&message=Anda sudah melamar pekerjaan ini sebelumnya.&type=warning');
    exit;
}
$stmtApp->close();

$errors = [];
$cover_letter = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cover_letter = trim($_POST['cover_letter'] ?? '');
    
    if ($cover_letter === '') {
        $errors[] = 'Surat Lamaran (Cover Letter) wajib diisi.';
    }

    $cv_path = handleCvUpload($_FILES['cv'] ?? [], $errors);

    if (!$errors) {
        $user_id = $_SESSION['user_id'];
        
        $insert = $conn->prepare('INSERT INTO applications (job_id, user_id, cover_letter, cv_path, status) VALUES (?, ?, ?, ?, "pending")');
        $insert->bind_param('iiss', $id, $user_id, $cover_letter, $cv_path);

        if ($insert->execute()) {
            $insert->close();
            header('Location: ' . baseUrl('detail.php?id=' . $id) . '&message=Lamaran Anda berhasil dikirim! Semoga beruntung.&type=success');
            exit;
        }

        $errors[] = 'Terjadi kesalahan sistem saat mengirim lamaran. Silakan coba lagi nanti.';
        $insert->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lamar Pekerjaan - <?php echo h($job['posisi']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo baseUrl('assets/css/app.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar Sederhana -->
<nav class="navbar navbar-light bg-white border-bottom py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo baseUrl('index.php'); ?>">
            <i class="bi bi-briefcase-fill text-primary me-2 fs-4"></i>
            <span class="fw-extrabold text-dark tracking-tight">Karir<span class="text-primary">In</span></span>
        </a>
        <a href="<?php echo baseUrl('detail.php?id=' . $id); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-x-lg me-1"></i> Batal
        </a>
    </div>
</nav>

<div class="container py-5 page-shell" style="max-width: 800px;">
    
    <div class="text-center mb-5">
        <h1 class="h3 fw-bold text-dark">Kirim Lamaran Pekerjaan</h1>
        <p class="text-secondary">Anda melamar untuk posisi di bawah ini. Pastikan berkas Anda sudah disiapkan dengan baik.</p>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger soft-card mb-4">
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo h($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card soft-card border-0 mb-4 overflow-hidden">
        <div class="card-body p-4 p-md-5 bg-white">
            
            <!-- Ringkasan Pekerjaan -->
            <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-4">
                <div class="company-logo-avatar bg-white d-flex align-items-center justify-content-center fw-bold shadow-sm me-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                    <?php 
                    $initial = strtoupper(substr($job['perusahaan'], 0, 1));
                    if (!empty($job['logo']) && file_exists(__DIR__ . '/' . $job['logo'])) {
                        echo '<img src="'.baseUrl(h($job['logo'])).'" alt="'.h($job['perusahaan']).'" class="w-100 h-100 object-fit-contain rounded-3">';
                    } else {
                        echo $initial;
                    }
                    ?>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-1"><?php echo h($job['posisi']); ?></h5>
                    <div class="text-secondary small">
                        <i class="bi bi-building me-1"></i><?php echo h($job['perusahaan']); ?> &bull; 
                        <i class="bi bi-geo-alt me-1"></i><?php echo h($job['lokasi']); ?>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- Formulir -->
            <form method="post" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Surat Lamaran (Cover Letter) <span class="text-danger">*</span></label>
                    <textarea name="cover_letter" class="form-control bg-light border-0" rows="6" placeholder="Tuliskan alasan mengapa Anda adalah kandidat terbaik untuk posisi ini... Ceritakan secara singkat pengalaman dan keahlian Anda." required><?php echo h($cover_letter); ?></textarea>
                    <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i>Buatlah berkesan, ini adalah kesan pertama yang dilihat oleh perekrut.</div>
                </div>

                <div class="mb-5">
                    <label class="form-label fw-semibold text-dark">Unggah CV / Resume <span class="text-danger">*</span></label>
                    <div class="p-4 border border-2 border-dashed rounded-4 text-center bg-light">
                        <i class="bi bi-cloud-arrow-up text-primary" style="font-size: 2.5rem;"></i>
                        <h6 class="mt-2 text-dark">Pilih atau letakkan file PDF di sini</h6>
                        <p class="small text-muted mb-3">Format yang didukung hanya PDF. Maksimal ukuran biasanya 2MB-5MB.</p>
                        <input type="file" name="cv" class="form-control" accept="application/pdf" required>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">
                        Kirim Lamaran Sekarang <i class="bi bi-send ms-2"></i>
                    </button>
                </div>
            </form>
            
        </div>
    </div>
    
</div>

</body>
</html>
