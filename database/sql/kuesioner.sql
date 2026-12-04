-- SQL pendukung Modul Kuesioner SKM, SPKP, dan SPAK.
-- Struktur tabel mengikuti database db_survei-dpmptsp yang sudah ada.
-- Tidak menambah kolom, tidak menghapus tabel, dan tidak mengubah data yang sudah tersedia.

-- Tambahkan jenis survei hanya jika belum ada.
INSERT INTO jenis_survei (kode, nama, aktif)
SELECT 'SKM', 'Survei Kepuasan Masyarakat', 0
WHERE NOT EXISTS (SELECT 1 FROM jenis_survei WHERE kode = 'SKM');

INSERT INTO jenis_survei (kode, nama, aktif)
SELECT 'SPKP', 'Survei Persepsi Kualitas Pelayanan', 0
WHERE NOT EXISTS (SELECT 1 FROM jenis_survei WHERE kode = 'SPKP');

INSERT INTO jenis_survei (kode, nama, aktif)
SELECT 'SPAK', 'Survei Persepsi Anti Korupsi', 0
WHERE NOT EXISTS (SELECT 1 FROM jenis_survei WHERE kode = 'SPAK');

-- Kolom tipe_jawaban sudah tersedia pada tabel pertanyaan.
-- Primary key yang digunakan: jenis_survei.id, versi_instrumen.id,
-- pertanyaan.id, dan pilihan_jawaban.id.
-- Status versi: DRAF, AKTIF, NONAKTIF.
