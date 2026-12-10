<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LpdBantenNov2026Seeder extends Seeder
{
    public function run()
    {
        $db = $this->db;

        if (! $db->tableExists('laporan_perjalanan_dinas')) {
            echo "Tabel laporan_perjalanan_dinas belum tersedia.\n";
            return;
        }

        // 1. Resolve pelaksana dari mst_pegawai (match NIP terlebih dahulu, fallback nama)
        $pelaksanaTargets = [
            ['nama' => 'Lufti Akbar, S.T', 'nip' => '200101242025061010'],
            ['nama' => 'Jefri Gusra, S.St', 'nip' => '199608122025061009'],
        ];

        $pelaksanaList = [];
        foreach ($pelaksanaTargets as $target) {
            $pelaksanaList[] = $this->resolvePegawai($target['nama'], $target['nip']);
        }

        // 2. Salin 8 foto dokumentasi dari assets seeder ke public/uploads/laporan/perjalanan_dinas
        $assetDir = APPPATH . 'Database/Seeds/assets/lpd_banten_nov2026';
        $uploadDir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'laporan' . DIRECTORY_SEPARATOR . 'perjalanan_dinas';

        if (! is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
        }

        $photos = [];
        for ($i = 1; $i <= 8; $i++) {
            $fileName = sprintf('lpd_banten_2026_foto_%02d.jpg', $i);
            $srcFile = $assetDir . DIRECTORY_SEPARATOR . $fileName;
            $dstFile = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

            if (is_file($srcFile)) {
                @copy($srcFile, $dstFile);
                $photos[] = [
                    'file_path'  => '/uploads/laporan/perjalanan_dinas/' . $fileName,
                    'name'       => $fileName,
                    'keterangan' => '',
                ];
            }
        }

        // 3. Susun isi laporan Format Baru (v2) sesuai LPD_Banten_18-21_November_2026.docx
        $dasarPelaksanaan = implode("\n", [
            '1. Undangan Direktur Kepatuhan Intern Nomor: UM0102/B/GS/2026/189 Tanggal 12 November 2026 Hal Undangan Percepatan Pengisian Data SIKAP, SIPBJ, dan SIKOMPAK di Lingkungan Direktorat Jenderal Prasarana Strategis.',
            '2. Peraturan Tata Naskah Dinas Kementerian Pekerjaan Umum Nomor: 3 Tahun 2025 Tanggal 3 Desember 2025.',
        ]);

        $maksudTujuan = implode("\n", [
            'Melaksanakan tugas untuk Percepatan Pengisian Data SIKAP, SIPBJ, dan SIKOMPAK di Lingkungan Direktorat Jenderal Prasarana Strategis.',
            '',
            'Tujuannya yaitu:',
            '1. Memastikan kelengkapan dan kesesuaian pengisian data pada aplikasi SIKAP, SIPBJ, dan SIKOMPAK.',
            '2. Mempercepat proses pengisian dan pemutakhiran data pada masing-masing aplikasi.',
            '3. Meningkatkan akurasi dan konsistensi data yang diinput oleh satuan kerja.',
            '4. Mengidentifikasi serta menyelesaikan kendala dalam pengisian data pada aplikasi terkait.',
            '5. Mendukung tertib administrasi dan kelancaran pelaksanaan tugas di lingkungan Direktorat Jenderal Prasarana Strategis.',
        ]);

        $waktuTempat = implode("\n", [
            "Hari/Tanggal : Kamis s.d. Jum'at, 19 s.d. 20 November 2026",
            'Waktu        : 08.00 s.d. selesai',
            'Tempat       : Harris Hotel & Convention Serpong',
        ]);

        $peserta = implode("\n", [
            'Para Perwakilan terdiri atas:',
            '1. Direktorat Sistem Pengadaan Digital, Lembaga Kebijakan Pengadaan Barang/Jasa Pemerintah',
            '2. Subdirektorat Kontrak Konstruksi, Direktorat Pengadaan Jasa Konstruksi, Ditjen Bina Konstruksi',
            '3. Subdirektorat Sistem Pengadaan Jasa Konstruksi, Direktorat Pengadaan Jasa Konstruksi, Ditjen Bina Konstruksi',
            '4. Subdirektorat Perencanaan Teknis Direktorat IDPPKOSB',
            '5. Subdirektorat Perencanaan Teknis Direktorat IDP',
            '6. Subdirektorat Pemantauan KIMR, Direktorat Kepatuhan Intern',
            '7. Tim Satker Direktorat Kepatuhan Intern',
            '8. Perwakilan PPK setiap Satuan Kerja Pelaksanaan Prasarana Strategis',
        ]);

        $uraianKegiatan = implode("\n\n", [
            'Percepatan Pengisian Data SIKAP, SIPBJ, dan SIKOMPAK di Lingkungan Direktorat Jenderal Prasarana Strategis.',
            "Hasil Kegiatan:\nKegiatan ini dihadiri secara offline oleh 26 Satker Provinsi (staf teknis) dan perwakilan Unit Kerja Eselon II (Direktorat IDP) dengan narasumber dari Direktorat Pengadaan Jasa Konstruksi (Ditjen Bina Konstruksi) dan Direktorat Sistem Pengadaan Digital LKPP. Dalam pelaksanaannya, SIKAP wajib dinilai oleh PPK setelah penyedia menyelesaikan pekerjaan atau terjadi pemutusan kontrak, SIPBJ berfungsi sebagai backup data dari perencanaan pengadaan hingga pelaksanaan pemilihan barang/jasa, dan SIKOMPAK digunakan untuk pelaksanaan kontrak secara realtime serta elektronik.",
            'Berdasarkan pemantauan, keterisian SIKAP di Ditjen Prasarana Strategis mencapai 72,25% dari 218 paket yang sudah dapat dinilai (status 20 November pukul 11.00). Sementara itu, keterisian SIPBJ tercatat untuk TA 2025 sebesar 85,24% (+0,80%) dan TA 2026 sebesar 65,60% (+4,5%), sedangkan SIKOMPAK dari 282 paket kegiatan Prasarana Strategis memiliki keterisian 49,42% (+6,02%), yang keduanya menunjukkan kenaikan dibanding data 19 November 2026.',
            'Secara umum, tingkat keterisian data pada ketiga sistem masih di bawah 80%, padahal kelengkapan dan akurasinya sangat menentukan kualitas proses pemilihan. Selain itu, terdapat 63 paket TA 2025 dengan FHO s.d. 30 November 2026 pada SIKAP yang harus segera dinilai untuk mendukung Stranas PK pencegahan korupsi PBJ (terbanyak antara lain di Sulawesi Tengah dan Sulawesi Selatan masing-masing 8 paket, serta Sumatera Utara dan Sulawesi Utara masing-masing 7 paket), disertai kebutuhan percepatan kelengkapan dokumen kontrak internal (PAM, PCM, Monitoring, PHO, FHO) serta dokumen pemenang pemilihan, referensi BU, dan tenaga ahli melalui koordinasi dengan Pokja Pemilihan.',
            'PPK perlu membentuk tim dan menyediakan waktu khusus untuk melengkapi data, berkoordinasi dengan Pokja Pemilihan agar data pemenang pada SIPBJ dapat ditarik ke SIKOMPAK, serta menghapus paket terduplikasi di SIPBJ untuk menghindari double counting. Apabila mengalami kendala pembuatan akun baru atau pengisian data, PPK dan staf teknis dapat menghubungi PIC Subdit Pengembangan Sistem Direktorat Pengadaan Jasa Konstruksi dan LKPP, sementara Unit Kerja Eselon II teknis dan Direktorat Kepatuhan Intern akan melakukan monitoring berkala di tingkat Satker.',
        ]);

        $kesimpulan = implode("\n\n", [
            "Kesimpulan:\nMeskipun keterisian data pada SIKAP, SIPBJ, dan SIKOMPAK menunjukkan tren peningkatan, capaian secara keseluruhan masih perlu dipercepat agar melampaui batas rendah dan memenuhi target dukungan Stranas PK sesuai tenggat waktu pelaporan akhir November hingga minggu pertama Desember 2026. Keberhasilan pemenuhan data ini sangat bergantung pada langkah proaktif PPK—melalui pembentukan tim khusus, pembersihan data duplikat, kelengkapan dokumen kontrak, serta koordinasi erat dengan Pokja Pemilihan—yang diperkuat oleh dukungan teknis PIC pusat dan pemantauan berkala dari Unit Kerja Eselon II serta Direktorat Kepatuhan Intern.",
            "Rencana Tindak Lanjut:\n1. Tetap melakukan dan segera melengkapi data yang diperlukan untuk diinput ke dalam SIPBJ dan SIKOMPAK.\n2. Segera menyelesaikan dokumen dan mengisi nilai penyedia jasa pada aplikasi SIKAP.\n3. Memastikan tindak lanjut dilakukan sesuai kewenangan, mekanisme pengawasan, dan peraturan perundang-undangan.",
        ]);

        $v2Payload = [
            'dasar_pelaksanaan' => $dasarPelaksanaan,
            'maksud_tujuan'     => $maksudTujuan,
            'waktu_tempat'      => $waktuTempat,
            'peserta'           => $peserta,
            'uraian_kegiatan'   => $uraianKegiatan,
            'kesimpulan'        => $kesimpulan,
            'keterangan_tabel'  => 'Dokumentasi terlampir',
            'kota_laporan'      => 'Pekanbaru',
            'tanggal_laporan'   => '2026-11-23',
        ];

        $now = date('Y-m-d H:i:s');
        $nomorSpt = '283/SPT/GS/7/2026';

        $row = [
            'nomor_surat_tugas'      => $nomorSpt,
            'periode_mulai'          => '2026-11-18',
            'periode_selesai'        => '2026-11-21',
            'kota_tujuan'            => 'Banten',
            'tujuan'                 => 'Melaksanakan tugas untuk Percepatan Pengisian Data SIKAP, SIPBJ, dan SIKOMPAK di Lingkungan Direktorat Jenderal Prasarana Strategis.',
            'sasaran'                => '-',
            'laporan_hasil'          => $uraianKegiatan,
            'pelaksana_json'         => json_encode($pelaksanaList, JSON_UNESCAPED_UNICODE),
            'foto_dokumentasi_json'  => json_encode($photos, JSON_UNESCAPED_UNICODE),
            'dokumen_pendukung_json' => json_encode([], JSON_UNESCAPED_UNICODE),
            'creator_name'           => $pelaksanaList[0]['nama'] ?? 'Lufti Akbar, S.T',
            'creator_pegawai_json'   => json_encode($pelaksanaList[0] ?? [], JSON_UNESCAPED_UNICODE),
            'diketahui_oleh_json'    => json_encode([], JSON_UNESCAPED_UNICODE),
            'is_final'               => 1,
            'updated_at'             => $now,
        ];

        if ($db->fieldExists('format_versi', 'laporan_perjalanan_dinas')) {
            $row['format_versi'] = 'v2';
        }
        if ($db->fieldExists('laporan_v2_json', 'laporan_perjalanan_dinas')) {
            $row['laporan_v2_json'] = json_encode($v2Payload, JSON_UNESCAPED_UNICODE);
        }

        // Idempotent upsert berdasarkan nomor_surat_tugas + periode_mulai
        $existing = $db->table('laporan_perjalanan_dinas')
            ->where('nomor_surat_tugas', $nomorSpt)
            ->where('periode_mulai', '2026-11-18')
            ->get()
            ->getRowArray();

        if (is_array($existing) && isset($existing['id'])) {
            $db->table('laporan_perjalanan_dinas')
                ->where('id', (int) $existing['id'])
                ->update($row);
            echo "Data LPD Banten (ID {$existing['id']}) berhasil diperbarui dengan " . count($photos) . " foto dokumentasi.\n";
        } else {
            $row['created_at'] = $now;
            $db->table('laporan_perjalanan_dinas')->insert($row);
            $newId = $db->insertID();
            echo "Data LPD Banten (ID {$newId}) berhasil ditambahkan dengan " . count($photos) . " foto dokumentasi.\n";
        }
    }

    private function resolvePegawai(string $fallbackNama, string $fallbackNip): array
    {
        $db = $this->db;
        $cleanNip = preg_replace('/\D+/', '', $fallbackNip);

        if ($db->tableExists('mst_pegawai')) {
            // 1. Cari berdasarkan NIP
            if ($cleanNip !== '') {
                $row = $db->table('mst_pegawai')
                    ->where('nip', $cleanNip)
                    ->orWhere('nip', $fallbackNip)
                    ->get()
                    ->getRowArray();

                if (is_array($row)) {
                    return [
                        'id'      => (int) ($row['id'] ?? 0),
                        'nama'    => trim((string) ($row['nama'] ?? $fallbackNama)),
                        'nip'     => trim((string) ($row['nip'] ?? $fallbackNip)),
                        'jabatan' => trim((string) ($row['jabatan'] ?? '')),
                    ];
                }
            }

            // 2. Fallback cari berdasarkan nama depan
            $shortName = trim(explode(',', $fallbackNama)[0]);
            if ($shortName !== '') {
                $row = $db->table('mst_pegawai')
                    ->like('nama', $shortName)
                    ->get()
                    ->getRowArray();

                if (is_array($row)) {
                    return [
                        'id'      => (int) ($row['id'] ?? 0),
                        'nama'    => trim((string) ($row['nama'] ?? $fallbackNama)),
                        'nip'     => trim((string) ($row['nip'] ?? $fallbackNip)),
                        'jabatan' => trim((string) ($row['jabatan'] ?? '')),
                    ];
                }
            }
        }

        return [
            'id'      => 0,
            'nama'    => $fallbackNama,
            'nip'     => $fallbackNip,
            'jabatan' => '',
        ];
    }
}
