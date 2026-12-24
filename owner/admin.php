<?php
require '../layout.php';
auth('owner');
if ($_POST) {
    require_csrf();
    $action=(string)($_POST['action']??'');
    $id=(int)($_POST['id']??0);
    if ($action==='toggle'&&$id) {
        q("UPDATE users SET is_active=IF(is_active=1,0,1) WHERE id=? AND role='admin'",[$id]);
        log_activity('admin_account_toggled','Admin #'.$id);
        flash('Status akun admin diperbarui.');
    } elseif (in_array($action,['create','update'],true)) {
        $name=trim((string)($_POST['nama']??''));
        $email=filter_var(trim((string)($_POST['email']??'')),FILTER_VALIDATE_EMAIL);
        $password=(string)($_POST['password']??'');
        if (strlen($name)<2||strlen($name)>100||!$email||strlen((string)$email)>100||($action==='create'&&strlen($password)<8)||($password!==''&&strlen($password)<8)) {
            flash('Nama, email, atau password tidak valid. Password minimal 8 karakter.','danger');
        } else {
            try {
                if ($action==='create') q("INSERT INTO users(nama,email,password,role,is_active) VALUES(?,?,?,'admin',1)",[$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
                else {
                    q("UPDATE users SET nama=?,email=? WHERE id=? AND role='admin'",[$name,$email,$id]);
                    if ($password!=='') q("UPDATE users SET password=? WHERE id=? AND role='admin'",[password_hash($password,PASSWORD_DEFAULT),$id]);
                }
                log_activity('admin_account_saved',$action==='create'?'Akun admin baru dibuat':'Admin #'.$id.' diperbarui');
                flash('Akun admin disimpan.');
            } catch (PDOException $error) {
                error_log($error->getMessage());
                flash('Email sudah digunakan atau akun gagal disimpan.','danger');
            }
        }
    } else flash('Aksi tidak valid.','danger');
    header('Location: admin.php');exit;
}
$editId=(int)($_GET['edit']??0);
$editing=$editId?q("SELECT id,nama,email FROM users WHERE id=? AND role='admin'",[$editId])->fetch():null;
$admins=q("SELECT id,nama,email,is_active,created_at FROM users WHERE role='admin' ORDER BY id")->fetchAll();
head('Kelola Admin');?>
<div class="row g-3"><div class="col-lg-4"><div class="card p-3"><h5 class="fw-bold"><?=$editing?'Edit Admin':'Tambah Admin'?></h5><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="<?=$editing?'update':'create'?>"><input type="hidden" name="id" value="<?=$editing['id']??0?>"><label class="form-label">Nama</label><input name="nama" maxlength="100" value="<?=e($editing['nama']??'')?>" class="form-control mb-2" required><label class="form-label">Email</label><input type="email" name="email" value="<?=e($editing['email']??'')?>" class="form-control mb-2" required><label class="form-label">Password <?=$editing?'(kosongkan untuk tetap)':''?></label><input type="password" name="password" minlength="8" class="form-control mb-3" <?=$editing?'':'required'?>><button class="btn btn-g">Simpan</button><?php if($editing):?> <a href="admin.php" class="btn btn-outline-secondary">Batal</a><?php endif?></form></div></div>
<div class="col-lg-8"><div class="card"><div class="table-responsive"><table class="table align-middle m-0"><thead><tr><th>Nama</th><th>Email</th><th>Status</th><th>Terdaftar</th><th>Aksi</th></tr></thead><tbody><?php foreach($admins as $admin):?><tr><td><?=e($admin['nama'])?></td><td><?=e($admin['email'])?></td><td><?=$admin['is_active']?'Aktif':'Nonaktif'?></td><td><?=date('d/m/Y',strtotime($admin['created_at']))?></td><td class="text-nowrap"><a href="admin.php?edit=<?=$admin['id']?>" class="btn btn-sm btn-outline-success">Edit</a><form method="post" class="d-inline"><?=csrf_field()?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=$admin['id']?>"><button class="btn btn-sm <?=$admin['is_active']?'btn-outline-danger':'btn-outline-success'?>"><?=$admin['is_active']?'Nonaktifkan':'Aktifkan'?></button></form></td></tr><?php endforeach;if(!$admins)echo '<tr><td colspan=5 class="text-center text-muted py-4">Belum ada admin.</td></tr>'?></tbody></table></div></div></div></div><?php foot();
