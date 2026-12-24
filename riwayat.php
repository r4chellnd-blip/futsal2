<?php require 'layout.php';auth('user');
if($_POST){
 require_csrf();
 $bid=(int)($_POST['booking_id']??0);
 $updated=q("UPDATE booking SET status='Dibatalkan' WHERE id=? AND user_id=? AND status='Pending'",[$bid,$_SESSION['u']['id']]);
 if($updated->rowCount())flash('Booking berhasil dibatalkan.');
 else flash('Booking tidak dapat dibatalkan.','danger');
 header('Location: riwayat.php');exit;
}
head('Riwayat Booking');
$r=q('SELECT b.*,l.nama FROM booking b JOIN lapangan l ON l.id=b.lapangan_id WHERE b.user_id=? ORDER BY b.id DESC',[$_SESSION['u']['id']])->fetchAll();?>
<section class="page-arena-banner mb-4"><div><span class="eyebrow">YOUR MATCH HISTORY</span><h2>Booking Record</h2><p>Pantau jadwal, status konfirmasi, dan riwayat pertandinganmu.</p></div><i class="fa-solid fa-clock-rotate-left"></i></section>
<div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>Tanggal</th><th>Lapangan</th><th>Jam main</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($r as $x):?><tr><td><?=date('d/m/Y',strtotime($x['tanggal']))?></td><td><?=e($x['nama'])?></td><td><?=substr($x['jam_mulai'],0,5).' - '.substr($x['jam_selesai'],0,5)?></td><td><?=rp($x['total'])?></td><td><?=badge($x['status'])?></td><td><?php if($x['status']==='Pending'):?><form method="post" class="d-inline" onsubmit="return confirm('Batalkan booking ini?')"><?=csrf_field()?> <input type="hidden" name="booking_id" value="<?=$x['id']?>"><button class="btn btn-sm btn-outline-danger">Batalkan</button></form><?php else:?>-<?php endif?></td></tr><?php endforeach;if(!$r)echo '<tr><td colspan=6 class="text-center text-muted py-4">Belum ada booking.</td></tr>'?></tbody></table></div></div><?php foot();
