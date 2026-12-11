<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/**
 * Menambahkan master umur responden tanpa mengisi pilihan awal.
 * Data responden lama tetap aman karena kolom umur bersifat nullable.
 */
class TambahMasterUmurResponden extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('master_umur')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'nama' => ['type' => 'VARCHAR', 'constraint' => 150],
                'urutan' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'aktif' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'dibuat_pada' => ['type' => 'DATETIME', 'null' => true],
                'diperbarui_pada' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('nama', 'uq_master_umur_nama');
            $this->forge->addKey(['aktif', 'urutan'], false, false, 'idx_master_umur_aktif_urutan');
            $this->forge->createTable('master_umur', true);
        }

        if (!$this->db->tableExists('responden')) {
            throw new RuntimeException('Tabel responden tidak ditemukan. Migrasi master umur dibatalkan.');
        }

        if (!$this->db->fieldExists('umur_id', 'responden')) {
            $this->forge->addColumn('responden', [
                'umur_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'gender_id'],
                'umur_snapshot' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'umur_id'],
            ]);
            $this->db->query('ALTER TABLE responden ADD CONSTRAINT fk_responden_master_umur FOREIGN KEY (umur_id) REFERENCES master_umur (id) ON UPDATE CASCADE ON DELETE RESTRICT');
        } elseif (!$this->db->fieldExists('umur_snapshot', 'responden')) {
            $this->forge->addColumn('responden', [
                'umur_snapshot' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'umur_id'],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('responden') && $this->db->fieldExists('umur_id', 'responden')) {
            $terpakai = (int) $this->db->table('responden')
                ->where('umur_id IS NOT NULL', null, false)
                ->countAllResults();
            if ($terpakai > 0) {
                throw new RuntimeException('Rollback ditolak: master umur sudah digunakan responden.');
            }
            $this->db->query('ALTER TABLE responden DROP FOREIGN KEY fk_responden_master_umur');
            $this->forge->dropColumn('responden', ['umur_id', 'umur_snapshot']);
        }
        $this->forge->dropTable('master_umur', true);
    }
}
