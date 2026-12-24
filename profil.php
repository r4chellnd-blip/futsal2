<?php require 'layout.php';auth(['user','admin','owner']);$id=$_SESSION['u']['id'];
if($_POST){
 require_csrf();
 $nama=trim((string)($_POST['nama']??''));
 $email=filter_var(trim((string)($_POST['email']??'')),FILTER_VALIDATE_EMAIL);
 if(strlen($nama)<2||strlen($nama)>100||!$email){
  flash('Nama atau email tidak valid.','danger');
 }else{
  $f=upload('foto',$_SESSION['u']['foto']);
  try{
   q('UPDATE users SET nama=?,email=?,foto=? WHERE id=?',[$nama,$email,$f,$id]);
   if(($_POST['password']??'')!==''){
    if(strlen((string)$_POST['password'])<6)throw new Exception('Password minimal 6 karakter');
    q('UPDATE users SET password=? WHERE id=?',[password_hash((string)$_POST['password'],PASSWORD_DEFAULT),$id]);
   }
   $_SESSION['u']=q('SELECT * FROM users WHERE id=?',[$id])->fetch();
   flash('Profil diperbarui.');
  }catch(Exception $x){flash('Gagal: email sudah dipakai atau data tidak valid.','danger');}
 }
 header('Location: profil.php');exit;
}
head('Profil');$u=$_SESSION['u'];?>
<section class="profile-banner mb-4"><div class="profile-avatar-wrap"><img src="<?=img($u['foto'])?>" class="profile-avatar" alt="<?=e($u['nama'])?>"></div><div><span class="eyebrow">PLAYER PROFILE</span><h2><?=e($u['nama'])?></h2><p><?=e($u['email'])?></p></div></section>
<div class="card p-4 profile-card"><form method="post" enctype="multipart/form-data"><?=csrf_field()?><div class="row g-3"><div class="col-md-6"><label class="small">Foto profil</label><input type="file" name="foto" accept="image/*" class="form-control"></div><div class="col-md-6"><label class="small">Nama</label><input name="nama" value="<?=e($u['nama'])?>" class="form-control" required></div><div class="col-md-6"><label class="small">Email</label><input type="email" name="email" value="<?=e($u['email'])?>" class="form-control" required></div><div class="col-md-6"><label class="small">Password baru</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti"></div><div class="col-12"><button class="btn btn-g"><i class="fa-solid fa-floppy-disk me-2"></i>Simpan perubahan</button></div></div></form></div><?php foot();
