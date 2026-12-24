USE futsal_booking;

ALTER TABLE users MODIFY role ENUM('visitor','user','admin','owner') NOT NULL DEFAULT 'user';
ALTER TABLE users ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE lapangan ADD COLUMN aktif TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE lapangan ADD COLUMN jenis VARCHAR(50) NOT NULL DEFAULT 'sintetis';
UPDATE lapangan SET aktif=0;
UPDATE lapangan SET nama='Lapangan Sintetis',jenis='sintetis',aktif=1
  WHERE LOWER(nama) LIKE '%sintet%' OR LOWER(jenis) LIKE '%sintet%'
  ORDER BY id LIMIT 1;
UPDATE lapangan SET nama='Lapangan Semen',jenis='semen',aktif=1
  WHERE (LOWER(nama) LIKE '%vinyl%' OR LOWER(jenis) LIKE '%vinyl%' OR LOWER(nama) LIKE '%interlock%' OR LOWER(jenis) LIKE '%interlock%')
    AND aktif=0
  ORDER BY CASE WHEN LOWER(nama) LIKE '%vinyl%' OR LOWER(jenis) LIKE '%vinyl%' THEN 0 ELSE 1 END,id
  LIMIT 1;
ALTER TABLE pembayaran MODIFY bukti VARCHAR(255) NULL;
ALTER TABLE pembayaran ADD COLUMN paid_at TIMESTAMP NULL DEFAULT NULL;
UPDATE pembayaran SET paid_at=created_at WHERE status='Lunas';
ALTER TABLE booking MODIFY status ENUM('Pending','Disetujui','Selesai','Ditolak','Dibatalkan') NOT NULL DEFAULT 'Pending';
ALTER TABLE lapangan MODIFY jenis VARCHAR(50) NOT NULL DEFAULT 'sintetis';
UPDATE users SET reset_token=NULL;

CREATE TABLE activity_logs(
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(100) NOT NULL,
  detail VARCHAR(500) NOT NULL DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX activity_created (created_at),
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE business_settings(
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT NOT NULL
) ENGINE=InnoDB;
