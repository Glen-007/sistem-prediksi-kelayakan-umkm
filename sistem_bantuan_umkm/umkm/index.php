<?php
require_once __DIR__ . '/../config/database.php'; require_once __DIR__ . '/../includes/functions.php'; require_login();
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM umkm'; $params = [];
if ($q !== '') { $sql .= ' WHERE nama_usaha LIKE ? OR nama_pemilik LIKE ? OR nik LIKE ?'; $params = ["%$q%","%$q%","%$q%"]; }
$sql .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll();
$pageTitle='Data UMKM'; $currentMenu='umkm'; require __DIR__ . '/../includes/header.php';
?>
<div class="section-heading"><div><h3>Daftar Pelaku UMKM</h3><p>Kelola identitas dan karakteristik usaha calon penerima bantuan.</p></div><a class="btn btn-primary" href="form.php">+ Tambah UMKM</a></div>
<div class="table-card"><div class="toolbar"><form method="get" class="search-form"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama usaha, pemilik, atau NIK"><button class="btn btn-outline">Cari</button></form><span class="muted"><?= count($rows) ?> data</span></div>
<div class="table-responsive"><table><thead><tr><th>Nama Usaha / Pemilik</th><th>NIK</th><th>Omzet / Bulan</th><th>Pendapatan Bersih</th><th>Lama Usaha</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="6" class="empty">Data UMKM belum tersedia.</td></tr><?php endif; ?>
<?php foreach($rows as $r): ?><tr><td><b><?= e($r['nama_usaha']) ?></b><small class="table-sub"><?= e($r['nama_pemilik']) ?></small></td><td><?= e($r['nik']) ?></td><td><?= rupiah($r['omzet_bulanan']) ?></td><td><?= rupiah($r['pendapatan_bersih']) ?></td><td><?= (int)$r['lama_usaha'] ?> bulan</td><td class="actions"><a href="form.php?id=<?= (int)$r['id'] ?>">Edit</a><form method="post" action="delete.php" onsubmit="return confirm('Hapus data UMKM ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="link-danger">Hapus</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
