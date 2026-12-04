<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJumlahAsetUnitToBmnMadrasahSekolah extends Migration
{
    public function up()
    {
        $db = $this->db;
        $forge = $this->forge;

        if ($db->tableExists('trn_bmn_madrasah_sekolah')) {
            if (! $db->fieldExists('jumlah_aset_unit', 'trn_bmn_madrasah_sekolah')) {
                $forge->addColumn('trn_bmn_madrasah_sekolah', [
                    'jumlah_aset_unit' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'default'    => 0,
                        'null'       => false,
                        'after'      => 'kabupaten',
                    ],
                ]);
            }

            // Seed default unit counts for PHTC Provinsi Riau 3 (Swasta, total 1.351 unit)
            $riau3Units = [
                'MTsS Miftahul Huda'  => 205,
                'MAS Madinatun Najah' => 427,
                'MAS Nurul Islam'     => 151,
                'MTsS Al-Anshor'      => 155,
                'MTsS Al-Falah'       => 235,
                'MAS Fakhrul Islam'   => 178,
            ];

            foreach ($riau3Units as $nama => $qty) {
                $db->table('trn_bmn_madrasah_sekolah')
                    ->where('paket_id', 3)
                    ->where('nama_sekolah', $nama)
                    ->where('jumlah_aset_unit', 0)
                    ->update(['jumlah_aset_unit' => $qty]);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('trn_bmn_madrasah_sekolah') && $this->db->fieldExists('jumlah_aset_unit', 'trn_bmn_madrasah_sekolah')) {
            $this->forge->dropColumn('trn_bmn_madrasah_sekolah', 'jumlah_aset_unit');
        }
    }
}
