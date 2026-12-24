<?php
require '../layout.php';
auth('owner');
head('Dashboard Owner');
$yearStart=date('Y-01-01');
$weekStart=date('Y-m-d',strtotime('monday this week'));
$monthStart=date('Y-m-01');
$revenue=q("SELECT
 COALESCE(SUM(CASE WHEN p.paid_day=CURDATE() THEN t.total ELSE 0 END),0) today,
 COALESCE(SUM(CASE WHEN p.paid_day>=? THEN t.total ELSE 0 END),0) week,
 COALESCE(SUM(CASE WHEN p.paid_day>=? THEN t.total ELSE 0 END),0) month,
 COALESCE(SUM(t.total),0) year_total
 FROM transaksi t JOIN (
  SELECT transaksi_id,MAX(DATE(paid_at)) paid_day FROM pembayaran
  WHERE status='Lunas' AND paid_at IS NOT NULL GROUP BY transaksi_id
 ) p ON p.transaksi_id=t.id
 WHERE p.paid_day BETWEEN ? AND CURDATE()",[$weekStart,$monthStart,$yearStart])->fetch();
$lifetimeRevenue=q("SELECT COALESCE(SUM(t.total),0) total FROM transaksi t JOIN (
 SELECT transaksi_id FROM pembayaran WHERE status='Lunas' AND paid_at IS NOT NULL GROUP BY transaksi_id
) p ON p.transaksi_id=t.id")->fetch()['total'];
$stats = [
 ['Pendapatan Hari Ini',rp($revenue['today']),'fa-calendar-day'],
 ['Pendapatan Minggu Ini',rp($revenue['week']),'fa-calendar-week'],
 ['Pendapatan Bulan Ini',rp($revenue['month']),'fa-calendar-days'],
 ['Pendapatan Tahun Ini',rp($revenue['year_total']),'fa-sack-dollar'],
 ['Total Transaksi',(int)q('SELECT COUNT(*) total FROM transaksi')->fetch()['total'],'fa-receipt'],
 ['Total Booking',(int)q('SELECT COUNT(*) total FROM booking')->fetch()['total'],'fa-calendar-check'],
];
$activities=q('SELECT a.*,u.nama FROM activity_logs a LEFT JOIN users u ON u.id=a.user_id WHERE u.role="admin" ORDER BY a.id DESC LIMIT 10')->fetchAll();
$ownerStats=[
 ['Total Lapangan',(int)q('SELECT COUNT(*) total FROM lapangan WHERE aktif=1')->fetch()['total'],'fa-futbol'],
 ['Booking Menunggu',(int)q("SELECT COUNT(*) total FROM booking WHERE status='Pending'")->fetch()['total'],'fa-hourglass-half'],
 ['Booking Aktif',(int)q("SELECT COUNT(*) total FROM booking WHERE status='Disetujui'")->fetch()['total'],'fa-bolt'],
 ['Total Pendapatan',rp($lifetimeRevenue),'fa-sack-dollar']
];
$chart=q("SELECT p.paid_day hari,COUNT(*) transaksi,SUM(t.total) pendapatan FROM transaksi t JOIN (
 SELECT transaksi_id,MAX(DATE(paid_at)) paid_day FROM pembayaran
 WHERE status='Lunas' AND paid_at IS NOT NULL GROUP BY transaksi_id
) p ON p.transaksi_id=t.id WHERE p.paid_day>=DATE_SUB(CURDATE(),INTERVAL 6 DAY)
 GROUP BY p.paid_day ORDER BY p.paid_day")->fetchAll();
$chartMap=[];foreach($chart as $day)$chartMap[$day['hari']]=(float)$day['pendapatan'];$chartMax=max(1,max(array_values($chartMap)?:[0]));
$popularFields=q("SELECT l.nama,COUNT(*) total FROM booking b JOIN lapangan l ON l.id=b.lapangan_id WHERE b.status NOT IN ('Ditolak','Dibatalkan') GROUP BY l.id,l.nama ORDER BY total DESC,l.nama LIMIT 5")->fetchAll();
$upcomingBookings=q("SELECT b.*,u.nama user_name,l.nama field_name FROM booking b JOIN users u ON u.id=b.user_id JOIN lapangan l ON l.id=b.lapangan_id WHERE b.tanggal>=CURDATE() AND b.status IN ('Pending','Disetujui') ORDER BY b.tanggal,b.jam_mulai LIMIT 5")->fetchAll();
?>
<section class="arena-banner owner-banner mb-4"><div><span class="eyebrow">OWNER COMMAND CENTER</span><h2>Run Your Business</h2><p>Pantau pendapatan, booking masuk, aktivitas admin, dan pengaturan usaha.</p></div><i class="fa-solid fa-crown"></i></section>
<div class="row g-3 mb-3"><?php foreach($ownerStats as [$label,$value,$icon]):?><div class="col-md-4"><div class="card p-3 d-flex align-items-center gap-3 h-100"><div class="ic"><i class="fa-solid <?=$icon?>"></i></div><div><div class="text-muted small"><?=e($label)?></div><strong class="fs-4"><?=$value?></strong></div></div></div><?php endforeach?></div>
<div class="row g-3 mb-4"><?php foreach($stats as [$label,$value,$icon]):?><div class="col-6 col-xl-4"><div class="card p-3 d-flex flex-row align-items-center gap-3 h-100"><div class="ic"><i class="fa-solid <?=$icon?>"></i></div><div><div class="text-muted small"><?=e($label)?></div><div class="fs-5 fw-bold"><?=e($value)?></div></div></div></div><?php endforeach?></div>
<section class="chart-card card p-4 mb-4"><div class="d-flex justify-content-between align-items-center mb-3"><div><span class="eyebrow">Pendapatan terverifikasi · 7 hari</span><h5 class="fw-bold text-uppercase mb-0 mt-1">Revenue Activity</h5></div><span class="text-neon small fw-bold"><?=rp(array_sum($chartMap))?></span></div><div class="arena-bars"><?php for($i=6;$i>=0;$i--):$date=date('Y-m-d',strtotime("-$i days"));$value=$chartMap[$date]??0;$height=$value?$value/$chartMax*100:4;?><div class="arena-bar"><span style="height:<?=$height?>%"></span><small><?=date('D',strtotime($date))?></small><b><?=e(rp($value))?></b></div><?php endfor?></div></section>
<div class="dashboard-actions"><h5 class="fw-bold mb-3">Pemantauan bisnis</h5><div class="dashboard-action-grid"><a href="admin.php"><i class="fa-solid fa-user-shield"></i><span>Kelola akun admin</span><i class="fa-solid fa-arrow-right"></i></a><a href="laporan.php"><i class="fa-solid fa-chart-line"></i><span>Laporan pendapatan</span><i class="fa-solid fa-arrow-right"></i></a><a href="transaksi.php"><i class="fa-solid fa-receipt"></i><span>Semua transaksi</span><i class="fa-solid fa-arrow-right"></i></a><a href="pengaturan.php"><i class="fa-solid fa-gear"></i><span>Pengaturan bisnis</span><i class="fa-solid fa-arrow-right"></i></a><a href="../profil.php"><i class="fa-solid fa-user"></i><span>Profil Owner</span><i class="fa-solid fa-arrow-right"></i></a></div></div>
<div class="row g-3 mt-2"><div class="col-lg-5"><h5 class="fw-bold mt-3">Lapangan paling populer</h5><div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>Lapangan</th><th>Total booking</th></tr></thead><tbody><?php foreach($popularFields as $field):?><tr><td><?=e($field['nama'])?></td><td><?=number_format((int)$field['total'])?></td></tr><?php endforeach;if(!$popularFields):?><tr><td colspan="2" class="text-center text-muted py-4">Belum ada data booking.</td></tr><?php endif?></tbody></table></div></div></div>
<div class="col-lg-7"><h5 class="fw-bold mt-3">Jadwal booking berikutnya</h5><div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>Pelanggan</th><th>Lapangan</th><th>Jadwal</th><th>Status</th></tr></thead><tbody><?php foreach($upcomingBookings as $booking):?><tr><td><?=e($booking['user_name'])?></td><td><?=e($booking['field_name'])?></td><td><?=date('d/m/Y',strtotime($booking['tanggal']))?><div class="small text-muted"><?=substr($booking['jam_mulai'],0,5)?>–<?=substr($booking['jam_selesai'],0,5)?></div></td><td><?=badge($booking['status'])?></td></tr><?php endforeach;if(!$upcomingBookings):?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada booking terjadwal.</td></tr><?php endif?></tbody></table></div></div></div></div>
<h5 class="fw-bold mt-4">Aktivitas admin terbaru</h5><div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>Waktu</th><th>Admin</th><th>Aktivitas</th><th>Detail</th></tr></thead><tbody><?php foreach($activities as $activity):?><tr><td><?=date('d/m/Y H:i',strtotime($activity['created_at']))?></td><td><?=e($activity['nama']??'Akun tidak tersedia')?></td><td><?=e($activity['action'])?></td><td><?=e($activity['detail'])?></td></tr><?php endforeach;if(!$activities)echo '<tr><td colspan=4 class="text-center text-muted py-4">Belum ada aktivitas admin.</td></tr>'?></tbody></table></div></div>
<?php foot();
