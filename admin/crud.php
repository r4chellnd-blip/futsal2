<?php require '../layout.php';auth('admin');
$C=['lapangan'=>['Kelola Lapangan',['nama'=>'text','harga_per_jam'=>'number','status'=>['tersedia','terbooking'],'foto'=>'file']],
'makanan'=>['Kelola Makanan',['nama'=>'text','harga'=>'number','foto'=>'file']],
'minuman'=>['Kelola Minuman',['nama'=>'text','harga'=>'number','foto'=>'file']],
'fasilitas'=>['Kelola Fasilitas',['jenis'=>['musholla','parkir_motor','parkir_mobil','ruang_ganti'],'nama'=>'text','kapasitas'=>'number','status'=>['tersedia','penuh'],'deskripsi'=>'textarea','foto'=>'file']]];
$t=$_GET['t']??'lapangan';if(!isset($C[$t]))$t='lapangan';[$title,$F]=$C[$t];$self="crud.php?t=$t";
if($_POST){require_csrf();try{
 if(isset($_POST['del'])){q("DELETE FROM $t WHERE id=?",[$_POST['del']]);flash('Data dihapus.');}
 else{$id=(int)($_POST['id']??0);$old=$id?q("SELECT * FROM $t WHERE id=?",[$id])->fetch():[];$v=[];
  foreach($F as $k=>$ty){if($ty==='file')$v[$k]=upload($k,$old[$k]??'');elseif($ty==='password'){if($_POST[$k]!=='')$v[$k]=password_hash($_POST[$k],PASSWORD_DEFAULT);elseif(!$id)throw new Exception('Password wajib');}else $v[$k]=$_POST[$k];}
  if($id)q("UPDATE $t SET ".implode(',',array_map(fn($k)=>"$k=?",array_keys($v)))." WHERE id=?",[...array_values($v),$id]);
  else q("INSERT INTO $t(".implode(',',array_keys($v)).") VALUES(".implode(',',array_fill(0,count($v),'?')).")",array_values($v));
  flash('Data disimpan.');}
 }catch(Exception $x){flash('Gagal menyimpan (data duplikat / tidak valid).','danger');}header("Location: $self");exit;}
$s=trim($_GET['s']??'');$rows=q("SELECT * FROM $t WHERE nama LIKE ? ORDER BY id DESC",["%$s%"])->fetchAll();
$ed=isset($_GET['edit'])?q("SELECT * FROM $t WHERE id=?",[$_GET['edit']])->fetch():null;head($title);?>
<div class="row g-3"><div class="col-lg-4"><div class="card p-3"><h6 class="fw-bold"><?=$ed?'Edit data':'Tambah data'?></h6><form method="post" enctype="multipart/form-data"><?=csrf_field()?> <input type="hidden" name="id" value="<?=$ed['id']??''?>">
<?php foreach($F as $k=>$ty):$val=$ed[$k]??'';?><label class="small text-capitalize"><?=str_replace('_',' ',$k)?></label>
<?php if(is_array($ty)):?><select name="<?=$k?>" class="form-select mb-2"><?php foreach($ty as $o)echo "<option ".($o==$val?'selected':'').">$o</option>"?></select>
<?php elseif($ty=='textarea'):?><textarea name="<?=$k?>" class="form-control mb-2" rows="2"><?=e($val)?></textarea>
<?php elseif($ty=='file'):?><input type="file" name="<?=$k?>" accept="image/*" class="form-control mb-2">
<?php elseif($ty=='password'):?><input type="password" name="<?=$k?>" class="form-control mb-2" placeholder="<?=$ed?'Kosongkan jika tidak diubah':''?>">
<?php else:?><input type="<?=$ty?>" name="<?=$k?>" value="<?=e($val)?>" class="form-control mb-2" required><?php endif;endforeach?>
<button class="btn btn-g"><?=$ed?'Simpan':'Tambah'?></button><?php if($ed)echo " <a href='$self' class='btn btn-outline-secondary'>Batal</a>"?></form></div></div>
<div class="col-lg-8"><form class="mb-2 d-flex gap-2"><input type="hidden" name="t" value="<?=$t?>"><input name="s" value="<?=e($s)?>" class="form-control" placeholder="Cari nama..."><button class="btn btn-g"><i class="fa-solid fa-magnifying-glass"></i></button></form>
<div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><?php foreach($F as $k=>$ty)if($ty!='password'&&$ty!='textarea')echo '<th class="text-capitalize">'.str_replace('_',' ',$k).'</th>'?><th></th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><?php foreach($F as $k=>$ty){if($ty=='password'||$ty=='textarea')continue;echo '<td>'.($ty=='file'?"<img src='".img($r[$k])."' class='tb'>":(in_array($k,['harga','harga_per_jam'])?rp($r[$k]):e($r[$k]))).'</td>';}?>
<td class="text-nowrap"><a href="<?=$self?>&edit=<?=$r['id']?>" class="btn btn-sm btn-outline-success"><i class="fa-solid fa-pen"></i></a>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus data ini?')"><?=csrf_field()?> <button name="del" value="<?=$r['id']?>" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button></form></td></tr><?php endforeach;if(!$rows)echo '<tr><td colspan=9 class="text-center text-muted py-4">Data belum ada.</td></tr>'?></tbody></table></div></div></div></div><?php foot();
