<?php
require_once __DIR__.'/config.php';
function top($title,$body=''){echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate"><meta http-equiv="Pragma" content="no-cache"><meta http-equiv="Expires" content="0"><title>'.e($title).' · '.e(business_setting('nama_usaha','Raoton Futsal')).'</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"><link href="'.BASE.'assets/style.css?v=20261210-13" rel="stylesheet">
<link rel="icon" type="image/png" href="'.BASE.'assets/raoton-futsal-logo.png">
<script>document.documentElement.dataset.bsTheme=localStorage.getItem("theme")||"dark"</script></head><body class="'.$body.'">';}
function bot(){echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="'.BASE.'assets/app.js?v=20261210-13"></script></body></html>';}
function head($title){
 $u=$_SESSION['u']??null;
 $role=$u['role']??'visitor';
 $admin=$role==='admin';
 $owner=$role==='owner';
 $user=$role==='user';
 $b=$admin?BASE.'admin/':($owner?BASE.'owner/':BASE);
 $brand=business_setting('nama_usaha','Raoton Futsal');
 $m=$owner?[['index.php','fa-gauge','Dashboard'],['admin.php','fa-user-shield','Kelola Admin'],['laporan.php','fa-chart-line','Laporan'],['transaksi.php','fa-receipt','Transaksi'],['pengaturan.php','fa-gear','Pengaturan Bisnis'],['../profil.php','fa-user','Profil']]
  :($admin?[['index.php','fa-gauge','Dashboard'],['pelanggan.php','fa-users','Pelanggan'],['crud.php?t=lapangan','fa-futbol','Kelola Lapangan'],['booking.php','fa-calendar-check','Kelola Booking'],['crud.php?t=makanan','fa-burger','Kelola Makanan'],['crud.php?t=minuman','fa-mug-hot','Kelola Minuman'],['crud.php?t=fasilitas','fa-building','Kelola Fasilitas'],['laporan.php','fa-chart-line','Laporan'],['../profil.php','fa-user','Profil']]
  :($user?[['index.php','fa-house','Beranda'],['booking.php','fa-futbol','Booking Futsal'],['jadwal.php','fa-calendar','Jadwal'],['fasilitas.php','fa-building','Fasilitas'],['menu.php?t=makanan','fa-burger','Makanan'],['menu.php?t=minuman','fa-mug-hot','Minuman'],['riwayat.php','fa-clock-rotate-left','Riwayat Booking'],['bayar.php','fa-receipt','Pembayaran'],['profil.php','fa-user','Profil']]
  :[['index.php','fa-house','Beranda'],['jadwal.php','fa-calendar','Lapangan'],['fasilitas.php','fa-building','Fasilitas'],['menu.php?t=makanan','fa-burger','Makanan & Minuman'],['login.php','fa-right-to-bracket','Masuk'],['register.php','fa-user-plus','Daftar']]));
 $cur=basename($_SERVER['SCRIPT_NAME']).(isset($_GET['t'])?'?t='.$_GET['t']:'');
 top($title,'role-'.$role);
 if(!$u){
  echo '<nav class="public-nav"><a class="public-brand" href="'.BASE.'index.php"><img src="'.BASE.'assets/futsalbooking-wordmark.svg" alt="FutsalBooking Raoton Futsal"></a><button class="public-nav-toggle" id="publicNavToggle" type="button" aria-label="Menu"><i class="fa-solid fa-bars"></i></button><div class="public-nav-links" id="publicNavLinks">';
  foreach($m as [$l,$i,$n])echo '<a href="'.BASE.$l.'" class="'.($cur===$l?'active':'').'">'.$n.'</a>';
  echo '</div></nav><main class="public-main">';
  if(!empty($_SESSION['f'])){[$m,$t]=$_SESSION['f'];unset($_SESSION['f']);echo "<div class='alert alert-$t alert-dismissible noprint'>".e($m).'<button class="btn-close" data-bs-dismiss="alert"></button></div>';}
  return;
 }
 echo '<aside class="sb" id="sb"><div class="brand"><img src="'.BASE.'assets/futsalbooking-wordmark.svg" alt="'.e($brand).'" class="brand-wordmark"></div>';
 foreach($m as [$l,$i,$n]){
  $menuCur=basename(parse_url($l,PHP_URL_PATH)).(parse_url($l,PHP_URL_QUERY)?'?'.parse_url($l,PHP_URL_QUERY):'');
  echo '<a href="'.$b.$l.'" class="'.($cur===$menuCur?'active':'').'"><i class="fa-solid '.$i.' fa-fw"></i>'.$n.'</a>';
 }
 if($u)echo '<a href="'.BASE.'logout.php" class="mt-4 out"><i class="fa-solid fa-right-from-bracket fa-fw"></i>Logout</a>';
 echo '</aside><main class="main"><div class="d-flex align-items-center gap-2 mb-4 noprint">
 <button class="btn btn-outline-secondary d-lg-none" id="tg"><i class="fa-solid fa-bars"></i></button><h4 class="m-0 fw-bold me-auto">'.e($title).'</h4>';
 if($user){$c=q('SELECT COALESCE(SUM(qty),0) c FROM keranjang WHERE user_id=?',[$u['id']])->fetch()['c'];echo '<a href="'.BASE.'cart.php" class="btn btn-g position-relative"><i class="fa-solid fa-cart-shopping"></i><span class="badge text-bg-dark position-absolute top-0 start-100 translate-middle">'.$c.'</span></a>';}
 echo '<button class="btn btn-outline-secondary" id="dm"><i class="fa-solid fa-moon"></i></button>';
 if($u)echo '<span class="d-none d-md-inline small fw-semibold">'.e($u['nama']).'</span><img src="'.img($u['foto']??'').'" class="avatar">';
 echo '</div>';
 if(!empty($_SESSION['f'])){[$m,$t]=$_SESSION['f'];unset($_SESSION['f']);echo "<div class='alert alert-$t alert-dismissible noprint'>".e($m).'<button class="btn-close" data-bs-dismiss="alert"></button></div>';}
}
function foot(){echo '</main>';bot();}
