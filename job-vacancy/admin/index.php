<?php
/**
 * admin/index.php
 * Panel Admin (Dashboard) untuk mengelola lowongan kerja.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$message = $_GET['message'] ?? '';
$messageType = $_GET['type'] ?? 'success';

// Ambil Statistik
$countJobs = $conn->query("SELECT COUNT(id) AS total FROM jobs")->fetch_assoc()['total'];
$countApps = $conn->query("SELECT COUNT(id) AS total FROM applications")->fetch_assoc()['total'];
$countPending = $conn->query("SELECT COUNT(id) AS total FROM applications WHERE status = 'pending'")->fetch_assoc()['total'];

// Ambil Data Lowongan
$jobs = $conn->query('SELECT * FROM jobs ORDER BY created_at DESC');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - KarirIn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?php echo baseUrl('assets/css/app.css'); ?>" rel="stylesheet">
    <style>
        .admin-navbar {
            background-color: #1e293b !important;
            backdrop-filter: none !important;
            border-bottom: none !important;
            padding: 0.5rem 0;
        }
        .admin-navbar .nav-link {
            color: #94a3b8 !important;
        }
        .admin-navbar .nav-link:hover, .admin-navbar .nav-link.active {
            color: #ffffff !important;
        }
        @media (max-width: 991.98px) {
            .admin-navbar .navbar-collapse {
                background: transparent !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin-top: 0.5rem !important;
            }
            .admin-navbar .nav-link {
                padding: 0.5rem 0 !important;
            }
            .admin-navbar .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.5rem !important;
                border-top: 1px solid rgba(255,255,255,0.1);
                padding-top: 0.5rem;
            }
        }
    </style>
</head>
<body class="bg-light">

<!-- Top Navbar Admin -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm admin-navbar">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center fw-extrabold tracking-tight text-white m-0" href="<?php echo baseUrl('admin/index.php'); ?>">
            <i class="bi bi-briefcase-fill me-2 fs-4" style="color: #60a5fa;"></i> KarirIn Admin
        </a>
        <button class="navbar-toggler border-0 shadow-none text-white px-0" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list fs-1"></i>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-2">
                <li class="nav-item">
                    <a class="nav-link fw-semibold active" href="<?php echo baseUrl('admin/index.php'); ?>"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="<?php echo baseUrl('admin/applications.php'); ?>">
                        <i class="bi bi-envelope-paper me-1"></i> Kelola Lamaran 
                        <?php if ($countPending > 0): ?>
                            <span class="badge bg-danger rounded-pill ms-1"><?php echo $countPending; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-lg-center gap-3 mt-3 mt-lg-0">
                <a href="<?php echo baseUrl('index.php'); ?>" class="btn btn-sm btn-outline-light rounded-pill px-3" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Landing Page
                </a>
                <div class="dropdown">
                    <a class="text-decoration-none dropdown-toggle d-flex align-items-center fw-semibold text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2 bg-secondary text-white" style="width: 32px; height: 32px;">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <?php echo h($_SESSION['username']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                        <li><a class="dropdown-item text-danger" href="<?php echo baseUrl('auth/logout.php'); ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 py-4" style="max-width: 1400px; margin: 0 auto;">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Dashboard</h1>
            <p class="text-secondary mb-0 small">Selamat datang kembali, kelola data lowongan dan pelamar dengan mudah.</p>
        </div>
        <div>
            <a href="<?php echo baseUrl('admin/create.php'); ?>" class="btn btn-primary fw-semibold rounded-pill px-4 shadow-sm w-100">
                <i class="bi bi-plus-lg me-2"></i>Tambah Lowongan
            </a>
        </div>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?php echo h($messageType); ?> bg-white border-0 shadow-sm mb-4 rounded-4 p-3 d-flex align-items-center">
            <?php echo h($message); ?>
        </div>
    <?php endif; ?>

    <!-- Statistik Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card bg-white border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="card-body d-flex align-items-center p-0">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3 flex-shrink-0" style="width: 56px; height: 56px;">
                        <i class="bi bi-briefcase-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Lowongan</div>
                        <div class="fs-3 fw-bold text-dark lh-1 mt-1"><?php echo $countJobs; ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card bg-white border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="card-body d-flex align-items-center p-0">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex justify-content-center align-items-center me-3 flex-shrink-0" style="width: 56px; height: 56px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Lamaran</div>
                        <div class="fs-3 fw-bold text-dark lh-1 mt-1"><?php echo $countApps; ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card bg-white border-0 shadow-sm rounded-4 h-100 p-3">
                <div class="card-body d-flex align-items-center p-0">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex justify-content-center align-items-center me-3 flex-shrink-0" style="width: 56px; height: 56px;">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Menunggu Review</div>
                        <div class="fs-3 fw-bold text-dark lh-1 mt-1"><?php echo $countPending; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card bg-white border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Data Lowongan Aktif</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                    <thead class="table-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 fw-semibold py-3 border-0">Posisi & Perusahaan</th>
                            <th class="fw-semibold py-3 border-0">Lokasi</th>
                            <th class="fw-semibold py-3 border-0">Gaji</th>
                            <th class="fw-semibold py-3 border-0">Status / Deadline</th>
                            <th class="text-end pe-4 fw-semibold py-3 border-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php if ($jobs && $jobs->num_rows > 0): ?>
                            <?php while ($job = $jobs->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light border d-flex align-items-center justify-content-center rounded-3 overflow-hidden" style="width: 48px; height: 48px;">
                                                <?php if (!empty($job['logo']) && file_exists(__DIR__ . '/../' . $job['logo'])): ?>
                                                    <img src="<?php echo baseUrl(h($job['logo'])); ?>" alt="Logo" class="w-100 h-100 object-fit-contain">
                                                <?php else: ?>
                                                    <span class="fw-bold text-secondary"><?php echo strtoupper(substr($job['perusahaan'], 0, 1)); ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?php echo h($job['posisi']); ?></div>
                                                <div class="small text-muted"><?php echo h($job['perusahaan']); ?> &bull; <span class="<?php echo h(jenisBadgeClass($job['jenis_pekerjaan'])); ?> badge rounded-pill" style="font-size: 0.65rem; padding: 2px 6px;"><?php echo h(jenisLabel($job['jenis_pekerjaan'])); ?></span></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-dark small"><i class="bi bi-geo-alt text-muted me-1"></i><?php echo h($job['lokasi']); ?></div>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-success fw-semibold small"><?php echo h(formatRupiah($job['gaji'])); ?></div>
                                    </td>
                                    <td class="py-3">
                                        <?php if (isExpired($job['deadline'])): ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1"><i class="bi bi-x-circle me-1"></i>Ditutup (<?php echo h(date('d M y', strtotime($job['deadline']))); ?>)</span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1"><i class="bi bi-check-circle me-1"></i>Aktif (s/d <?php echo h(date('d M y', strtotime($job['deadline']))); ?>)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0 shadow-none rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 32px; height: 32px;">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                <li><a class="dropdown-item small" href="<?php echo baseUrl('detail.php?id=' . (int) $job['id'] . '&from=admin'); ?>"><i class="bi bi-eye text-primary me-2"></i>Lihat Detail</a></li>
                                                <li><a class="dropdown-item small" href="<?php echo baseUrl('admin/edit.php?id=' . (int) $job['id']); ?>"><i class="bi bi-pencil text-warning me-2"></i>Edit Lowongan</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="<?php echo baseUrl('admin/delete.php'); ?>" method="post" class="m-0 p-0" onsubmit="return confirm('Hapus lowongan ini? Semua lamaran terkait juga akan terhapus.');">
                                                        <input type="hidden" name="id" value="<?php echo (int) $job['id']; ?>">
                                                        <button type="submit" class="dropdown-item text-danger small"><i class="bi bi-trash text-danger me-2"></i>Hapus Lowongan</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                        <p class="mb-0">Belum ada data lowongan kerja.</p>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
