<?php
require '../layout.php';
auth('owner');
$from=(string)($_GET['dari']??date('Y-m-01'));
$to=(string)($_GET['sampai']??date('Y-m-d'));
$validDate=fn($v)=>preg_match('/^\d{4}-\d{2}-\d{2}$/',$v)&&checkdate((int)substr($v,5,2),(int)substr($v,8,2),(int)substr($v,0,4));
if(!$validDate($from)||!$validDate($to)||$from>$to){$from=date('Y-m-01');$to=date('Y-m-d');}
$rows=q("SELECT DATE(p.paid_at) hari,COUNT(DISTINCT t.id) transaksi,COALESCE(SUM(t.total),0) pendapatan FROM pembayaran p JOIN transaksi t ON t.id=p.transaksi_id WHERE p.status='Lunas' AND DATE(p.paid_at) BETWEEN ? AND ? GROUP BY DATE(p.paid_at) ORDER BY hari DESC",[$from,$to])->fetchAll();
$totalRevenue=array_sum(array_column($rows,'pendapatan'));
$allTransactions=(int)q('SELECT COUNT(*) total FROM transaksi WHERE DATE(created_at) BETWEEN ? AND ?',[$from,$to])->fetch()['total'];
head('Laporan Owner');?>
<form class="row g-2 mb-3"><div class="col-auto"><label class="form-label small">Dari</label><input type="date" name="dari" value="<?=e($from)?>" class="form-control"></div><div class="col-auto"><label class="form-label small">Sampai</label><input type="date" name="sampai" value="<?=e($to)?>" class="form-control"></div><div class="col-auto align-self-end"><button class="btn btn-g">Tampilkan</button></div></form>
<div class="row g-3 mb-3"><div class="col-md-6"><div class="card p-3"><small class="text-muted">Pendapatan terverifikasi</small><strong class="fs-4"><?=rp($totalRevenue)?></strong></div></div><div class="col-md-6"><div class="card p-3"><small class="text-muted">Total transaksi</small><strong class="fs-4"><?=$allTransactions?></strong></div></div></div>
<div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>Tanggal</th><th>Jumlah transaksi</th><th>Pendapatan lunas</th></tr></thead><tbody><?php foreach($rows as $row):?><tr><td><?=date('d/m/Y',strtotime($row['hari']))?></td><td><?=$row['transaksi']?></td><td><?=rp($row['pendapatan'])?></td></tr><?php endforeach;if(!$rows)echo '<tr><td colspan=3 class="text-center text-muted py-4">Tidak ada transaksi pada rentang ini.</td></tr>'?></tbody></table></div></div>
<p class="small text-muted mt-3">Gunakan rentang satu hari untuk laporan harian, tujuh hari untuk mingguan, dan satu bulan untuk laporan bulanan.</p><?php foot();
