-- Migration: Tambah kolom status pada tabel peminjaman jika belum ada
ALTER TABLE peminjaman ADD COLUMN IF NOT EXISTS status ENUM('menunggu','disetujui','ditolak','dipinjam','selesai') NOT NULL DEFAULT 'menunggu';
