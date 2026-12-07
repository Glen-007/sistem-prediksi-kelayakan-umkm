<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
$id=(int)($_GET['id']??0);$data=['omzet_bulanan'=>'','pendapatan_bersih'=>'','lama_usaha'=>'','jumlah_karyawan'=>'','modal_usaha'=>'','kepemilikan_tempat'=>'Milik sendiri','pernah_menerima_bantuan'=>'Tidak','label'=>'Layak'];
if($id){$s=$pdo->prepare('SELECT * FROM dataset WHERE id=?');$s->execute([$id]);$data=$s->fetch();if(!$data){flash('danger','Dataset tidak ditemukan.');header('Location: index.php');exit;}}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();
 foreach(['omzet_bulanan','pendapatan_bersih','lama_usaha','jumlah_karyawan','modal_usaha'] as $f){$v=filter_var($_POST[$f]??null,FILTER_VALIDATE_FLOAT);$data[$f]=$v;if($v===false||$v<0)$errors[]='Nilai numerik harus angka nol atau lebih.';}
 foreach(['kepemilikan_tempat','pernah_menerima_bantuan','label'] as $f)$data[$f]=$_POST[$f]??'';
 if(!in_array($data['kepemilikan_tempat'],['Milik sendiri','Sewa'],true)||!in_array($data['pernah_menerima_bantuan'],['Ya','Tidak'],true)||!in_array($data['label'],['Layak','Tidak Layak'],true))$errors[]='Kategori tidak valid.';
 if(!$errors){$v=[$data['omzet_bulanan'],$data['pendapatan_bersih'],$data['lama_usaha'],$data['jumlah_karyawan'],$data['modal_usaha'],$data['kepemilikan_tempat'],$data['pernah_menerima_bantuan'],$data['label']];
 if($id){$v[]=$id;$s=$pdo->prepare('UPDATE dataset SET omzet_bulanan=?,pendapatan_bersih=?,lama_usaha=?,jumlah_karyawan=?,modal_usaha=?,kepemilikan_tempat=?,pernah_menerima_bantuan=?,label=? WHERE id=?');$s->execute($v);flash('success','Dataset diperbarui.');}
 else{$s=$pdo->prepare('INSERT INTO dataset (omzet_bulanan,pendapatan_bersih,lama_usaha,jumlah_karyawan,modal_usaha,kepemilikan_tempat,pernah_menerima_bantuan,label) VALUES (?,?,?,?,?,?,?,?)');$s->execute($v);flash('success','Dataset ditambahkan.');}
 header('Location: index.php');exit;}}
$pageTitle=$id?'Edit Dataset':'Tambah Dataset';$currentMenu='dataset';require __DIR__.'/../includes/header.php';
?>
<div class="form-card"><div class="section-heading"><div><h3><?=e($pageTitle)?></h3><p>Masukkan atribut dan label dari data historis terverifikasi.</p></div><a class="btn btn-outline" href="index.php">← Kembali</a></div>
<?php foreach($errors as $er):?><div class="alert alert-danger"><?=e($er)?></div><?php endforeach;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="form-grid">
<?php foreach(['omzet_bulanan'=>'Omzet per bulan (Rp)','pendapatan_bersih'=>'Pendapatan bersih per bulan (Rp)','lama_usaha'=>'Lama usaha (bulan)','jumlah_karyawan'=>'Jumlah karyawan','modal_usaha'=>'Modal usaha (Rp)'] as $k=>$label):?><div class="field"><label><?=e($label)?></label><input class="form-control" type="number" min="0" step="any" name="<?=e($k)?>" value="<?=e((string)$data[$k])?>" required></div><?php endforeach;?>
<div class="field"><label>Kepemilikan tempat</label><select class="form-control" name="kepemilikan_tempat"><option <?= $data['kepemilikan_tempat']==='Milik sendiri'?'selected':''?>>Milik sendiri</option><option <?= $data['kepemilikan_tempat']==='Sewa'?'selected':''?>>Sewa</option></select></div>
<div class="field"><label>Pernah menerima bantuan</label><select class="form-control" name="pernah_menerima_bantuan"><option <?= $data['pernah_menerima_bantuan']==='Tidak'?'selected':''?>>Tidak</option><option <?= $data['pernah_menerima_bantuan']==='Ya'?'selected':''?>>Ya</option></select></div>
<div class="field"><label>Label kelas (target)</label><select class="form-control" name="label"><option <?= $data['label']==='Layak'?'selected':''?>>Layak</option><option <?= $data['label']==='Tidak Layak'?'selected':''?>>Tidak Layak</option></select></div>
</div><div class="form-actions"><button class="btn btn-primary">Simpan Dataset</button><a class="btn btn-outline" href="index.php">Batal</a></div></form></div>
<?php require __DIR__.'/../includes/footer.php';?>
