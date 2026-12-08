APLIKASI PEMINJAMAN ALAT - PHP PDO + MySQL/MariaDB

CARA MENJALANKAN (Laragon):
1. Ekstrak folder peminjaman_alat ke C:\laragon\www\
2. Jalankan Apache dan MySQL dari Laragon.
3. Buka http://localhost/phpmyadmin
4. Import file database/db_peminjaman_alat.sql
5. Periksa config/database.php:
   host=localhost, db=db_peminjaman_alat, user=root, pass=''
   Sesuaikan jika konfigurasi MySQL kamu berbeda.
6. Buka http://localhost/peminjaman_alat/

AKUN DEMO:
- admin / password
- petugas / password
- peminjam / password

FITUR:
- Login dan logout tiga role.
- Admin: CRUD user, kategori, alat; melihat log aktivitas.
- Petugas: menyetujui/menolak peminjaman, menerima pengembalian, laporan cetak.
- Peminjam: melihat alat, mengajukan peminjaman, mengajukan pengembalian.

CATATAN:
- Ubah password akun demo sebelum aplikasi digunakan sungguhan.
- Ini starter project pembelajaran. Uji alur transaksi dan validasi sebelum dipakai produksi.
- Modul pengajuan saat ini dibuat satu jenis alat per transaksi agar alurnya mudah dipahami.
- Stok diperiksa dan dikurangi saat petugas menyetujui peminjaman menggunakan transaksi database.
- Pengembalian saat ini menerima seluruh jumlah item dalam satu transaksi. Pengembalian sebagian belum diterapkan.
