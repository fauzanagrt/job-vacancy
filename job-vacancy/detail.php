<?php
/**
 * detail.php
 * Halaman publik untuk melihat detail lowongan kerja.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$from = isset($_GET['from']) ? trim($_GET['from']) : '';

$stmt = $conn->prepare('SELECT * FROM jobs WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$job) {
    header('Location: ' . baseUrl('index.php') . '?message=Lowongan kerja tidak ditemukan.&type=danger');
    exit;
}

$hasApplied = false;
if (isLoggedIn() && !isAdmin()) {
    $stmtApp = $conn->prepare('SELECT id FROM applications WHERE job_id = ? AND user_id = ?');
    $stmtApp->bind_param('ii', $id, $_SESSION['user_id']);
    $stmtApp->execute();
    if ($stmtApp->get_result()->num_rows > 0) {
        $hasApplied = true;
    }
    $stmtApp->close();
}

$message = $_GET['message'] ?? '';
$messageType = $_GET['type'] ?? 'success';

// Menentukan tujuan tombol kembali secara dinamis
$backUrl = ($from === 'admin') ? baseUrl('admin/index.php') : baseUrl('index.php#lowongan');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Lowongan - <?php echo h($job['posisi']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo baseUrl('assets/css/app.css'); ?>" rel="stylesheet">
</head>
<body>
<div class="container py-4 page-shell">
    <?php if ($message !== ''): ?>
        <div class="alert alert-<?php echo h($messageType); ?> soft-card">
            <?php echo h($message); ?>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Detail Lowongan — <?php echo h($job['posisi']); ?></h1>
            <p class="text-muted mb-0">Informasi lengkap lowongan kerja dan persyaratannya.</p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($from === 'admin'): ?>
                <a href="<?php echo baseUrl('admin/edit.php?id=' . (int) $job['id']); ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil me-2"></i>Edit</a>
            <?php endif; ?>
            <a href="<?php echo $backUrl; ?>" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card soft-card mb-4">
                <div class="card-body p-4">
                    <!-- Perusahaan Logo dengan fallbacks -->
                    <div class="text-center p-3 mb-4 bg-light rounded-4">
                        <?php if (!empty($job['logo']) && file_exists(__DIR__ . '/' . $job['logo'])): ?>
                            <img src="<?php echo baseUrl(h($job['logo'])); ?>" alt="Logo <?php echo h($job['perusahaan']); ?>" class="img-fluid" style="max-height: 120px; object-fit: contain;">
                        <?php else: ?>
                            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white fw-bold rounded-4 shadow-sm" style="width: 100px; height: 100px; font-size: 2.5rem;">
                                <?php echo strtoupper(substr($job['perusahaan'], 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3 justify-content-center justify-content-md-start">
                        <span class="badge <?php echo h(jenisBadgeClass($job['jenis_pekerjaan'])); ?>"><?php echo h(jenisLabel($job['jenis_pekerjaan'])); ?></span>
                        <?php if (isExpired($job['deadline'])): ?>
                            <span class="badge bg-danger">Ditutup</span>
                        <?php else: ?>
                            <span class="badge bg-success">Dibuka</span>
                        <?php endif; ?>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="text-muted small"><i class="bi bi-building me-1"></i>Perusahaan</div>
                                <div class="fs-5 fw-bold"><?php echo h($job['perusahaan']); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="text-muted small"><i class="bi bi-cash-stack me-1"></i>Gaji</div>
                                <div class="fs-5 fw-bold"><?php echo h(formatRupiah($job['gaji'])); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i>Lokasi</div>
                                <div class="fs-5 fw-bold"><?php echo h($job['lokasi']); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="text-muted small"><i class="bi bi-calendar-event me-1"></i>Deadline</div>
                                <div class="fs-5 fw-bold"><?php echo h(date('d M Y', strtotime($job['deadline']))); ?></div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h2 class="h5 fw-bold mb-3"><i class="bi bi-file-text me-2"></i>Deskripsi Pekerjaan</h2>
                    <p class="mb-0 leading-relaxed"><?php echo nl2br(h($job['deskripsi'])); ?></p>
                    
                    <?php if (!isAdmin()): ?>
                        <div class="mt-5 text-center">
                            <?php if ($hasApplied): ?>
                                <button class="btn btn-success btn-lg px-5 disabled" disabled><i class="bi bi-check-circle me-2"></i>Anda Sudah Melamar Pekerjaan Ini</button>
                            <?php elseif (isExpired($job['deadline'])): ?>
                                <button class="btn btn-secondary btn-lg px-5 disabled" disabled>Lowongan Ditutup</button>
                            <?php else: ?>
                                <a href="<?php echo baseUrl('apply.php?id=' . $id); ?>" class="btn btn-primary btn-lg px-5 fw-bold rounded-pill shadow-sm">Lamar Pekerjaan Ini Sekarang <i class="bi bi-arrow-right ms-2"></i></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card soft-card mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3"><i class="bi bi-mortarboard me-2"></i>Kualifikasi</h2>
                    <?php if (!empty($job['kualifikasi'])): ?>
                        <div class="qualification-list">
                            <?php
                            $items = array_filter(array_map('trim', explode(',', $job['kualifikasi'])));
                            foreach ($items as $item): ?>
                                <div class="qualification-item">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span><?php echo h($item); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Belum ada kualifikasi yang tercantum.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card soft-card">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3"><i class="bi bi-list-check me-2"></i>Tanggung Jawab</h2>
                    <?php if (!empty($job['tanggung_jawab'])): ?>
                        <div class="responsibility-list">
                            <?php
                            $items = array_filter(array_map('trim', explode(',', $job['tanggung_jawab'])));
                            foreach ($items as $item): ?>
                                <div class="responsibility-item">
                                    <i class="bi bi-arrow-right-circle me-2 text-primary mt-1"></i>
                                    <span><?php echo h($item); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Belum ada tanggung jawab yang tercantum.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
