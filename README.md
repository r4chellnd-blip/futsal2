# Raoton Futsal Booking

## Menjalankan di XAMPP

1. Letakkan folder `futsal` di `C:\xampp\htdocs\futsal`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Untuk instalasi baru, impor `database.sql` melalui phpMyAdmin. Jangan impor file ini ke database berisi data.
4. Untuk database lama `futsal_booking`, buat backup terlebih dahulu lalu jalankan **sekali** `upgrade_roles_owner_cash_surfaces.sql` melalui phpMyAdmin. Migrasi mempertahankan data, menambahkan role owner, status pembayaran tunai dan log aktivitas, serta menandai satu lapangan Semen (Vinyl) dan satu Sintetis sebagai aktif. Record Interlock tetap tersimpan nonaktif.
5. Periksa host, nama database, dan kredensial MySQL di `config.php` bila berbeda dari konfigurasi XAMPP standar.
6. Buka `http://localhost/futsal/setup.php` dari browser lokal. Salin password owner yang ditampilkan, login menggunakan `owner@futsal.test`, buat akun admin dari menu **Kelola Admin**, lalu segera ubah password owner.
7. Hapus atau blokir `setup.php` setelah akun owner dibuat.
8. Buka `http://localhost/futsal/`.

Untuk instalasi baru, akun owner juga dibuat menggunakan `setup.php` setelah impor database.

## Login Admin dan Owner

Setelah Apache dan MySQL aktif, buka portal sesuai peran:

- Admin: `http://localhost/futsal/admin/login.php`
- Owner: `http://localhost/futsal/owner/login.php`

Port Apache XAMPP default (80) tidak perlu ditulis di URL. Jika Apache dikonfigurasi memakai port 8080, gunakan `http://localhost:8080/futsal/...`.

Masuk dengan akun Admin atau Owner yang sudah aktif. Akun Admin dibuat oleh Owner melalui menu **Kelola Admin**. Portal login umum (`login.php`) digunakan pelanggan; untuk berpindah peran, logout terlebih dahulu.

## Alur peran

- **Visitor:** halaman utama, fasilitas, harga, jadwal publik, registrasi, dan login. Booking mewajibkan login.
- **User:** profil, booking Semen/Sintetis, jadwal, pembatalan booking berstatus menunggu, riwayat, dan status pembayaran tunai.
- **Admin:** dashboard operasional, booking, pelanggan (baca saja), harga lapangan, fasilitas, serta verifikasi pembayaran.
- **Owner:** ringkasan bisnis, pendapatan berdasarkan waktu verifikasi lunas, transaksi, aktivitas admin, pengaturan usaha, dan akun admin.

Booking yang berstatus menunggu atau disetujui menahan slot. Sistem mengunci record lapangan selama pengecekan dan pembuatan booking agar dua permintaan bersamaan tidak mengambil slot yang sama.

Pembayaran dilakukan di lokasi. Admin mengonfirmasi status lunas pada panel booking/pembayaran; pelanggan tidak dapat mengubah status pembayaran.

Pemulihan password melalui email belum diaktifkan karena project belum memiliki konfigurasi SMTP. Untuk menghindari reset akun tanpa verifikasi email, halaman lupa password mengarahkan pengguna menghubungi owner. Owner dapat mereset password pelanggan dari halaman Transaksi, mengubah password admin dari Kelola Admin, dan mengganti passwordnya sendiri dari Pengaturan Bisnis.

## Verifikasi manual

1. Sebagai visitor, buka `jadwal.php` dan `fasilitas.php`; pastikan halaman dapat dilihat tanpa login dan tombol booking meminta login.
2. Daftar dan masuk sebagai user; buat booking, cek riwayat/status, lalu coba batalkan booking yang masih menunggu.
3. Masuk sebagai admin; konfirmasi booking, tandai pembayaran lunas, dan cek dashboard/laporan.
4. Masuk sebagai owner; cek transaksi/laporan, ubah pengaturan, tambah admin, nonaktifkan akun admin, lalu pastikan akun yang dinonaktifkan tidak dapat masuk.
