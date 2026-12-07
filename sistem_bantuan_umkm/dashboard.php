<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
$totalUmkm = (int)$pdo->query('SELECT COUNT(*) FROM umkm')->fetchColumn();
$totalDataset = (int)$pdo->query('SELECT COUNT(*) FROM dataset')->fetchColumn();
$totalPrediksi = (int)$pdo->query('SELECT COUNT(*) FROM hasil_prediksi')->fetchColumn();
$layak = (int)$pdo->query("SELECT COUNT(*) FROM hasil_prediksi WHERE hasil = 'Layak'")->fetchColumn();
$recent = $pdo->query('SELECT h.*, u.nama_usaha, u.nama_pemilik FROM hasil_prediksi h JOIN umkm u ON u.id=h.umkm_id ORDER BY h.created_at DESC LIMIT 6')->fetchAll();
$pageTitle = 'Dashboard'; $currentMenu = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="welcome-banner"><div><span class="eyebrow light">RINGKASAN SISTEM</span><h2>Selamat datang, <?= e($_SESSION['admin_nama']) ?> 👋</h2><p>Kelola data UMKM dan jalankan analisis prediksi kelayakan bantuan.</p></div><div class="banner-symbol">UMKM</div></div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-top"><span>Total Data UMKM</span><span class="stat-icon blue">♙</span></div><strong><?= $totalUmkm ?></strong><small>Data calon penerima terdaftar</small></div>
    <div class="stat-card"><div class="stat-top"><span>Data Latih KNN</span><span class="stat-icon violet">▤</span></div><strong><?= $totalDataset ?></strong><small>Data berlabel untuk pembelajaran</small></div>
    <div class="stat-card"><div class="stat-top"><span>Total Prediksi</span><span class="stat-icon orange">⌁</span></div><strong><?= $totalPrediksi ?></strong><small>Prediksi yang telah dilakukan</small></div>
    <div class="stat-card"><div class="stat-top"><span>Hasil Layak</span><span class="stat-icon green">✓</span></div><strong><?= $layak ?></strong><small>Rekomendasi layak dari sistem</small></div>
</div>
<div class="section-heading"><div><h3>Aktivitas Prediksi Terbaru</h3><p>Enam hasil analisis terakhir</p></div><a class="btn btn-primary" href="prediksi/index.php">Buat Prediksi +</a></div>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>Nama Usaha</th><th>Pemilik</th><th>Hasil</th><th>Nilai K</th><th>Tanggal</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="5" class="empty">Belum ada prediksi. Tambahkan data UMKM dan dataset terlebih dahulu.</td></tr><?php endif; ?>
<?php foreach ($recent as $r): ?><tr><td><b><?= e($r['nama_usaha']) ?></b></td><td><?= e($r['nama_pemilik']) ?></td><td><span class="pill <?= $r['hasil']==='Layak'?'pill-green':'pill-red' ?>"><?= e($r['hasil']) ?></span></td><td><?= (int)$r['nilai_k'] ?></td><td><?= e(date('d-m-Y H:i', strtotime($r['created_at']))) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="notice"><b>Catatan penggunaan:</b> Hasil KNN adalah rekomendasi awal untuk membantu petugas. Verifikasi dokumen, pemeriksaan lapangan, aturan program, dan keputusan akhir tetap dilakukan oleh petugas berwenang.</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
