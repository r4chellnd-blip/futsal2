<?php require '../layout.php';auth('admin');
$a=$_GET['dari']??date('Y-m-01');$b=$_GET['sampai']??date('Y-m-d');
$r=q('SELECT b.*,u.nama un,l.nama ln,COALESCE(p.status,"Belum bayar") ps FROM booking b JOIN users u ON u.id=b.user_id JOIN lapangan l ON l.id=b.lapangan_id LEFT JOIN transaksi t ON t.booking_id=b.id LEFT JOIN pembayaran p ON p.transaksi_id=t.id WHERE b.tanggal BETWEEN ? AND ? ORDER BY b.tanggal',[$a,$b])->fetchAll();
$inc=array_sum(array_map(fn($x)=>$x['ps']=='Lunas'?$x['total']:0,$r));
if(isset($_GET['export'])){header('Content-Type: application/vnd.ms-excel');header("Content-Disposition: attachment; filename=laporan_$a-$b.xls");
 echo "<table border=1><tr><th>Tanggal</th><th>User</th><th>Lapangan</th><th>Jam</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr>";
 foreach($r as $x)echo '<tr><td>'.$x['tanggal'].'</td><td>'.e($x['un']).'</td><td>'.e($x['ln']).'</td><td>'.substr($x['jam_mulai'],0,5).'-'.substr($x['jam_selesai'],0,5).'</td><td>'.$x['total'].'</td><td>'.$x['status'].'</td><td>'.$x['ps'].'</td></tr>';
 echo "<tr><td colspan=4><b>Total pendapatan (Lunas)</b></td><td>$inc</td></tr></table>";exit;}
head('Laporan');?>
<form class="row g-2 mb-3 noprint"><div class="col-auto"><input type="date" name="dari" value="<?=$a?>" class="form-control"></div><div class="col-auto"><input type="date" name="sampai" value="<?=$b?>" class="form-control"></div>
<div class="col-auto"><button class="btn btn-g">Filter</button> <button name="export" value="1" class="btn btn-outline-success"><i class="fa-solid fa-file-excel"></i> Export Excel</button> <button type="button" onclick="print()" class="btn btn-outline-dark"><i class="fa-solid fa-file-pdf"></i> Cetak PDF</button></div></form>
<div class="row g-3 mb-3"><div class="col-6"><div class="card p-3"><small class="text-muted">Total Booking</small><div class="fs-4 fw-bold"><?=count($r)?></div></div></div><div class="col-6"><div class="card p-3"><small class="text-muted">Total Pendapatan (Lunas)</small><div class="fs-4 fw-bold text-success"><?=rp($inc)?></div></div></div></div>
<div class="card"><div class="table-responsive"><table class="table m-0"><thead><tr><th>Tanggal</th><th>User</th><th>Lapangan</th><th>Jam</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr></thead><tbody>
<?php foreach($r as $x):?><tr><td><?=date('d/m/Y',strtotime($x['tanggal']))?></td><td><?=e($x['un'])?></td><td><?=e($x['ln'])?></td><td><?=substr($x['jam_mulai'],0,5).'-'.substr($x['jam_selesai'],0,5)?></td><td><?=rp($x['total'])?></td><td><?=badge($x['status'])?></td><td><?=e($x['ps'])?></td></tr><?php endforeach;if(!$r)echo '<tr><td colspan=7 class="text-center text-muted py-4">Tidak ada data pada rentang ini.</td></tr>'?></tbody></table></div></div><?php foot();
