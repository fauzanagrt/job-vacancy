<?php
/**
 * dashboard.php
 * Halaman dashboard untuk pengunjung (user) melihat status lamarannya.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

requireLoggedIn();

// Jika admin yang mengakses, arahkan ke panel admin
if (isAdmin()) {
    header('Location: ' . baseUrl('admin/index.php'));
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil semua lamaran milik user yang sedang login
$sql = "SELECT a.id AS app_id, a.status, a.created_at AS apply_date, 
               j.id AS job_id, j.posisi, j.perusahaan, j.logo 
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        WHERE a.user_id = ?
        ORDER BY a.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$applications = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lamaran Saya - KarirIn</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom Style -->
    <link href="<?php echo baseUrl('assets/css/app.css'); ?>" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- 1. NAVBAR (Sticky) -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm" style="background-color: #1e293b;">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo baseUrl('index.php'); ?>">
                <i class="bi bi-briefcase-fill me-2 fs-4" style="color: #60a5fa;"></i>
                <span class="fw-extrabold text-white tracking-tight">Karir<span style="color: #60a5fa;">In</span></span>
            </a>
            <button class="navbar-toggler border-0 shadow-none text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" style="color: #cbd5e1;" href="<?php echo baseUrl('index.php'); ?>">Beranda</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link fw-bold text-white" href="<?php echo baseUrl('dashboard.php'); ?>">
                            <i class="bi bi-journal-text me-1" style="color: #60a5fa;"></i>Lamaran Saya
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <span class="small fw-semibold" style="color: #e2e8f0;">
                        <i class="bi bi-person-circle me-1" style="color: #60a5fa;"></i><?php echo h($_SESSION['username']); ?>
                    </span>
                    <a href="<?php echo baseUrl('auth/logout.php'); ?>" class="btn btn-sm px-4 py-2 fw-bold rounded-pill" style="background-color: rgba(239, 68, 68, 0.1); color: #fca5a5;">Keluar</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5" style="max-width: 900px;">
        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div>
                <h2 class="fw-bold text-dark mb-1">Status Lamaran Saya</h2>
                <p class="text-secondary mb-0">Pantau proses rekrutmen dari pekerjaan yang Anda lamar.</p>
            </div>
            <a href="<?php echo baseUrl('index.php#lowongan'); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm d-none d-md-block">
                <i class="bi bi-search me-1"></i>Cari Lowongan Lain
            </a>
        </div>

        <div class="card soft-card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 fw-semibold py-3 border-0">Pekerjaan</th>
                                <th class="fw-semibold py-3 border-0">Tanggal Melamar</th>
                                <th class="fw-semibold py-3 border-0 text-center">Status</th>
                                <th class="pe-4 fw-semibold py-3 border-0 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if ($applications && $applications->num_rows > 0): ?>
                                <?php while ($app = $applications->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="company-logo-avatar d-flex align-items-center justify-content-center fw-bold bg-white border shadow-sm" style="width: 48px; height: 48px;">
                                                    <?php 
                                                    if (!empty($app['logo']) && file_exists(__DIR__ . '/' . $app['logo'])) {
                                                        echo '<img src="'.baseUrl(h($app['logo'])).'" alt="'.h($app['perusahaan']).'" class="w-100 h-100 object-fit-contain rounded-3 p-1">';
                                                    } else {
                                                        echo strtoupper(substr($app['perusahaan'], 0, 1));
                                                    }
                                                    ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark" style="font-size: 1.05rem;"><?php echo h($app['posisi']); ?></div>
                                                    <div class="small text-secondary"><i class="bi bi-building me-1"></i><?php echo h($app['perusahaan']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?php echo date('d M Y', strtotime($app['apply_date'])); ?></div>
                                            <div class="small text-muted"><?php echo date('H:i', strtotime($app['apply_date'])); ?> WIB</div>
                                        </td>
                                        <td class="text-center">
                                            <?php
                                                $statusClass = '';
                                                $statusIcon = '';
                                                $statusText = '';
                                                switch ($app['status']) {
                                                    case 'pending':
                                                        $statusClass = 'bg-warning text-dark';
                                                        $statusIcon = 'bi-hourglass-split';
                                                        $statusText = 'Menunggu Review';
                                                        break;
                                                    case 'reviewed':
                                                        $statusClass = 'bg-info text-dark';
                                                        $statusIcon = 'bi-eye';
                                                        $statusText = 'Sedang Direview';
                                                        break;
                                                    case 'accepted':
                                                        $statusClass = 'bg-success';
                                                        $statusIcon = 'bi-check-circle';
                                                        $statusText = 'Diterima';
                                                        break;
                                                    case 'rejected':
                                                        $statusClass = 'bg-danger';
                                                        $statusIcon = 'bi-x-circle';
                                                        $statusText = 'Ditolak';
                                                        break;
                                                }
                                            ?>
                                            <span class="badge rounded-pill <?php echo $statusClass; ?> px-3 py-2 fw-semibold shadow-sm">
                                                <i class="bi <?php echo $statusIcon; ?> me-1"></i><?php echo $statusText; ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <a href="<?php echo baseUrl('detail.php?id=' . $app['job_id']); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center justify-content-center">
                                            <i class="bi bi-file-earmark-x text-muted mb-3" style="font-size: 3rem;"></i>
                                            <h5 class="fw-bold text-dark">Belum ada lamaran</h5>
                                            <p class="text-secondary">Anda belum melamar pekerjaan apapun. Ayo temukan pekerjaan impian Anda sekarang!</p>
                                            <a href="<?php echo baseUrl('index.php#lowongan'); ?>" class="btn btn-primary rounded-pill px-4 mt-2">Cari Lowongan</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
