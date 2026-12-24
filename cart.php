<?php require 'layout.php';auth('user');$uid=$_SESSION['u']['id'];
function items($uid){$o=[];foreach(q('SELECT * FROM keranjang WHERE user_id=?',[$uid])->fetchAll() as $k){$t=$k['tipe']=='minuman'?'minuman':'makanan';$i=q("SELECT * FROM $t WHERE id=?",[$k['item_id']])->fetch();if($i)$o[]=$k+['nama'=>$i['nama'],'harga'=>$i['harga'],'foto'=>$i['foto']];}return $o;}
if($_POST){require_csrf();$a=$_POST['a'];
 if($a=='add'&&in_array($_POST['tipe'],['makanan','minuman'])){q('INSERT INTO keranjang(user_id,tipe,item_id) VALUES(?,?,?) ON DUPLICATE KEY UPDATE qty=qty+1',[$uid,$_POST['tipe'],(int)$_POST['id']]);flash('Ditambahkan ke keranjang.');header('Location: '.($_SERVER['HTTP_REFERER']??'cart.php'));exit;}
 if($a=='inc')q('UPDATE keranjang SET qty=qty+1 WHERE id=? AND user_id=?',[$_POST['id'],$uid]);
 if($a=='dec'){q('UPDATE keranjang SET qty=qty-1 WHERE id=? AND user_id=?',[$_POST['id'],$uid]);q('DELETE FROM keranjang WHERE qty<=0 AND user_id=?',[$uid]);}
 if($a=='del')q('DELETE FROM keranjang WHERE id=? AND user_id=?',[$_POST['id'],$uid]);
 if($a=='checkout'&&($it=items($uid))){$tot=array_sum(array_map(fn($x)=>$x['qty']*$x['harga'],$it));$d=implode(', ',array_map(fn($x)=>$x['qty'].'x '.$x['nama'],$it));
  q("INSERT INTO transaksi(user_id,jenis,total,detail) VALUES(?,'pesanan',?,?)",[$uid,$tot,$d]);$id=$pdo->lastInsertId();q('DELETE FROM keranjang WHERE user_id=?',[$uid]);header('Location: bayar.php?t='.$id);exit;}
 header('Location: cart.php');exit;}
head('Keranjang');$it=items($uid);$tot=0;?>
<div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>Item</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody>
<?php foreach($it as $x):$tot+=$x['qty']*$x['harga'];?><tr><td><img src="<?=img($x['foto'])?>" class="tb me-2"><?=e($x['nama'])?></td><td><?=rp($x['harga'])?></td>
<td><form method="post" class="d-inline-flex align-items-center gap-2"><?=csrf_field()?> <input type="hidden" name="id" value="<?=$x['id']?>"><button name="a" value="dec" class="btn btn-sm btn-outline-secondary">−</button><b><?=$x['qty']?></b><button name="a" value="inc" class="btn btn-sm btn-outline-secondary">+</button></form></td>
<td><?=rp($x['qty']*$x['harga'])?></td><td><form method="post"><?=csrf_field()?> <input type="hidden" name="id" value="<?=$x['id']?>"><button name="a" value="del" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button></form></td></tr><?php endforeach;if(!$it)echo '<tr><td colspan=5 class="text-center text-muted py-4">Keranjang kosong. Pilih makanan atau minuman dulu.</td></tr>'?></tbody></table></div></div>
<?php if($it):?><div class="d-flex justify-content-between align-items-center mt-3"><h5 class="fw-bold m-0">Total: <?=rp($tot)?></h5><form method="post"><?=csrf_field()?> <button name="a" value="checkout" class="btn btn-g btn-lg">Checkout</button></form></div><?php endif;foot();
