<?php
/**
 * admin/edit.php
 * Halaman untuk mengedit lowongan kerja.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
requireAdmin();

$countPending = $conn->query("SELECT COUNT(id) AS total FROM applications WHERE status = 'pending'")->fetch_assoc()['total'];

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM jobs WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$job) {
    header('Location: ' . baseUrl('admin/index.php') . '?message=Lowongan kerja tidak ditemukan.&type=danger');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job['posisi']          = trim($_POST['posisi'] ?? '');
    $job['perusahaan']      = trim($_POST['perusahaan'] ?? '');
    $job['lokasi']          = trim($_POST['lokasi'] ?? '');
    $job['gaji']            = trim($_POST['gaji'] ?? '');
    $job['jenis_pekerjaan'] = $_POST['jenis_pekerjaan'] ?? 'Full Time';
    $job['deadline']        = trim($_POST['deadline'] ?? '');
    $job['deskripsi']       = trim($_POST['deskripsi'] ?? '');
    $job['kualifikasi']     = trim($_POST['kualifikasi'] ?? '');
    $job['tanggung_jawab']  = trim($_POST['tanggung_jawab'] ?? '');

    if ($job['posisi'] === '') {
        $errors[] = 'Posisi pekerjaan wajib diisi.';
    }

    if ($job['perusahaan'] === '') {
        $errors[] = 'Nama perusahaan wajib diisi.';
    }

    if ($job['lokasi'] === '') {
        $errors[] = 'Lokasi wajib diisi.';
    }

    if ($job['gaji'] !== '' && !is_numeric($job['gaji'])) {
        $errors[] = 'Gaji harus berupa angka.';
    }

    $allowedJenis = ['Full Time', 'Part Time', 'Magang', 'Kontrak'];
    if (!in_array($job['jenis_pekerjaan'], $allowedJenis, true)) {
        $errors[] = 'Jenis pekerjaan tidak valid.';
    }

    if ($job['deadline'] === '') {
        $errors[] = 'Deadline lamaran wajib diisi.';
    }

    $job['logo'] = handleLogoUpload($_FILES['logo'] ?? [], $errors, $job['logo']);

    if (!$errors) {
        $posisi         = $job['posisi'];
        $perusahaan     = $job['perusahaan'];
        $lokasi         = $job['lokasi'];
        $gaji           = $job['gaji'] !== '' ? (float) $job['gaji'] : null;
        $jenisPekerjaan = $job['jenis_pekerjaan'];
        $deadline       = $job['deadline'];
        $deskripsi      = $job['deskripsi'];
        $kualifikasi    = $job['kualifikasi'];
        $tanggungJawab  = $job['tanggung_jawab'];
        $logo           = $job['logo'];

        $update = $conn->prepare('UPDATE jobs SET posisi = ?, perusahaan = ?, lokasi = ?, gaji = ?, jenis_pekerjaan = ?, deadline = ?, deskripsi = ?, kualifikasi = ?, tanggung_jawab = ?, logo = ? WHERE id = ?');
        $update->bind_param(
            'sssdssssssi',
            $posisi,
            $perusahaan,
            $lokasi,
            $gaji,
            $jenisPekerjaan,
            $deadline,
            $deskripsi,
            $kualifikasi,
            $tanggungJawab,
            $logo,
            $id
        );

        if ($update->execute()) {
            header('Location: ' . baseUrl('detail.php?id=' . $id . '&message=Lowongan kerja berhasil diperbarui.&type=success'));
            exit;
        }

        $errors[] = 'Gagal memperbarui lowongan kerja: ' . $update->error;
        $update->close();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Lowongan - Panel Admin</title>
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
                    <a class="nav-link fw-semibold" href="<?php echo baseUrl('admin/index.php'); ?>"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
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

<div class="container-fluid px-4 py-4" style="max-width: 960px;">
    
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Edit Lowongan</h1>
            <p class="text-secondary mb-0">Perbarui data lowongan: <strong><?php echo h($job['posisi']); ?></strong></p>
        </div>
        <a href="<?php echo baseUrl('detail.php?id=' . $id . '&from=admin'); ?>" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger soft-card border-0 mb-4">
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo h($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <!-- Bagian 1: Informasi Utama -->
        <div class="card soft-card border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Pekerjaan</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Posisi Pekerjaan <span class="text-danger">*</span></label>
                        <input type="text" name="posisi" class="form-control bg-light border-0" value="<?php echo h($job['posisi']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="perusahaan" class="form-control bg-light border-0" value="<?php echo h($job['perusahaan']); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control bg-light border-0" value="<?php echo h($job['lokasi']); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Gaji (Rp)</label>
                        <input type="number" name="gaji" class="form-control bg-light border-0" value="<?php echo h($job['gaji']); ?>" min="0" step="1" placeholder="Kosongkan jika negosiasi">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jenis Pekerjaan <span class="text-danger">*</span></label>
                        <select name="jenis_pekerjaan" class="form-select bg-light border-0">
                            <?php foreach (['Full Time', 'Part Time', 'Magang', 'Kontrak'] as $jenis): ?>
                                <option value="<?php echo h($jenis); ?>" <?php echo $job['jenis_pekerjaan'] === $jenis ? 'selected' : ''; ?>><?php echo h($jenis); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian 2: Deadline & Logo -->
        <div class="card soft-card border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-calendar-event text-primary me-2"></i>Deadline & Branding</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Deadline Lamaran <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" class="form-control bg-light border-0" value="<?php echo h($job['deadline']); ?>" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Ganti Logo Perusahaan</label>
                        <input type="file" name="logo" class="form-control bg-light border-0" accept="image/*">
                        <div class="form-text mt-1"><i class="bi bi-info-circle me-1"></i>Kosongkan jika tidak ingin mengganti logo.</div>
                    </div>
                    <div class="col-md-3">
                        <?php if (!empty($job['logo']) && file_exists(__DIR__ . '/../' . $job['logo'])): ?>
                            <div class="text-center">
                                <div class="small text-muted mb-1">Logo Saat Ini</div>
                                <img src="<?php echo baseUrl(h($job['logo'])); ?>" alt="Logo" class="rounded-3 border bg-white p-1" style="max-height: 60px; max-width: 100%;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian 3: Deskripsi Lengkap -->
        <div class="card soft-card border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-file-text text-primary me-2"></i>Deskripsi Lengkap</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Pekerjaan</label>
                        <textarea name="deskripsi" class="form-control bg-light border-0" rows="4"><?php echo h($job['deskripsi']); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kualifikasi</label>
                        <textarea name="kualifikasi" class="form-control bg-light border-0" rows="4"><?php echo h($job['kualifikasi']); ?></textarea>
                        <div class="form-text mt-1"><i class="bi bi-info-circle me-1"></i>Pisahkan setiap kualifikasi dengan koma.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggung Jawab</label>
                        <textarea name="tanggung_jawab" class="form-control bg-light border-0" rows="4"><?php echo h($job['tanggung_jawab']); ?></textarea>
                        <div class="form-text mt-1"><i class="bi bi-info-circle me-1"></i>Pisahkan setiap tanggung jawab dengan koma.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="<?php echo baseUrl('detail.php?id=' . $id . '&from=admin'); ?>" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                <i class="bi bi-save me-2"></i>Update Lowongan
            </button>
        </div>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
