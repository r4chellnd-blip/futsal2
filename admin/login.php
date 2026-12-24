<?php
require '../layout.php';
if(!empty($_SESSION['u'])){
 if(($_SESSION['u']['role']??'')==='admin'){header('Location: '.BASE.'admin/index.php');exit;}
 auth('admin');
}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_csrf();
 $email=filter_var(trim((string)($_POST['email']??'')),FILTER_VALIDATE_EMAIL);
 $password=(string)($_POST['password']??'');
 $account=$email?q("SELECT * FROM users WHERE email=? AND role='admin'",[$email])->fetch():null;
 if($account&&password_verify($password,$account['password'])){
  if((int)$account['is_active']!==1)$err='Akun admin nonaktif. Hubungi owner.';
  else{
   session_regenerate_id(true);
   $_SESSION['u']=$account;
   header('Location: '.BASE.'admin/index.php');exit;
  }
 }else $err='Email atau password admin salah.';
}
top('Login Admin','role-admin');?>
<div class="auth"><div class="card">
 <img src="<?=BASE?>assets/raoton-futsal-logo.png" alt="Raoton Futsal" class="auth-logo">
 <h3 class="fw-bold text-center mb-1">Admin Portal</h3>
 <p class="text-center text-muted">Masuk untuk mengelola operasional</p>
 <?php if($err):?><div class="alert alert-danger"><?=e($err)?></div><?php endif?>
 <form method="post"><?=csrf_field()?>
  <label class="form-label">Email admin</label><input name="email" type="email" class="form-control mb-3" autocomplete="username" required>
  <label class="form-label">Password</label><input name="password" type="password" class="form-control mb-3" autocomplete="current-password" required>
  <button class="btn btn-g w-100 py-2">Masuk sebagai Admin</button>
 </form>
</div></div><?php bot();
