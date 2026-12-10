-- Migration: Tambah kolom status pada tabel peminjaman jika belum ada
ALTER TABLE peminjaman ADD COLUMN IF NOT EXISTS status ENUM('menunggu','disetujui','ditolak','dipinjam','selesai') NOT NULL DEFAULT 'menunggu';
-- Versi MySQL/MariaDB yang lama tidak mendukung "ADD COLUMN IF NOT EXISTS".
USE db_peminjaman_alat;

SET @sql_status = (
  SELECT IF(
    COUNT(*) = 0,
    "ALTER TABLE peminjaman ADD COLUMN status ENUM('menunggu','disetujui','ditolak','dipinjam','selesai') NOT NULL DEFAULT 'menunggu'",
    'SELECT 1'
  )
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = 'db_peminjaman_alat'
    AND TABLE_NAME = 'peminjaman'
    AND COLUMN_NAME = 'status'
);

PREPARE migration_status FROM @sql_status;
EXECUTE migration_status;
DEALLOCATE PREPARE migration_status;
