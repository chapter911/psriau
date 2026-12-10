<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFormatV2ToLaporanPerjalananDinas extends Migration
{
    public function up()
    {
        $db = $this->db;

        // 1. Tambah kolom format_versi & laporan_v2_json pada tabel laporan_perjalanan_dinas
        if ($db->tableExists('laporan_perjalanan_dinas')) {
            $fieldsToAdd = [];

            if (! $db->fieldExists('format_versi', 'laporan_perjalanan_dinas')) {
                $fieldsToAdd['format_versi'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 10,
                    'default'    => 'v1',
                    'null'       => false,
                    'after'      => 'nomor_surat_tugas',
                ];
            }

            if (! $db->fieldExists('laporan_v2_json', 'laporan_perjalanan_dinas')) {
                $fieldsToAdd['laporan_v2_json'] = [
                    'type'  => 'LONGTEXT',
                    'null'  => true,
                    'after' => 'laporan_hasil',
                ];
            }

            if ($fieldsToAdd !== []) {
                $this->forge->addColumn('laporan_perjalanan_dinas', $fieldsToAdd);
            }
        }

        // 2. Naikkan "Laporan Pelaksanaan" ke urutan #1 di bawah menu utama "Perjalanan Dinas"
        if ($db->tableExists('menu_lv1') && $db->tableExists('menu_lv2')) {
            $perjadinLv1 = $db->table('menu_lv1')
                ->select('id')
                ->where('LOWER(label)', 'perjalanan dinas')
                ->orderBy('id', 'ASC')
                ->get()
                ->getRowArray();

            if (is_array($perjadinLv1) && isset($perjadinLv1['id'])) {
                $headerId = (string) $perjadinLv1['id'];
                $orderMap = [
                    'admin/surat/perjalanan-dinas'             => 1,
                    'admin/surat/perjalanan-dinas/disposisi'   => 2,
                    'admin/surat/perjalanan-dinas/nota-dinas'  => 3,
                    'admin/surat/perjalanan-dinas/surat-tugas' => 4,
                ];

                foreach ($orderMap as $link => $ordering) {
                    $db->table('menu_lv2')
                        ->where('header', $headerId)
                        ->where('LOWER(TRIM(BOTH "/" FROM link))', $link)
                        ->update(['ordering' => $ordering]);
                }
            }
        }
    }

    public function down()
    {
        $db = $this->db;

        if ($db->tableExists('laporan_perjalanan_dinas')) {
            if ($db->fieldExists('laporan_v2_json', 'laporan_perjalanan_dinas')) {
                $this->forge->dropColumn('laporan_perjalanan_dinas', 'laporan_v2_json');
            }
            if ($db->fieldExists('format_versi', 'laporan_perjalanan_dinas')) {
                $this->forge->dropColumn('laporan_perjalanan_dinas', 'format_versi');
            }
        }

        if ($db->tableExists('menu_lv1') && $db->tableExists('menu_lv2')) {
            $perjadinLv1 = $db->table('menu_lv1')
                ->select('id')
                ->where('LOWER(label)', 'perjalanan dinas')
                ->orderBy('id', 'ASC')
                ->get()
                ->getRowArray();

            if (is_array($perjadinLv1) && isset($perjadinLv1['id'])) {
                $headerId = (string) $perjadinLv1['id'];
                $orderMap = [
                    'admin/surat/perjalanan-dinas/disposisi'   => 1,
                    'admin/surat/perjalanan-dinas/nota-dinas'  => 2,
                    'admin/surat/perjalanan-dinas/surat-tugas' => 3,
                    'admin/surat/perjalanan-dinas'             => 4,
                ];

                foreach ($orderMap as $link => $ordering) {
                    $db->table('menu_lv2')
                        ->where('header', $headerId)
                        ->where('LOWER(TRIM(BOTH "/" FROM link))', $link)
                        ->update(['ordering' => $ordering]);
                }
            }
        }
    }
}
