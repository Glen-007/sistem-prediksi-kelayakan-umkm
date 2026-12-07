<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
$rows=$pdo->query('SELECT * FROM dataset ORDER BY id DESC')->fetchAll();
$pageTitle='Dataset KNN';$currentMenu='dataset';require __DIR__.'/../includes/header.php';
?>
<div class="section-heading"><div><h3>Dataset Data Latih</h3><p>Data historis yang sudah diverifikasi dan memiliki label kelas.</p></div><a class="btn btn-primary" href="form.php">+ Tambah Dataset</a></div>
<div class="notice notice-blue"><b>Perhatian:</b> Dataset contoh pada aplikasi ini bersifat sintetis untuk demonstrasi. Ganti dengan data historis yang sah, representatif, dan telah dianonimkan sebelum digunakan untuk penelitian atau operasional.</div>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>Omzet</th><th>Pendapatan bersih</th><th>Lama usaha</th><th>Karyawan</th><th>Modal</th><th>Tempat</th><th>Bantuan sebelumnya</th><th>Label</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="9" class="empty">Dataset belum tersedia.</td></tr><?php endif;?>
<?php foreach($rows as $r):?><tr><td><?=rupiah($r['omzet_bulanan'])?></td><td><?=rupiah($r['pendapatan_bersih'])?></td><td><?=$r['lama_usaha']?> bln</td><td><?=$r['jumlah_karyawan']?></td><td><?=rupiah($r['modal_usaha'])?></td><td><?=e($r['kepemilikan_tempat'])?></td><td><?=e($r['pernah_menerima_bantuan'])?></td><td><span class="pill <?=$r['label']==='Layak'?'pill-green':'pill-red'?>"><?=e($r['label'])?></span></td><td class="actions"><a href="form.php?id=<?=$r['id']?>">Edit</a><form method="post" action="delete.php" onsubmit="return confirm('Hapus dataset?')"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="link-danger">Hapus</button></form></td></tr><?php endforeach;?>
</tbody></table></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
