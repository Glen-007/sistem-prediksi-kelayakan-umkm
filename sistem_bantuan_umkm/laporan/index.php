<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
$rows=$pdo->query('SELECT h.*,u.nama_usaha,u.nama_pemilik,u.nik FROM hasil_prediksi h JOIN umkm u ON u.id=h.umkm_id ORDER BY h.created_at DESC')->fetchAll();
$pageTitle='Laporan Prediksi';$currentMenu='laporan';require __DIR__.'/../includes/header.php';
?>
<div class="section-heading"><div><h3>Riwayat Hasil Prediksi</h3><p>Rekap hasil analisis yang pernah dijalankan.</p></div><button class="btn btn-primary" onclick="window.print()">Cetak Laporan ⤓</button></div>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>Tanggal</th><th>Nama Usaha</th><th>Pemilik</th><th>NIK</th><th>K</th><th>Hasil</th><th>Voting</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="7" class="empty">Belum ada hasil prediksi.</td></tr><?php endif;?>
<?php foreach($rows as $r):$d=json_decode($r['detail_json'],true)?:[];?><tr><td><?=e(date('d-m-Y H:i',strtotime($r['created_at'])))?></td><td><b><?=e($r['nama_usaha'])?></b></td><td><?=e($r['nama_pemilik'])?></td><td><?=e($r['nik'])?></td><td><?=$r['nilai_k']?></td><td><span class="pill <?=$r['hasil']==='Layak'?'pill-green':'pill-red'?>"><?=e($r['hasil'])?></span></td><td><?= (int)($d['votes']['Layak']??0) ?> : <?= (int)($d['votes']['Tidak Layak']??0) ?></td></tr><?php endforeach;?>
</tbody></table></div></div>
<div class="notice">Laporan ini merupakan catatan hasil model, bukan daftar penerima bantuan yang telah disahkan.</div>
<?php require __DIR__.'/../includes/footer.php';?>
