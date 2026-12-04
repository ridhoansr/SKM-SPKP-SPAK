# Fondasi Aplikasi SKM, SPKP, dan SPAK

## Komponen pada tahap ini
- Konfigurasi koneksi database utama Survei dan koneksi terpisah SIMAPAN.
- Autentikasi ADMIN/USER menggunakan `password_verify()`.
- Filter autentikasi, CSRF global, dan rute eksplisit (Auto Route dinonaktifkan).
- Form masuk berbasis AJAX dengan respons JSON.
- Pencatatan aktivitas login dan logout.
- Beranda awal dan endpoint pemeriksaan koneksi database.

## Persiapan penerapan
1. Buat backup source aplikasi sebelum menerapkan perubahan.
2. Salin file/folder pada commit ini ke project CI4 dengan mempertahankan file lain yang tidak termasuk perubahan.
3. Salin `.env.contoh` menjadi `.env`, lalu isi hostname, nama database, username, dan password yang benar. Jangan pernah mengunggah file `.env` berisi rahasia.
4. Pastikan database utama bernama persis `db_survei-dpmptsp`, sesuai rancangan skema yang telah disiapkan.
5. Pastikan ekstensi PHP `mysqli`, `intl`, dan `mbstring` tersedia. Verifikasi juga versi PHP 8.5 dan kompatibilitas dependensi Composer pada server target sebelum deployment.
6. Siapkan akun ADMIN melalui proses seed/SQL terkontrol dengan kata sandi yang di-hash menggunakan `password_hash()`. Belum ada akun bawaan.
7. Jalankan `php spark routes` untuk memeriksa rute dan `php spark test` bila dependensi pengujian tersedia.

## Catatan keamanan dan batas tahap
- Koneksi SIMAPAN pada tahap ini hanya diperiksa dengan `SELECT 1`; belum membaca atau mengubah data permohonan.
- Gunakan akun database SIMAPAN dengan hak minimum. Jangan menggunakan akun database dengan hak penuh.
- Tabel lama `skm_data_skm` belum disentuh. Pemetaan primary key, duplikasi `resi`, dan makna flag harus diverifikasi sebelum integrasi.
- Pastikan situs menggunakan HTTPS di hosting produksi.
- Aset Bootstrap dan AdminLTE pada view masih menggunakan CDN; evaluasi kebijakan jaringan dan siapkan aset lokal bila diperlukan.
- Pengujian yang sudah dilakukan pada paket kerja: pemeriksaan sintaks PHP dengan `php -l` pada seluruh file PHP fondasi. Pengujian runtime CI4, koneksi database, browser, dan integrasi SIMAPAN belum dilakukan.
- Jangan mengimpor skema SQL ke database produksi sebelum versi MySQL/MariaDB target dan kompatibilitas DDL diverifikasi.
