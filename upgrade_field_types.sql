ALTER TABLE lapangan
ADD COLUMN jenis ENUM('semen','sintetis') NOT NULL DEFAULT 'sintetis';

UPDATE lapangan
SET jenis=CASE
  WHEN LOWER(nama) LIKE '%sintet%' THEN 'sintetis'
  ELSE 'semen'
END;

UPDATE lapangan
SET nama='Lapangan Semen'
WHERE LOWER(nama) LIKE '%vinyl%';

UPDATE lapangan
SET nama=CONCAT('Lapangan Semen ',id)
WHERE LOWER(nama) LIKE '%indoor%';

UPDATE lapangan
SET nama=CONCAT('Lapangan Semen ',id)
WHERE LOWER(nama) LIKE '%interlock%';
