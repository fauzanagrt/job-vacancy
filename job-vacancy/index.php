<?php
/**
 * index.php
 * Landing page utama untuk pengunjung.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

// Menangkap query filter pencarian jika ada
$keyword = isset($_GET['posisi']) ? trim($_GET['posisi']) : '';
$lokasi = isset($_GET['lokasi']) ? trim($_GET['lokasi']) : '';
$jenis = isset($_GET['jenis']) ? trim($_GET['jenis']) : '';

// Query pencarian dinamis
$sql = "SELECT * FROM jobs WHERE 1=1";
$params = [];
$types = "";

if ($keyword !== '') {
    $sql .= " AND (posisi LIKE ? OR perusahaan LIKE ? OR deskripsi LIKE ?)";
    $searchWildcard = "%$keyword%";
    $params[] = $searchWildcard;
    $params[] = $searchWildcard;
    $params[] = $searchWildcard;
    $types .= "sss";
}

if ($lokasi !== '') {
    $sql .= " AND lokasi = ?";
    $params[] = $lokasi;
    $types .= "s";
}

if ($jenis !== '') {
    $sql .= " AND jenis_pekerjaan = ?";
    $params[] = $jenis;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC LIMIT 6";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$jobs = $stmt->get_result();
$stmt->close();

// Mengambil list lokasi unik untuk dropdown pencarian secara dinamis
$lokasiResult = $conn->query("SELECT DISTINCT lokasi FROM jobs ORDER BY lokasi ASC");
$lokasiList = [];
if ($lokasiResult) {
    while ($row = $lokasiResult->fetch_assoc()) {
        $lokasiList[] = $row['lokasi'];
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KarirIn - Temukan Pekerjaan Impian Anda</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom Style -->
    <link href="<?php echo baseUrl('assets/css/app.css'); ?>" rel="stylesheet">
</head>
<body>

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
                        <a class="nav-link fw-semibold text-white" href="<?php echo baseUrl('index.php'); ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" style="color: #cbd5e1;" href="#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" style="color: #cbd5e1;" href="#lowongan">Lowongan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" style="color: #cbd5e1;" href="#perusahaan">Perusahaan</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item ms-lg-3">
                                <a class="nav-link fw-bold" style="color: #fcd34d;" href="<?php echo baseUrl('admin/index.php'); ?>">
                                    <i class="bi bi-shield-lock me-1"></i>Panel Admin
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item ms-lg-3">
                                <a class="nav-link fw-bold" style="color: #60a5fa;" href="<?php echo baseUrl('dashboard.php'); ?>">
                                    <i class="bi bi-journal-text me-1"></i>Lamaran Saya
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <?php if (isLoggedIn()): ?>
                        <span class="small fw-semibold" style="color: #e2e8f0;">
                            <i class="bi bi-person-circle me-1" style="color: #60a5fa;"></i><?php echo h($_SESSION['username']); ?>
                        </span>
                        <a href="<?php echo baseUrl('auth/logout.php'); ?>" class="btn btn-sm px-4 py-2 fw-bold rounded-pill" style="background-color: rgba(239, 68, 68, 0.1); color: #fca5a5;">Keluar</a>
                    <?php else: ?>
                        <a href="<?php echo baseUrl('auth/login.php'); ?>" class="btn btn-link text-decoration-none fw-semibold" style="color: #cbd5e1;">Masuk</a>
                        <a href="<?php echo baseUrl('auth/register.php'); ?>" class="btn btn-sm px-4 py-2 fw-bold rounded-pill shadow-sm" style="background-color: #3b82f6; color: white;">Daftar Gratis</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Message Alerts (jika ada) -->
    <?php
    $message = $_GET['message'] ?? '';
    $messageType = $_GET['type'] ?? 'success';
    if ($message !== ''): 
    ?>
        <div class="container mt-3">
            <div class="alert alert-<?php echo h($messageType); ?> soft-card mb-0">
                <?php echo h($message); ?>
            </div>
        </div>
    <?php endif; ?>


    <!-- 2. HERO SECTION -->
    <section class="hero-section">
        <div class="container text-center">
            <div data-aos="fade-down" data-aos-delay="100">
                <span class="badge badge-hero text-primary mb-3">
                    <i class="bi bi-sparkles me-1 text-warning"></i> Solusi Karir Masa Depan Anda
                </span>
            </div>
            <h1 class="display-5 fw-extrabold mb-3 text-dark leading-tight" data-aos="zoom-in" data-aos-delay="200">
                Temukan Pekerjaan <span class="gradient-text">Impian Anda</span>
            </h1>
            <p class="text-secondary fs-5 mx-auto mb-5 max-w-2xl" data-aos="fade-up" data-aos-delay="300">
                Tersedia ribuan lowongan pekerjaan dari perusahaan terbaik di Indonesia.
            </p>

            <!-- Search Box Modern -->
            <div class="search-box-card shadow-sm mx-auto" data-aos="fade-up" data-aos-delay="400">
                <form action="<?php echo baseUrl('index.php#lowongan'); ?>" method="get">
                    <div class="row g-2 align-items-center">
                        <div class="col-lg-4 text-start">
                            <div class="input-group-custom">
                                <i class="bi bi-search text-muted ps-3 position-absolute"></i>
                                <input type="text" name="posisi" class="form-control border-0 ps-5 py-3 shadow-none" value="<?php echo h($keyword); ?>" placeholder="Posisi pekerjaan, kata kunci...">
                            </div>
                        </div>
                        <div class="col-lg-3 text-start border-start-custom">
                            <div class="input-group-custom">
                                <i class="bi bi-geo-alt text-muted ps-3 position-absolute"></i>
                                <select name="lokasi" class="form-select border-0 ps-5 py-3 shadow-none">
                                    <option value="">Semua Lokasi</option>
                                    <?php foreach ($lokasiList as $l): ?>
                                        <option value="<?php echo h($l); ?>" <?php echo $lokasi === $l ? 'selected' : ''; ?>><?php echo h($l); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 text-start border-start-custom">
                            <div class="input-group-custom">
                                <i class="bi bi-funnel text-muted ps-3 position-absolute"></i>
                                <select name="jenis" class="form-select border-0 ps-5 py-3 shadow-none">
                                    <option value="">Semua Kategori</option>
                                    <?php foreach (['Full Time', 'Part Time', 'Magang', 'Kontrak'] as $j): ?>
                                        <option value="<?php echo h($j); ?>" <?php echo $jenis === $j ? 'selected' : ''; ?>><?php echo h($j); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold rounded-pill-custom">
                                Cari Lowongan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- 3. STATISTIK -->
    <section class="section-stats bg-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card p-4 text-center">
                        <div class="stat-icon-wrapper mx-auto mb-3">
                            <i class="bi bi-briefcase text-primary fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1">10.000+</h3>
                        <p class="text-secondary small mb-0">Lowongan Aktif</p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card p-4 text-center">
                        <div class="stat-icon-wrapper mx-auto mb-3 text-success">
                            <i class="bi bi-building text-success fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1">2.500+</h3>
                        <p class="text-secondary small mb-0">Perusahaan</p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card p-4 text-center">
                        <div class="stat-icon-wrapper mx-auto mb-3 text-info">
                            <i class="bi bi-people text-info fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1">50.000+</h3>
                        <p class="text-secondary small mb-0">Pencari Kerja</p>
                    </div>
                </div>
                <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-card p-4 text-center">
                        <div class="stat-icon-wrapper mx-auto mb-3 text-warning">
                            <i class="bi bi-emoji-smile text-warning fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1">98%</h3>
                        <p class="text-secondary small mb-0">Kepuasan Pengguna</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. KATEGORI PEKERJAAN -->
    <section class="py-5" id="kategori">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-dark mb-2">Telusuri Berdasarkan Kategori</h2>
                <p class="text-secondary">Pilih bidang karir yang sesuai dengan minat dan kualifikasi Anda.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <a href="<?php echo baseUrl('index.php?jenis=Full&posisi=Engineer#lowongan'); ?>" class="category-card text-center text-md-start">
                        <div class="category-icon mb-3 mx-auto mx-md-0">
                            <i class="bi bi-code-slash"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Teknologi & IT</h5>
                        <p class="text-muted small mb-0">Software development, system admin, network engineering.</p>
                    </a>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <a href="<?php echo baseUrl('index.php?jenis=&posisi=Designer#lowongan'); ?>" class="category-card text-center text-md-start">
                        <div class="category-icon mb-3 mx-auto mx-md-0 text-success">
                            <i class="bi bi-palette"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Desain & Kreatif</h5>
                        <p class="text-muted small mb-0">UI/UX designer, graphic designer, content creator.</p>
                    </a>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <a href="<?php echo baseUrl('index.php?jenis=Full#lowongan'); ?>" class="category-card text-center text-md-start">
                        <div class="category-icon mb-3 mx-auto mx-md-0 text-info">
                            <i class="bi bi-megaphone"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Pemasaran & Sales</h5>
                        <p class="text-muted small mb-0">Digital marketing, brand strategist, account executive.</p>
                    </a>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                    <a href="<?php echo baseUrl('index.php?jenis=Kontrak#lowongan'); ?>" class="category-card text-center text-md-start">
                        <div class="category-icon mb-3 mx-auto mx-md-0 text-warning">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Keuangan & Admin</h5>
                        <p class="text-muted small mb-0">Accounting, data entry clerk, customer service associate.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. LOWONGAN TERBARU -->
    <section class="section-jobs py-5 bg-light" id="lowongan">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4" data-aos="fade-right">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Lowongan Kerja Terbaru</h2>
                    <p class="text-secondary mb-0">Lihat lowongan yang baru ditambahkan dan mulailah melamar.</p>
                </div>
                <?php if ($keyword !== '' || $lokasi !== '' || $jenis !== ''): ?>
                    <a href="<?php echo baseUrl('index.php#lowongan'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-x-circle me-1"></i>Hapus Filter
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($keyword !== '' || $lokasi !== '' || $jenis !== ''): ?>
                <div class="alert alert-white border-0 shadow-sm p-3 mb-4 rounded-3 d-flex align-items-center" data-aos="fade-up">
                    <i class="bi bi-info-circle text-primary me-2 fs-5"></i>
                    <span class="text-secondary small">
                        Menampilkan hasil pencarian untuk: 
                        <?php if ($keyword !== '') echo 'Kata Kunci "<strong>' . h($keyword) . '</strong>" '; ?>
                        <?php if ($lokasi !== '') echo 'Lokasi "<strong>' . h($lokasi) . '</strong>" '; ?>
                        <?php if ($jenis !== '') echo 'Kategori "<strong>' . h($jenis) . '</strong>" '; ?>
                    </span>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <?php if ($jobs && $jobs->num_rows > 0): ?>
                    <?php 
                    $delay = 100;
                    while ($job = $jobs->fetch_assoc()): 
                    ?>
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                            <div class="job-card-grid p-4 h-100 d-flex flex-column position-relative">
                                <!-- Top Info -->
                                <div class="d-flex justify-content-between align-items-start mb-3">

                                    <div class="company-logo-avatar d-flex align-items-center justify-content-center fw-bold">
                                        <?php 
                                        $initial = strtoupper(substr($job['perusahaan'], 0, 1));
                                        if (!empty($job['logo']) && file_exists(__DIR__ . '/' . $job['logo'])) {
                                            echo '<img src="'.baseUrl(h($job['logo'])).'" alt="'.h($job['perusahaan']).'" class="w-100 h-100 object-fit-contain rounded-3">';
                                        } else {
                                            echo $initial;
                                        }
                                        ?>
                                    </div>
                                    <button class="btn btn-bookmark text-muted border-0 shadow-none" type="button">
                                        <i class="bi bi-bookmark"></i>
                                    </button>
                                </div>

                                <!-- Position & Company -->
                                <h5 class="fw-bold text-dark mb-1">
                                    <a href="<?php echo baseUrl('detail.php?id=' . $job['id']); ?>" class="text-decoration-none text-dark card-title-link">
                                        <?php echo h($job['posisi']); ?>
                                    </a>
                                </h5>
                                <p class="text-primary small mb-3"><?php echo h($job['perusahaan']); ?></p>

                                <!-- Details List -->
                                <div class="d-flex flex-wrap gap-2 mb-4">
                                    <span class="badge badge-job-meta">
                                        <i class="bi bi-geo-alt me-1"></i><?php echo h($job['lokasi']); ?>
                                    </span>
                                    <span class="badge rounded-pill <?php echo h(jenisBadgeClass($job['jenis_pekerjaan'])); ?>">
                                        <?php echo h(jenisLabel($job['jenis_pekerjaan'])); ?>
                                    </span>
                                </div>

                                <!-- Salary & Deadline -->
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-secondary small-label">Gaji Ditawarkan</div>
                                        <div class="fw-bold text-success fs-6"><?php echo h(formatRupiah($job['gaji'])); ?></div>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-secondary small-label">Batas Lamaran</div>
                                        <div class="small fw-semibold <?php echo isExpired($job['deadline']) ? 'text-danger' : 'text-dark'; ?>">
                                            <?php echo h(date('d M Y', strtotime($job['deadline']))); ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detail Link Button -->
                                <div class="mt-3">
                                    <a href="<?php echo baseUrl('detail.php?id=' . $job['id']); ?>" class="btn btn-outline-primary btn-sm w-100 rounded-pill py-2">
                                        Lihat Detail Pekerjaan
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php 
                    $delay += 100;
                    endwhile; 
                    ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5" data-aos="fade-in">
                        <i class="bi bi-inbox text-muted display-4 mb-3 d-block"></i>
                        <p class="text-secondary">Maaf, lowongan yang Anda cari belum tersedia.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 5. PERUSAHAAN TERPERCAYA -->
    <section class="section-companies py-5 bg-white" id="perusahaan">
        <div class="container text-center">
            <h2 class="fw-bold text-dark mb-2" data-aos="fade-up">Dipercaya oleh Perusahaan Terkemuka</h2>
            <p class="text-secondary mb-5" data-aos="fade-up" data-aos-delay="100">Ratusan perusahaan terkemuka merekrut talenta terbaik melalui platform kami.</p>
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-6 g-4 justify-content-center align-items-center">
                <div class="col" data-aos="zoom-in" data-aos-delay="100">
                    <div class="company-logo-card">
                        <span class="company-name-text text-uppercase fw-bold text-black-50">Microsoft</span>
                    </div>
                </div>
                <div class="col" data-aos="zoom-in" data-aos-delay="200">
                    <div class="company-logo-card">
                        <span class="company-name-text text-uppercase fw-bold text-black-50 text-success">Tokopedia</span>
                    </div>
                </div>
                <div class="col" data-aos="zoom-in" data-aos-delay="300">
                    <div class="company-logo-card">
                        <span class="company-name-text text-uppercase fw-bold text-black-50 text-danger">Shopee</span>
                    </div>
                </div>
                <div class="col" data-aos="zoom-in" data-aos-delay="400">
                    <div class="company-logo-card">
                        <span class="company-name-text text-uppercase fw-bold text-black-50 text-info">Traveloka</span>
                    </div>
                </div>
                <div class="col" data-aos="zoom-in" data-aos-delay="500">
                    <div class="company-logo-card">
                        <span class="company-name-text text-uppercase fw-bold text-black-50 text-primary">BNI Bank</span>
                    </div>
                </div>
                <div class="col" data-aos="zoom-in" data-aos-delay="600">
                    <div class="company-logo-card">
                        <span class="company-name-text text-uppercase fw-bold text-black-50 text-warning">Pertamina</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. PUSAT BANTUAN (FAQ) -->
    <section class="section-faq py-5 bg-light" id="bantuan">
        <div class="container" style="max-width: 800px;">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-dark mb-2">Pusat Bantuan</h2>
                <p class="text-secondary">Temukan jawaban untuk pertanyaan yang paling sering diajukan.</p>
            </div>
            
            <div class="accordion faq-accordion" id="accordionFAQ" data-aos="fade-up" data-aos-delay="100">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Bagaimana cara melamar pekerjaan di KarirIn?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            Sangat mudah! Anda hanya perlu mendaftar akun gratis sebagai pencari kerja, login, dan lengkapi profil Anda. Setelah itu, cari lowongan yang sesuai, klik <strong>"Lihat Detail Pekerjaan"</strong>, dan tekan tombol <strong>"Lamar Pekerjaan Ini Sekarang"</strong>. Anda akan diminta untuk melampirkan CV dan Surat Lamaran.
                        </div>
                    </div>
                </div>
                <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Apakah menggunakan platform KarirIn berbayar?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            Tidak. Bagi pencari kerja, platform KarirIn sepenuhnya <strong>100% gratis</strong>. Anda dapat membuat akun, mencari, dan melamar lowongan kerja tanpa dipungut biaya apapun.
                        </div>
                    </div>
                </div>
                <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Bagaimana saya tahu jika lamaran saya diterima?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            Anda dapat memantau status semua lamaran Anda melalui halaman <strong>"Lamaran Saya"</strong> (Dashboard Pengunjung) setelah Anda login. Status akan berubah dari "Menunggu Review" menjadi "Diterima" jika perusahaan menyetujui lamaran Anda. Pihak perusahaan biasanya juga akan menghubungi Anda via email atau telepon.
                        </div>
                    </div>
                </div>
                <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            Format file apa saja yang didukung untuk CV?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">
                            Saat ini sistem kami hanya menerima format dokumen <strong>PDF (.pdf)</strong> untuk menjamin tata letak (layout) CV Anda tetap rapi saat dibaca oleh pihak rekruter perusahaan.
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="200">
                <p class="text-secondary mb-3">Punya pertanyaan lain yang belum terjawab?</p>
                <a href="mailto:dedeahmadfauzan348@gmail.com" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">Hubungi Tim Support Kami</a>
            </div>
        </div>
    </section>

    <!-- 7. FOOTER -->
    <footer class="footer py-5" style="background-color: #0f172a; color: #94a3b8; border-top: 4px solid #1e293b;">
        <div class="container pt-4">
            <div class="row g-5 mb-5">
                <div class="col-lg-5 pe-lg-5">
                    <a class="navbar-brand d-flex align-items-center mb-4" href="<?php echo baseUrl('index.php'); ?>">
                        <i class="bi bi-briefcase-fill me-2 fs-3" style="color: #60a5fa;"></i>
                        <span class="fw-extrabold text-white tracking-tight fs-4">Karir<span style="color: #60a5fa;">In</span></span>
                    </a>
                    <p class="small mb-4 leading-relaxed" style="color: #cbd5e1;">
                        Platform karir terdepan di Indonesia yang mendedikasikan diri untuk menghubungkan jutaan pencari kerja berbakat dengan peluang kerja terbaik dari perusahaan-perusahaan terkemuka.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #1e293b; color: #94a3b8; border: 1px solid #334155;"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #1e293b; color: #94a3b8; border: 1px solid #334155;"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #1e293b; color: #94a3b8; border: 1px solid #334155;"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #1e293b; color: #94a3b8; border: 1px solid #334155;"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2 offset-lg-1">
                    <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wider small">Perusahaan</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 small">
                        <li><a href="#" class="text-decoration-none" style="color: #94a3b8; transition: color 0.2s;">Tentang Kami</a></li>
                        <li><a href="#" class="text-decoration-none" style="color: #94a3b8; transition: color 0.2s;">Tim Kami</a></li>
                        <li><a href="#" class="text-decoration-none" style="color: #94a3b8; transition: color 0.2s;">Karir di KarirIn</a></li>
                        <li><a href="#bantuan" class="text-decoration-none" style="color: #94a3b8; transition: color 0.2s;">Pusat Bantuan</a></li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-2">
                    <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wider small">Layanan</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 small">
                        <li><a href="#lowongan" class="text-decoration-none" style="color: #94a3b8; transition: color 0.2s;">Cari Lowongan</a></li>
                        <li><a href="#perusahaan" class="text-decoration-none" style="color: #94a3b8; transition: color 0.2s;">Daftar Perusahaan</a></li>
                        <li><a href="#" class="text-decoration-none" style="color: #94a3b8; transition: color 0.2s;">Pasang Iklan Kerja</a></li>
                        <li><a href="#" class="text-decoration-none" style="color: #94a3b8; transition: color 0.2s;">Panduan Karir</a></li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-2">
                    <h6 class="fw-bold text-white mb-4 text-uppercase tracking-wider small">Hubungi Kami</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 small">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-envelope mt-1 text-primary" style="color: #60a5fa !important;"></i>
                            <span>karirln@gmail.com</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-telephone mt-1 text-primary" style="color: #60a5fa !important;"></i>
                            <span>083147387373</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt mt-1 text-primary" style="color: #60a5fa !important;"></i>
                            <span>Gedung KarirIn, Bogor<br>Jawa Barat</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="pt-4 text-center text-md-start d-md-flex justify-content-between align-items-center" style="border-top: 1px solid #1e293b;">
                <p class="small mb-0" style="color: #64748b;">&copy; <?php echo date('Y'); ?> KarirIn. Hak Cipta Dilindungi Undang-Undang.</p>
                <div class="d-flex gap-3 small mt-3 mt-md-0 justify-content-center">
                    
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS (Animate On Scroll)
        AOS.init({
            once: true,
            offset: 100,
            duration: 800,
            easing: 'ease-out-cubic',
        });

        // Interaktivitas Bookmark button feedback
        document.querySelectorAll('.btn-bookmark').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const icon = this.querySelector('i');
                if (icon.classList.contains('bi-bookmark')) {
                    icon.classList.remove('bi-bookmark');
                    icon.classList.add('bi-bookmark-fill');
                    this.classList.add('text-primary');
                    this.classList.remove('text-muted');
                } else {
                    icon.classList.remove('bi-bookmark-fill');
                    icon.classList.add('bi-bookmark');
                    this.classList.remove('text-primary');
                    this.classList.add('text-muted');
                }
            });
        });
    </script>
</body>
</html>
