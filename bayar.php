<?php require 'layout.php';auth('user');$uid=(int)$_SESSION['u']['id'];
head('Pembayaran');$hl=(int)($_GET['t']??0);
$r=q('SELECT t.*,p.status ps FROM transaksi t LEFT JOIN pembayaran p ON p.transaksi_id=t.id WHERE t.user_id=? ORDER BY t.id DESC',[$uid])->fetchAll();?>
<section class="page-arena-banner mb-4"><div><span class="eyebrow">MATCH CHECKOUT</span><h2>Payment Status</h2><p>Pembayaran dilakukan langsung di lokasi dan diverifikasi oleh Admin.</p></div><i class="fa-solid fa-wallet"></i></section>
<div class="alert alert-success noprint"><strong>Pembayaran langsung di lokasi.</strong> Tidak perlu mengunggah bukti. Status lunas diperbarui oleh admin setelah verifikasi.</div>
<div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>#</th><th>Tanggal</th><th>Jenis</th><th>Detail</th><th>Total</th><th>Status Pembayaran</th></tr></thead><tbody>
<?php foreach($r as $x):?><tr class="<?=$x['id']==$hl?'table-success':''?>"><td><?=$x['id']?></td><td><?=date('d/m/Y',strtotime($x['created_at']))?></td><td><?=e($x['jenis'])?></td><td class="small"><?=e($x['detail']?:'Booking lapangan')?></td><td><?=rp($x['total'])?></td><td><?=badge($x['ps']??'Menunggu')?></td></tr><?php endforeach;if(!$r)echo '<tr><td colspan=6 class="text-center text-muted py-4">Belum ada transaksi.</td></tr>'?></tbody></table></div></div><?php foot();
