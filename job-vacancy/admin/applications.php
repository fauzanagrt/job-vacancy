<?php
/**
 * admin/applications.php
 * Panel Admin untuk memantau dan mengelola lamaran yang masuk.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

// Proses update status lamaran jika ada request POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['application_id']) && isset($_POST['status'])) {
    $app_id = (int) $_POST['application_id'];
    $new_status = $_POST['status'];
    
    $allowed_statuses = ['pending', 'reviewed', 'accepted', 'rejected'];
    if (in_array($new_status, $allowed_statuses)) {
        $update = $conn->prepare('UPDATE applications SET status = ? WHERE id = ?');
        $update->bind_param('si', $new_status, $app_id);
        
        if ($update->execute()) {
            $message = 'Status lamaran berhasil diperbarui.';
            $messageType = 'success';
        } else {
            $message = 'Gagal memperbarui status lamaran.';
            $messageType = 'danger';
        }
        $update->close();
        
        // Redirect untuk menghindari form resubmission
        header('Location: ' . baseUrl('admin/applications.php') . '?message=' . urlencode($message) . '&type=' . $messageType);
        exit;
    }
}

// Ambil pesan dari URL
$message = $_GET['message'] ?? '';
$messageType = $_GET['type'] ?? 'success';

$countPending = $conn->query("SELECT COUNT(id) AS total FROM applications WHERE status = 'pending'")->fetch_assoc()['total'];

// Ambil semua data lamaran dengan JOIN ke tabel users dan jobs
$sql = "SELECT a.id AS app_id, a.cover_letter, a.cv_path, a.status, a.created_at AS apply_date,
               u.username, u.email,
               j.posisi, j.perusahaan
        FROM applications a
        JOIN users u ON a.user_id = u.id
        JOIN jobs j ON a.job_id = j.id
        ORDER BY a.created_at DESC";

$applications = $conn->query($sql);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Lamaran - Panel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?php echo baseUrl('assets/css/app.css'); ?>" rel="stylesheet">
    <style>
        .cover-letter-text {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
        }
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
                    <a class="nav-link fw-semibold" href="<?php echo baseUrl('admin/index.php'); ?>"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold active" href="<?php echo baseUrl('admin/applications.php'); ?>">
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
            <h1 class="h3 fw-bold text-dark mb-1">Kelola Lamaran Masuk</h1>
            <p class="text-secondary mb-0 small">Tinjau CV pelamar dan tentukan status rekrutmen mereka.</p>
        </div>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?php echo h($messageType); ?> bg-white border-0 shadow-sm mb-4 rounded-4 p-3 d-flex align-items-center">
            <?php echo h($message); ?>
        </div>
    <?php endif; ?>

    <!-- Data Table -->
    <div class="card bg-white border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Daftar Aplikasi Pelamar</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0" style="min-width: 900px;">
                    <thead class="table-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 fw-semibold py-3 border-0">Pelamar</th>
                            <th class="fw-semibold py-3 border-0">Posisi & Perusahaan</th>
                            <th class="fw-semibold py-3 border-0">Cover Letter</th>
                            <th class="fw-semibold py-3 border-0">Berkas CV</th>
                            <th class="fw-semibold py-3 border-0">Tanggal Masuk</th>
                            <th class="pe-4 fw-semibold py-3 border-0">Status & Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php if ($applications && $applications->num_rows > 0): ?>
                            <?php while ($app = $applications->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex justify-content-center align-items-center fw-bold" style="width: 40px; height: 40px;">
                                                <?php echo strtoupper(substr($app['username'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?php echo h($app['username']); ?></div>
                                                <div class="small text-muted"><?php echo h($app['email']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="fw-semibold text-primary"><?php echo h($app['posisi']); ?></div>
                                        <div class="small text-secondary"><?php echo h($app['perusahaan']); ?></div>
                                    </td>
                                    <td class="py-3">
                                        <div class="cover-letter-text text-secondary small bg-light p-2 rounded" title="<?php echo h($app['cover_letter']); ?>">
                                            <?php echo h($app['cover_letter']); ?>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <?php if (!empty($app['cv_path']) && file_exists(BASE_PATH . $app['cv_path'])): ?>
                                            <a href="<?php echo baseUrl(h($app['cv_path'])); ?>" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold shadow-sm">
                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Buka PDF
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill">Berkas Hilang</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3">
                                        <div class="small fw-semibold text-dark">
                                            <i class="bi bi-calendar-event text-muted me-1"></i><?php echo date('d M Y', strtotime($app['apply_date'])); ?>
                                        </div>
                                        <div class="small text-muted ms-3">
                                            <?php echo date('H:i', strtotime($app['apply_date'])); ?> WIB
                                        </div>
                                    </td>
                                    <td class="pe-4 py-3">
                                        <form method="post" class="m-0 p-0">
                                            <input type="hidden" name="application_id" value="<?php echo $app['app_id']; ?>">
                                            
                                            <?php
                                                // Warna badge berdasarkan status
                                                $statusColor = match($app['status']) {
                                                    'pending' => 'warning',
                                                    'reviewed' => 'info',
                                                    'accepted' => 'success',
                                                    'rejected' => 'danger',
                                                    default => 'secondary'
                                                };
                                            ?>
                                            <select name="status" class="form-select form-select-sm fw-bold border-<?php echo $statusColor; ?> text-<?php echo $statusColor; ?> shadow-sm bg-<?php echo $statusColor; ?> bg-opacity-10 rounded-pill px-3" style="width: 140px; cursor: pointer;" onchange="this.form.submit()">
                                                <option value="pending" class="fw-semibold text-warning" <?php echo $app['status'] === 'pending' ? 'selected' : ''; ?>>⏳ Pending</option>
                                                <option value="reviewed" class="fw-semibold text-info" <?php echo $app['status'] === 'reviewed' ? 'selected' : ''; ?>>👁️ Reviewed</option>
                                                <option value="accepted" class="fw-semibold text-success" <?php echo $app['status'] === 'accepted' ? 'selected' : ''; ?>>✅ Accepted</option>
                                                <option value="rejected" class="fw-semibold text-danger" <?php echo $app['status'] === 'rejected' ? 'selected' : ''; ?>>❌ Rejected</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                    Belum ada lamaran yang masuk.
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
