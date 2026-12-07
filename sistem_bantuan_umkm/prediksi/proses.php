<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php');exit;}verify_csrf();
$umkmId=(int)($_POST['umkm_id']??0);$k=(int)($_POST['k']??5);
if(!in_array($k,[3,5,7],true)){flash('danger','Nilai K tidak valid.');header('Location: index.php');exit;}
$s=$pdo->prepare('SELECT * FROM umkm WHERE id=?');$s->execute([$umkmId]);$target=$s->fetch();
$training=$pdo->query('SELECT * FROM dataset')->fetchAll();
if(!$target||count($training)<$k){flash('danger','Data calon tidak ditemukan atau jumlah dataset lebih kecil daripada K.');header('Location: index.php');exit;}

$numeric=['omzet_bulanan','pendapatan_bersih','lama_usaha','jumlah_karyawan','modal_usaha'];
$mins=[];$maxs=[];
foreach($numeric as $f){$vals=array_map(fn($r)=>(float)$r[$f],$training);$mins[$f]=min($vals);$maxs[$f]=max($vals);}
$encode=function(array $row)use($numeric,$mins,$maxs):array{
 $out=[];
 foreach($numeric as $f){$range=$maxs[$f]-$mins[$f];$out[]=($range==0)?0:(((float)$row[$f]-$mins[$f])/$range);}
 $out[]=(($row['kepemilikan_tempat']??'')==='Sewa')?1:0;
 $out[]=(($row['pernah_menerima_bantuan']??'')==='Ya')?1:0;
 return $out;
};
$targetVector=$encode($target);$distances=[];
foreach($training as $row){$vec=$encode($row);$sum=0;foreach($vec as $i=>$v)$sum+=($v-$targetVector[$i])**2;$distances[]=['id'=>(int)$row['id'],'distance'=>sqrt($sum),'label'=>$row['label']];}
usort($distances,fn($a,$b)=>$a['distance']<=>$b['distance']);
$neighbors=array_slice($distances,0,$k);$votes=['Layak'=>0,'Tidak Layak'=>0];foreach($neighbors as $n)$votes[$n['label']]++;
if($votes['Layak']===$votes['Tidak Layak']){$prediction=$neighbors[0]['label'];}else{$prediction=$votes['Layak']>$votes['Tidak Layak']?'Layak':'Tidak Layak';}
$confidence=round((max($votes)/$k)*100,1);
$details=['metode'=>'KNN','jarak'=>'Euclidean','normalisasi'=>'Min-Max numerik; kategorikal biner','votes'=>$votes,'neighbors'=>$neighbors,'confidence'=>$confidence,'features'=>$targetVector];
$ins=$pdo->prepare('INSERT INTO hasil_prediksi (umkm_id,nilai_k,hasil,confidence,detail_json,admin_id) VALUES (?,?,?,?,?,?)');
$ins->execute([$umkmId,$k,$prediction,$confidence,json_encode($details,JSON_UNESCAPED_UNICODE),$_SESSION['admin_id']]);
$resultId=(int)$pdo->lastInsertId();header('Location: hasil.php?id='.$resultId);exit;
