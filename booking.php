<?php require 'layout.php';auth('user');$uid=(int)$_SESSION['u']['id'];
if($_POST){
 require_csrf();
 $lapanganId=(int)($_POST['lapangan_id']??0);
 $tgl=(string)($_POST['tanggal']??'');
 $m=(string)($_POST['jam_mulai']??'');
 $s=(string)($_POST['jam_selesai']??'');
 $validDate=preg_match('/^\d{4}-\d{2}-\d{2}$/',$tgl)&&checkdate((int)substr($tgl,5,2),(int)substr($tgl,8,2),(int)substr($tgl,0,4));
 $validTime=preg_match('/^(0\d|1\d|2[0-3]):[0-5]\d$/',$m)&&preg_match('/^(0\d|1\d|2[0-3]):[0-5]\d$/',$s);
 if(!$validDate||!$validTime||$tgl<date('Y-m-d')||$s<=$m){
  flash('Tanggal atau jam booking tidak valid.','danger');
 }else{
  $opening=(int)substr(business_setting('jam_buka','08:00'),0,2);
  $closing=(int)substr(business_setting('jam_tutup','24:00'),0,2);
  if((int)substr($m,0,2)<$opening||(int)substr($s,0,2)>$closing||(int)substr($m,0,2)>=(int)substr($s,0,2)){
   flash('Jam booking berada di luar jam operasional.','danger');
  }else{
   try{
    $pdo->beginTransaction();
    $l=q('SELECT * FROM lapangan WHERE id=? AND aktif=1 AND status="tersedia" FOR UPDATE',[$lapanganId])->fetch();
    if(!$l)throw new Exception('Lapangan tidak tersedia.');
    $overlap=q("SELECT COUNT(*) c FROM booking WHERE lapangan_id=? AND tanggal=? AND status IN('Pending','Disetujui') AND jam_mulai < ? AND jam_selesai > ?",[$lapanganId,$tgl,$s,$m])->fetch()['c'];
    if((int)$overlap>0)throw new Exception('Jam tersebut sudah terbooking.');
    $hours=(strtotime($s)-strtotime($m))/3600;
    if($hours<=0||floor($hours)!=$hours)throw new Exception('Durasi booking harus kelipatan satu jam.');
    $tot=(int)$hours*(int)$l['harga_per_jam'];
    q('INSERT INTO booking(user_id,lapangan_id,tanggal,jam_mulai,jam_selesai,total,status) VALUES(?,?,?,?,?,?,"Pending")',[$uid,$lapanganId,$tgl,$m,$s,$tot]);
    $bid=(int)$pdo->lastInsertId();
    q("INSERT INTO transaksi(user_id,booking_id,jenis,total,detail) VALUES(?,?,'booking',?,'Booking lapangan')",[$uid,$bid,$tot]);
    $tid=(int)$pdo->lastInsertId();
    q("INSERT INTO pembayaran(transaksi_id,status) VALUES(?,'Menunggu')",[$tid]);
    $pdo->commit();
    log_activity('booking_created','Booking #'.$bid.' dibuat');
    flash('Booking berhasil dibuat. Pembayaran dilakukan langsung di lokasi.');
    header('Location: riwayat.php');exit;
   }catch(Exception $e){
    if($pdo->inTransaction())$pdo->rollBack();
    flash($e->getMessage(),'danger');
   }
  }
 }
 header('Location: booking.php?tanggal='.urlencode($tgl));exit;
}
$tgl=$_GET['tanggal']??date('Y-m-d');head('Booking Futsal');?>
<section class="page-arena-banner mb-4"><div><span class="eyebrow">RESERVE YOUR SLOT</span><h2>Choose Your Arena</h2><p>Pilih tanggal dan jam bermain. Slot yang sudah terkonfirmasi tidak dapat dipesan bersamaan.</p></div><i class="fa-solid fa-futbol"></i></section>
<form class="mb-3 d-flex gap-2 align-items-center"><label class="fw-semibold">Tanggal</label><input type="date" name="tanggal" value="<?=e($tgl)?>" min="<?=date('Y-m-d')?>" class="form-control w-auto" onchange="this.form.submit()"></form>
<div class="row g-4"><?php foreach(q('SELECT * FROM lapangan WHERE aktif=1 AND status="tersedia"')->fetchAll() as $l):
 $b=q("SELECT jam_mulai,jam_selesai FROM booking WHERE lapangan_id=? AND tanggal=? AND status IN('Pending','Disetujui') ORDER BY jam_mulai",[$l['id'],$tgl])->fetchAll();?>
<div class="col-md-6 col-xl-4"><div class="card hov h-100"><img src="<?=e(field_image($l['jenis']??'sintetis',$l['foto']))?>" class="thumb" alt="<?=e($l['nama'])?>"><div class="card-body">
<div class="d-flex justify-content-between"><h5 class="fw-bold"><?=e($l['nama'])?></h5><?=badge($l['status'])?></div><p class="text-success fw-bold"><?=rp($l['harga_per_jam'])?> / jam</p>
<?php if($b):?><p class="small text-danger mb-2"><i class="fa-solid fa-clock"></i> Terisi: <?=implode(', ',array_map(fn($x)=>substr($x['jam_mulai'],0,5).'-'.substr($x['jam_selesai'],0,5),$b))?></p><?php endif;
if($l['status']=='tersedia'):?><form method="post" class="bk" data-h="<?=$l['harga_per_jam']?>"><?=csrf_field()?> <input type="hidden" name="lapangan_id" value="<?=$l['id']?>"><input type="hidden" name="tanggal" value="<?=e($tgl)?>">
<div class="row g-2 mb-2"><div class="col"><select name="jam_mulai" class="form-select"><?=jam('08:00')?></select></div><div class="col"><select name="jam_selesai" class="form-select"><?=jam('09:00')?></select></div></div>
<div class="d-flex justify-content-between align-items-center"><strong class="tot"></strong><button class="btn btn-g">Booking</button></div></form><?php else:?><button class="btn btn-secondary w-100" disabled>Tidak tersedia</button><?php endif?></div></div></div><?php endforeach?></div>
<script>document.querySelectorAll('.bk').forEach(f=>{const u=()=>{const h=parseInt(f.jam_selesai.value)-parseInt(f.jam_mulai.value);f.querySelector('.tot').textContent=h>0?'Total: Rp '+(h*f.dataset.h).toLocaleString('id-ID'):'Jam tidak valid'};f.addEventListener('change',u);u()})</script>
<?php foot();
