<?php
/**
 * auth/register.php
 * Halaman pendaftaran akun baru (default role: pengunjung).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if (isLoggedIn()) {
    header('Location: ' . baseUrl('index.php'));
    exit;
}

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($username === '') $errors[] = 'Username wajib diisi.';
    if ($email === '') $errors[] = 'Email wajib diisi.';
    if ($password === '') $errors[] = 'Password wajib diisi.';
    if ($password !== $confirm_password) $errors[] = 'Konfirmasi password tidak cocok.';
    if ($password !== '' && strlen($password) < 6) $errors[] = 'Password harus minimal 6 karakter.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

    if (!$errors) {
        $check = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $check->bind_param('ss', $username, $email);
        $check->execute();
        $checkResult = $check->get_result();
        $check->close();

        if ($checkResult->num_rows > 0) {
            $errors[] = 'Username atau Email sudah terdaftar.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'pengunjung';

            $stmt = $conn->prepare('INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $username, $email, $hashedPassword, $role);

            if ($stmt->execute()) {
                header('Location: ' . baseUrl('auth/login.php') . '?message=Registrasi berhasil! Silakan masuk.&type=success');
                exit;
            } else {
                $errors[] = 'Gagal melakukan pendaftaran. Silakan coba lagi.';
            }
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - KarirIn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?php echo baseUrl('assets/css/app.css'); ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-5" style="background: linear-gradient(180deg, #f0f4ff 0%, #e8edf5 100%);">

<div class="container" style="max-width: 480px;">
    <div class="text-center mb-4">
        <a class="navbar-brand d-inline-flex align-items-center fs-3" href="<?php echo baseUrl('index.php'); ?>" style="text-decoration: none;">
            <i class="bi bi-briefcase-fill text-primary me-2 fs-3"></i>
            <span class="fw-extrabold text-dark">Karir<span class="text-primary">In</span></span>
        </a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger soft-card mb-3">
            <ul class="mb-0 ps-3 small">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo h($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card soft-card p-4">
        <div class="card-body p-2">
            <h4 class="fw-bold text-dark mb-1 text-center">Buat Akun Baru</h4>
            <p class="text-secondary small text-center mb-4">Dapatkan akses penuh untuk melamar pekerjaan impian Anda.</p>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group-custom">
                        <i class="bi bi-person text-muted ps-3 position-absolute"></i>
                        <input type="text" name="username" class="form-control ps-5 py-2 shadow-none" value="<?php echo h($username); ?>" placeholder="Masukkan username Anda" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Email</label>
                    <div class="input-group-custom">
                        <i class="bi bi-envelope text-muted ps-3 position-absolute"></i>
                        <input type="email" name="email" class="form-control ps-5 py-2 shadow-none" value="<?php echo h($email); ?>" placeholder="contoh: budi@gmail.com" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <i class="bi bi-lock text-muted ps-3 position-absolute"></i>
                        <input type="password" name="password" class="form-control ps-5 py-2 shadow-none" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group-custom">
                        <i class="bi bi-lock-fill text-muted ps-3 position-absolute"></i>
                        <input type="password" name="confirm_password" class="form-control ps-5 py-2 shadow-none" placeholder="Ulangi password Anda" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3 mb-3">
                    Daftar Akun Baru
                </button>

                <div class="text-center">
                    <span class="small text-secondary">Sudah punya akun? <a href="<?php echo baseUrl('auth/login.php'); ?>" class="text-primary text-decoration-none fw-semibold">Masuk</a></span>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
