<?php require 'layout.php';
$kontak=business_setting('kontak','owner');
top('Lupa Password');?>
<div class="auth"><div class="card"><img src="<?=BASE?>assets/raoton-futsal-logo.png" alt="Raoton Futsal" class="auth-logo"><h3 class="fw-bold text-center">Pemulihan password</h3><div class="alert alert-info">Untuk keamanan, reset password hanya dilakukan owner/admin sesuai hak akses. Hubungi kontak: <strong><?=e($kontak)?></strong>.</div><p class="text-center small mt-3 mb-0"><a href="login.php">Kembali ke login</a></p></div></div><?php bot();
