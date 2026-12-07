<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$currentMenu = $currentMenu ?? '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Bantuan UMKM Pematangsiantar</title>
    <link rel="stylesheet" href="<?= APP_BASE_URL ?>/assets/css/style.css?v=2">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?= APP_BASE_URL ?>/dashboard.php">
            <span class="brand-mark">U</span>
            <span><strong>UMKM Siantar</strong><small>Panel Administrasi</small></span>
        </a>
        <div class="side-label">MENU UTAMA</div>
        <nav class="nav-menu">
            <a class="<?= active_menu('dashboard', $currentMenu) ?>" href="<?= APP_BASE_URL ?>/dashboard.php"><span>▦</span> Dashboard</a>
            <a class="<?= active_menu('umkm', $currentMenu) ?>" href="<?= APP_BASE_URL ?>/umkm/index.php"><span>♙</span> Data UMKM</a>
            <a class="<?= active_menu('dataset', $currentMenu) ?>" href="<?= APP_BASE_URL ?>/dataset/index.php"><span>▤</span> Dataset KNN</a>
            <a class="<?= active_menu('prediksi', $currentMenu) ?>" href="<?= APP_BASE_URL ?>/prediksi/index.php"><span>⌁</span> Prediksi Kelayakan</a>
            <a class="<?= active_menu('laporan', $currentMenu) ?>" href="<?= APP_BASE_URL ?>/laporan/index.php"><span>▧</span> Laporan</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="profile-mini"><div class="avatar">A</div><div><b><?= e($_SESSION['admin_nama'] ?? 'Administrator') ?></b><small>Administrator</small></div></div>
            <a class="logout-link" href="<?= APP_BASE_URL ?>/logout.php">Keluar dari sistem ↗</a>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div><span class="eyebrow">SISTEM INFORMASI UMKM</span><h1><?= e($pageTitle) ?></h1></div>
            <div class="topbar-right"><span class="status-dot"></span><span>Admin aktif</span><span class="top-avatar">A</span></div>
        </header>
        <section class="content-area">
            <?php show_flash(); ?>
