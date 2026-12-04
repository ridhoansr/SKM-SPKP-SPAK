-- SQL pendukung Modul Kuesioner.
-- Backup database sebelum eksekusi. Tidak menghapus tabel maupun data yang ada.
-- Pastikan empat tabel yang telah dibuat tetap digunakan.
INSERT INTO jenis_survei (kode,nama,aktif,urutan)
SELECT 'SKM','Survei Kepuasan Masyarakat',1,1 WHERE NOT EXISTS(SELECT 1 FROM jenis_survei WHERE kode='SKM');
INSERT INTO jenis_survei (kode,nama,aktif,urutan)
SELECT 'SPKP','Survei Persepsi Kualitas Pelayanan',1,2 WHERE NOT EXISTS(SELECT 1 FROM jenis_survei WHERE kode='SPKP');
INSERT INTO jenis_survei (kode,nama,aktif,urutan)
SELECT 'SPAK','Survei Persepsi Anti Korupsi',1,3 WHERE NOT EXISTS(SELECT 1 FROM jenis_survei WHERE kode='SPAK');

-- Jenis jawaban: pilihan kustom atau teks/uraian bebas.
ALTER TABLE pertanyaan
ADD COLUMN IF NOT EXISTS tipe_jawaban VARCHAR(20) NOT NULL DEFAULT 'pilihan'
AFTER teks_pertanyaan;
