-- Migration: Ubah kondisi dari 3 nilai ke 2 nilai (baik, rusak)
-- Jalankan di phpMyAdmin atau MySQL client sebelum menggunakan schema.sql baru

USE db_peminjaman_alat;

-- Update data lama: gabung 'rusak ringan' dan 'rusak berat' jadi 'rusak'
UPDATE alat SET kondisi='rusak' WHERE kondisi IN ('rusak ringan','rusak berat');
UPDATE detail_pengembalian SET kondisi_alat='rusak' WHERE kondisi_alat IN ('rusak ringan','rusak berat');

-- Ubah struktur ENUM
ALTER TABLE alat MODIFY kondisi ENUM('baik','rusak') NOT NULL DEFAULT 'baik';
ALTER TABLE detail_pengembalian MODIFY kondisi_alat ENUM('baik','rusak') NOT NULL DEFAULT 'baik';
