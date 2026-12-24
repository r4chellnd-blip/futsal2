<?php
require 'layout.php';
$date = (string)($_GET['tanggal'] ?? date('Y-m-d'));
$parts = explode('-', $date);
if (count($parts) !== 3 || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]) || $date < date('Y-m-d')) $date = date('Y-m-d');
$fields = q('SELECT * FROM lapangan WHERE aktif=1 AND status="tersedia" ORDER BY id')->fetchAll();
$opening = (int)substr(business_setting('jam_buka','08:00'),0,2);
$closing = (int)substr(business_setting('jam_tutup','24:00'),0,2);
$availability = [];
foreach ($fields as $field) {
    $reservations = q("SELECT jam_mulai,jam_selesai,status FROM booking WHERE lapangan_id=? AND tanggal=? AND status IN('Pending','Disetujui') ORDER BY jam_mulai", [$field['id'], $date])->fetchAll();
    $availability[(int)$field['id']] = [];
    for ($hour=$opening; $hour<$closing; $hour++) {
        $from=sprintf('%02d:00',$hour); $to=sprintf('%02d:00',$hour+1);
        $status=$date===date('Y-m-d')&&$hour<=(int)date('H')?'past':'available';
        foreach ($reservations as $reservation) {
            if ($reservation['jam_mulai']<$to&&$reservation['jam_selesai']>$from) {
                $status=$reservation['status']==='Pending'?'pending':'full';
                if ($status==='full') break;
            }
        }
        $availability[(int)$field['id']][$from]=$status;
    }
}
head('Jadwal Ketersediaan');
?>
<section class="booking-intro"><div><span class="eyebrow">CEK KETERSEDIAAN</span><h1>Jadwal lapangan.<br><span>Rencanakan pertandingan.</span></h1><p>Booking hanya dapat dilakukan setelah masuk. Jadwal menunggu konfirmasi menahan slot agar tidak dipesan bersamaan.</p></div></section>
<form class="catalog-filter" method="get"><label><span>Tanggal</span><input type="date" name="tanggal" value="<?=e($date)?>" min="<?=date('Y-m-d')?>" required></label><button class="btn btn-lime">Tampilkan jadwal</button></form>
<?php if($fields):?><div class="row g-3 mt-1"><?php foreach($fields as $field):?><div class="col-xl-6"><div class="card p-3 h-100"><img src="<?=e(field_image($field['jenis'],$field['foto']??''))?>" class="schedule-field-photo" alt="<?=e($field['nama'])?>"><div class="d-flex flex-wrap justify-content-between gap-2 mb-3"><h5 class="fw-bold mb-0"><?=e($field['nama'])?></h5><span><?=date('d M Y',strtotime($date))?> · <?=rp($field['harga_per_jam'])?>/jam · <?=sprintf('%02d:00-%02d:00',$opening,$closing)?></span></div><div class="slot-matrix public-slots">
<?php foreach($availability[(int)$field['id']] as $from=>$status):?><div class="time-slot is-<?=$status?>"><?=e(slot_range($from))?><small><?=['available'=>'Tersedia','pending'=>'Menunggu konfirmasi','full'=>'Terisi','past'=>'Lewat'][$status]?></small></div><?php endforeach?></div>
<?php $userCanBook=($_SESSION['u']['role']??'')==='user';?><a href="<?=BASE?><?=$userCanBook?'booking.php':'login.php'?>" class="btn btn-lime mt-3"><?=$userCanBook?'Pilih jadwal':'Masuk untuk booking'?> <i class="fa-solid fa-arrow-right ms-1"></i></a></div></div><?php endforeach?></div><?php else:?><div class="empty-state mt-4">Lapangan belum dikonfigurasi. Silakan hubungi pengelola.</div><?php endif?>
<?php foot();
