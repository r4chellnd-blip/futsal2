<?php
require 'layout.php';
$role=$_SESSION['u']['role']??'visitor';
if($role==='admin'){header('Location: '.BASE.'admin/index.php');exit;}
if($role==='owner'){header('Location: '.BASE.'owner/index.php');exit;}
if($role==='user'){
    $id=(int)$_SESSION['u']['id'];
    $s=[
        ['Total Booking',(int)q('SELECT COUNT(*) c FROM booking WHERE user_id=?',[$id])->fetch()['c'],'fa-calendar'],
        ['Booking Aktif',(int)q("SELECT COUNT(*) c FROM booking WHERE user_id=? AND status IN('Pending','Disetujui')",[$id])->fetch()['c'],'fa-bolt'],
        ['Riwayat Selesai',(int)q("SELECT COUNT(*) c FROM booking WHERE user_id=? AND status='Selesai'",[$id])->fetch()['c'],'fa-clock-rotate-left'],
        ['Total Transaksi',rp(q('SELECT COALESCE(SUM(total),0) c FROM transaksi WHERE user_id=?',[$id])->fetch()['c']),'fa-wallet']
    ];
    $paymentStatus=q("SELECT COALESCE((SELECT p.status FROM pembayaran p JOIN transaksi t ON t.id=p.transaksi_id WHERE t.user_id=? ORDER BY p.id DESC LIMIT 1),'Belum bayar') status",[$id])->fetch()['status'];
    $nextBooking=q("SELECT b.*,l.nama lapangan FROM booking b JOIN lapangan l ON l.id=b.lapangan_id WHERE b.user_id=? AND b.status IN('Pending','Disetujui') AND b.tanggal>=CURDATE() ORDER BY b.tanggal,b.jam_mulai LIMIT 1",[$id])->fetch();
    head('Beranda');
    ?>
    <div class="dashboard-hero p-4 rounded-4 text-white mb-4"><div><span class="eyebrow">RAOTON FUTSAL</span><h3 class="fw-bold mb-2">Play Your Game</h3><p class="mb-3">Halo, <?=e($_SESSION['u']['nama'])?>. Siap main hari ini? Pilih lapangan dan jam favoritmu.</p><a href="booking.php" class="btn btn-lime fw-semibold"><i class="fa-solid fa-futbol me-2"></i>Book Now</a></div><img src="<?=BASE?>assets/raoton-futsal-logo.png" alt="Raoton Futsal" class="hero-logo"></div>
    <div class="row g-3"><?php foreach($s as [$l,$v,$i]):?><div class="col-6 col-xl-3"><div class="card hov p-3 d-flex flex-row align-items-center gap-3"><div class="ic"><i class="fa-solid <?=$i?>"></i></div><div><div class="text-muted small"><?=$l?></div><div class="fs-5 fw-bold"><?=$v?></div></div></div></div><?php endforeach?></div>
    <div class="row g-3 mt-1"><div class="col-lg-8"><div class="card p-4 h-100"><div class="d-flex justify-content-between align-items-start gap-3"><div><span class="eyebrow">Next Match</span><h4 class="fw-bold text-uppercase mt-2 mb-2"><?=e($nextBooking['lapangan']??'Belum ada booking aktif')?></h4><p class="text-muted mb-0"><?=$nextBooking?date('d M Y',strtotime($nextBooking['tanggal'])).' · '.substr($nextBooking['jam_mulai'],0,5).' - '.substr($nextBooking['jam_selesai'],0,5):'Pesan lapangan untuk jadwal permainanmu.'?></p></div><a href="booking.php" class="btn btn-g text-nowrap">Booking Sekarang</a></div></div></div><div class="col-lg-4"><div class="card p-4 h-100"><span class="eyebrow">Payment</span><div class="d-flex align-items-center justify-content-between mt-3"><h4 class="fw-bold m-0"><?=badge($paymentStatus)?></h4><i class="fa-solid fa-wallet fs-3 text-neon"></i></div></div></div></div>
    <?php foot();exit;
}
head('Beranda');
$fields=q('SELECT * FROM lapangan WHERE aktif=1 AND status="tersedia" ORDER BY id')->fetchAll();
$lokasi=business_setting('lokasi','');
$kontak=business_setting('kontak','');
$jamBuka=business_setting('jam_buka','08:00');
$jamTutup=business_setting('jam_tutup','24:00');
?>
<section class="public-hero"><div><span class="eyebrow">RAOTON FUTSAL</span><h1>Your Game.<br><span>Your Arena.</span></h1><p>Lapangan futsal premium, jadwal transparan, dan booking cepat untuk pertandingan terbaikmu.</p><div class="d-flex flex-wrap gap-2"><a href="<?=BASE?>login.php" class="btn btn-lime"><i class="fa-solid fa-futbol me-2"></i>Book Now</a><a href="<?=BASE?>jadwal.php" class="btn btn-outline-light">Explore Arena</a></div></div><img src="<?=BASE?>assets/radon-futsal-dashboard.png" alt="Lapangan Raoton Futsal"></section>
<section class="public-section"><div class="section-heading"><div><span>Lapangan</span><h2>Pilih Lapangan</h2></div></div><?php if($fields):?><div class="row g-3"><?php foreach($fields as $field):?><div class="col-lg-6"><div class="public-field-card"><img src="<?=e(field_image($field['jenis']??'sintetis',$field['foto']??''))?>" alt="<?=e($field['nama'])?>"><div><span class="field-badge">Tersedia</span><h3><?=e($field['nama'])?></h3><p class="text-muted mb-2">Lapangan untuk latihan dan pertandingan.</p><strong class="text-neon"><?=rp($field['harga_per_jam'])?> / jam</strong><a href="<?=BASE?>jadwal.php" class="btn btn-lime mt-3 d-block">Cek Jadwal</a></div></div></div><?php endforeach?></div><?php else:?><div class="empty-state">Lapangan belum dikonfigurasi.</div><?php endif?></section>
<section class="public-info"><div><i class="fa-solid fa-location-dot"></i><h5>Lokasi</h5><p><?=e($lokasi?:'Lokasi belum ditambahkan owner')?></p></div><div><i class="fa-solid fa-clock"></i><h5>Jam operasional</h5><p><?=e($jamBuka)?> - <?=e($jamTutup)?></p></div><div><i class="fa-solid fa-phone"></i><h5>Kontak</h5><p><?=e($kontak?:'Kontak belum ditambahkan owner')?></p></div></section>
<section class="public-section"><div class="section-heading"><div><span>Fasilitas</span><h2>Complete Your Match</h2></div><a href="<?=BASE?>fasilitas.php" class="btn btn-outline-success">Lihat semua</a></div><div class="public-feature-grid"><?php foreach(q('SELECT * FROM fasilitas ORDER BY jenis LIMIT 4')->fetchAll() as $facility):?><article class="public-feature-card"><i class="fa-solid <?=['musholla'=>'fa-mosque','parkir_motor'=>'fa-motorcycle','parkir_mobil'=>'fa-car','ruang_ganti'=>'fa-shirt','cafe_resto'=>'fa-utensils','toilet'=>'fa-restroom','tribun_penonton'=>'fa-people-roof'][$facility['jenis']]??'fa-circle-check'?>"></i><div><h5><?=e($facility['nama'])?></h5><p><?=e($facility['deskripsi'])?></p></div></article><?php endforeach?></div></section>
<section class="public-section"><div class="section-heading"><div><span>Refuel</span><h2>Food & Drinks</h2></div><a href="<?=BASE?>menu.php?t=makanan" class="btn btn-outline-success">Lihat menu</a></div><div class="public-product-grid"><?php foreach(q('SELECT nama,harga,foto FROM makanan LIMIT 3')->fetchAll() as $product):?><article class="public-product-card"><img src="<?=img($product['foto'])?>" alt="<?=e($product['nama'])?>"><div><h5><?=e($product['nama'])?></h5><strong><?=rp($product['harga'])?></strong></div></article><?php endforeach?></div></section>
<section class="public-benefits"><article><i class="fa-solid fa-calendar-check"></i><div><strong>Instant Booking</strong><span>Pilih jadwal dengan cepat</span></div></article><article><i class="fa-solid fa-shield-halved"></i><div><strong>Slot Aman</strong><span>Ketersediaan dicegah bentrok</span></div></article><article><i class="fa-solid fa-wallet"></i><div><strong>Bayar di Tempat</strong><span>Verifikasi langsung oleh Admin</span></div></article></section>
<section class="public-cta"><div><span class="eyebrow">READY TO PLAY?</span><h2>Take Your Position.</h2><p>Pesan lapangan sekarang dan bawa timmu ke arena.</p></div><a href="<?=BASE?><?=$role==='visitor'?'login.php':'booking.php'?>" class="btn btn-lime btn-lg"><i class="fa-solid fa-futbol me-2"></i>Book Now</a></section>
<footer class="public-footer"><div><strong>FutsalBooking</strong><span>RAOTON FUTSAL</span></div><p>Professional football arena experience.</p></footer>
<?php foot();
