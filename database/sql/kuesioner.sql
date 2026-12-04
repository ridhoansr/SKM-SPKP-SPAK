-- SQL pendukung Modul Kuesioner.
-- Jalankan setelah backup database. Script tidak menghapus tabel atau data.
-- Struktur jenis_survei pada aplikasi menggunakan kolom: jenis_survei_id, kode, nama, aktif.
-- Kolom urutan TIDAK digunakan karena tidak tersedia pada tabel database saat ini.

INSERT INTO jenis_survei (kode,nama,aktif)
SELECT 'SKM','Survei Kepuasan Masyarakat',1
WHERE NOT EXISTS (SELECT 1 FROM jenis_survei WHERE kode='SKM');

INSERT INTO jenis_survei (kode,nama,aktif)
SELECT 'SPKP','Survei Persepsi Kualitas Pelayanan',1
WHERE NOT EXISTS (SELECT 1 FROM jenis_survei WHERE kode='SPKP');

INSERT INTO jenis_survei (kode,nama,aktif)
SELECT 'SPAK','Survei Persepsi Anti Korupsi',1
WHERE NOT EXISTS (SELECT 1 FROM jenis_survei WHERE kode='SPAK');

-- Jenis jawaban: pilihan kustom atau teks/uraian bebas.
-- Jalankan bagian ALTER TABLE ini hanya jika kolom tipe_jawaban belum ada.
ALTER TABLE pertanyaan
ADD COLUMN tipe_jawaban VARCHAR(20) NOT NULL DEFAULT 'pilihan'
AFTER teks_pertanyaan;
