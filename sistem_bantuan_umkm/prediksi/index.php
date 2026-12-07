<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
$umkm=$pdo->query('SELECT id,nama_usaha,nama_pemilik FROM umkm ORDER BY nama_usaha')->fetchAll();
$datasetCount=(int)$pdo->query('SELECT COUNT(*) FROM dataset')->fetchColumn();
$pageTitle='Prediksi Kelayakan';$currentMenu='prediksi';require __DIR__.'/../includes/header.php';
?>
<div class="section-heading"><div><h3>Analisis Kelayakan dengan KNN</h3><p>Pilih calon UMKM dan jumlah tetangga terdekat untuk menjalankan prediksi.</p></div></div>
<div class="prediction-layout"><div class="form-card"><span class="eyebrow">FORM PREDIKSI</span><h3>Mulai analisis</h3><p class="muted">Sistem menggunakan tujuh atribut, normalisasi min-max untuk data numerik, dan jarak Euclidean.</p>
<?php if(count($umkm)===0):?><div class="alert alert-info">Belum ada data UMKM. Tambahkan calon UMKM terlebih dahulu.</div><?php endif;?>
<?php if($datasetCount<3):?><div class="alert alert-warning">Dataset minimal 3 baris dibutuhkan. Untuk hasil yang lebih bermakna, gunakan dataset terverifikasi yang lebih besar dan seimbang.</div><?php endif;?>
<form method="post" action="proses.php"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="field"><label>Pilih calon UMKM</label><select class="form-control" name="umkm_id" required><option value="">-- Pilih data UMKM --</option><?php foreach($umkm as $u):?><option value="<?=$u['id']?>"><?=e($u['nama_usaha'])?> — <?=e($u['nama_pemilik'])?></option><?php endforeach;?></select></div>
<div class="field"><label>Nilai K (jumlah tetangga)</label><select class="form-control" name="k"><option value="3">K = 3</option><option value="5" selected>K = 5</option><option value="7">K = 7</option></select><small class="help-text">K tidak boleh melebihi jumlah data latih.</small></div>
<button class="btn btn-primary" <?=(!$umkm||$datasetCount<3)?'disabled':''?>>Jalankan Prediksi <span>→</span></button></form></div>
<div class="info-card"><div class="info-icon">⌁</div><h3>Bagaimana KNN bekerja?</h3><ol class="steps"><li><b>Normalisasi</b><span>Skala fitur numerik diseragamkan agar satuan rupiah tidak mendominasi jarak.</span></li><li><b>Hitung jarak</b><span>Jarak Euclidean dihitung antara calon UMKM dan setiap data latih.</span></li><li><b>Pilih tetangga</b><span>Ambil K data dengan jarak paling kecil.</span></li><li><b>Voting mayoritas</b><span>Label terbanyak menjadi hasil prediksi.</span></li></ol><div class="notice">Atribut kategorikal dikodekan biner. Bobot atribut dalam versi ini sama.</div></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
