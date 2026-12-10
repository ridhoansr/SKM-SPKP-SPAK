<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class BuatMasterKomponenPenilaian extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'jenis_survei_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'nama_komponen' => ['type' => 'VARCHAR', 'constraint' => 150],
            'urutan' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'aktif' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'dibuat_pada' => ['type' => 'DATETIME', 'null' => true],
            'diubah_pada' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['jenis_survei_id', 'aktif']);
        $this->forge->addUniqueKey(['jenis_survei_id', 'nama_komponen'], 'uq_komponen_jenis_nama');
        $this->forge->createTable('komponen_penilaian', true);

        $this->forge->addColumn('pertanyaan', [
            'komponen_penilaian_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true, 'after' => 'versi_instrumen_id'],
            'nama_komponen_snapshot' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'komponen_penilaian_id'],
        ]);
        $this->db->query('ALTER TABLE pertanyaan ADD CONSTRAINT fk_pertanyaan_komponen_penilaian FOREIGN KEY (komponen_penilaian_id) REFERENCES komponen_penilaian (id) ON DELETE RESTRICT ON UPDATE CASCADE');
    }

    public function down()
    {
        $terpakai = (int) $this->db->table('pertanyaan')
            ->where('komponen_penilaian_id IS NOT NULL', null, false)
            ->countAllResults();

        if ($terpakai > 0) {
            throw new RuntimeException('Rollback ditolak: komponen sudah digunakan oleh pertanyaan.');
        }

        $this->db->query('ALTER TABLE pertanyaan DROP FOREIGN KEY fk_pertanyaan_komponen_penilaian');
        $this->forge->dropColumn('pertanyaan', ['komponen_penilaian_id', 'nama_komponen_snapshot']);
        $this->forge->dropTable('komponen_penilaian', true);
    }
}
