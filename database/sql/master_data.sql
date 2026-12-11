-- SQL Modul Master SKM, SPKP, dan SPAK
-- Backup database sebelum eksekusi. CREATE TABLE IF NOT EXISTS tidak menimpa tabel/data yang sudah ada.
-- Struktur diselaraskan dengan database aktual: id, nama, aktif, dibuat_pada, diperbarui_pada. Sektor memakai bidang_id.

-- Master umur sengaja tidak diisi otomatis; Admin mengelola pilihan melalui aplikasi.
CREATE TABLE IF NOT EXISTS master_umur (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT,
 nama VARCHAR(150) NOT NULL,
 urutan INT UNSIGNED NOT NULL DEFAULT 1,
 aktif TINYINT(1) NOT NULL DEFAULT 1,
 dibuat_pada DATETIME NULL,
 diperbarui_pada DATETIME NULL,
 PRIMARY KEY(id),
 UNIQUE KEY uq_master_umur_nama(nama),
 KEY idx_master_umur_aktif_urutan(aktif,urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kolom umur responden ditambahkan melalui migration:
-- 2026-12-11-000001_TambahMasterUmurResponden.php
-- umur_id dan umur_snapshot bersifat nullable agar data lama tetap aman.

CREATE TABLE IF NOT EXISTS master_gender (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, diperbarui_pada DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_master_gender_nama(nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS master_pekerjaan (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, diperbarui_pada DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_master_pekerjaan_nama(nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS master_pendidikan (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_master_pendidikan_nama(nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS master_status_responden (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_master_status_responden_nama(nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS master_bidang (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_master_bidang_nama(nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS master_sektor (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, bidang_id BIGINT UNSIGNED NOT NULL, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_master_sektor_bidang_nama(bidang_id,nama), KEY idx_master_sektor_bidang(bidang_id),
 CONSTRAINT fk_master_sektor_bidang FOREIGN KEY(bidang_id) REFERENCES master_bidang(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Status Responden mengikuti ID lama. Aman dijalankan ulang tanpa duplikasi.
INSERT IGNORE INTO master_status_responden(id,nama,aktif) VALUES (1,'Pemohon',1),(2,'Pengurus Izin',1);

-- Gender, Pekerjaan, Pendidikan tidak di-seed ulang karena datanya sudah tersedia.
-- Bidang dan Sektor sengaja kosong agar diisi Admin melalui aplikasi.
