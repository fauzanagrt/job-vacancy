<?php
/**
 * auth/login.php
 * Halaman formulir masuk (login).
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if (isLoggedIn()) {
    header('Location: ' . baseUrl('index.php'));
    exit;
}

$errors = [];
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($identifier === '') {
        $errors[] = 'Username atau Email wajib diisi.';
    }
    if ($password === '') {
        $errors[] = 'Password wajib diisi.';
    }

    if (!$errors) {
        $stmt = $conn->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $identifier, $identifier);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: ' . baseUrl('admin/index.php') . '?message=Selamat datang kembali, Admin!&type=success');
            } else {
                header('Location: ' . baseUrl('index.php') . '?message=Berhasil login! Selamat mencari pekerjaan.&type=success');
            }
            exit;
        } else {
            $errors[] = 'Kredensial tidak cocok. Silakan coba lagi.';
        }
    }
}

$message = $_GET['message'] ?? '';
$messageType = $_GET['type'] ?? 'success';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - KarirIn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?php echo baseUrl('assets/css/app.css'); ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-5" style="background: linear-gradient(180deg, #f0f4ff 0%, #e8edf5 100%);">

<div class="container" style="max-width: 460px;">
    <div class="text-center mb-4">
        <a class="navbar-brand d-inline-flex align-items-center fs-3" href="<?php echo baseUrl('index.php'); ?>" style="text-decoration: none;">
            <i class="bi bi-briefcase-fill text-primary me-2 fs-3"></i>
            <span class="fw-extrabold text-dark">Karir<span class="text-primary">In</span></span>
        </a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?php echo h($messageType); ?> soft-card mb-3">
            <?php echo h($message); ?>
        </div>
    <?php endif; ?>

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
            <h4 class="fw-bold text-dark mb-1 text-center">Selamat Datang</h4>
            <p class="text-secondary small text-center mb-4">Masuk untuk menjelajahi ribuan karir impian Anda.</p>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Username atau Email</label>
                    <div class="input-group-custom">
                        <i class="bi bi-person text-muted ps-3 position-absolute"></i>
                        <input type="text" name="identifier" class="form-control ps-5 py-2 shadow-none" value="<?php echo h($identifier); ?>" placeholder="contoh: admin atau admin@gmail.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <label class="form-label">Password</label>
                        <a href="#" class="small text-primary text-decoration-none">Lupa Password?</a>
                    </div>
                    <div class="input-group-custom">
                        <i class="bi bi-lock text-muted ps-3 position-absolute"></i>
                        <input type="password" name="password" class="form-control ps-5 py-2 shadow-none" placeholder="Masukkan password Anda" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3 mb-3">
                    Masuk Sekarang
                </button>

                <div class="text-center">
                    <span class="small text-secondary">Belum punya akun? <a href="<?php echo baseUrl('auth/register.php'); ?>" class="text-primary text-decoration-none fw-semibold">Daftar</a></span>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
