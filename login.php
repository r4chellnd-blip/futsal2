<?php require 'layout.php';$err='';
if($_POST){
 require_csrf();
 $email=filter_var(trim((string)($_POST['email']??'')),FILTER_VALIDATE_EMAIL);
 $password=(string)($_POST['password']??'');
 $r=$email?q('SELECT * FROM users WHERE email=?',[$email])->fetch():null;
 if($r&&password_verify($password,$r['password'])){
   if(isset($r['is_active'])&&(int)$r['is_active']!==1){$err='Akun Anda nonaktif. Hubungi owner.';}
   elseif($r['role']!=='user'){$err='Portal ini khusus pelanggan. Gunakan portal staf yang sesuai.';}
   else{
     session_regenerate_id(true);
     $_SESSION['u']=$r;
     header('Location: '.BASE.'index.php');exit;
   }
 }else{$err='Email atau password salah.';}
}
top('Masuk','');?>
<div class="auth"><div class="card"><img src="<?=BASE?>assets/raoton-futsal-logo.png" alt="Raoton Futsal" class="auth-logo"><h3 class="fw-bold text-center mb-1">Raoton Futsal</h3><p class="text-center text-muted">Masuk untuk memesan lapangan</p>
<?php if($err)echo "<div class='alert alert-danger'>".e($err)."</div>"?>
<form method="post"><?=csrf_field()?> <input name="email" type="email" class="form-control mb-3" placeholder="Email" required><input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
<button class="btn btn-g w-100 py-2">Masuk</button></form><div class="d-flex justify-content-between mt-3 small"><a href="forgot.php">Lupa password?</a><a href="register.php">Daftar akun</a></div></div></div><?php bot();
