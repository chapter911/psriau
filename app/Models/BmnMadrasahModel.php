<?php

namespace App\Models;

use CodeIgniter\Model;

class BmnMadrasahModel extends Model
{
    protected $table            = 'trn_bmn_madrasah_paket';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'no_paket',
        'nama_paket',
        'wilayah',
        'tahun_anggaran',
        'jenis_bmn',
        'kode_bmn',
        'nilai_kontrak_fisik',
        'nilai_mk_supervisi',
        'total_asp_nilai',
        'total_gabungan',
        'jumlah_madrasah',
        'jumlah_asp_unit',
        'penyedia_jasa',
        'status_adendum',
        'acuan_rab_fisik',
    ];
    protected $useTimestamps    = true;

    /**
     * Mengambil ringkasan statistik KPI Hasil Penelitian BMN Madrasah PHTC
     */
    public function getSummaryStats(): array
    {
        $db = $this->db;

        $paketRows = $db->table('trn_bmn_madrasah_paket')->get()->getResultArray();

        $totalFisik       = 0.0;
        $totalMk          = 0.0;
        $totalAsp         = 0.0;
        $totalGabungan    = 0.0;
        $totalMadrasah    = 0;
        $totalAspUnit     = 0;

        foreach ($paketRows as $p) {
            $totalFisik    += (float) ($p['nilai_kontrak_fisik'] ?? 0);
            $totalMk       += (float) ($p['nilai_mk_supervisi'] ?? 0);
            $totalAsp      += (float) ($p['total_asp_nilai'] ?? 0);
            $totalGabungan += (float) ($p['total_gabungan'] ?? 0);
            $totalMadrasah += (int) ($p['jumlah_madrasah'] ?? 0);
            $totalAspUnit  += (int) ($p['jumlah_asp_unit'] ?? 0);
        }

        $countNegeri = (int) $db->table('trn_bmn_madrasah_sekolah')->where('status_sekolah', 'Negeri')->countAllResults();
        $countSwasta = (int) $db->table('trn_bmn_madrasah_sekolah')->where('status_sekolah', 'Swasta')->countAllResults();

        return [
            'total_paket'     => count($paketRows),
            'total_fisik'     => $totalFisik,
            'total_mk'        => $totalMk,
            'total_asp'       => $totalAsp,
            'total_gabungan'  => $totalGabungan,
            'total_madrasah'  => $totalMadrasah,
            'count_negeri'    => $countNegeri,
            'count_swasta'    => $countSwasta,
            'total_asp_unit'  => $totalAspUnit,
        ];
    }

    /**
     * Mengambil daftar paket PHTC
     */
    public function getPaketList(?int $paketId = null): array
    {
        $builder = $this->db->table('trn_bmn_madrasah_paket');
        if ($paketId !== null && $paketId > 0) {
            $builder->where('id', $paketId);
        }
        return $builder->orderBy('no_paket', 'ASC')->get()->getResultArray();
    }

    /**
     * Memastikan kolom-kolom baru tersedia di database agar tidak menimbulkan error jika migrasi belum dijalankan
     */
    public function ensureColumnsExist(): void
    {
        try {
            $forge = \Config\Database::forge();
            if ($this->db->tableExists('trn_bmn_madrasah_paket')) {
                $fieldsPaket = [];
                if (! $this->db->fieldExists('penyedia_jasa', 'trn_bmn_madrasah_paket')) {
                    $fieldsPaket['penyedia_jasa'] = [
                        'type'       => 'VARCHAR',
                        'constraint' => 255,
                        'null'       => true,
                        'after'      => 'wilayah',
                    ];
                }
                if (! $this->db->fieldExists('status_adendum', 'trn_bmn_madrasah_paket')) {
                    $fieldsPaket['status_adendum'] = [
                        'type'       => 'VARCHAR',
                        'constraint' => 100,
                        'default'    => 'Kontrak Fisik Definitif',
                        'null'       => true,
                        'after'      => 'penyedia_jasa',
                    ];
                }
                if (! $this->db->fieldExists('acuan_rab_fisik', 'trn_bmn_madrasah_paket')) {
                    $fieldsPaket['acuan_rab_fisik'] = [
                        'type'       => 'VARCHAR',
                        'constraint' => 255,
                        'null'       => true,
                        'after'      => 'status_adendum',
                    ];
                }
                if (! empty($fieldsPaket)) {
                    $forge->addColumn('trn_bmn_madrasah_paket', $fieldsPaket);
                }
            }

            if ($this->db->tableExists('trn_bmn_madrasah_sekolah')) {
                $fieldsSekolah = [];
                $addedJumlahAsetUnit = false;
                if (! $this->db->fieldExists('jumlah_aset_unit', 'trn_bmn_madrasah_sekolah')) {
                    $fieldsSekolah['jumlah_aset_unit'] = [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'default'    => 0,
                        'null'       => false,
                        'after'      => 'kabupaten',
                    ];
                    $addedJumlahAsetUnit = true;
                }
                if (! $this->db->fieldExists('nilai_rab_fisik', 'trn_bmn_madrasah_sekolah')) {
                    $fieldsSekolah['nilai_rab_fisik'] = [
                        'type'       => 'DECIMAL',
                        'constraint' => '18,2',
                        'default'    => 0.00,
                        'null'       => false,
                        'after'      => 'kabupaten',
                    ];
                }
                if (! $this->db->fieldExists('acuan_rab_fisik', 'trn_bmn_madrasah_sekolah')) {
                    $fieldsSekolah['acuan_rab_fisik'] = [
                        'type'       => 'VARCHAR',
                        'constraint' => 255,
                        'null'       => true,
                        'after'      => 'acuan_ded',
                    ];
                }
                if (! empty($fieldsSekolah)) {
                    $forge->addColumn('trn_bmn_madrasah_sekolah', $fieldsSekolah);
                }

                if ($addedJumlahAsetUnit) {
                    $riau3Units = [
                        'MTsS Miftahul Huda'  => 205,
                        'MAS Madinatun Najah' => 427,
                        'MAS Nurul Islam'     => 151,
                        'MTsS Al-Anshor'      => 155,
                        'MTsS Al-Falah'       => 235,
                        'MAS Fakhrul Islam'   => 178,
                    ];
                    foreach ($riau3Units as $nama => $qty) {
                        $this->db->table('trn_bmn_madrasah_sekolah')
                            ->where('paket_id', 3)
                            ->where('nama_sekolah', $nama)
                            ->where('jumlah_aset_unit', 0)
                            ->update(['jumlah_aset_unit' => $qty]);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Silently handle if user lacks ALTER TABLE privileges
        }
    }

    /**
     * Mengambil daftar madrasah sasaran PHTC beserta paket dan acuan DED
     */
    public function getSekolahList(?string $paketId = null, ?string $status = null, ?string $kabupaten = null, ?string $keyword = null): array
    {
        $this->ensureColumnsExist();

        $selectFields = 's.*, p.no_paket, p.nama_paket, p.wilayah AS wilayah_paket';
        try {
            if ($this->db->fieldExists('status_adendum', 'trn_bmn_madrasah_paket')) {
                $selectFields .= ', p.status_adendum AS status_adendum_paket';
            } else {
                $selectFields .= ", 'Kontrak Fisik Definitif' AS status_adendum_paket";
            }
            if ($this->db->fieldExists('penyedia_jasa', 'trn_bmn_madrasah_paket')) {
                $selectFields .= ', p.penyedia_jasa AS penyedia_jasa_paket';
            } else {
                $selectFields .= ", '-' AS penyedia_jasa_paket";
            }
        } catch (\Throwable $e) {
            $selectFields .= ", 'Kontrak Fisik Definitif' AS status_adendum_paket, '-' AS penyedia_jasa_paket";
        }

        $builder = $this->db->table('trn_bmn_madrasah_sekolah s')
            ->select($selectFields)
            ->join('trn_bmn_madrasah_paket p', 'p.id = s.paket_id', 'left');

        if ($paketId !== null && $paketId !== '' && $paketId !== '*') {
            $builder->where('s.paket_id', (int) $paketId);
        }
        if ($status !== null && $status !== '' && $status !== '*') {
            $builder->where('s.status_sekolah', $status);
        }
        if ($kabupaten !== null && $kabupaten !== '' && $kabupaten !== '*') {
            $builder->where('s.kabupaten', $kabupaten);
        }
        if ($keyword !== null && trim($keyword) !== '') {
            $builder->groupStart()
                ->like('s.nama_sekolah', $keyword)
                ->orLike('s.kabupaten', $keyword)
                ->orLike('s.acuan_ded', $keyword)
                ->orLike('s.acuan_rab_fisik', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('p.no_paket', 'ASC')
            ->orderBy('s.status_sekolah', 'ASC')
            ->orderBy('s.nama_sekolah', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Mengambil daftar rincian peralatan & mesin (ASP / Meubelair)
     */
    public function getAspList(?string $paketId = null, ?string $namaBarang = null, ?string $keyword = null): array
    {
        $builder = $this->db->table('trn_bmn_madrasah_asp a')
            ->select('a.*, p.no_paket, p.nama_paket, p.wilayah AS wilayah_paket')
            ->join('trn_bmn_madrasah_paket p', 'p.id = a.paket_id', 'left');

        if ($paketId !== null && $paketId !== '' && $paketId !== '*') {
            $builder->where('a.paket_id', (int) $paketId);
        }
        if ($namaBarang !== null && $namaBarang !== '' && $namaBarang !== '*') {
            $builder->where('a.nama_barang', $namaBarang);
        }
        if ($keyword !== null && trim($keyword) !== '') {
            $builder->groupStart()
                ->like('a.nama_barang', $keyword)
                ->orLike('a.merk_tipe', $keyword)
                ->orLike('a.kode_bmn', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('p.no_paket', 'ASC')
            ->orderBy('a.no_urut', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Kabupaten unik madrasah
     */
    public function getDistinctKabupatenSekolah(): array
    {
        $rows = $this->db->table('trn_bmn_madrasah_sekolah')
            ->select('kabupaten')
            ->distinct()
            ->where('kabupaten IS NOT NULL', null, false)
            ->where('kabupaten !=', '')
            ->orderBy('kabupaten', 'ASC')
            ->get()->getResultArray();

        return array_column($rows, 'kabupaten');
    }

    /**
     * Jenis barang ASP unik
     */
    public function getDistinctBarangAsp(): array
    {
        $rows = $this->db->table('trn_bmn_madrasah_asp')
            ->select('nama_barang')
            ->distinct()
            ->orderBy('nama_barang', 'ASC')
            ->get()->getResultArray();

        return array_column($rows, 'nama_barang');
    }

    /**
     * Hitung ulang ringkasan jumlah madrasah, unit ASP, nilai ASP, dan total gabungan pada trn_bmn_madrasah_paket
     */
    public function recalculatePaketSummary(int $paketId): void
    {
        if ($paketId <= 0) {
            return;
        }

        $paket = $this->db->table('trn_bmn_madrasah_paket')->where('id', $paketId)->get()->getRowArray();
        if (! $paket) {
            return;
        }

        $jumlahMadrasah = (int) $this->db->table('trn_bmn_madrasah_sekolah')
            ->where('paket_id', $paketId)
            ->countAllResults();

        $aspAgg = $this->db->table('trn_bmn_madrasah_asp')
            ->select('COUNT(*) AS cnt, COALESCE(SUM(jumlah), 0) AS total_unit, COALESCE(SUM(total_nilai), 0) AS total_nilai')
            ->where('paket_id', $paketId)
            ->get()->getRowArray();

        $aspCount = (int) ($aspAgg['cnt'] ?? 0);
        $totalAspNilai = (float) ($aspAgg['total_nilai'] ?? 0);
        $jumlahAspUnit = (int) ($aspAgg['total_unit'] ?? 0);

        if ($aspCount === 0 && $this->db->fieldExists('jumlah_aset_unit', 'trn_bmn_madrasah_sekolah')) {
            $sekAgg = $this->db->table('trn_bmn_madrasah_sekolah')
                ->select('COALESCE(SUM(jumlah_aset_unit), 0) AS total_unit')
                ->where('paket_id', $paketId)
                ->get()->getRowArray();
            $jumlahAspUnit = (int) ($sekAgg['total_unit'] ?? 0);
        }

        $nilaiFisik = (float) ($paket['nilai_kontrak_fisik'] ?? 0);
        $totalGabungan = $nilaiFisik + $totalAspNilai;

        $this->db->table('trn_bmn_madrasah_paket')
            ->where('id', $paketId)
            ->update([
                'jumlah_madrasah' => $jumlahMadrasah,
                'jumlah_asp_unit' => $jumlahAspUnit,
                'total_asp_nilai' => $totalAspNilai,
                'total_gabungan'  => $totalGabungan,
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
    }
}
