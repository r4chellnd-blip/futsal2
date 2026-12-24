<?php
require '../layout.php';
auth('owner');
if($_POST){
    require_csrf();
    $customerId=(int)($_POST['customer_id']??0);
    $newPassword=(string)($_POST['password_baru']??'');
    if(strlen($newPassword)<8){
        flash('Password baru minimal 8 karakter.','danger');
    }else{
        $changed=q("UPDATE users SET password=? WHERE id=? AND role='user'",[password_hash($newPassword,PASSWORD_DEFAULT),$customerId]);
        if($changed->rowCount()){
            log_activity('customer_password_reset','Password pelanggan #'.$customerId.' direset owner');
            flash('Password pelanggan diperbarui. Sampaikan password sementara dengan aman.');
        }else flash('Pelanggan tidak ditemukan.','danger');
    }
    header('Location: transaksi.php');exit;
}
$rows=q("SELECT t.*,u.nama,p.status payment_status,b.tanggal,b.jam_mulai,b.jam_selesai FROM transaksi t JOIN users u ON u.id=t.user_id LEFT JOIN pembayaran p ON p.id=(SELECT MAX(px.id) FROM pembayaran px WHERE px.transaksi_id=t.id) LEFT JOIN booking b ON b.id=t.booking_id ORDER BY t.id DESC LIMIT 500")->fetchAll();
$customers=q("SELECT id,nama,email,created_at FROM users WHERE role='user' ORDER BY id DESC LIMIT 500")->fetchAll();
head('Transaksi & Pembayaran');?>
<div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>#</th><th>Pelanggan</th><th>Waktu</th><th>Detail</th><th>Total</th><th>Pembayaran</th></tr></thead><tbody><?php foreach($rows as $row):?><tr><td><?=$row['id']?></td><td><?=e($row['nama'])?></td><td><?=date('d/m/Y H:i',strtotime($row['created_at']))?></td><td><?=e($row['jenis'])?><?php if($row['tanggal']):?><div class="small text-muted"><?=date('d/m/Y',strtotime($row['tanggal']))?> <?=substr($row['jam_mulai'],0,5)?>-<?=substr($row['jam_selesai'],0,5)?></div><?php elseif($row['detail']):?><div class="small text-muted"><?=e($row['detail'])?></div><?php endif?></td><td><?=rp($row['total'])?></td><td><?=badge($row['payment_status']??'Menunggu')?></td></tr><?php endforeach;if(!$rows)echo '<tr><td colspan=6 class="text-center text-muted py-4">Belum ada transaksi.</td></tr>'?></tbody></table></div></div>
<h5 class="fw-bold mt-4">Data pelanggan</h5><div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>Nama</th><th>Email</th><th>Terdaftar</th><th>Reset password</th></tr></thead><tbody><?php foreach($customers as $customer):?><tr><td><?=e($customer['nama'])?></td><td><?=e($customer['email'])?></td><td><?=date('d/m/Y',strtotime($customer['created_at']))?></td><td><form method="post" class="d-flex gap-2"><?=csrf_field()?><input type="hidden" name="customer_id" value="<?=$customer['id']?>"><input type="password" name="password_baru" minlength="8" class="form-control form-control-sm" placeholder="Password sementara" required><button class="btn btn-sm btn-outline-success">Reset</button></form></td></tr><?php endforeach;if(!$customers)echo '<tr><td colspan=4 class="text-center text-muted py-4">Belum ada pelanggan.</td></tr>'?></tbody></table></div></div><?php foot();
