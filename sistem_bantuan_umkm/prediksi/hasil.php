<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
$id=(int)($_GET['id']??0);$s=$pdo->prepare('SELECT h.*,u.* FROM hasil_prediksi h JOIN umkm u ON u.id=h.umkm_id WHERE h.id=?');$s->execute([$id]);$r=$s->fetch();
if(!$r){flash('danger','Hasil prediksi tidak ditemukan.');header('Location: index.php');exit;}
$detail=json_decode($r['detail_json'],true)?:[];$neighbors=$detail['neighbors']??[];
$pageTitle='Hasil Prediksi';$currentMenu='prediksi';require __DIR__.'/../includes/header.php';
?>
<div class="result-banner <?=$r['hasil']==='Layak'?'result-good':'result-bad'?>"><div><span class="eyebrow">HASIL KLASIFIKASI KNN</span><h2><?=e($r['hasil'])?></h2><p>Prediksi untuk usaha <b><?=e($r['nama_usaha'])?></b> milik <?=e($r['nama_pemilik'])?>.</p></div><div class="result-score"><strong><?=e((string)$r['confidence'])?>%</strong><small>Proporsi voting mayoritas</small></div></div>
<div class="stats-grid two-stats"><div class="stat-card"><span class="muted">Nilai K</span><strong><?=$r['nilai_k']?></strong><small>Jumlah tetangga terdekat</small></div><div class="stat-card"><span class="muted">Voting tetangga</span><strong><?= (int)($detail['votes']['Layak']??0) ?> : <?= (int)($detail['votes']['Tidak Layak']??0) ?></strong><small>Layak : Tidak Layak</small></div></div>
<div class="section-heading"><div><h3>Rincian tetangga terdekat</h3><p>Data latih yang paling dekat dengan calon UMKM.</p></div><a class="btn btn-outline" href="index.php">Prediksi lagi</a></div>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>Urutan</th><th>ID Dataset</th><th>Jarak Euclidean</th><th>Label</th></tr></thead><tbody><?php foreach($neighbors as $i=>$n):?><tr><td><?=$i+1?></td><td>#<?= (int)$n['id']?></td><td><?=number_format((float)$n['distance'],5,'.',',')?></td><td><span class="pill <?=$n['label']==='Layak'?'pill-green':'pill-red'?>"><?=e($n['label'])?></span></td></tr><?php endforeach;?></tbody></table></div></div>
<div class="notice notice-blue"><b>Interpretasi:</b> Sistem memilih <?= (int)$r['nilai_k']?> tetangga terdekat. Suara terbanyak menghasilkan kelas <b><?=e($r['hasil'])?></b>. Angka <?=e((string)$r['confidence'])?>% adalah proporsi suara mayoritas, bukan probabilitas bahwa keputusan benar.</div>
<div class="notice"><b>Wajib diverifikasi:</b> Hasil ini hanya rekomendasi analitis dari dataset yang tersedia. Petugas harus memeriksa kebenaran data, persyaratan program bantuan yang berlaku, potensi bias, dan kondisi lapangan sebelum mengambil keputusan. Jangan menolak atau menyetujui bantuan hanya berdasarkan skor otomatis.</div>
<?php require __DIR__.'/../includes/footer.php';?>
