CREATE DATABASE IF NOT EXISTS db_peminjaman_alat
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_peminjaman_alat;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) NULL,
  no_hp VARCHAR(20) NULL,
  alamat TEXT NULL,
  role ENUM('admin','petugas','peminjam') NOT NULL,
  status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  deskripsi TEXT NULL,
  gambar VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE alat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_alat VARCHAR(30) NOT NULL UNIQUE,
  nama_alat VARCHAR(100) NOT NULL,
  id_kategori INT NOT NULL,
  merk VARCHAR(100) NULL,
  kondisi ENUM('baik','rusak') NOT NULL DEFAULT 'baik',
  jumlah_total INT NOT NULL DEFAULT 0,
  jumlah_tersedia INT NOT NULL DEFAULT 0,
  lokasi VARCHAR(100) NULL,
  deskripsi TEXT NULL,
  gambar VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_alat_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_peminjaman VARCHAR(30) NOT NULL UNIQUE,
  id_peminjam INT NOT NULL,
  tanggal_pengajuan DATE NOT NULL,
  tanggal_pinjam DATE NOT NULL,
  tanggal_rencana_kembali DATE NOT NULL,
  keperluan TEXT NULL,
  status ENUM('menunggu','disetujui','ditolak','dipinjam','selesai')
    NOT NULL DEFAULT 'menunggu',
  id_petugas INT NULL,
  catatan_petugas TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pinjam_user FOREIGN KEY (id_peminjam)
    REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pinjam_petugas FOREIGN KEY (id_petugas)
    REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_peminjaman INT NOT NULL,
  id_alat INT NOT NULL,
  jumlah INT NOT NULL,
  CONSTRAINT fk_detail_pinjam FOREIGN KEY (id_peminjaman)
    REFERENCES peminjaman(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_detail_alat FOREIGN KEY (id_alat)
    REFERENCES alat(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE pengembalian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_pengembalian VARCHAR(30) NOT NULL UNIQUE,
  id_peminjaman INT NOT NULL,
  tanggal_pengembalian DATE NOT NULL,
  id_petugas INT NULL,
  status ENUM('menunggu','diterima') NOT NULL DEFAULT 'menunggu',
  catatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_kembali_pinjam FOREIGN KEY (id_peminjaman)
    REFERENCES peminjaman(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_kembali_petugas FOREIGN KEY (id_petugas)
    REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_pengembalian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pengembalian INT NOT NULL,
  id_detail_peminjaman INT NOT NULL,
  jumlah_kembali INT NOT NULL,
  kondisi_alat ENUM('baik','rusak') NOT NULL DEFAULT 'baik',
  keterangan TEXT NULL,
  CONSTRAINT fk_detail_kembali FOREIGN KEY (id_pengembalian)
    REFERENCES pengembalian(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_detail_pinjam_kembali FOREIGN KEY (id_detail_peminjaman)
    REFERENCES detail_peminjaman(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE log_aktivitas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  aktivitas TEXT NOT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_log_user FOREIGN KEY (id_user)
    REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Akun demo: password awal semuanya "password".
-- Sebaiknya segera ubah password setelah login.
INSERT INTO users (nama, username, password, email, role) VALUES
('Administrator', 'admin', '$2y$10$2KSo3n/oW1ZkXQcr1UWq8Oa00ped3yxiPn45lnpKsg3K4BsHeJkwG', 'admin@example.com', 'admin'),
('Petugas Demo', 'petugas', '$2y$10$2KSo3n/oW1ZkXQcr1UWq8Oa00ped3yxiPn45lnpKsg3K4BsHeJkwG', 'petugas@example.com', 'petugas'),
('Peminjam Demo', 'peminjam', '$2y$10$2KSo3n/oW1ZkXQcr1UWq8Oa00ped3yxiPn45lnpKsg3K4BsHeJkwG', 'peminjam@example.com', 'peminjam');