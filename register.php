<?php require 'layout.php';$err='';
if($_POST){require_csrf();$nama=trim((string)($_POST['nama']??''));$email=filter_var(trim((string)($_POST['email']??'')),FILTER_VALIDATE_EMAIL);$password=(string)($_POST['password']??'');
 if(strlen($nama)<2||strlen($nama)>100||!$email)$err='Nama atau email tidak valid.';
 elseif(strlen($password)<6)$err='Password minimal 6 karakter.';
 elseif(q('SELECT id FROM users WHERE email=?',[$email])->fetch())$err='Email sudah terdaftar.';
 else{q("INSERT INTO users(nama,email,password,role,is_active) VALUES(?,?,?, 'user',1)",[$nama,$email,password_hash($password,PASSWORD_DEFAULT)]);flash('Akun dibuat, silakan masuk.');header('Location: login.php');exit;}}
top('Daftar');?>
<div class="auth"><div class="card"><img src="<?=BASE?>assets/raoton-futsal-logo.png" alt="Raoton Futsal" class="auth-logo"><h3 class="fw-bold text-center">Buat akun</h3><?php if($err)echo "<div class='alert alert-danger'>$err</div>"?>
<form method="post"><?=csrf_field()?> <input name="nama" class="form-control mb-3" placeholder="Nama lengkap" required><input name="email" type="email" class="form-control mb-3" placeholder="Email" required><input name="password" type="password" class="form-control mb-3" placeholder="Password (min. 6 karakter)" required>
<button class="btn btn-g w-100 py-2">Daftar</button></form><p class="text-center small mt-3 mb-0"><a href="login.php">Sudah punya akun?</a></p></div></div><?php bot();
