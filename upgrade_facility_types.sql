ALTER TABLE fasilitas
MODIFY jenis ENUM(
  'musholla',
  'parkir_motor',
  'parkir_mobil',
  'ruang_ganti',
  'cafe_resto',
  'toilet',
  'tribun_penonton'
) NOT NULL;
