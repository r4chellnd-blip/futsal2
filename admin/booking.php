<?php require '../layout.php';auth('admin');
if($_POST){
 require_csrf();
 if(isset($_POST['bid'])&&in_array($_POST['status'],['Pending','Disetujui','Selesai','Ditolak','Dibatalkan'],true)){
  q('UPDATE booking SET status=? WHERE id=?',[$_POST['status'],(int)$_POST['bid']]);
  log_activity('booking_status_updated','Booking #'.(int)$_POST['bid'].' menjadi '.$_POST['status']);
 }
 if(isset($_POST['pid'])&&in_array($_POST['status'],['Menunggu','Lunas','Ditolak'],true)){
  $pid=(int)$_POST['pid'];
  if($_POST['status']==='Lunas')q("UPDATE pembayaran SET status='Lunas',paid_at=COALESCE(paid_at,NOW()) WHERE id=?",[$pid]);
  else q("UPDATE pembayaran SET status=?,paid_at=NULL WHERE id=?",[$_POST['status'],$pid]);
  log_activity('payment_status_updated','Pembayaran #'.$pid.' menjadi '.$_POST['status']);
 }
 flash('Status diperbarui.');header('Location: booking.php');exit;
}
head('Kelola Booking');
function sel($n,$id,$cur,$o){$h="<form method='post' class='d-flex gap-1'>".csrf_field()."<input type='hidden' name='$n' value='$id'><select name='status' class='form-select form-select-sm'>";foreach($o as $x)$h.="<option ".($x==$cur?'selected':'').">$x</option>";return $h."</select><button class='btn btn-sm btn-g'><i class='fa-solid fa-check'></i></button></form>";}?>
<div class="card mb-4"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>User</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Ubah</th><th>Aksi cepat</th></tr></thead><tbody>
<?php foreach(q('SELECT b.*,u.nama un,l.nama ln FROM booking b JOIN users u ON u.id=b.user_id JOIN lapangan l ON l.id=b.lapangan_id ORDER BY b.id DESC')->fetchAll() as $x):?>
<tr><td><?=e($x['un'])?></td><td><?=e($x['ln'])?></td><td><?=date('d/m/Y',strtotime($x['tanggal']))?></td><td><?=substr($x['jam_mulai'],0,5).'-'.substr($x['jam_selesai'],0,5)?></td><td><?=rp($x['total'])?></td><td><?=badge($x['status'])?></td><td><?=sel('bid',$x['id'],$x['status'],['Pending','Disetujui','Selesai','Ditolak','Dibatalkan'])?></td>
<td class="text-nowrap"><form method="post" class="d-inline"><?=csrf_field()?> <input type="hidden" name="bid" value="<?=$x['id']?>"><button name="status" value="Disetujui" class="btn btn-sm btn-success">Konfirmasi</button> <button name="status" value="Ditolak" class="btn btn-sm btn-outline-danger">Tolak</button></form></td></tr><?php endforeach?></tbody></table></div></div>
<h5 class="fw-bold">Verifikasi pembayaran</h5><div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>User</th><th>Transaksi</th><th>Total</th><th>Bukti</th><th>Status</th><th>Ubah</th></tr></thead><tbody>
<?php foreach(q('SELECT p.*,t.total,t.jenis,u.nama un FROM pembayaran p JOIN transaksi t ON t.id=p.transaksi_id JOIN users u ON u.id=t.user_id ORDER BY p.id DESC')->fetchAll() as $x):?>
<tr><td><?=e($x['un'])?></td><td>#<?=$x['transaksi_id']?> <?=e($x['jenis'])?></td><td><?=rp($x['total'])?></td><td><a href="<?=img($x['bukti'])?>" target="_blank"><img src="<?=img($x['bukti'])?>" class="tb"></a></td><td><?=badge($x['status'])?></td><td><?=sel('pid',$x['id'],$x['status'],['Menunggu','Lunas','Ditolak'])?></td></tr><?php endforeach?></tbody></table></div></div><?php foot();
