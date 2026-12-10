<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/**
 * Menyelaraskan struktur jawaban agar pertanyaan mendukung pilihan dan uraian.
 * Migrasi ini hanya menambah/mengubah kolom; tidak menghapus tabel atau data.
 */
class TambahDukunganJawabanTeks extends Migration
{
    public function up()
    {
        // Default "pilihan" menjaga kompatibilitas seluruh pertanyaan yang sudah ada.
        $this->db->query(
            "ALTER TABLE `pertanyaan`
             ADD COLUMN `tipe_jawaban` VARCHAR(20) NOT NULL DEFAULT 'pilihan'
             AFTER `teks_pertanyaan`"
        );

        // Kolom pilihan dan snapshot bobot dibuat nullable agar jawaban uraian
        // tidak perlu menyimpan pilihan maupun bobot buatan.
        $this->db->query(
            "ALTER TABLE `jawaban`
             MODIFY `pilihan_jawaban_id` BIGINT UNSIGNED NULL,
             MODIFY `teks_pilihan_snapshot` VARCHAR(500) NULL,
             MODIFY `bobot_snapshot` DECIMAL(10,3) NULL,
             ADD COLUMN `jawaban_teks` TEXT NULL AFTER `bobot_snapshot`"
        );
    }

    public function down()
    {
        // Jangan menghilangkan data uraian jika migrasi dibatalkan.
        $adaJawabanTeks = (int) $this->db->table('jawaban')
            ->where('jawaban_teks IS NOT NULL', null, false)
            ->countAllResults();

        if ($adaJawabanTeks > 0) {
            throw new RuntimeException(
                'Rollback ditolak: tabel jawaban sudah berisi jawaban teks. Data tersebut harus dipertahankan.'
            );
        }

        $this->db->query(
            "ALTER TABLE `jawaban`
             DROP COLUMN `jawaban_teks`,
             MODIFY `pilihan_jawaban_id` BIGINT UNSIGNED NOT NULL,
             MODIFY `teks_pilihan_snapshot` VARCHAR(500) NOT NULL,
             MODIFY `bobot_snapshot` DECIMAL(10,3) NOT NULL"
        );

        $this->db->query(
            "ALTER TABLE `pertanyaan` DROP COLUMN `tipe_jawaban`"
        );
    }
}
