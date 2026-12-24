<?php // Jalankan SEKALI: /futsal/setup.php lalu HAPUS file ini
require 'config.php';
q("INSERT INTO users(nama,email,password,role,is_active) VALUES('Owner','owner@futsal.test',?,'owner',1) ON DUPLICATE KEY UPDATE nama=VALUES(nama),password=VALUES(password),role='owner',is_active=1",[password_hash('owner123',PASSWORD_DEFAULT)]);
q("INSERT IGNORE INTO users(nama,email,password,role,is_active) VALUES('Administrator','admin@futsal.test',?,'admin',1),('Demo User','user@futsal.test',?,'user',1)",[password_hash('admin123',PASSWORD_DEFAULT),password_hash('user123',PASSWORD_DEFAULT)]);
echo 'Selesai. Owner: owner@futsal.test / owner123 — Admin: admin@futsal.test / admin123 — User: user@futsal.test / user123. Segera ubah password dan hapus setup.php!';
