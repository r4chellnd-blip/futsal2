<?php
require '../layout.php';
auth('admin');
head('Data Pelanggan');
$customers=q("SELECT id,nama,email,is_active,created_at FROM users WHERE role='user' ORDER BY id DESC")->fetchAll();
?>
<div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Status</th><th>Terdaftar</th></tr></thead><tbody>
<?php foreach($customers as $customer):?><tr><td><?=$customer['id']?></td><td><?=e($customer['nama'])?></td><td><?=e($customer['email'])?></td><td><?=!empty($customer['is_active'])?'Aktif':'Nonaktif'?></td><td><?=date('d/m/Y',strtotime($customer['created_at']))?></td></tr><?php endforeach;if(!$customers):?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada pelanggan.</td></tr><?php endif?>
</tbody></table></div></div>
<?php foot();
