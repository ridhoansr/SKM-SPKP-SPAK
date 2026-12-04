-- SQL Modul Master SKM, SPKP, dan SPAK
-- Backup database sebelum eksekusi. CREATE TABLE IF NOT EXISTS tidak menimpa tabel/data yang sudah ada.
-- Standar kolom yang digunakan controller: id, nama, aktif. Untuk Sektor: tambahan id_bidang.

CREATE TABLE IF NOT EXISTS master_gender (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_master_gender_nama(nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS master_pekerjaan (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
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
 id INT UNSIGNED NOT NULL AUTO_INCREMENT, id_bidang INT UNSIGNED NOT NULL, nama VARCHAR(150) NOT NULL, aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 PRIMARY KEY(id), UNIQUE KEY uq_master_sektor_bidang_nama(id_bidang,nama), KEY idx_master_sektor_bidang(id_bidang),
 CONSTRAINT fk_master_sektor_bidang FOREIGN KEY(id_bidang) REFERENCES master_bidang(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Status Responden mengikuti ID lama. Aman dijalankan ulang tanpa duplikasi.
INSERT IGNORE INTO master_status_responden(id,nama,aktif) VALUES (1,'Pemohon',1),(2,'Pengurus Izin',1);

-- Gender, Pekerjaan, Pendidikan tidak di-seed ulang karena datanya sudah tersedia.
-- Bidang dan Sektor sengaja kosong agar diisi Admin melalui aplikasi.
