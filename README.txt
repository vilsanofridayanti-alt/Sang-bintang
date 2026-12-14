SANG BINTANG ONLINE
UJI LOKAL:
1. Ekstrak folder ke C:\xampp\htdocs\sang_bintang_online
2. Jalankan Apache dan MySQL di XAMPP.
3. Import database.sql melalui http://localhost/phpmyadmin
4. Periksa config.php (default root, password kosong).
5. Buka http://localhost/sang_bintang_online/setup.php
6. Login: http://localhost/sang_bintang_online/login.php
   Username: pemilik | Password awal: GantiAdmin123!
7. Segera ubah password melalui menu Ubah Password dan hapus setup.php.

PUBLIKASI ONLINE:
1. Siapkan hosting PHP 8.1+ dan MySQL/MariaDB serta domain.
2. Buat database + user di panel hosting, import database.sql.
3. Upload isi folder ke document root/domain.
4. Ubah DB_HOST, DB_NAME, DB_USER, DB_PASS pada config.php sesuai hosting.
5. Aktifkan HTTPS/SSL, jalankan setup.php satu kali, lalu hapus file setup.php.
6. Login, ubah password, buat akun karyawan, uji dari perangkat berbeda.
7. Aktifkan backup database otomatis.

Pemilik: semua menu dan pengelolaan akun. Karyawan: operasional penjualan, stok, pelanggan, pengeluaran, ubah password.
Versi ini mengonversi fitur inti C. Penjualan satu produk per nota. Belum ada edit/hapus, ekspor Excel, audit log rinci, multi-item cart, atau pencatatan gaji sebagai beban otomatis. Kas merupakan estimasi sederhana; verifikasi rumus akuntansi sebelum operasional nyata.
