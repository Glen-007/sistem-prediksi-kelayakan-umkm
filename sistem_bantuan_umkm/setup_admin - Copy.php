<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM admin')->fetchColumn();
$message = '';
if ($count > 0) {
    $message = 'Akun administrator sudah tersedia. Demi keamanan, hapus file setup_admin.php dari folder aplikasi.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nama === '' || $username === '' || strlen($password) < 8) {
        $message = 'Lengkapi semua kolom. Password minimal 8 karakter.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO admin (nama, username, password) VALUES (?, ?, ?)');
        $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Administrator berhasil dibuat. Hapus file setup_admin.php, lalu login.';
        $count = 1;
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Setup Admin</title><link rel="stylesheet" href="/sistem_bantuan_umkm/assets/css/style.css?v=2"></head>
<body class="setup-page"><form class="setup-card" method="post"><div class="login-icon">U</div><span class="eyebrow">PENGATURAN AWAL</span><h2>Buat Administrator</h2>
<?php if ($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?>
<?php if ($count === 0): ?><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Nama lengkap</label><input class="form-control" name="nama" required>
<label>Username</label><input class="form-control" name="username" required>
<label>Password (minimal 8 karakter)</label><input class="form-control" type="password" name="password" minlength="8" required>
<button class="btn btn-primary btn-block">Buat akun admin</button>
<?php else: ?><a class="btn btn-primary btn-block" href="login.php">Ke halaman login</a><?php endif; ?>
</form></body></html>
