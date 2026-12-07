<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, nama, username, password FROM admin WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_nama'] = $admin['nama'];
        flash('success', 'Selamat datang, ' . $admin['nama'] . '.');
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | UMKM Siantar</title><link rel="stylesheet" href="/sistem_bantuan_umkm/assets/css/style.css?v=2"></head>
<body class="login-page">
<div class="login-wrap">
    <div class="login-art">
        <div class="login-brand"><span class="brand-mark">U</span><b>UMKM Siantar</b></div>
        <div class="art-copy"><span class="eyebrow light">PORTAL ADMINISTRASI</span><h1>Data yang tepat,<br>keputusan yang<br><em>lebih terarah.</em></h1><p>Sistem pendukung analisis kelayakan bantuan bagi pelaku UMKM Kota Pematangsiantar.</p></div>
        <div class="art-foot">Sistem Prediksi Kelayakan · K-Nearest Neighbor</div>
    </div>
    <div class="login-form-side">
        <form class="login-card" method="post">
            <div class="login-icon">↗</div><span class="eyebrow">SELAMAT DATANG</span>
            <h2>Masuk ke akun</h2><p class="muted">Gunakan akun administrator untuk melanjutkan.</p>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Username</label><input class="form-control" name="username" required autocomplete="username" placeholder="Masukkan username">
            <label>Password</label><input class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
            <button class="btn btn-primary btn-block" type="submit">Masuk ke Dashboard <span>→</span></button>
            <div class="login-note">Belum memiliki akun? Jalankan <code>setup_admin.php</code> satu kali setelah mengimpor database.</div>
        </form>
    </div>
</div></body></html>
