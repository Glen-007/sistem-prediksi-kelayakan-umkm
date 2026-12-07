<?php
require_once __DIR__ . '/../config/database.php'; require_once __DIR__ . '/../includes/functions.php'; require_login();
$id = (int)($_GET['id'] ?? 0); $data = ['nama_usaha'=>'','nama_pemilik'=>'','nik'=>'','alamat'=>'','omzet_bulanan'=>'','pendapatan_bersih'=>'','lama_usaha'=>'','jumlah_karyawan'=>'','modal_usaha'=>'','kepemilikan_tempat'=>'Milik sendiri','pernah_menerima_bantuan'=>'Tidak'];
if ($id) { $st=$pdo->prepare('SELECT * FROM umkm WHERE id=?'); $st->execute([$id]); $data=$st->fetch(); if(!$data){flash('danger','Data tidak ditemukan.');header('Location: index.php');exit;} }
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 foreach(['nama_usaha','nama_pemilik','nik','alamat','kepemilikan_tempat','pernah_menerima_bantuan'] as $f) $data[$f]=trim($_POST[$f]??'');
 foreach(['omzet_bulanan','pendapatan_bersih','lama_usaha','jumlah_karyawan','modal_usaha'] as $f) $data[$f]=filter_var($_POST[$f]??null,FILTER_VALIDATE_FLOAT);
 if($data['nama_usaha']===''||$data['nama_pemilik']===''||$data['nik']===''||$data['alamat']==='') $errors[]='Identitas usaha, pemilik, NIK, dan alamat wajib diisi.';
 foreach(['omzet_bulanan','pendapatan_bersih','lama_usaha','jumlah_karyawan','modal_usaha'] as $f) if($data[$f]===false||$data[$f]===null||$data[$f]<0) $errors[]='Semua nilai numerik harus berupa angka nol atau lebih.';
 if(!in_array($data['kepemilikan_tempat'],['Milik sendiri','Sewa'],true)) $errors[]='Pilihan kepemilikan tempat tidak valid.';
 if(!in_array($data['pernah_menerima_bantuan'],['Ya','Tidak'],true)) $errors[]='Pilihan bantuan sebelumnya tidak valid.';
 if(!$errors){
  $values=[$data['nama_usaha'],$data['nama_pemilik'],$data['nik'],$data['alamat'],$data['omzet_bulanan'],$data['pendapatan_bersih'],$data['lama_usaha'],$data['jumlah_karyawan'],$data['modal_usaha'],$data['kepemilikan_tempat'],$data['pernah_menerima_bantuan']];
  if($id){$values[]=$id;$st=$pdo->prepare('UPDATE umkm SET nama_usaha=?,nama_pemilik=?,nik=?,alamat=?,omzet_bulanan=?,pendapatan_bersih=?,lama_usaha=?,jumlah_karyawan=?,modal_usaha=?,kepemilikan_tempat=?,pernah_menerima_bantuan=? WHERE id=?');$st->execute($values);flash('success','Data UMKM berhasil diperbarui.');}
  else{$st=$pdo->prepare('INSERT INTO umkm (nama_usaha,nama_pemilik,nik,alamat,omzet_bulanan,pendapatan_bersih,lama_usaha,jumlah_karyawan,modal_usaha,kepemilikan_tempat,pernah_menerima_bantuan) VALUES (?,?,?,?,?,?,?,?,?,?,?)');$st->execute($values);flash('success','Data UMKM berhasil ditambahkan.');}
  header('Location: index.php');exit;
 }
}
$pageTitle=$id?'Edit UMKM':'Tambah UMKM';$currentMenu='umkm';require __DIR__.'/../includes/header.php';
?>
<div class="form-card"><div class="section-heading"><div><h3><?= e($pageTitle) ?></h3><p>Masukkan data sesuai dokumen dan hasil verifikasi.</p></div><a class="btn btn-outline" href="index.php">← Kembali</a></div>
<?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-grid">
<div class="field"><label>Nama usaha *</label><input class="form-control" name="nama_usaha" value="<?= e((string)$data['nama_usaha']) ?>" required></div>
<div class="field"><label>Nama pemilik *</label><input class="form-control" name="nama_pemilik" value="<?= e((string)$data['nama_pemilik']) ?>" required></div>
<div class="field"><label>NIK *</label><input class="form-control" name="nik" maxlength="32" value="<?= e((string)$data['nik']) ?>" required></div>
<div class="field"><label>Alamat usaha *</label><input class="form-control" name="alamat" value="<?= e((string)$data['alamat']) ?>" required></div>
<div class="field"><label>Omzet per bulan (Rp) *</label><input class="form-control" type="number" min="0" step="1000" name="omzet_bulanan" value="<?= e((string)$data['omzet_bulanan']) ?>" required></div>
<div class="field"><label>Pendapatan bersih per bulan (Rp) *</label><input class="form-control" type="number" min="0" step="1000" name="pendapatan_bersih" value="<?= e((string)$data['pendapatan_bersih']) ?>" required></div>
<div class="field"><label>Lama usaha (bulan) *</label><input class="form-control" type="number" min="0" name="lama_usaha" value="<?= e((string)$data['lama_usaha']) ?>" required></div>
<div class="field"><label>Jumlah karyawan *</label><input class="form-control" type="number" min="0" name="jumlah_karyawan" value="<?= e((string)$data['jumlah_karyawan']) ?>" required></div>
<div class="field"><label>Modal usaha (Rp) *</label><input class="form-control" type="number" min="0" step="1000" name="modal_usaha" value="<?= e((string)$data['modal_usaha']) ?>" required></div>
<div class="field"><label>Kepemilikan tempat usaha *</label><select class="form-control" name="kepemilikan_tempat"><option <?= $data['kepemilikan_tempat']==='Milik sendiri'?'selected':'' ?>>Milik sendiri</option><option <?= $data['kepemilikan_tempat']==='Sewa'?'selected':'' ?>>Sewa</option></select></div>
<div class="field"><label>Pernah menerima bantuan? *</label><select class="form-control" name="pernah_menerima_bantuan"><option <?= $data['pernah_menerima_bantuan']==='Tidak'?'selected':'' ?>>Tidak</option><option <?= $data['pernah_menerima_bantuan']==='Ya'?'selected':'' ?>>Ya</option></select></div>
</div><div class="form-actions"><button class="btn btn-primary">Simpan Data</button><a class="btn btn-outline" href="index.php">Batal</a></div></form></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
