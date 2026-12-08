# Aplikasi Peminjaman Alat

Sistem manajemen peminjaman alat berbasis PHP PDO + MySQL/MariaDB dengan 3 role pengguna (Admin, Petugas, Peminjam).

## Struktur Folder

```
peminjaman_alat_crud/
├── admin/          # Modul admin (CRUD user, kategori, alat, log)
├── petugas/        # Modul petugas (peminjaman, pengembalian, laporan)
├── peminjam/       # Modul peminjam (lihat alat, ajukan peminjaman)
├── auth/           # Login, logout, register
├── config/         # Koneksi database dan helper functions
├── includes/       # Header dan footer template
├── assets/         # CSS dan static files
├── database/       # File SQL untuk import
└── index.php       # Entry point (redirect by role)
```

## Cara Menjalankan (Laragon)

1. Ekstrak folder ke `C:\laragon\www\`
2. Jalankan Apache dan MySQL dari Laragon
3. Buka http://localhost/phpmyadmin
4. Import file `database/db_peminjaman_alat.sql`
5. Periksa `config/database.php`:
   - host: `localhost`
   - database: `db_peminjaman_alat`
   - user: `root`
   - password: `''`
   
   Sesuaikan jika konfigurasi MySQL berbeda.

6. Buka http://localhost/peminjaman_alat_crud/

## Akun Demo

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password |
| Petugas | petugas | password |
| Peminjam | peminjam | password |

## Fitur

### Admin
- CRUD user (tambah, edit, hapus)
- CRUD kategori alat
- CRUD alat (kode, nama, kategori, merk, kondisi, stok)
- Melihat log aktivitas sistem

### Petugas
- Menyetujui/menolak peminjaman
- Menerima pengembalian alat
- Cetak laporan peminjaman

### Peminjam
- Melihat daftar alat tersedia
- Mengajukan peminjaman alat
- Mengajukan pengembalian alat

## Catatan Teknis

- **Security**: Ubah password akun demo sebelum produksi
- **CSRF Protection**: Token CSRF aktif di semua form
- **Role-based Access**: Setiap modul dilindungi `require_role()`
- **Stok Management**: Stok dikurangi saat petugas approve peminjaman (transaksi DB)
- **Logging**: Semua aktivitas CRUD tercatat di `log_aktivitas`

## Keterbatasan Saat Ini

- Satu alat per transaksi peminjaman (alur sederhana)
- Pengembalian seluruh jumlah sekaligus (pengembalian sebagian belum ada)
- Ini starter project pembelajaran, uji validasi sebelum produksi
