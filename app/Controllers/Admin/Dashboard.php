<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\EventModel;
use App\Models\HomeSlideModel;
use App\Models\AuditHistoryModel;
use App\Models\LoginHistoryModel;
use App\Models\MstPaketModel;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    private const RIAU_PROVINCE_CODE = '14';

    public function index(): string
    {
        $db = db_connect();

        // School Statistics
        $schoolCount = 0;
        $schoolWithSurvey = 0;
        $damageClassification = [];
        if ($db->tableExists('mst_sekolah')) {
            try {
                $schoolCount = (int) $db->table('mst_sekolah')->countAllResults();
            } catch (\Throwable $e) {
                $schoolCount = 0;
            }

            if ($db->tableExists('trn_survey_sekolah')) {
                try {
                    $schoolWithSurvey = (int) $db->table('mst_sekolah')
                        ->join('trn_survey_sekolah', 'mst_sekolah.npsn = trn_survey_sekolah.npsn', 'inner')
                        ->select('DISTINCT mst_sekolah.npsn')
                        ->countAllResults();
                } catch (\Throwable $e) {
                    $schoolWithSurvey = 0;
                }

                try {
                    $damageClassification = $db->table('trn_survey_sekolah')
                        ->select('survey_klasifikasi_kerusakan, COUNT(*) as count')
                        ->where('survey_klasifikasi_kerusakan IS NOT NULL', null, false)
                        ->where('survey_klasifikasi_kerusakan !=', '')
                        ->groupBy('survey_klasifikasi_kerusakan')
                        ->orderBy('count', 'DESC')
                        ->get()
                        ->getResultArray() ?? [];
                } catch (\Throwable $e) {
                    $damageClassification = [];
                }
            }
        }

        // Report Statistics
        $harianReportCount = 0;
        $mingguanReportCount = 0;
        if ($db->tableExists('trn_laporan_harian')) {
            try {
                $harianReportCount = (int) $db->table('trn_laporan_harian')->countAllResults();
            } catch (\Throwable $e) {
                $harianReportCount = 0;
            }
        }
        if ($db->tableExists('trn_laporan_mingguan')) {
            try {
                $mingguanReportCount = (int) $db->table('trn_laporan_mingguan')->countAllResults();
            } catch (\Throwable $e) {
                $mingguanReportCount = 0;
            }
        }

        // SIMAK Konstruksi Document Data
        $konstruksiChartData = $this->getSimakDokumenChartData($db, 'konstruksi');

        // SIMAK Konsultasi Document Data
        $konsultasiChartData = $this->getSimakDokumenChartData($db, 'konsultasi');

        // Calendar Events & Statistics (Holidays, Employee Leaves & Business Trips)
        $calendarEvents = $this->getCalendarEventsData($db);
        $calendarStats = $this->getCalendarSummaryStats($calendarEvents);

        // Inventory & Asset Statistics (BMN)
        $inventarisStats = $this->getInventarisStats($db);

        // Employee Headcount Statistics
        $pegawaiStats = $this->getPegawaiStats($db);

        // Packages, BAST & Swakelola Statistics
        $paketStats = $this->getPaketStats($db);

        // Recent Field Activity Photos
        $latestFieldPhotos = $this->getLatestFieldPhotos($db, 6);

        // Recent System Audit Trail
        $recentAuditLogs = $this->getRecentAuditLogs($db, 6);

        return view('admin/dashboard', [
            'pageTitle' => 'Dashboard Admin',
            // Schools
            'schoolCount' => $schoolCount,
            'schoolWithSurvey' => $schoolWithSurvey,
            'damageClassification' => $damageClassification,
            // Reports
            'harianReportCount' => $harianReportCount,
            'mingguanReportCount' => $mingguanReportCount,
            // SIMAK Charts
            'konstruksiChartData' => $konstruksiChartData,
            'konsultasiChartData' => $konsultasiChartData,
            // Calendar
            'calendarEvents' => $calendarEvents,
            'calendarStats' => $calendarStats,
            // Inventory & Assets
            'inventarisStats' => $inventarisStats,
            // Employees
            'pegawaiStats' => $pegawaiStats,
            // Packages & Field Work
            'paketStats' => $paketStats,
            'latestFieldPhotos' => $latestFieldPhotos,
            // Audit Trails
            'recentAuditLogs' => $recentAuditLogs,
        ]);
    }

    /**
     * AJAX endpoint to return JSON events for FullCalendar
     */
    public function calendarEvents(): ResponseInterface
    {
        $db = db_connect();
        $events = $this->getCalendarEventsData($db);

        return $this->response->setJSON($events);
    }

    /**
     * Compile unified calendar events for holidays, employee leaves, and business trips
     */
    private function getCalendarEventsData($db): array
    {
        $events = [];

        // 1. Hari Libur Nasional & Cuti Bersama from mst_tanggal_merah
        if ($db->tableExists('mst_tanggal_merah')) {
            try {
                $holidays = $db->table('mst_tanggal_merah')
                    ->select('id, tanggal, tahun, nama_libur, tipe, hari, sumber')
                    ->orderBy('tanggal', 'ASC')
                    ->get()
                    ->getResultArray() ?? [];

                foreach ($holidays as $h) {
                    $isLeave = ($h['tipe'] ?? '') === 'leave';
                    $tanggalStr = trim((string) ($h['tanggal'] ?? ''));
                    if ($tanggalStr === '') {
                        continue;
                    }

                    $events[] = [
                        'id'              => 'holiday_' . $h['id'],
                        'title'           => ($isLeave ? '🌴 ' : '🔴 ') . $h['nama_libur'],
                        'start'           => $tanggalStr,
                        'allDay'          => true,
                        'backgroundColor' => $isLeave ? '#ff9800' : '#dc3545',
                        'borderColor'     => $isLeave ? '#f57f17' : '#c82333',
                        'textColor'       => '#ffffff',
                        'classNames'      => [$isLeave ? 'fc-event-leave' : 'fc-event-holiday'],
                        'extendedProps'   => [
                            'eventType'     => $isLeave ? 'cuti_bersama' : 'libur_nasional',
                            'categoryLabel' => $isLeave ? 'Cuti Bersama' : 'Hari Libur Nasional',
                            'nama'          => $h['nama_libur'],
                            'hari'          => $h['hari'] ?? '-',
                            'tanggal'       => date('d M Y', strtotime($tanggalStr)),
                            'sumber'        => $h['sumber'] ?? 'API',
                            'badgeColor'    => $isLeave ? 'warning' : 'danger',
                            'icon'          => $isLeave ? 'fas fa-umbrella-beach' : 'fas fa-flag',
                        ],
                    ];
                }
            } catch (\Throwable $e) {
                // Ignore holiday fetch error gracefully
            }
        }

        // 2. Pegawai Cuti from surat_cuti
        if ($db->tableExists('surat_cuti')) {
            try {
                $cutis = $db->table('surat_cuti')
                    ->select('id, nama, nip, jabatan, unit_kerja, jenis_cuti, alasan_cuti, tanggal_mulai, tanggal_selesai, lama_cuti_jumlah, lama_cuti_satuan, status')
                    ->where('tanggal_mulai IS NOT NULL', null, false)
                    ->where('tanggal_mulai !=', '')
                    ->orderBy('tanggal_mulai', 'DESC')
                    ->get()
                    ->getResultArray() ?? [];

                foreach ($cutis as $c) {
                    $start = trim((string) ($c['tanggal_mulai'] ?? ''));
                    if ($start === '') {
                        continue;
                    }
                    $end = trim((string) ($c['tanggal_selesai'] ?? ''));
                    if ($end === '') {
                        $end = $start;
                    }

                    // FullCalendar exclusive end date for multi-day allDay events
                    $endExclusive = date('Y-m-d', strtotime($end . ' +1 day'));
                    $namaPegawai = trim((string) ($c['nama'] ?? 'Pegawai'));
                    $jenisCuti = trim((string) ($c['jenis_cuti'] ?? 'Cuti'));

                    $events[] = [
                        'id'              => 'cuti_' . $c['id'],
                        'title'           => '🏖️ ' . $namaPegawai . ' (' . $jenisCuti . ')',
                        'start'           => $start,
                        'end'             => $endExclusive,
                        'allDay'          => true,
                        'backgroundColor' => '#0284c7',
                        'borderColor'     => '#0369a1',
                        'textColor'       => '#ffffff',
                        'classNames'      => ['fc-event-cuti'],
                        'extendedProps'   => [
                            'eventType'     => 'pegawai_cuti',
                            'categoryLabel' => 'Pegawai Cuti',
                            'nama'          => $namaPegawai,
                            'nip'           => $c['nip'] ?? '-',
                            'jabatan'       => $c['jabatan'] ?? '-',
                            'unit_kerja'    => $c['unit_kerja'] ?? '-',
                            'jenis_cuti'    => $jenisCuti,
                            'alasan'        => $c['alasan_cuti'] ?? '-',
                            'periode'       => date('d M Y', strtotime($start)) . ' s/d ' . date('d M Y', strtotime($end)),
                            'lama'          => ($c['lama_cuti_jumlah'] ?? '') . ' ' . ($c['lama_cuti_satuan'] ?? 'Hari'),
                            'status'        => $c['status'] ?? 'Diajukan',
                            'badgeColor'    => 'info',
                            'icon'          => 'fas fa-user-clock',
                        ],
                    ];
                }
            } catch (\Throwable $e) {
                // Ignore cuti fetch error gracefully
            }
        }

        // 3. Pegawai yang Perjalanan Dinas from disposisi_perjalanan_dinas
        if ($db->tableExists('disposisi_perjalanan_dinas')) {
            try {
                $disposisi = $db->table('disposisi_perjalanan_dinas')
                    ->select('id, pelaksana_json, periode_mulai, periode_selesai, kota_tujuan, tujuan, perihal, transportasi, status')
                    ->where('periode_mulai IS NOT NULL', null, false)
                    ->where('periode_mulai !=', '')
                    ->orderBy('periode_mulai', 'DESC')
                    ->get()
                    ->getResultArray() ?? [];

                foreach ($disposisi as $d) {
                    $start = trim((string) ($d['periode_mulai'] ?? ''));
                    if ($start === '') {
                        continue;
                    }
                    $end = trim((string) ($d['periode_selesai'] ?? ''));
                    if ($end === '') {
                        $end = $start;
                    }

                    $endExclusive = date('Y-m-d', strtotime($end . ' +1 day'));
                    $pelaksanaList = json_decode((string) ($d['pelaksana_json'] ?? '[]'), true) ?: [];
                    $names = [];
                    foreach ($pelaksanaList as $p) {
                        $pName = trim((string) ($p['nama'] ?? $p['name'] ?? ''));
                        if ($pName !== '') {
                            $names[] = $pName;
                        }
                    }

                    $namesStr = ! empty($names) ? implode(', ', $names) : 'Pegawai Dinas';
                    $namesShort = ! empty($names) ? (count($names) > 1 ? $names[0] . ' (+' . (count($names) - 1) . ' org)' : $names[0]) : 'Perjadin';
                    $dest = ! empty($d['kota_tujuan']) ? $d['kota_tujuan'] : (! empty($d['tujuan']) ? $d['tujuan'] : 'Dinas Luar');

                    $events[] = [
                        'id'              => 'perjadin_' . $d['id'],
                        'title'           => '✈️ ' . $namesShort . ' (' . $dest . ')',
                        'start'           => $start,
                        'end'             => $endExclusive,
                        'allDay'          => true,
                        'backgroundColor' => '#10b981',
                        'borderColor'     => '#047857',
                        'textColor'       => '#ffffff',
                        'classNames'      => ['fc-event-perjadin'],
                        'extendedProps'   => [
                            'eventType'      => 'perjalanan_dinas',
                            'categoryLabel'  => 'Perjalanan Dinas',
                            'pelaksana'      => $namesStr,
                            'pelaksana_list' => $names,
                            'kota_tujuan'    => $dest,
                            'tujuan_detail'  => $d['tujuan'] ?? '-',
                            'perihal'        => $d['perihal'] ?? '-',
                            'transportasi'   => $d['transportasi'] ?? '-',
                            'periode'        => date('d M Y', strtotime($start)) . ' s/d ' . date('d M Y', strtotime($end)),
                            'status'         => $d['status'] ?? 'Disetujui',
                            'badgeColor'     => 'success',
                            'icon'           => 'fas fa-plane-departure',
                        ],
                    ];
                }
            } catch (\Throwable $e) {
                // Ignore disposisi fetch error gracefully
            }
        }

        return $events;
    }

    /**
     * Compute summary metric counters for today and current month
     */
    private function getCalendarSummaryStats(array $events): array
    {
        $today = date('Y-m-d');
        $currentMonth = date('Y-m');

        $totalHolidays = 0;
        $totalLeaves = 0;
        $activeCutisToday = 0;
        $activePerjadinToday = 0;
        $monthCutisCount = 0;
        $monthPerjadinCount = 0;

        foreach ($events as $ev) {
            $type = $ev['extendedProps']['eventType'] ?? '';
            $start = $ev['start'] ?? '';
            $end = $ev['end'] ?? $start;

            if ($type === 'libur_nasional') {
                $totalHolidays++;
            } elseif ($type === 'cuti_bersama') {
                $totalLeaves++;
            } elseif ($type === 'pegawai_cuti') {
                if (strpos((string) $start, $currentMonth) === 0) {
                    $monthCutisCount++;
                }
                if ($today >= $start && $today < $end) {
                    $activeCutisToday++;
                }
            } elseif ($type === 'perjalanan_dinas') {
                if (strpos((string) $start, $currentMonth) === 0) {
                    $monthPerjadinCount++;
                }
                if ($today >= $start && $today < $end) {
                    $activePerjadinToday++;
                }
            }
        }

        return [
            'total_holidays'        => $totalHolidays,
            'total_leaves'          => $totalLeaves,
            'active_cutis_today'    => $activeCutisToday,
            'active_perjadin_today' => $activePerjadinToday,
            'month_cutis_count'     => $monthCutisCount,
            'month_perjadin_count'  => $monthPerjadinCount,
        ];
    }

    /**
     * Get document completeness chart data for SIMAK Konstruksi or Konsultasi
     * Exact implementation from Konstruksi controller
     */
    private function getSimakDokumenChartData($db, string $type): array
    {
        $tableSimak = $type === 'konstruksi' ? 'trn_kontrak_simak' : 'trn_kontrak_simak_konsultasi';
        $tableVerifikasi = $type === 'konstruksi' ? 'trn_kontrak_simak_verifikasi' : 'trn_kontrak_simak_konsultasi_verifikasi';
        $tableDokumen = $type === 'konstruksi' ? 'trn_kontrak_simak_verifikasi_dokumen' : 'trn_kontrak_simak_konsultasi_verifikasi_dokumen';
        $tableTemplate = $type === 'konstruksi' ? 'mst_simak_konstruksi_item' : 'mst_simak_konsultasi_item';

        $result = [
            'labels' => [],
            'ada' => [],
            'tidak_ada' => [],
        ];

        if (!$db->tableExists('mst_paket')) {
            return $result;
        }

        try {
            // Get template items (leaf rows)
            $templateItems = [];
            if ($db->tableExists($tableTemplate)) {
                $templateColumns = $db->getFieldNames($tableTemplate);
                $leafColumn = null;
                $hasDraftColumn = null;

                if (in_array('is_leaf', $templateColumns, true)) {
                    $leafColumn = 'is_leaf';
                } elseif (in_array('has_question', $templateColumns, true)) {
                    $leafColumn = 'has_question';
                }

                if (in_array('has_draft', $templateColumns, true)) {
                    $hasDraftColumn = 'has_draft';
                }

                if ($leafColumn !== null) {
                    $selectCols = ['row_no'];
                    $selectSql = 'row_no';
                    if ($hasDraftColumn !== null) {
                        $selectSql .= ', ' . $hasDraftColumn;
                    }

                    $query = $db->table($tableTemplate)
                        ->select($selectSql)
                        ->where($leafColumn, 1);

                    $templateQuery = $query->get()->getResultArray();

                    foreach ($templateQuery as $item) {
                        $rowNo = (int) ($item['row_no'] ?? 0);
                        if ($rowNo > 0) {
                            $templateItems[$rowNo] = [
                                'has_draft' => $hasDraftColumn !== null ? (bool) ($item[$hasDraftColumn] ?? false) : false,
                            ];
                        }
                    }
                }
            }

            $leafRows = array_keys($templateItems);
            $totalLeafRows = count($leafRows);

            // Get ALL paket from mst_paket
            $paketQuery = $db->table('mst_paket')
                ->select('id, nama_paket')
                ->where('nama_paket IS NOT NULL', null, false)
                ->where('nama_paket !=', '')
                ->orderBy('nama_paket', 'ASC')
                ->get()
                ->getResultArray();

            if (empty($paketQuery)) {
                return $result;
            }

            if ($totalLeafRows === 0 || !$db->tableExists($tableVerifikasi)) {
                return $result;
            }

            foreach ($paketQuery as $paket) {
                $paketId = (int) ($paket['id'] ?? 0);
                $paketNama = trim((string) ($paket['nama_paket'] ?? 'Tanpa Paket'));

                if ($paketId <= 0) {
                    continue;
                }

                // Get all SIMAK IDs for this paket
                $simakIds = [];
                if ($db->tableExists($tableSimak)) {
                    $simakQuery = $db->table($tableSimak)
                        ->select('id')
                        ->where('paket_id', $paketId)
                        ->get()
                        ->getResultArray();
                    $simakIds = array_map(fn($row) => (int) $row['id'], $simakQuery);
                }

                if (empty($simakIds)) {
                    $result['labels'][] = $paketNama;
                    $result['ada'][] = 0;
                    $result['tidak_ada'][] = 100;
                    continue;
                }

                // Calculate per-SIMAK and average
                $totalAdaPercent = 0;
                $validSimakCount = 0;

                foreach ($simakIds as $simakId) {
                    // Get verifikasi data for this SIMAK
                    $verifikasiData = [];
                    $vQuery = $db->table($tableVerifikasi)
                        ->select('row_no, kelengkapan_dokumen, verifikasi_ki')
                        ->where('simak_id', $simakId)
                        ->whereIn('row_no', $leafRows)
                        ->get()
                        ->getResultArray();

                    foreach ($vQuery as $v) {
                        $verifikasiData[(int) $v['row_no']] = $v;
                    }

                    // Get dokumen data for this SIMAK
                    $dokumenData = [];
                    if ($db->tableExists($tableDokumen)) {
                        $dQuery = $db->table($tableDokumen)
                            ->select('row_no, tipe_dokumen, file_relative_path, file_stored_name, verifikasi_ki')
                            ->where('simak_id', $simakId)
                            ->whereIn('row_no', $leafRows)
                            ->orderBy('row_no', 'ASC')
                            ->orderBy('id', 'DESC')
                            ->get()
                            ->getResultArray();

                        foreach ($dQuery as $doc) {
                            $rowNo = (int) $doc['row_no'];
                            if (!isset($dokumenData[$rowNo])) {
                                $dokumenData[$rowNo] = [];
                            }
                            $dokumenData[$rowNo][] = $doc;
                        }
                    }

                    // Count statuses for each leaf row
                    $lengkapCount = 0;
                    $belumSesuaiCount = 0;
                    $belumVerifikasiCount = 0;
                    $belumAdaCount = 0;

                    foreach ($leafRows as $rowNo) {
                        $vRow = $verifikasiData[$rowNo] ?? null;
                        $dRows = $dokumenData[$rowNo] ?? [];

                        $status = $this->resolveSimakRowStatus(
                            $templateItems[$rowNo] ?? ['has_draft' => false],
                            $vRow,
                            $dRows
                        );

                        if ($status === 'lengkap') {
                            $lengkapCount++;
                        } elseif ($status === 'belum_sesuai') {
                            $belumSesuaiCount++;
                        } elseif ($status === 'belum_verifikasi') {
                            $belumVerifikasiCount++;
                        } else {
                            $belumAdaCount++;
                        }
                    }

                    // Calculate percentage for this SIMAK
                    $adaPercent = round((($lengkapCount + $belumVerifikasiCount) / $totalLeafRows) * 100, 2);
                    $adaPercent = min(100, max(0, $adaPercent));
                    $totalAdaPercent += $adaPercent;
                    $validSimakCount++;
                }

                // Average percentage across all SIMAK in this paket
                $avgAdaPercent = $validSimakCount > 0 ? round($totalAdaPercent / $validSimakCount, 2) : 0;
                $avgAdaPercent = min(100, max(0, $avgAdaPercent));
                $tidakAdaPercent = round(100 - $avgAdaPercent, 2);
                $tidakAdaPercent = min(100, max(0, $tidakAdaPercent));

                $result['labels'][] = $paketNama;
                $result['ada'][] = $avgAdaPercent;
                $result['tidak_ada'][] = $tidakAdaPercent;
            }
        } catch (\Throwable $e) {
            log_message('error', 'SIMAK Chart Error: ' . $e->getMessage());
            return [
                'labels' => [],
                'ada' => [],
                'tidak_ada' => [],
            ];
        }

        return $result;
    }

    /**
     * Resolve row status - exact copy from Konstruksi controller
     */
    private function resolveSimakRowStatus(array $templateItem, ?array $verifikasiRow, array $dokumenRows): string
    {
        $hasDraft = (bool) ($templateItem['has_draft'] ?? false);
        $rowKelengkapan = strtolower(trim((string) ($verifikasiRow['kelengkapan_dokumen'] ?? '')));
        $rowVerifikasi = strtolower(trim((string) ($verifikasiRow['verifikasi_ki'] ?? '')));

        $draftDokumen = null;
        $finalDokumen = null;
        foreach ($dokumenRows as $docRow) {
            $docType = strtolower(trim((string) ($docRow['tipe_dokumen'] ?? 'final')));
            if ($docType === 'draft' && $draftDokumen === null) {
                $draftDokumen = $docRow;
            } elseif ($docType !== 'draft' && $finalDokumen === null) {
                $finalDokumen = $docRow;
            }
            if ($draftDokumen !== null && $finalDokumen !== null) {
                break;
            }
        }

        $draftVerifikasi = is_array($draftDokumen) ? strtolower(trim((string) ($draftDokumen['verifikasi_ki'] ?? ''))) : '';
        $finalVerifikasi = is_array($finalDokumen) ? strtolower(trim((string) ($finalDokumen['verifikasi_ki'] ?? ''))) : '';
        $draftHasFile = is_array($draftDokumen) && trim((string) ($draftDokumen['file_relative_path'] ?? '')) !== '';
        $finalHasFile = is_array($finalDokumen) && trim((string) ($finalDokumen['file_relative_path'] ?? '')) !== '';
        $draftNoFilePlaceholder = $hasDraft
            && is_array($draftDokumen)
            && trim((string) ($draftDokumen['file_relative_path'] ?? '')) === ''
            && trim((string) ($draftDokumen['file_stored_name'] ?? '')) === '';
        $finalNoFilePlaceholder = is_array($finalDokumen)
            && trim((string) ($finalDokumen['file_relative_path'] ?? '')) === ''
            && trim((string) ($finalDokumen['file_stored_name'] ?? '')) === '';

        if ($hasDraft) {
            if ($draftVerifikasi === 'tidak_sesuai') {
                return 'belum_sesuai';
            }
            if ($draftVerifikasi === 'sesuai') {
                if ($finalVerifikasi === 'sesuai') {
                    return 'lengkap';
                }
                if ($finalVerifikasi === 'tidak_sesuai') {
                    return 'belum_sesuai';
                }
                if ($finalHasFile || is_array($finalDokumen) || $finalNoFilePlaceholder) {
                    return 'belum_verifikasi';
                }
                return 'belum_ada';
            }
            if ($draftVerifikasi === 'belum_verifikasi' || ($draftDokumen !== null && $draftVerifikasi === '')) {
                return 'belum_verifikasi';
            }
            if ($rowVerifikasi === 'tidak_sesuai') {
                return 'belum_sesuai';
            }
            if ($rowVerifikasi === 'sesuai') {
                return 'belum_ada';
            }
            if ($rowVerifikasi === 'belum_verifikasi') {
                return 'belum_verifikasi';
            }
            if ($finalVerifikasi === 'sesuai') {
                return 'lengkap';
            }
            if ($finalVerifikasi === 'tidak_sesuai') {
                return 'belum_sesuai';
            }
            if ($draftHasFile || $draftNoFilePlaceholder || $draftDokumen !== null) {
                return 'belum_verifikasi';
            }
            return 'belum_ada';
        }

        if ($finalVerifikasi === 'sesuai') {
            return 'lengkap';
        }
        if ($finalVerifikasi === 'tidak_sesuai') {
            return 'belum_sesuai';
        }
        if ($finalNoFilePlaceholder || $finalVerifikasi === 'belum_verifikasi' || ($finalDokumen !== null && $finalVerifikasi === '')) {
            return 'belum_verifikasi';
        }
        if ($rowKelengkapan === 'tidak' && $rowVerifikasi === 'sesuai') {
            return 'lengkap';
        }
        if ($rowVerifikasi === 'tidak_sesuai') {
            return 'belum_sesuai';
        }
        if ($rowVerifikasi === 'belum_verifikasi') {
            return 'belum_verifikasi';
        }
        if ($rowKelengkapan !== '' || $rowVerifikasi !== '') {
            return 'belum_ada';
        }
        return 'belum_ada';
    }

    public function map(): string
    {
        $db = db_connect();

        $mapTypes = $this->getMapTypes($db);
        $kabupatenOptions = $this->getRiauKabupatenOptions($db);
        $kecamatanOptions = [];
        $klasifikasiOptions = [];

        if ($db->tableExists('trn_survey_sekolah')) {
            $klasifikasiRows = $db->table('trn_survey_sekolah')
                ->select('survey_klasifikasi_kerusakan')
                ->where('survey_klasifikasi_kerusakan IS NOT NULL', null, false)
                ->where('survey_klasifikasi_kerusakan !=', '')
                ->groupBy('survey_klasifikasi_kerusakan')
                ->orderBy('survey_klasifikasi_kerusakan', 'ASC')
                ->get()
                ->getResultArray();

            $klasifikasiOptions = array_values(array_map(static fn (array $row): string => (string) ($row['survey_klasifikasi_kerusakan'] ?? ''), $klasifikasiRows));
        }

        $paketModel = new MstPaketModel();
        $paketOptions = $paketModel->where('is_active', 1)->orderBy('nama_paket', 'ASC')->findAll();

        $defaultMapTypeId = 1;
        foreach ($mapTypes as $mapType) {
            if (stripos((string) ($mapType['map_name'] ?? ''), 'hybrid') !== false) {
                $defaultMapTypeId = (int) ($mapType['id'] ?? 1);
                break;
            }
        }

        return view('admin/map', [
            'pageTitle' => 'Map',
            'mapTypes' => $mapTypes,
            'mapDefaultId' => $defaultMapTypeId,
            'kabupatenOptions' => $kabupatenOptions,
            'kecamatanOptions' => $kecamatanOptions,
            'klasifikasiOptions' => $klasifikasiOptions,
            'paketOptions' => $paketOptions,
        ]);
    }

    public function mapPerjalanan(): string
    {
        $db = db_connect();

        $mapTypes = $this->getMapTypes($db);
        $defaultMapTypeId = 1;
        foreach ($mapTypes as $mapType) {
            if (stripos((string) ($mapType['map_name'] ?? ''), 'hybrid') !== false) {
                $defaultMapTypeId = (int) ($mapType['id'] ?? 1);
                break;
            }
        }

        return view('admin/map_perjalanan', [
            'pageTitle'    => 'Peta Rencana Perjalanan Labelisasi Aset BMN',
            'mapTypes'     => $mapTypes,
            'mapDefaultId' => $defaultMapTypeId,
        ]);
    }

    public function mapPerjalananData()
    {
        return $this->response->setJSON($this->buildMapPerjalananPayload());
    }

    private function buildMapPerjalananPayload(?int $filterPekanId = null, ?string $filterBulan = null): array
    {
        $db = db_connect();

        // Basecamp Satker PPS Riau (Pekanbaru)
        $basecamp = [
            'nama'      => 'Kantor Satker PPS Riau (Homebase)',
            'lokasi'    => 'Jl. Bakti Ruko Mutiara Asri Garden, Marpoyan Damai, Pekanbaru',
            'latitude'  => 0.507068,
            'longitude' => 101.447779,
        ];

        // Titik-titik Simpul Transportasi & Pelabuhan Transit
        $transitHubs = [
            'pelabuhan_dumai' => [
                'nama'      => 'Pelabuhan Roro Dumai (Bandar Sri Junjungan)',
                'tipe'      => 'pelabuhan_roro',
                'icon'      => 'fas fa-ship',
                'latitude'  => 1.6854,
                'longitude' => 101.4289,
                'keterangan' => 'Dermaga Penyeberangan Kapal RORO KMP ke Pulau Rupat',
            ],
            'pelabuhan_rupat' => [
                'nama'      => 'Pelabuhan Roro Tanjung Kapal (Pulau Rupat)',
                'tipe'      => 'pelabuhan_roro',
                'icon'      => 'fas fa-ship',
                'latitude'  => 1.6738,
                'longitude' => 101.4552,
                'keterangan' => 'Pintu Masuk Pulau Rupat dari Dumai (Kapal RORO KMP)',
            ],
            'pelabuhan_buton' => [
                'nama'      => 'Pelabuhan Mengkapan Tanjung Buton (Kab. Siak)',
                'tipe'      => 'pelabuhan_speedboat',
                'icon'      => 'fas fa-anchor',
                'latitude'  => 0.9125,
                'longitude' => 102.2965,
                'keterangan' => 'Dermaga Transit & Naik Speedboat ke Selatpanjang',
            ],
            'pelabuhan_selatpanjang' => [
                'nama'      => 'Pelabuhan Tanjung Harapan (Selatpanjang)',
                'tipe'      => 'pelabuhan_speedboat',
                'icon'      => 'fas fa-ferry',
                'latitude'  => 1.0125,
                'longitude' => 102.7150,
                'keterangan' => 'Pelabuhan Utama Kep. Meranti (Speedboat)',
            ],
            'pelabuhan_rangsang' => [
                'nama'      => 'Dermaga Peranggas (Pulau Rangsang Barat)',
                'tipe'      => 'dermaga_speedboat',
                'icon'      => 'fas fa-water',
                'latitude'  => 1.0450,
                'longitude' => 102.7200,
                'keterangan' => 'Dermaga Penyeberangan Speedboat dari Selatpanjang',
            ],
            'pelabuhan_pakning' => [
                'nama'      => 'Pelabuhan Roro Sungai Pakning (Bukit Batu)',
                'tipe'      => 'pelabuhan_roro',
                'icon'      => 'fas fa-ship',
                'latitude'  => 1.3435,
                'longitude' => 102.1558,
                'keterangan' => 'Dermaga RORO KMP Daratan Riau ke Pulau Bengkalis (Kendaraan Masuk Kapal)',
            ],
            'pelabuhan_air_putih' => [
                'nama'      => 'Pelabuhan Roro Air Putih (Pulau Bengkalis)',
                'tipe'      => 'pelabuhan_roro',
                'icon'      => 'fas fa-ship',
                'latitude'  => 1.4746,
                'longitude' => 102.0864,
                'keterangan' => 'Pintu Masuk Pulau Bengkalis (KMP RORO Sei Pakning)',
            ],
            'pelabuhan_tembilahan' => [
                'nama'      => 'Pelabuhan Tembilahan (Indragiri Hilir)',
                'tipe'      => 'pelabuhan_speedboat',
                'icon'      => 'fas fa-anchor',
                'latitude'  => -0.3200,
                'longitude' => 103.1550,
                'keterangan' => 'Dermaga Transit & Naik Speedboat Menuju Mandah',
            ],
            'pelabuhan_mandah' => [
                'nama'      => 'Dermaga Khairiah Mandah (Inhil)',
                'tipe'      => 'dermaga_speedboat',
                'icon'      => 'fas fa-water',
                'latitude'  => 0.0150,
                'longitude' => 103.4900,
                'keterangan' => 'Pintu Masuk Perairan Kecamatan Mandah via Speedboat',
            ],
        ];

        // Ambil tarif SBM Provinsi Riau (kode 14) dari tabel master biaya (fallback ke standar SBM Riau)
        $tarifHarian = 370000;
        $tarifPenginapan = 852000;
        $tarifTransportLokal = 99000;

        if ($db->tableExists('mst_biaya_harian')) {
            $rowHarian = $db->table('mst_biaya_harian')
                ->where('provinsi_kode', '14')
                ->get()
                ->getRowArray();
            if ($rowHarian && (int) ($rowHarian['luar_kota'] ?? 0) > 0) {
                $tarifHarian = (int) $rowHarian['luar_kota'];
            }
        }
        if ($db->tableExists('mst_biaya_penginapan')) {
            $rowPenginapan = $db->table('mst_biaya_penginapan')
                ->where('provinsi_kode', '14')
                ->get()
                ->getRowArray();
            if ($rowPenginapan && (int) ($rowPenginapan['tarif_eselon4'] ?? 0) > 0) {
                $tarifPenginapan = (int) $rowPenginapan['tarif_eselon4'];
            }
        }
        if ($db->tableExists('mst_biaya_transportasi')) {
            $rowTransport = $db->table('mst_biaya_transportasi')
                ->where('provinsi_kode', '14')
                ->get()
                ->getRowArray();
            if ($rowTransport && (int) ($rowTransport['besaran'] ?? 0) > 0) {
                $tarifTransportLokal = (int) $rowTransport['besaran'];
            }
        }

        // Default Tarif Sewa Kendaraan per hari (dapat diubah melalui modal Pengaturan RAB)
        $tarifSewaKendaraan = 950000;

        // Komposisi Tim Inti BMN (4 Personil, Eselon IV / Gol. III-II-I)
        $timInti = [
            'Hendrick Bastiar',
            'Agung Justika',
            'Jefri Gusra',
            'Imam Z.',
        ];
        $jumlahPersonil = count($timInti);
        $jumlahKamarDefault = (int) ceil($jumlahPersonil / 2);

        // Muat override tersimpan dari database (jika user pernah mengedit via modal)
        $savedOverrides = $this->loadMapPerjalananOverrides($db);
        $globalOv = is_array($savedOverrides['global'] ?? null) ? $savedOverrides['global'] : [];
        $pekanOvMap = is_array($savedOverrides['pekan'] ?? null) ? $savedOverrides['pekan'] : [];

        if (isset($globalOv['jumlah_personil']) && (int) $globalOv['jumlah_personil'] > 0) {
            $jumlahPersonil = (int) $globalOv['jumlah_personil'];
        }
        $jumlahKamar = (isset($globalOv['jumlah_kamar']) && (int) $globalOv['jumlah_kamar'] > 0)
            ? (int) $globalOv['jumlah_kamar']
            : (int) ceil($jumlahPersonil / 2);
        if (isset($globalOv['tarif_harian']) && (int) $globalOv['tarif_harian'] >= 0) {
            $tarifHarian = (int) $globalOv['tarif_harian'];
        }
        if (isset($globalOv['tarif_penginapan']) && (int) $globalOv['tarif_penginapan'] >= 0) {
            $tarifPenginapan = (int) $globalOv['tarif_penginapan'];
        }
        if (isset($globalOv['tarif_transport_lokal']) && (int) $globalOv['tarif_transport_lokal'] >= 0) {
            $tarifTransportLokal = (int) $globalOv['tarif_transport_lokal'];
        }
        if (isset($globalOv['tarif_sewa_kendaraan']) && (int) $globalOv['tarif_sewa_kendaraan'] >= 0) {
            $tarifSewaKendaraan = (int) $globalOv['tarif_sewa_kendaraan'];
        }
        if (isset($globalOv['tim_inti']) && is_array($globalOv['tim_inti']) && $globalOv['tim_inti'] !== []) {
            $timInti = array_values(array_filter(array_map('trim', $globalOv['tim_inti']), static fn ($v) => $v !== ''));
        }
        $periodeGlobal = (isset($globalOv['periode_global']) && trim((string) $globalOv['periode_global']) !== '')
            ? trim((string) $globalOv['periode_global'])
            : '14 Des 2026 – 04 Feb 2027';

        // Definisi 8 Pekan Perjalanan (Mulai Senin, 14 Des 2026 dari Indragiri Hilir; akhir tahun tetap masuk kerja, libur hanya Natal 25 Des, Tahun Baru 1 Jan & Isra Mikraj 5 Jan)
        $pekanConfig = [
            1 => [
                'id'           => 1,
                'bulan'        => '2026-12',
                'bulan_label'  => 'Desember 2026',
                'route_type'   => 'inhil',
                'label'        => 'Pekan 1: Indragiri Hilir / Mandah (PHTC Riau 8)',
                'periode'      => '14 - 17 Des 2026',
                'koridor'      => 'Lintas Timur ke Tembilahan - Speedboat Muara Sungai ke Mandah',
                'moda'         => 'Kendaraan Sewa ke Tembilahan + Speedboat',
                'color'        => '#D81B60',
                'hari_dinas'   => 4,
                'malam_inap'   => 3,
                'hari_sewa'    => 4,
                'bbm'          => 900000,
                'tol'          => 0,
                'penyeberangan'=> 2900000,
                'lokal_kali'   => 2,
                'ket_transport'=> 'Sewa Kendaraan (4 hr), BBM Pku-Tembilahan PP (Rp 900rb), Speedboat Tembilahan-Mandah PP & antar sekolah (Rp 2,9jt), Transport lokal 2 hari',
                'npsn_list'    => [
                    '60704328' => ['tgl' => 'Selasa, 15 Des 2026', 'aset' => 635, 'inap' => 'Inap Mandah / Tembilahan'],
                    '10310974' => ['tgl' => 'Rabu, 16 Des 2026', 'aset' => 634, 'inap' => 'Inap Kota Tembilahan'],
                ],
            ],
            2 => [
                'id'           => 2,
                'bulan'        => '2026-12',
                'bulan_label'  => 'Desember 2026',
                'route_type'   => 'darat',
                'label'        => 'Pekan 2: Kampar (Tol Bangkinang - PP)',
                'periode'      => '21 - 23 Des 2026',
                'koridor'      => 'Tol Pekanbaru - Bangkinang (PP Hari yang Sama, Pra-Natal)',
                'moda'         => 'Kendaraan Sewa via Jalan Tol (PP)',
                'color'        => '#1E88E5',
                'hari_dinas'   => 3,
                'malam_inap'   => 0,
                'hari_sewa'    => 3,
                'bbm'          => 550000,
                'tol'          => 210000,
                'penyeberangan'=> 0,
                'lokal_kali'   => 0,
                'ket_transport'=> 'Sewa Kendaraan (3 hr), BBM 3x PP Pekanbaru-Kampar (Rp 550rb), Tol Pekanbaru-Bangkinang 3x PP (Rp 210rb)',
                'npsn_list'    => [
                    '60704423' => ['tgl' => 'Senin, 21 Des 2026', 'aset' => 459, 'inap' => 'PP Pekanbaru'],
                    '10499101' => ['tgl' => 'Selasa, 22 Des 2026', 'aset' => 326, 'inap' => 'PP Pekanbaru'],
                    '10499119' => ['tgl' => 'Rabu, 23 Des 2026', 'aset' => 482, 'inap' => 'PP Pekanbaru'],
                ],
            ],
            3 => [
                'id'           => 3,
                'bulan'        => '2026-12',
                'bulan_label'  => 'Desember 2026',
                'route_type'   => 'meranti',
                'label'        => 'Pekan 3: Kepulauan Meranti (PHTC Riau 8 Tuntas)',
                'periode'      => '28 - 31 Des 2026',
                'koridor'      => 'Pelabuhan Buton - Speedboat ke Selatpanjang & Rangsang',
                'moda'         => 'Kendaraan Sewa ke Buton + Speedboat + Transport Lokal',
                'color'        => '#00ACC1',
                'hari_dinas'   => 4,
                'malam_inap'   => 3,
                'hari_sewa'    => 4,
                'bbm'          => 500000,
                'tol'          => 0,
                'penyeberangan'=> 1500000,
                'lokal_kali'   => 2,
                'ket_transport'=> 'Sewa Kendaraan (4 hr), BBM Pku-Buton PP (Rp 500rb), Speedboat Buton-Selatpanjang & Rangsang PP (Rp 1,5jt), Transport lokal 2 hari',
                'npsn_list'    => [
                    '60725148' => ['tgl' => 'Selasa, 29 Des 2026', 'aset' => 635, 'inap' => 'Inap Selatpanjang'],
                    '69994792' => ['tgl' => 'Rabu, 30 Des 2026', 'aset' => 634, 'inap' => 'Inap Selatpanjang'],
                ],
            ],
            4 => [
                'id'           => 4,
                'bulan'        => '2027-01',
                'bulan_label'  => 'Januari 2027',
                'route_type'   => 'darat',
                'label'        => 'Pekan 4: Kampar Kiri & Kuantan Singingi',
                'periode'      => '06 - 08 Jan 2027',
                'koridor'      => 'Lintas Tengah (Lipat Kain - Teluk Kuantan - Singingi, Pasca Isra Mikraj)',
                'moda'         => 'Kendaraan Sewa Operasional',
                'color'        => '#43A047',
                'hari_dinas'   => 3,
                'malam_inap'   => 2,
                'hari_sewa'    => 3,
                'bbm'          => 550000,
                'tol'          => 0,
                'penyeberangan'=> 0,
                'lokal_kali'   => 0,
                'ket_transport'=> 'Sewa Kendaraan (3 hr), BBM Lintas Tengah Pekanbaru - Kampar Kiri - Teluk Kuantan PP (Rp 550rb)',
                'npsn_list'    => [
                    '10499113' => ['tgl' => 'Rabu, 06 Jan 2027', 'aset' => 573, 'inap' => 'Inap Teluk Kuantan'],
                    '69993794' => ['tgl' => 'Kamis, 07 Jan 2027', 'aset' => 500, 'inap' => 'Inap Teluk Kuantan'],
                ],
            ],
            5 => [
                'id'           => 5,
                'bulan'        => '2027-01',
                'bulan_label'  => 'Januari 2027',
                'route_type'   => 'darat',
                'label'        => 'Pekan 5: Rokan Hulu (PHTC Riau 2 Tuntas)',
                'periode'      => '11 - 14 Jan 2027',
                'koridor'      => 'Lintas Petapahan - Ujung Batu - Pasir Pengaraian - Tambusai',
                'moda'         => 'Kendaraan Sewa Operasional',
                'color'        => '#8E24AA',
                'hari_dinas'   => 4,
                'malam_inap'   => 3,
                'hari_sewa'    => 4,
                'bbm'          => 700000,
                'tol'          => 0,
                'penyeberangan'=> 0,
                'lokal_kali'   => 0,
                'ket_transport'=> 'Sewa Kendaraan (4 hr), BBM Pekanbaru - Pasir Pengaraian - Kepenuhan - Tambusai Utara PP (Rp 700rb)',
                'npsn_list'    => [
                    '10499209' => ['tgl' => 'Selasa, 12 Jan 2027', 'aset' => 376, 'inap' => 'Inap Pasir Pengaraian'],
                    '69994814' => ['tgl' => 'Rabu, 13 Jan 2027', 'aset' => 630, 'inap' => 'Inap Ujung Batu / Pasir Pengaraian'],
                ],
            ],
            6 => [
                'id'           => 6,
                'bulan'        => '2027-01',
                'bulan_label'  => 'Januari 2027',
                'route_type'   => 'dumai_rupat',
                'label'        => 'Pekan 6: Dumai & Pulau Rupat (Tol & RORO)',
                'periode'      => '18 - 21 Jan 2027',
                'koridor'      => 'Tol Permai & Kapal RORO Dumai - P. Rupat',
                'moda'         => 'Kendaraan Sewa + Kapal RORO KMP',
                'color'        => '#FB8C00',
                'hari_dinas'   => 4,
                'malam_inap'   => 3,
                'hari_sewa'    => 4,
                'bbm'          => 650000,
                'tol'          => 350000,
                'penyeberangan'=> 300000,
                'lokal_kali'   => 0,
                'ket_transport'=> 'Sewa Kendaraan (4 hr), BBM Pku-Dumai-Rupat PP (Rp 650rb), Tol Permai PP (Rp 350rb), Tiket RORO KMP Dumai-Tanjung Kapal PP (Rp 300rb)',
                'npsn_list'    => [
                    '60704559' => ['tgl' => 'Selasa, 19 Jan 2027', 'aset' => 500, 'inap' => 'Inap Kota Dumai'],
                    '69725370' => ['tgl' => 'Rabu, 20 Jan 2027', 'aset' => 500, 'inap' => 'Inap Pulau Rupat / Dumai'],
                ],
            ],
            7 => [
                'id'           => 7,
                'bulan'        => '2027-01',
                'bulan_label'  => 'Januari 2027',
                'route_type'   => 'bengkalis',
                'label'        => 'Pekan 7: Pulau Bengkalis Bag. 1 (Kota Bengkalis)',
                'periode'      => '25 - 29 Jan 2027',
                'koridor'      => 'Tol Permai - RORO Sungai Pakning ke Air Putih Bengkalis',
                'moda'         => 'Kendaraan Sewa Masuk Kapal RORO KMP',
                'color'        => '#3949AB',
                'hari_dinas'   => 5,
                'malam_inap'   => 4,
                'hari_sewa'    => 5,
                'bbm'          => 700000,
                'tol'          => 250000,
                'penyeberangan'=> 300000,
                'lokal_kali'   => 0,
                'ket_transport'=> 'Sewa Kendaraan (5 hr), BBM Pku-Pakning-Kota Bengkalis PP (Rp 700rb), Tol Permai PP (Rp 250rb), Tiket RORO KMP Sei Pakning-Air Putih PP (Rp 300rb)',
                'npsn_list'    => [
                    '60725197' => ['tgl' => 'Selasa, 26 Jan 2027', 'aset' => 500, 'inap' => 'Inap Kota Bengkalis'],
                    '60730135' => ['tgl' => 'Selasa, 26 Jan 2027', 'aset' => 285, 'inap' => 'Inap Kota Bengkalis'],
                    '60730128' => ['tgl' => 'Rabu, 27 Jan 2027', 'aset' => 284, 'inap' => 'Inap Kota Bengkalis'],
                    '69725477' => ['tgl' => 'Rabu, 27 Jan 2027', 'aset' => 284, 'inap' => 'Inap Kota Bengkalis'],
                    '60730134' => ['tgl' => 'Kamis, 28 Jan 2027', 'aset' => 284, 'inap' => 'Inap Kota Bengkalis'],
                    '60730133' => ['tgl' => 'Kamis, 28 Jan 2027', 'aset' => 284, 'inap' => 'Inap Kota Bengkalis'],
                    '69725478' => ['tgl' => 'Kamis, 28 Jan 2027', 'aset' => 285, 'inap' => 'Inap Kota Bengkalis'],
                ],
            ],
            8 => [
                'id'           => 8,
                'bulan'        => '2027-02',
                'bulan_label'  => 'Februari 2027',
                'route_type'   => 'bengkalis',
                'label'        => 'Pekan 8: Pulau Bengkalis Bag. 2 (Bantan & Muntai)',
                'periode'      => '01 - 04 Feb 2027',
                'koridor'      => 'Pulau Bengkalis - Selatbaru - Bantan - Komplek Muntai (TUNTAS PRA-IMLEK & RAMADAN)',
                'moda'         => 'Kendaraan Sewa Masuk Kapal RORO KMP',
                'color'        => '#E53935',
                'hari_dinas'   => 4,
                'malam_inap'   => 3,
                'hari_sewa'    => 4,
                'bbm'          => 750000,
                'tol'          => 250000,
                'penyeberangan'=> 300000,
                'lokal_kali'   => 0,
                'ket_transport'=> 'Sewa Kendaraan (4 hr), BBM Pku-Pakning-Bantan-Muntai PP (Rp 750rb), Tol Permai PP (Rp 250rb), Tiket RORO KMP Sei Pakning-Air Putih PP (Rp 300rb)',
                'npsn_list'    => [
                    '60725101' => ['tgl' => 'Senin, 01 Feb 2027', 'aset' => 500, 'inap' => 'Inap Kota Bengkalis'],
                    '60725151' => ['tgl' => 'Senin, 01 Feb 2027', 'aset' => 500, 'inap' => 'Inap Kota Bengkalis'],
                    '69725480' => ['tgl' => 'Selasa, 02 Feb 2027', 'aset' => 174, 'inap' => 'Inap Kota Bengkalis'],
                    '60730126' => ['tgl' => 'Selasa, 02 Feb 2027', 'aset' => 174, 'inap' => 'Inap Kota Bengkalis'],
                    '60729635' => ['tgl' => 'Selasa, 02 Feb 2027', 'aset' => 174, 'inap' => 'Inap Kota Bengkalis'],
                    '60730125' => ['tgl' => 'Rabu, 03 Feb 2027', 'aset' => 174, 'inap' => 'Inap Kota Bengkalis'],
                    '69725290' => ['tgl' => 'Rabu, 03 Feb 2027', 'aset' => 174, 'inap' => 'Inap Kota Bengkalis'],
                    '60730132' => ['tgl' => 'Rabu, 03 Feb 2027', 'aset' => 173, 'inap' => 'Inap Kota Bengkalis'],
                    '60730131' => ['tgl' => 'Rabu, 03 Feb 2027', 'aset' => 173, 'inap' => 'Inap Kota Bengkalis'],
                    '69725486' => ['tgl' => 'Rabu, 03 Feb 2027', 'aset' => 173, 'inap' => 'Inap Kota Bengkalis'],
                ],
            ],
        ];

        // Katalog target 29 sekolah & estimasi aset bawaan (digunakan untuk multi-select sekolah per tim)
        $defaultSchoolMeta = [];
        foreach ($pekanConfig as $pDef) {
            foreach ($pDef['npsn_list'] as $npsnKey => $metaVal) {
                $defaultSchoolMeta[(string) $npsnKey] = [
                    'aset' => (int) ($metaVal['aset'] ?? 0),
                    'inap' => (string) ($metaVal['inap'] ?? 'Inap Lokasi'),
                    'tgl'  => (string) ($metaVal['tgl'] ?? ''),
                ];
            }
        }

        // Slot kalender default 8 jadwal awal (bebas Libur Nasional, Cuti Bersama & Sabtu-Minggu)
        $calendarSlots = [
            1 => ['bulan' => '2026-12', 'bulan_label' => 'Desember 2026', 'dates' => ['2026-12-14', '2026-12-15', '2026-12-16', '2026-12-17', '2026-12-18'], 'start' => '2026-12-14', 'end' => '2026-12-17'],
            2 => ['bulan' => '2026-12', 'bulan_label' => 'Desember 2026', 'dates' => ['2026-12-21', '2026-12-22', '2026-12-23'], 'start' => '2026-12-21', 'end' => '2026-12-23'],
            3 => ['bulan' => '2026-12', 'bulan_label' => 'Desember 2026', 'dates' => ['2026-12-28', '2026-12-29', '2026-12-30', '2026-12-31'], 'start' => '2026-12-28', 'end' => '2026-12-31'],
            4 => ['bulan' => '2027-01', 'bulan_label' => 'Januari 2027',  'dates' => ['2027-01-04', '2027-01-06', '2027-01-07', '2027-01-08'], 'start' => '2027-01-06', 'end' => '2027-01-08'],
            5 => ['bulan' => '2027-01', 'bulan_label' => 'Januari 2027',  'dates' => ['2027-01-11', '2027-01-12', '2027-01-13', '2027-01-14', '2027-01-15'], 'start' => '2027-01-11', 'end' => '2027-01-14'],
            6 => ['bulan' => '2027-01', 'bulan_label' => 'Januari 2027',  'dates' => ['2027-01-18', '2027-01-19', '2027-01-20', '2027-01-21', '2027-01-22'], 'start' => '2027-01-18', 'end' => '2027-01-21'],
            7 => ['bulan' => '2027-01', 'bulan_label' => 'Januari 2027',  'dates' => ['2027-01-25', '2027-01-26', '2027-01-27', '2027-01-28', '2027-01-29'], 'start' => '2027-01-25', 'end' => '2027-01-29'],
            8 => ['bulan' => '2027-02', 'bulan_label' => 'Februari 2027', 'dates' => ['2027-02-01', '2027-02-02', '2027-02-03', '2027-02-04'], 'start' => '2027-02-01', 'end' => '2027-02-04'],
        ];

        $isOrderSwapped = false;
        $hasDynamicTrips = isset($savedOverrides['trips']) && is_array($savedOverrides['trips']);

        if ($hasDynamicTrips) {
            // Mode Berbasis Tim Dinamis (tiap kunjungan/tim bebas paralel, beda anggota & beda sekolah)
            $dynamicConfig = [];
            foreach ($savedOverrides['trips'] as $tIdx => $t) {
                if (! is_array($t)) {
                    continue;
                }
                $tid = (int) ($t['id'] ?? ($tIdx + 1));
                if ($tid <= 0) {
                    $tid = $tIdx + 1;
                }
                $tglMulai = trim((string) ($t['tgl_mulai'] ?? '2026-12-14'));
                $tglSelesai = trim((string) ($t['tgl_selesai'] ?? $tglMulai));
                if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglMulai)) {
                    $tglMulai = '2026-12-14';
                }
                if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglSelesai)) {
                    $tglSelesai = $tglMulai;
                }
                $bulanCode = substr($tglMulai, 0, 7);
                $bulanLbl = $this->formatBulanLabelIndo($bulanCode);
                $periodeStr = trim((string) ($t['periode'] ?? ''));
                if ($periodeStr === '') {
                    $periodeStr = $this->formatPeriodeRangeIndo($tglMulai, $tglSelesai);
                }

                $npsnList = [];
                foreach (($t['sekolah'] ?? []) as $sItem) {
                    if (! is_array($sItem)) {
                        continue;
                    }
                    $nKey = trim((string) ($sItem['npsn'] ?? ''));
                    if ($nKey === '') {
                        continue;
                    }
                    $defMeta = $defaultSchoolMeta[$nKey] ?? ['aset' => 0, 'inap' => 'Inap Lokasi'];
                    $npsnList[$nKey] = [
                        'tgl'  => trim((string) ($sItem['tgl'] ?? '')) ?: $this->formatFullDateIndo($tglMulai),
                        'aset' => (int) ($sItem['aset'] ?? $defMeta['aset']),
                        'inap' => trim((string) ($sItem['inap'] ?? '')) ?: $defMeta['inap'],
                    ];
                }

                $validCats = ['sewa', 'travel', 'bbm', 'tol', 'penyeberangan', 'lokal', 'lainnya'];
                $cleanItems = [];
                foreach (($t['transport_items'] ?? []) as $it) {
                    if (! is_array($it)) {
                        continue;
                    }
                    $cat = in_array((string) ($it['kategori'] ?? ''), $validCats, true) ? (string) $it['kategori'] : 'lainnya';
                    $uraian = trim((string) ($it['uraian'] ?? ''));
                    $qty = max(0, (int) ($it['qty'] ?? 0));
                    $kali = max(0, (int) ($it['kali'] ?? 0));
                    $harga = max(0, (int) ($it['harga'] ?? 0));
                    if ($uraian === '' && $harga === 0) {
                        continue;
                    }
                    $cleanItems[] = [
                        'kategori' => $cat,
                        'uraian'   => $uraian !== '' ? $uraian : ucfirst($cat),
                        'qty'      => $qty,
                        'kali'     => $kali,
                        'harga'    => $harga,
                    ];
                }

                $anggotaClean = [];
                if (isset($t['anggota']) && is_array($t['anggota'])) {
                    $anggotaClean = array_values(array_unique(array_filter(array_map('trim', $t['anggota']), static fn ($v) => $v !== '')));
                }

                $dynamicConfig[$tid] = [
                    'id'                         => $tid,
                    'orig_id'                    => $tid,
                    'bulan'                      => $bulanCode,
                    'bulan_label'                => $bulanLbl,
                    'tgl_mulai'                  => $tglMulai,
                    'tgl_selesai'                => $tglSelesai,
                    'route_type'                 => trim((string) ($t['route_type'] ?? 'darat')) ?: 'darat',
                    'label'                      => trim((string) ($t['nama_tim'] ?? ('Tim ' . $tid))),
                    'periode'                    => $periodeStr,
                    'koridor'                    => trim((string) ($t['koridor'] ?? '-')) ?: '-',
                    'moda'                       => trim((string) ($t['moda'] ?? 'Kendaraan Operasional / Travel')) ?: 'Kendaraan Operasional / Travel',
                    'color'                      => trim((string) ($t['color'] ?? '#1E88E5')) ?: '#1E88E5',
                    'hari_dinas'                 => max(0, (int) ($t['hari_dinas'] ?? 1)),
                    'malam_inap'                 => max(0, (int) ($t['malam_inap'] ?? 0)),
                    'jumlah_kamar_manual'        => max(0, (int) ($t['jumlah_kamar'] ?? 0)),
                    'anggota'                    => $anggotaClean,
                    'transport_items'            => $cleanItems,
                    'has_custom_transport_items' => true,
                    'npsn_list'                  => $npsnList,
                ];
            }

            // Urutkan tim secara kronologis berdasarkan tgl_mulai lalu id
            uasort($dynamicConfig, static function ($a, $b) {
                $cmp = strcmp((string) ($a['tgl_mulai'] ?? ''), (string) ($b['tgl_mulai'] ?? ''));
                return $cmp !== 0 ? $cmp : ((int) $a['id'] <=> (int) $b['id']);
            });
            $pekanConfig = $dynamicConfig;
        } else {
            // Mode transisi otomatis dari 8 jadwal awal (mempertahankan edit pekan lama jika ada)
            foreach ($pekanConfig as $pId => &$pCfg) {
                $pCfg['orig_id'] = (int) $pId;
                $pCfg['has_custom_periode'] = false;
                $pCfg['tgl_mulai'] = $calendarSlots[$pId]['start'] ?? '2026-12-14';
                $pCfg['tgl_selesai'] = $calendarSlots[$pId]['end'] ?? '2026-12-17';
                $pCfg['label'] = preg_replace('/^Pekan (\d+):/', 'Tim $1:', (string) $pCfg['label']);

                $ov = $pekanOvMap[(string) $pId] ?? $pekanOvMap[$pId] ?? null;
                if (! is_array($ov)) {
                    continue;
                }
                if (isset($ov['periode']) && trim((string) $ov['periode']) !== '') {
                    $pCfg['periode'] = trim((string) $ov['periode']);
                    $pCfg['has_custom_periode'] = true;
                }
                foreach (['hari_dinas', 'malam_inap', 'hari_sewa', 'travel_tarif', 'travel_kali', 'bbm', 'tol', 'penyeberangan', 'lokal_kali'] as $intField) {
                    if (isset($ov[$intField]) && $ov[$intField] !== '') {
                        $pCfg[$intField] = max(0, (int) $ov[$intField]);
                    }
                }
                if (isset($ov['jumlah_kamar']) && (int) $ov['jumlah_kamar'] > 0) {
                    $pCfg['jumlah_kamar_manual'] = (int) $ov['jumlah_kamar'];
                }
                if (isset($ov['anggota']) && is_array($ov['anggota'])) {
                    $cleanAnggota = array_values(array_unique(array_filter(array_map('trim', $ov['anggota']), static fn ($v) => $v !== '')));
                    if ($cleanAnggota !== []) {
                        $pCfg['anggota'] = $cleanAnggota;
                    }
                }
                if (array_key_exists('transport_items', $ov) && is_array($ov['transport_items'])) {
                    $validCats = ['sewa', 'travel', 'bbm', 'tol', 'penyeberangan', 'lokal', 'lainnya'];
                    $cleanItems = [];
                    foreach ($ov['transport_items'] as $it) {
                        if (! is_array($it)) {
                            continue;
                        }
                        $cat = in_array((string) ($it['kategori'] ?? ''), $validCats, true) ? (string) $it['kategori'] : 'lainnya';
                        $uraian = trim((string) ($it['uraian'] ?? ''));
                        $qty = max(0, (int) ($it['qty'] ?? 0));
                        $kali = max(0, (int) ($it['kali'] ?? 0));
                        $harga = max(0, (int) ($it['harga'] ?? 0));
                        if ($uraian === '' && $harga === 0) {
                            continue;
                        }
                        $cleanItems[] = [
                            'kategori' => $cat,
                            'uraian'   => $uraian !== '' ? $uraian : ucfirst($cat),
                            'qty'      => $qty,
                            'kali'     => $kali,
                            'harga'    => $harga,
                        ];
                    }
                    $pCfg['transport_items'] = $cleanItems;
                    $pCfg['has_custom_transport_items'] = true;
                }
                if (isset($ov['sekolah_jadwal']) && is_array($ov['sekolah_jadwal'])) {
                    $pCfg['sekolah_jadwal_override'] = $ov['sekolah_jadwal'];
                }
                if (isset($ov['ket_transport'])) {
                    $pCfg['ket_transport'] = trim((string) $ov['ket_transport']);
                }
            }
            unset($pCfg);

            $defaultOrder = [1, 2, 3, 4, 5, 6, 7, 8];
            $pekanOrder = $defaultOrder;
            if (isset($savedOverrides['pekan_order']) && is_array($savedOverrides['pekan_order'])) {
                $cand = array_values(array_map('intval', $savedOverrides['pekan_order']));
                $sortedCand = $cand;
                sort($sortedCand);
                if ($sortedCand === $defaultOrder) {
                    $pekanOrder = $cand;
                }
            }
            $isOrderSwapped = ($pekanOrder !== $defaultOrder);

            if ($isOrderSwapped) {
                $reorderedConfig = [];
                foreach ($pekanOrder as $idx => $origId) {
                    $slotNo = $idx + 1;
                    $item = $pekanConfig[$origId];
                    $slot = $calendarSlots[$slotNo];
                    $item['id'] = $slotNo;
                    $item['orig_id'] = $origId;
                    $cleanLabel = preg_replace('/^(?:Pekan|Tim) \d+:\s*/', '', (string) $item['label']);
                    $item['label'] = 'Tim ' . $slotNo . ': ' . $cleanLabel;

                    if ($slotNo !== $origId) {
                        $item['bulan'] = $slot['bulan'];
                        $item['bulan_label'] = $slot['bulan_label'];
                        $dates = $slot['dates'];
                        $hariCnt = max(1, min(count($dates), (int) ($item['hari_dinas'] ?? count($dates))));
                        $item['tgl_mulai'] = $dates[0];
                        $item['tgl_selesai'] = $dates[$hariCnt - 1];
                        if (empty($item['has_custom_periode'])) {
                            $item['periode'] = $this->formatPeriodeRangeIndo($dates[0], $dates[$hariCnt - 1]);
                        }
                        $uniqueOrigDates = [];
                        foreach ($item['npsn_list'] as $m) {
                            $t = (string) ($m['tgl'] ?? '');
                            if ($t !== '' && ! in_array($t, $uniqueOrigDates, true)) {
                                $uniqueOrigDates[] = $t;
                            }
                        }
                        $dateMap = [];
                        $maxDateIdx = count($dates) - 1;
                        $offset = (count($uniqueOrigDates) < count($dates) && count($dates) >= 4) ? 1 : 0;
                        foreach ($uniqueOrigDates as $uIdx => $uStr) {
                            $targetIdx = min($maxDateIdx, $uIdx + $offset);
                            $dateMap[$uStr] = $this->formatFullDateIndo($dates[$targetIdx]);
                        }
                        foreach ($item['npsn_list'] as $npsnKey => &$metaRef) {
                            $oldTgl = (string) ($metaRef['tgl'] ?? '');
                            if (isset($dateMap[$oldTgl])) {
                                $metaRef['tgl'] = $dateMap[$oldTgl];
                            }
                        }
                        unset($metaRef);
                    }
                    $reorderedConfig[$slotNo] = $item;
                }
                $pekanConfig = $reorderedConfig;
            }

            foreach ($pekanConfig as &$pCfgFinal) {
                $sjOv = $pCfgFinal['sekolah_jadwal_override'] ?? null;
                if (! is_array($sjOv)) {
                    continue;
                }
                foreach ($pCfgFinal['npsn_list'] as $npsnKey => &$metaRef) {
                    $rowOv = $sjOv[(string) $npsnKey] ?? null;
                    if (! is_array($rowOv)) {
                        continue;
                    }
                    if (isset($rowOv['tgl']) && trim((string) $rowOv['tgl']) !== '') {
                        $metaRef['tgl'] = trim((string) $rowOv['tgl']);
                    }
                    if (isset($rowOv['inap']) && trim((string) $rowOv['inap']) !== '') {
                        $metaRef['inap'] = trim((string) $rowOv['inap']);
                    }
                }
                unset($metaRef);
            }
            unset($pCfgFinal);
        }

        // Daftar pilihan pegawai dari master pegawai (digabung dengan tim inti & anggota tersimpan)
        $pegawaiOptionsMap = [];
        if ($db->tableExists('mst_pegawai')) {
            $pegRows = $db->table('mst_pegawai')
                ->select('nama, jenis_pegawai')
                ->where('is_active', 1)
                ->orderBy('nama', 'ASC')
                ->get()
                ->getResultArray();
            if ($pegRows === []) {
                $pegRows = $db->table('mst_pegawai')
                    ->select('nama, jenis_pegawai')
                    ->orderBy('nama', 'ASC')
                    ->get()
                    ->getResultArray();
            }
            foreach ($pegRows as $pr) {
                $nm = trim((string) ($pr['nama'] ?? ''));
                if ($nm !== '') {
                    $pegawaiOptionsMap[$nm] = [
                        'nama'          => $nm,
                        'jenis_pegawai' => trim((string) ($pr['jenis_pegawai'] ?? '')),
                    ];
                }
            }
        }
        foreach ($timInti as $nm) {
            if ($nm !== '' && ! isset($pegawaiOptionsMap[$nm])) {
                $pegawaiOptionsMap[$nm] = ['nama' => $nm, 'jenis_pegawai' => 'Tim Inti'];
            }
        }
        foreach ($pekanConfig as $pCfgItem) {
            foreach (($pCfgItem['anggota'] ?? []) as $nm) {
                if ($nm !== '' && ! isset($pegawaiOptionsMap[$nm])) {
                    $pegawaiOptionsMap[$nm] = ['nama' => $nm, 'jenis_pegawai' => ''];
                }
            }
        }
        $pegawaiOptions = array_values($pegawaiOptionsMap);

        // Daftar pilihan bulan unik (urut kronologis)
        $bulanOptionsMap = [];
        foreach ($pekanConfig as $p) {
            $bulanOptionsMap[$p['bulan']] = $p['bulan_label'];
        }
        ksort($bulanOptionsMap);
        $bulanOptions = [];
        foreach ($bulanOptionsMap as $bCode => $bLabel) {
            $bulanOptions[] = ['kode' => $bCode, 'label' => $bLabel];
        }

        // Ambil SELURUH data sekolah dari master mst_sekolah agar semua kabupaten/kecamatan (termasuk Indragiri Hulu, dll.) dapat dicari & dipilih
        $sekolahRows = $db->table('mst_sekolah')
            ->select('mst_sekolah.npsn, mst_sekolah.nama, mst_sekolah.kabupaten, mst_sekolah.kecamatan, mst_sekolah.latitude, mst_sekolah.longitude, mst_sekolah.paket_id, mp.nama_paket')
            ->join('mst_paket mp', 'mp.id = mst_sekolah.paket_id', 'left')
            ->orderBy('mst_sekolah.kabupaten', 'ASC')
            ->orderBy('mst_sekolah.kecamatan', 'ASC')
            ->orderBy('mst_sekolah.nama', 'ASC')
            ->get()
            ->getResultArray();

        $sekolahByNpsn = [];
        $allSchoolsCatalog = [];
        foreach ($sekolahRows as $row) {
            $nKey = trim((string) ($row['npsn'] ?? ''));
            if ($nKey === '') {
                continue;
            }
            $sekolahByNpsn[$nKey] = $row;
            $defM = $defaultSchoolMeta[$nKey] ?? ['aset' => 0, 'inap' => 'Inap Lokasi'];
            $allSchoolsCatalog[] = [
                'npsn'          => $nKey,
                'nama'          => (string) ($row['nama'] ?? ''),
                'kabupaten'     => (string) ($row['kabupaten'] ?? ''),
                'kecamatan'     => (string) ($row['kecamatan'] ?? ''),
                'nama_paket'    => $row['nama_paket'] ?? ($row['paket_id'] ? ('PHTC Riau ' . $row['paket_id']) : '-'),
                'estimasi_aset' => (int) $defM['aset'],
                'default_inap'  => (string) $defM['inap'],
            ];
        }

        // Cek kelengkapan sekolah & bentrok anggota antar tim (lintas semua tim)
        $schoolAssignments = [];
        $tripScheduleMeta = [];
        foreach ($pekanConfig as $pId => $p) {
            $ang = (isset($p['anggota']) && is_array($p['anggota']) && $p['anggota'] !== []) ? $p['anggota'] : $timInti;
            $tripScheduleMeta[] = [
                'id'          => (int) $pId,
                'label'       => (string) $p['label'],
                'tgl_mulai'   => (string) ($p['tgl_mulai'] ?? ''),
                'tgl_selesai' => (string) ($p['tgl_selesai'] ?? ''),
                'periode'     => (string) ($p['periode'] ?? ''),
                'anggota'     => $ang,
            ];
            foreach (array_keys($p['npsn_list']) as $nKey) {
                $schoolAssignments[(string) $nKey][] = (string) $p['label'];
            }
        }
        $unassignedSchools = [];
        $duplicateSchools = [];
        foreach ($allSchoolsCatalog as $sc) {
            $assignedTo = $schoolAssignments[$sc['npsn']] ?? [];
            if ($assignedTo === [] && isset($defaultSchoolMeta[$sc['npsn']])) {
                $unassignedSchools[] = $sc['nama'] . ' (' . $sc['kabupaten'] . ')';
            } elseif (count($assignedTo) > 1) {
                $duplicateSchools[] = $sc['nama'] . ' (' . implode(' & ', $assignedTo) . ')';
            }
        }
        $memberConflicts = [];
        $cntMeta = count($tripScheduleMeta);
        for ($i = 0; $i < $cntMeta; $i++) {
            for ($j = $i + 1; $j < $cntMeta; $j++) {
                $a = $tripScheduleMeta[$i];
                $b = $tripScheduleMeta[$j];
                if ($a['tgl_mulai'] !== '' && $b['tgl_mulai'] !== '' && $a['tgl_mulai'] <= $b['tgl_selesai'] && $b['tgl_mulai'] <= $a['tgl_selesai']) {
                    $overlap = array_values(array_intersect($a['anggota'], $b['anggota']));
                    if ($overlap !== []) {
                        $memberConflicts[] = implode(', ', $overlap) . ' bentrok jadwal pada ' . $a['label'] . ' (' . $a['periode'] . ') & ' . $b['label'] . ' (' . $b['periode'] . ')';
                    }
                }
            }
        }

        // Susun data per tim & hitung RAB
        $pekanData = [];
        $totalAsetAll = 0;
        $totalSekolahAll = 0;

        $rabTotals = [
            'total_hari'           => 0,
            'total_malam'          => 0,
            'total_oh'             => 0,
            'total_kamar_malam'    => 0,
            'total_hari_sewa'      => 0,
            'total_uang_harian'    => 0,
            'total_penginapan'     => 0,
            'total_sewa_kendaraan' => 0,
            'total_travel'         => 0,
            'total_bbm'            => 0,
            'total_tol'            => 0,
            'total_penyeberangan'  => 0,
            'total_lokal'          => 0,
            'total_transport'      => 0,
            'grand_total'          => 0,
        ];

        foreach ($pekanConfig as $pId => $p) {
            if ($filterBulan !== null && $filterBulan !== '' && $filterBulan !== 'all' && $p['bulan'] !== $filterBulan) {
                continue;
            }
            if ($filterPekanId !== null && $filterPekanId > 0 && (int) $pId !== $filterPekanId) {
                continue;
            }
            $sekolahs = [];
            $pekanAset = 0;

            foreach ($p['npsn_list'] as $npsn => $meta) {
                $dbSekolah = $sekolahByNpsn[(string) $npsn] ?? null;
                if (! $dbSekolah) {
                    continue;
                }

                $lat = (float) $dbSekolah['latitude'];
                $lng = (float) $dbSekolah['longitude'];
                if ($lat == 0.0 || $lng == 0.0) {
                    continue;
                }

                $pekanAset += (int) ($meta['aset'] ?? 0);
                $sekolahs[] = [
                    'npsn'          => (string) $npsn,
                    'nama'          => $dbSekolah['nama'],
                    'kabupaten'     => $dbSekolah['kabupaten'],
                    'kecamatan'     => $dbSekolah['kecamatan'],
                    'paket_id'      => (int) $dbSekolah['paket_id'],
                    'nama_paket'    => $dbSekolah['nama_paket'] ?? ('PHTC Riau ' . $dbSekolah['paket_id']),
                    'latitude'      => $lat,
                    'longitude'     => $lng,
                    'jadwal_tgl'    => $meta['tgl'],
                    'estimasi_aset' => (int) ($meta['aset'] ?? 0),
                    'status_inap'   => $meta['inap'],
                ];
            }

            $totalAsetAll += $pekanAset;
            $totalSekolahAll += count($sekolahs);

            // Anggota berangkat per tim (bebas berbeda tiap tim/kunjungan)
            $hasCustomAnggota = isset($p['anggota']) && is_array($p['anggota']) && $p['anggota'] !== [];
            $anggotaPekan = $hasCustomAnggota ? $p['anggota'] : $timInti;
            $personilPekan = $hasCustomAnggota ? max(1, count($anggotaPekan)) : $jumlahPersonil;
            $kamarAuto = ($hasCustomAnggota && $personilPekan !== $jumlahPersonil)
                ? (int) ceil($personilPekan / 2)
                : $jumlahKamar;
            // Jumlah kamar dapat diisi manual per tim (mis. membawa pihak luar yang tidak terdaftar)
            $kamarManual = max(0, (int) ($p['jumlah_kamar_manual'] ?? 0));
            $kamarPekan = $kamarManual > 0 ? $kamarManual : $kamarAuto;

            // Kalkulasi RAB per Tim (Uang Harian, Penginapan, dan Rincian Item Transportasi Dinamis)
            $hariDinas  = (int) $p['hari_dinas'];
            $malamInap  = (int) $p['malam_inap'];
            $uangHarian = $personilPekan * $hariDinas * $tarifHarian;
            $penginapan = $kamarPekan * $malamInap * $tarifPenginapan;

            if (! empty($p['has_custom_transport_items'])) {
                $rawItems = is_array($p['transport_items'] ?? null) ? $p['transport_items'] : [];
            } else {
                $rawItems = [];
                $defHariSewa = (int) ($p['hari_sewa'] ?? $hariDinas);
                $defTravelTarif = (int) ($p['travel_tarif'] ?? 0);
                $defTravelKali = (int) ($p['travel_kali'] ?? 0);
                $defBbm = (int) ($p['bbm'] ?? 0);
                $defTol = (int) ($p['tol'] ?? 0);
                $defAir = (int) ($p['penyeberangan'] ?? 0);
                $defLokalKali = (int) ($p['lokal_kali'] ?? 0);
                $routeType = (string) ($p['route_type'] ?? 'darat');
                $airLabel = in_array($routeType, ['inhil', 'meranti'], true)
                    ? 'Speedboat'
                    : (in_array($routeType, ['dumai_rupat', 'bengkalis'], true) ? 'Kapal RORO KMP' : 'Speedboat/RORO');

                if ($defHariSewa > 0 && $tarifSewaKendaraan > 0) {
                    $rawItems[] = ['kategori' => 'sewa', 'uraian' => 'Sewa Kendaraan', 'qty' => 1, 'kali' => $defHariSewa, 'harga' => $tarifSewaKendaraan];
                }
                if ($defTravelKali > 0 && $defTravelTarif > 0) {
                    $rawItems[] = ['kategori' => 'travel', 'uraian' => 'Travel', 'qty' => $personilPekan, 'kali' => $defTravelKali, 'harga' => $defTravelTarif];
                }
                if ($defBbm > 0) {
                    $rawItems[] = ['kategori' => 'bbm', 'uraian' => 'BBM', 'qty' => 1, 'kali' => 1, 'harga' => $defBbm];
                }
                if ($defTol > 0) {
                    $rawItems[] = ['kategori' => 'tol', 'uraian' => 'Tol', 'qty' => 1, 'kali' => 1, 'harga' => $defTol];
                }
                if ($defAir > 0) {
                    $rawItems[] = ['kategori' => 'penyeberangan', 'uraian' => $airLabel, 'qty' => 1, 'kali' => 1, 'harga' => $defAir];
                }
                if ($defLokalKali > 0 && $tarifTransportLokal > 0) {
                    $rawItems[] = ['kategori' => 'lokal', 'uraian' => 'Transport Lokal', 'qty' => $personilPekan, 'kali' => $defLokalKali, 'harga' => $tarifTransportLokal];
                }
            }

            $transportItems = [];
            $hariSewa       = 0;
            $travelKali     = 0;
            $travelTarif    = 0;
            $lokalKali      = 0;
            $sewaKendaraan  = 0;
            $travelTotal    = 0;
            $bbm            = 0;
            $tol            = 0;
            $penyeberangan  = 0;
            $transportLokal = 0;

            foreach ($rawItems as $it) {
                $cat   = (string) ($it['kategori'] ?? 'lainnya');
                $qty   = max(0, (int) ($it['qty'] ?? 0));
                $kali  = max(0, (int) ($it['kali'] ?? 0));
                $harga = max(0, (int) ($it['harga'] ?? 0));
                $sub   = $qty * $kali * $harga;
                $transportItems[] = [
                    'kategori' => $cat,
                    'uraian'   => (string) ($it['uraian'] ?? ucfirst($cat)),
                    'qty'      => $qty,
                    'kali'     => $kali,
                    'harga'    => $harga,
                    'subtotal' => $sub,
                ];
                if ($cat === 'sewa') {
                    $sewaKendaraan += $sub;
                    $hariSewa += ($qty * $kali);
                } elseif ($cat === 'travel') {
                    $travelTotal += $sub;
                    $travelKali += $kali;
                    if ($travelTarif === 0 && $harga > 0) {
                        $travelTarif = $harga;
                    }
                } elseif ($cat === 'bbm') {
                    $bbm += $sub;
                } elseif ($cat === 'tol') {
                    $tol += $sub;
                } elseif ($cat === 'lokal') {
                    $transportLokal += $sub;
                    $lokalKali += $kali;
                } else {
                    $penyeberangan += $sub;
                }
            }

            $totalTransport = $sewaKendaraan + $travelTotal + $bbm + $tol + $penyeberangan + $transportLokal;
            $subtotalPekan  = $uangHarian + $penginapan + $totalTransport;
            $ketTransport   = $this->buildKetTransportFromItems($transportItems);

            $rabTotals['total_hari']           += $hariDinas;
            $rabTotals['total_malam']          += $malamInap;
            $rabTotals['total_oh']             += ($personilPekan * $hariDinas);
            $rabTotals['total_kamar_malam']    += ($kamarPekan * $malamInap);
            $rabTotals['total_hari_sewa']      += $hariSewa;
            $rabTotals['total_uang_harian']    += $uangHarian;
            $rabTotals['total_penginapan']     += $penginapan;
            $rabTotals['total_sewa_kendaraan'] += $sewaKendaraan;
            $rabTotals['total_travel']         += $travelTotal;
            $rabTotals['total_bbm']            += $bbm;
            $rabTotals['total_tol']            += $tol;
            $rabTotals['total_penyeberangan']  += $penyeberangan;
            $rabTotals['total_lokal']          += $transportLokal;
            $rabTotals['total_transport']      += $totalTransport;
            $rabTotals['grand_total']          += $subtotalPekan;

            $pekanData[] = [
                'id'            => (int) $pId,
                'orig_id'       => (int) ($p['orig_id'] ?? $pId),
                'bulan'         => $p['bulan'],
                'bulan_label'   => $p['bulan_label'],
                'tgl_mulai'     => (string) ($p['tgl_mulai'] ?? ''),
                'tgl_selesai'   => (string) ($p['tgl_selesai'] ?? ''),
                'route_type'    => $p['route_type'],
                'label'         => $p['label'],
                'periode'       => $p['periode'],
                'koridor'       => $p['koridor'],
                'moda'          => $p['moda'],
                'color'         => $p['color'],
                'anggota'       => $anggotaPekan,
                'total_sekolah' => count($sekolahs),
                'total_aset'    => $pekanAset,
                'sekolah'       => $sekolahs,
                'rab'           => [
                    'anggota'         => $anggotaPekan,
                    'jumlah_personil' => $personilPekan,
                    'jumlah_kamar'    => $kamarPekan,
                    'jumlah_kamar_auto'   => $kamarAuto,
                    'jumlah_kamar_manual' => $kamarManual,
                    'hari_dinas'      => $hariDinas,
                    'malam_inap'      => $malamInap,
                    'hari_sewa'       => $hariSewa,
                    'travel_tarif'    => $travelTarif,
                    'travel_kali'     => $travelKali,
                    'travel_total'    => $travelTotal,
                    'lokal_kali'      => $lokalKali,
                    'uang_harian'     => $uangHarian,
                    'penginapan'      => $penginapan,
                    'sewa_kendaraan'  => $sewaKendaraan,
                    'bbm'             => $bbm,
                    'tol'             => $tol,
                    'penyeberangan'   => $penyeberangan,
                    'transport_lokal' => $transportLokal,
                    'total_transport' => $totalTransport,
                    'subtotal'        => $subtotalPekan,
                    'ket_transport'   => $ketTransport,
                    'transport_items' => $transportItems,
                ],
            ];
        }

        // Hitung info kelanjutan jadwal setelah bulan/tim yang dipilih
        $selectedIds = array_map(static fn ($x) => (int) $x['id'], $pekanData);
        $maxSelectedDate = '';
        foreach ($pekanData as $pd) {
            if ((string) ($pd['tgl_mulai'] ?? '') > $maxSelectedDate) {
                $maxSelectedDate = (string) $pd['tgl_mulai'];
            }
        }
        $kelanjutanDaftar = [];
        $kelanjutanSekolah = 0;
        $kelanjutanAset = 0;
        if ($pekanData !== []) {
            foreach ($pekanConfig as $pId => $pCfg) {
                if (in_array((int) $pId, $selectedIds, true)) {
                    continue;
                }
                if ($maxSelectedDate !== '' && (string) ($pCfg['tgl_mulai'] ?? '') < $maxSelectedDate) {
                    continue;
                }
                $cntSek = count($pCfg['npsn_list']);
                $sumAset = 0;
                foreach ($pCfg['npsn_list'] as $m) {
                    $sumAset += (int) ($m['aset'] ?? 0);
                }
                $kelanjutanSekolah += $cntSek;
                $kelanjutanAset += $sumAset;
                $kelanjutanDaftar[] = [
                    'id'            => (int) $pId,
                    'bulan'         => $pCfg['bulan'],
                    'bulan_label'   => $pCfg['bulan_label'],
                    'label'         => (string) $pCfg['label'],
                    'periode'       => $pCfg['periode'],
                    'total_sekolah' => $cntSek,
                    'total_aset'    => $sumAset,
                ];
            }
        }

        $adaLanjutan = count($kelanjutanDaftar) > 0;
        if ($adaLanjutan) {
            $bulanLanjutanLabels = array_values(array_unique(array_column($kelanjutanDaftar, 'bulan_label')));
            $ringkasanLanjutan = 'Masih terdapat kelanjutan sebanyak ' . count($kelanjutanDaftar) . ' tim/kunjungan (' . $kelanjutanSekolah . ' sekolah, ' . number_format($kelanjutanAset, 0, ',', '.') . ' aset BMN) pada ' . implode(' & ', $bulanLanjutanLabels) . '.';
        } else {
            $ringkasanLanjutan = 'Tahap akhir: seluruh ' . count($pekanConfig) . ' tim/kunjungan perjalanan lapangan telah tuntas terjadwal pada periode ' . $periodeGlobal . '.';
        }

        $hariLiburList = [
            'Kamis, 24 Des 2026 (Cuti Bersama Natal)',
            'Jumat, 25 Des 2026 (Hari Raya Natal)',
            'Jumat, 01 Jan 2027 (Tahun Baru 2027 Masehi)',
            'Selasa, 05 Jan 2027 (Isra Mikraj Nabi Muhammad SAW)',
            'Jumat, 05 Feb 2027 (Cuti Bersama Tahun Baru Imlek)',
            'Sabtu, 06 Feb 2027 (Tahun Baru Imlek 2578)',
        ];

        return [
            'status'           => 'ok',
            'is_order_swapped' => $isOrderSwapped,
            'basecamp'         => $basecamp,
            'transit_hubs'     => $transitHubs,
            'periode_global'   => $periodeGlobal,
            'catatan_jadwal'   => 'Jadwal berbasis Tim/Kunjungan paralel (beberapa tim dapat berangkat bersamaan dengan anggota & sekolah sasaran berbeda); Cuti Bersama & Libur Nasional TIDAK MASUK (24–25 Des, 1 Jan, 5 Jan, 5–6 Feb); Sabtu & Minggu tentatif.',
            'hari_libur'       => $hariLiburList,
            'pegawai_options'  => $pegawaiOptions,
            'all_schools'      => $allSchoolsCatalog,
            'schedule_alerts'  => [
                'unassigned_schools' => $unassignedSchools,
                'duplicate_schools'  => $duplicateSchools,
                'member_conflicts'   => $memberConflicts,
            ],
            'kelanjutan'       => [
                'ada_lanjutan'            => $adaLanjutan,
                'jumlah_pekan_lanjutan'   => count($kelanjutanDaftar),
                'jumlah_sekolah_lanjutan' => $kelanjutanSekolah,
                'jumlah_aset_lanjutan'    => $kelanjutanAset,
                'ringkasan'               => $ringkasanLanjutan,
                'daftar'                  => $kelanjutanDaftar,
            ],
            'bulan_options'    => $bulanOptions,
            'total_pekan'      => count($pekanData),
            'total_sekolah'    => $totalSekolahAll,
            'total_aset'       => $totalAsetAll,
            'rab_config'       => [
                'jumlah_personil'       => $jumlahPersonil,
                'jumlah_kamar'          => $jumlahKamar,
                'tim_inti'              => $timInti,
                'golongan'              => 'Eselon IV / Gol. III-II-I',
                'tarif_harian'          => $tarifHarian,
                'tarif_penginapan'      => $tarifPenginapan,
                'tarif_sewa_kendaraan'  => $tarifSewaKendaraan,
                'tarif_transport_lokal' => $tarifTransportLokal,
                'metode_penginapan'     => '2 Orang / 1 Kamar (' . $jumlahKamar . ' Kamar × Pagu SBM Provinsi Riau)',
            ],
            'rab_summary'      => $rabTotals,
            'calendar_months'  => $this->buildCalendarMonthsData($pekanData),
            'pekan'            => $pekanData,
        ];
    }

    public function mapPerjalananExportExcel()
    {
        $pekanParam = trim((string) $this->request->getGet('pekan'));
        $filterPekanId = ($pekanParam !== '' && $pekanParam !== 'all' && ctype_digit($pekanParam))
            ? (int) $pekanParam
            : null;

        $bulanParam = trim((string) $this->request->getGet('bulan'));
        $filterBulan = ($bulanParam !== '' && $bulanParam !== 'all' && preg_match('/^\d{4}-\d{2}$/', $bulanParam))
            ? $bulanParam
            : null;

        $orientationParam = strtolower(trim((string) $this->request->getGet('orientation')));
        $orientation = ($orientationParam === 'portrait') ? 'portrait' : 'landscape';
        $excelOrientation = ($orientation === 'portrait')
            ? \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT
            : \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE;

        $payload = $this->buildMapPerjalananPayload($filterPekanId, $filterBulan);
        $cfg = $payload['rab_config'];
        $pekanList = $payload['pekan'];

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);

        $headerStyle = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText'   => true,
            ],
            'borders'   => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ];

        $cellBorder = [
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
            'alignment' => ['vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ];

        $totalStyle = [
            'font'    => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '0F172A']],
            'fill'    => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
        ];

        // ============================================================
        // SHEET 1: RAB & RINGKASAN PERJALANAN
        // ============================================================
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('RAB & Ringkasan');

        $sheet1->setCellValue('A1', 'RENCANA JADWAL PERJALANAN DINAS & RAB LABELISASI ASET BMN');
        $sheet1->mergeCells('A1:R1');
        $sheet1->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('0F172A');

        $sheet1->setCellValue('A2', 'SATUAN KERJA PELAKSANAAN PRASARANA STRATEGIS PROVINSI RIAU');
        $sheet1->mergeCells('A2:R2');
        $sheet1->getStyle('A2')->getFont()->setBold(true)->setSize(11)->getColor()->setRGB('334155');

        $sheet1->setCellValue('A3', 'Periode: ' . $payload['periode_global'] . ' | Tim Pelaksana: ' . $cfg['jumlah_personil'] . ' Personil Tim Inti (' . implode(', ', $cfg['tim_inti']) . ') | ' . $cfg['golongan']);
        $sheet1->mergeCells('A3:R3');
        $sheet1->getStyle('A3')->getFont()->setSize(10)->getColor()->setRGB('475569');

        $sheet1->setCellValue('A4', 'Standar Biaya: Uang Harian Rp ' . number_format($cfg['tarif_harian'], 0, ',', '.') . '/OH | Penginapan Rp ' . number_format($cfg['tarif_penginapan'], 0, ',', '.') . '/kamar/mlm (' . $cfg['jumlah_kamar'] . ' kmr) | Sewa Kendaraan Rp ' . number_format($cfg['tarif_sewa_kendaraan'], 0, ',', '.') . '/hr | Transport Lokal Rp ' . number_format($cfg['tarif_transport_lokal'], 0, ',', '.') . '/OK');
        $sheet1->mergeCells('A4:R4');
        $sheet1->getStyle('A4')->getFont()->setItalic(true)->setSize(9.5)->getColor()->setRGB('0F766E');

        $sheet1->setCellValue('A5', 'Catatan: ' . $payload['catatan_jadwal']);
        $sheet1->mergeCells('A5:R5');
        $sheet1->getStyle('A5')->getFont()->setSize(9.5)->getColor()->setRGB('475569');

        $headers1 = [
            'A7' => 'Tim',
            'B7' => 'Nama Tim / Wilayah',
            'C7' => 'Periode',
            'D7' => 'Sekolah',
            'E7' => 'Aset BMN',
            'F7' => 'Hari Dinas',
            'G7' => 'Malam Inap',
            'H7' => 'Uang Harian (Rp)',
            'I7' => 'Penginapan (Rp)',
            'J7' => 'Sewa Kendaraan (Rp)',
            'K7' => 'Travel (Rp)',
            'L7' => 'BBM (Rp)',
            'M7' => 'Tol (Rp)',
            'N7' => 'Speedboat / RORO (Rp)',
            'O7' => 'Transport Lokal (Rp)',
            'P7' => 'Subtotal RAB (Rp)',
            'Q7' => 'Rincian Transportasi & Logistik',
            'R7' => 'Anggota Berangkat',
        ];
        foreach ($headers1 as $cell => $label) {
            $sheet1->setCellValue($cell, $label);
        }
        $sheet1->getStyle('A7:R7')->applyFromArray($headerStyle);
        $sheet1->getRowDimension(7)->setRowHeight(28);

        $row = 8;
        foreach ($pekanList as $p) {
            $r = $p['rab'];
            $anggotaList = is_array($r['anggota'] ?? null) ? $r['anggota'] : ($p['anggota'] ?? []);
            $anggotaText = $anggotaList !== []
                ? ((int) ($r['jumlah_personil'] ?? count($anggotaList)) . ' org: ' . implode(', ', $anggotaList))
                : '-';

            $sheet1->setCellValue('A' . $row, 'Tim ' . $p['id']);
            $sheet1->setCellValue('B' . $row, preg_replace('/^(?:Pekan|Tim) \d+:\s*/', '', (string) $p['label']));
            $sheet1->setCellValue('C' . $row, $p['periode']);
            $sheet1->setCellValue('D' . $row, (int) $p['total_sekolah']);
            $sheet1->setCellValue('E' . $row, (int) $p['total_aset']);
            $sheet1->setCellValue('F' . $row, (int) $r['hari_dinas']);
            $sheet1->setCellValue('G' . $row, (int) $r['malam_inap']);
            $sheet1->setCellValue('H' . $row, (int) $r['uang_harian']);
            $sheet1->setCellValue('I' . $row, (int) $r['penginapan']);
            $sheet1->setCellValue('J' . $row, (int) $r['sewa_kendaraan']);
            $sheet1->setCellValue('K' . $row, (int) ($r['travel_total'] ?? 0));
            $sheet1->setCellValue('L' . $row, (int) $r['bbm']);
            $sheet1->setCellValue('M' . $row, (int) $r['tol']);
            $sheet1->setCellValue('N' . $row, (int) $r['penyeberangan']);
            $sheet1->setCellValue('O' . $row, (int) $r['transport_lokal']);
            $sheet1->setCellValue('P' . $row, '=SUM(H' . $row . ':O' . $row . ')');
            $sheet1->setCellValue('Q' . $row, $r['ket_transport']);
            $sheet1->setCellValue('R' . $row, $anggotaText);

            $sheet1->getStyle('A' . $row . ':R' . $row)->applyFromArray($cellBorder);
            $sheet1->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('C' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('D' . $row . ':G' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle('E' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet1->getStyle('H' . $row . ':P' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet1->getStyle('P' . $row)->getFont()->setBold(true)->getColor()->setRGB('047857');
            $row++;
        }

        $lastDataRow = $row - 1;
        $sheet1->setCellValue('A' . $row, 'TOTAL');
        $sheet1->mergeCells('A' . $row . ':C' . $row);
        if ($lastDataRow >= 8) {
            foreach (['D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P'] as $col) {
                $sheet1->setCellValue($col . $row, '=SUM(' . $col . '8:' . $col . $lastDataRow . ')');
            }
        }
        $sheet1->setCellValue('Q' . $row, 'Grand Total Estimasi RAB');
        $sheet1->setCellValue('R' . $row, '');
        $sheet1->getStyle('A' . $row . ':R' . $row)->applyFromArray($totalStyle);
        $sheet1->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $sheet1->getStyle('D' . $row . ':G' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet1->getStyle('E' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet1->getStyle('H' . $row . ':P' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet1->getStyle('P' . $row)->getFont()->setBold(true)->getColor()->setRGB('047857');
        $sheet1->getRowDimension($row)->setRowHeight(24);

        // Info Kelanjutan & Ketentuan Hari Libur / Cuti Bersama di bawah TOTAL
        $kel = $payload['kelanjutan'] ?? [];
        $infoRow = $row + 2;
        $sheet1->setCellValue('A' . $infoRow, 'INFORMASI KELANJUTAN PELAKSANAAN:');
        $sheet1->mergeCells('A' . $infoRow . ':R' . $infoRow);
        $sheet1->getStyle('A' . $infoRow)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB(! empty($kel['ada_lanjutan']) ? 'B45309' : '047857');
        $infoRow++;

        $sheet1->setCellValue('A' . $infoRow, (string) ($kel['ringkasan'] ?? ''));
        $sheet1->mergeCells('A' . $infoRow . ':R' . $infoRow);
        $sheet1->getStyle('A' . $infoRow)->getFont()->setSize(9.5)->getColor()->setRGB('1E293B');
        $infoRow++;

        if (! empty($kel['ada_lanjutan']) && ! empty($kel['daftar'])) {
            foreach ($kel['daftar'] as $nxt) {
                $sheet1->setCellValue(
                    'A' . $infoRow,
                    '  • ' . $nxt['label'] . ' (' . $nxt['bulan_label'] . ' | ' . $nxt['periode'] . ') — ' . $nxt['total_sekolah'] . ' sekolah (' . number_format($nxt['total_aset'], 0, ',', '.') . ' aset BMN)'
                );
                $sheet1->mergeCells('A' . $infoRow . ':R' . $infoRow);
                $sheet1->getStyle('A' . $infoRow)->getFont()->setSize(9)->getColor()->setRGB('475569');
                $infoRow++;
            }
        }

        $infoRow++;
        $sheet1->setCellValue('A' . $infoRow, 'KETENTUAN HARI LIBUR NASIONAL, CUTI BERSAMA & AKHIR PEKAN:');
        $sheet1->mergeCells('A' . $infoRow . ':R' . $infoRow);
        $sheet1->getStyle('A' . $infoRow)->getFont()->setBold(true)->setSize(9.5)->getColor()->setRGB('991B1B');
        $infoRow++;

        $sheet1->setCellValue('A' . $infoRow, 'Libur Nasional & Cuti Bersama TIDAK MASUK: ' . implode(' | ', $payload['hari_libur'] ?? []));
        $sheet1->mergeCells('A' . $infoRow . ':R' . $infoRow);
        $sheet1->getStyle('A' . $infoRow)->getFont()->setSize(9)->getColor()->setRGB('475569');
        $infoRow++;

        $sheet1->setCellValue('A' . $infoRow, 'Sabtu & Minggu: Tentatif (tidak dijadwalkan sebagai hari kerja wajib, menyesuaikan kebutuhan lapangan).');
        $sheet1->mergeCells('A' . $infoRow . ':R' . $infoRow);
        $sheet1->getStyle('A' . $infoRow)->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('475569');

        $colWidths1 = [
            'A' => 11, 'B' => 34, 'C' => 18, 'D' => 9, 'E' => 11,
            'F' => 10, 'G' => 10, 'H' => 16, 'I' => 16, 'J' => 17,
            'K' => 15, 'L' => 13, 'M' => 12, 'N' => 18, 'O' => 16, 'P' => 18, 'Q' => 44, 'R' => 36,
        ];
        foreach ($colWidths1 as $col => $w) {
            $sheet1->getColumnDimension($col)->setWidth($w);
        }
        $sheet1->freezePane('A8');
        $sheet1->getPageSetup()->setOrientation($excelOrientation);
        $sheet1->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
        $sheet1->getPageSetup()->setFitToWidth(1)->setFitToHeight(0);

        // ============================================================
        // SHEET 2: JADWAL RINCI SEKOLAH
        // ============================================================
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Jadwal Rinci Sekolah');

        $sheet2->setCellValue('A1', 'JADWAL RINCI KUNJUNGAN MONITORING & LABELISASI ASET BMN');
        $sheet2->mergeCells('A1:M1');
        $sheet2->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('0F172A');

        $sheet2->setCellValue('A2', 'Satker PPS Provinsi Riau | Periode: ' . $payload['periode_global']);
        $sheet2->mergeCells('A2:M2');
        $sheet2->getStyle('A2')->getFont()->setBold(true)->setSize(10.5)->getColor()->setRGB('334155');

        $headers2 = [
            'A4' => 'No',
            'B4' => 'Tim',
            'C4' => 'Periode Tim',
            'D4' => 'Hari & Tanggal Kunjungan',
            'E4' => 'Paket Kegiatan',
            'F4' => 'NPSN',
            'G4' => 'Nama Sekolah / Madrasah',
            'H4' => 'Kecamatan',
            'I4' => 'Kabupaten / Kota',
            'J4' => 'Estimasi Aset BMN',
            'K4' => 'Anggota Berangkat',
            'L4' => 'Akomodasi / Inap',
            'M4' => 'Moda Transportasi',
        ];
        foreach ($headers2 as $cell => $label) {
            $sheet2->setCellValue($cell, $label);
        }
        $sheet2->getStyle('A4:M4')->applyFromArray($headerStyle);
        $sheet2->getRowDimension(4)->setRowHeight(26);

        $r2 = 5;
        $no = 1;
        foreach ($pekanList as $p) {
            $anggotaPekan = is_array($p['rab']['anggota'] ?? null) ? $p['rab']['anggota'] : ($p['anggota'] ?? []);
            $anggotaLabel = $anggotaPekan !== []
                ? ((int) ($p['rab']['jumlah_personil'] ?? count($anggotaPekan)) . ' org: ' . implode(', ', $anggotaPekan))
                : '-';
            foreach ($p['sekolah'] as $s) {
                $sheet2->setCellValue('A' . $r2, $no++);
                $sheet2->setCellValue('B' . $r2, 'Tim ' . $p['id']);
                $sheet2->setCellValue('C' . $r2, $p['periode']);
                $sheet2->setCellValue('D' . $r2, $s['jadwal_tgl']);
                $sheet2->setCellValue('E' . $r2, $s['nama_paket']);
                $sheet2->setCellValueExplicit('F' . $r2, (string) $s['npsn'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet2->setCellValue('G' . $r2, $s['nama']);
                $sheet2->setCellValue('H' . $r2, $s['kecamatan']);
                $sheet2->setCellValue('I' . $r2, $s['kabupaten']);
                $sheet2->setCellValue('J' . $r2, (int) $s['estimasi_aset']);
                $sheet2->setCellValue('K' . $r2, $anggotaLabel);
                $sheet2->setCellValue('L' . $r2, $s['status_inap']);
                $sheet2->setCellValue('M' . $r2, $p['moda']);

                $sheet2->getStyle('A' . $r2 . ':M' . $r2)->applyFromArray($cellBorder);
                $sheet2->getStyle('A' . $r2 . ':C' . $r2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet2->getStyle('F' . $r2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet2->getStyle('J' . $r2)->getNumberFormat()->setFormatCode('#,##0');
                $r2++;
            }
        }

        $lastRow2 = $r2 - 1;
        $sheet2->setCellValue('A' . $r2, 'TOTAL SEKOLAH: ' . ($no - 1) . ' Sekolah / Madrasah');
        $sheet2->mergeCells('A' . $r2 . ':I' . $r2);
        if ($lastRow2 >= 5) {
            $sheet2->setCellValue('J' . $r2, '=SUM(J5:J' . $lastRow2 . ')');
        }
        $sheet2->setCellValue('K' . $r2, 'Tuntas Pra-Ramadan 1448 H');
        $sheet2->mergeCells('K' . $r2 . ':M' . $r2);
        $sheet2->getStyle('A' . $r2 . ':M' . $r2)->applyFromArray($totalStyle);
        $sheet2->getStyle('A' . $r2)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $sheet2->getStyle('J' . $r2)->getNumberFormat()->setFormatCode('#,##0');
        $sheet2->getRowDimension($r2)->setRowHeight(22);

        $colWidths2 = [
            'A' => 6, 'B' => 11, 'C' => 17, 'D' => 23, 'E' => 16, 'F' => 13,
            'G' => 34, 'H' => 20, 'I' => 20, 'J' => 16, 'K' => 36, 'L' => 24, 'M' => 32,
        ];
        foreach ($colWidths2 as $col => $w) {
            $sheet2->getColumnDimension($col)->setWidth($w);
        }
        $sheet2->freezePane('A5');
        $sheet2->getPageSetup()->setOrientation($excelOrientation);
        $sheet2->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
        $sheet2->getPageSetup()->setFitToWidth(1)->setFitToHeight(0);

        // ============================================================
        // SHEET 3: KALENDER INFORMATIF JADWAL PERJALANAN & TIM
        // ============================================================
        $calendarMonths = $payload['calendar_months'] ?? [];
        if ($calendarMonths !== []) {
            $sheet3 = $spreadsheet->createSheet();
            $sheet3->setTitle('Kalender Jadwal');

            $sheet3->setCellValue('A1', 'KALENDER INFORMATIF JADWAL PERJALANAN DINAS & PENUGASAN TIM');
            $sheet3->mergeCells('A1:G1');
            $sheet3->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('0F172A');

            $sheet3->setCellValue('A2', 'Satker PPS Provinsi Riau | Periode: ' . $payload['periode_global'] . ' | Merah = Libur Nasional/Cuti Bersama | Biru Muda = Hari Dinas Tim | Abu-abu = Sabtu/Minggu (Tentatif)');
            $sheet3->mergeCells('A2:G2');
            $sheet3->getStyle('A2')->getFont()->setSize(9.5)->getColor()->setRGB('475569');

            $calRow = 4;
            $dayNames = ['A' => 'Senin', 'B' => 'Selasa', 'C' => 'Rabu', 'D' => 'Kamis', 'E' => 'Jumat', 'F' => 'Sabtu (Tentatif)', 'G' => 'Minggu'];
            $colLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];

            foreach ($calendarMonths as $calMonth) {
                $sheet3->setCellValue('A' . $calRow, strtoupper((string) ($calMonth['label'] ?? '')));
                $sheet3->mergeCells('A' . $calRow . ':G' . $calRow);
                $sheet3->getStyle('A' . $calRow . ':G' . $calRow)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
                    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
                ]);
                $sheet3->getRowDimension($calRow)->setRowHeight(24);
                $calRow++;

                foreach ($dayNames as $colL => $dLbl) {
                    $sheet3->setCellValue($colL . $calRow, $dLbl);
                }
                $sheet3->getStyle('A' . $calRow . ':G' . $calRow)->applyFromArray($headerStyle);
                $sheet3->getStyle('F' . $calRow)->getFill()->getStartColor()->setRGB('475569');
                $sheet3->getStyle('G' . $calRow)->getFill()->getStartColor()->setRGB('991B1B');
                $sheet3->getRowDimension($calRow)->setRowHeight(22);
                $calRow++;

                foreach (($calMonth['weeks'] ?? []) as $weekRow) {
                    $maxLines = 3;
                    foreach ($weekRow as $cIdx => $cell) {
                        $colL = $colLetters[$cIdx];
                        $coord = $colL . $calRow;
                        if ($cell === null) {
                            $sheet3->setCellValue($coord, '');
                            $sheet3->getStyle($coord)->applyFromArray($cellBorder);
                            $sheet3->getStyle($coord)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('F1F5F9');
                            continue;
                        }

                        $lines = [(string) $cell['day']];
                        if (! empty($cell['holiday'])) {
                            $lines[] = 'LIBUR: ' . $cell['holiday'];
                        }
                        foreach (($cell['events'] ?? []) as $ev) {
                            $lines[] = '[T' . $ev['trip_id'] . '] ' . $ev['short_title'] . ' (' . $ev['personil'] . ' org)';
                            foreach (($ev['schools'] ?? []) as $scName) {
                                $lines[] = '  • ' . $scName;
                            }
                        }
                        if (count($lines) > $maxLines) {
                            $maxLines = count($lines);
                        }

                        $sheet3->setCellValue($coord, implode("\n", $lines));
                        $sheet3->getStyle($coord)->applyFromArray($cellBorder);
                        $sheet3->getStyle($coord)->getAlignment()->setWrapText(true)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
                        $sheet3->getStyle($coord)->getFont()->setSize(8.5);

                        if (! empty($cell['holiday'])) {
                            $sheet3->getStyle($coord)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FEE2E2');
                            $sheet3->getStyle($coord)->getFont()->getColor()->setRGB('991B1B');
                        } elseif (! empty($cell['events'])) {
                            $sheet3->getStyle($coord)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('EFF6FF');
                            $sheet3->getStyle($coord)->getFont()->getColor()->setRGB('0F172A');
                        } elseif (! empty($cell['is_sun'])) {
                            $sheet3->getStyle($coord)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FEF2F2');
                            $sheet3->getStyle($coord)->getFont()->getColor()->setRGB('B91C1C');
                        } elseif (! empty($cell['is_sat'])) {
                            $sheet3->getStyle($coord)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
                            $sheet3->getStyle($coord)->getFont()->getColor()->setRGB('475569');
                        }
                    }
                    $sheet3->getRowDimension($calRow)->setRowHeight(max(44, $maxLines * 14));
                    $calRow++;
                }
                $calRow++;
            }

            foreach ($colLetters as $colL) {
                $sheet3->getColumnDimension($colL)->setWidth(24);
            }
            $sheet3->getPageSetup()->setOrientation($excelOrientation);
            $sheet3->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
            $sheet3->getPageSetup()->setFitToWidth(1)->setFitToHeight(0);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $suffixParts = [];
        if ($filterBulan !== null) {
            $suffixParts[] = 'Bulan_' . $filterBulan;
        }
        if ($filterPekanId !== null) {
            $suffixParts[] = 'Pekan_' . $filterPekanId;
        }
        $suffix = $suffixParts !== [] ? ('_' . implode('_', $suffixParts)) : '_Semua_Pekan';
        $filename = 'Jadwal_dan_RAB_Perjalanan_BMN_Riau' . $suffix . '_' . ucfirst($orientation) . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function mapPerjalananExportPdf()
    {
        $pekanParam = trim((string) $this->request->getGet('pekan'));
        $filterPekanId = ($pekanParam !== '' && $pekanParam !== 'all' && ctype_digit($pekanParam))
            ? (int) $pekanParam
            : null;

        $bulanParam = trim((string) $this->request->getGet('bulan'));
        $filterBulan = ($bulanParam !== '' && $bulanParam !== 'all' && preg_match('/^\d{4}-\d{2}$/', $bulanParam))
            ? $bulanParam
            : null;

        $orientationParam = strtolower(trim((string) $this->request->getGet('orientation')));
        $orientation = ($orientationParam === 'portrait') ? 'portrait' : 'landscape';

        $payload = $this->buildMapPerjalananPayload($filterPekanId, $filterBulan);

        $html = view('admin/map_perjalanan_pdf', [
            'payload'       => $payload,
            'filterPekanId' => $filterPekanId,
            'filterBulan'   => $filterBulan,
            'orientation'   => $orientation,
        ]);

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', $orientation);
        $dompdf->render();

        $suffixParts = [];
        if ($filterBulan !== null) {
            $suffixParts[] = 'Bulan_' . $filterBulan;
        }
        if ($filterPekanId !== null) {
            $suffixParts[] = 'Pekan_' . $filterPekanId;
        }
        $suffix = $suffixParts !== [] ? ('_' . implode('_', $suffixParts)) : '_Semua_Pekan';
        $filename = 'Jadwal_dan_RAB_Perjalanan_BMN_Riau' . $suffix . '_' . ucfirst($orientation) . '.pdf';

        $isInline = in_array(strtolower(trim((string) $this->request->getGet('inline'))), ['1', 'true', 'yes'], true);
        $dompdf->stream($filename, ['Attachment' => ! $isInline]);
        exit;
    }

    public function mapPerjalananRabSave()
    {
        $db = db_connect();
        $overrides = $this->loadMapPerjalananOverrides($db);
        if (! isset($overrides['global']) || ! is_array($overrides['global'])) {
            $overrides['global'] = [];
        }
        if (! isset($overrides['pekan']) || ! is_array($overrides['pekan'])) {
            $overrides['pekan'] = [];
        }

        $mode = trim((string) $this->request->getPost('mode'));

        if ($mode === 'global') {
            $personil = max(1, (int) $this->request->getPost('jumlah_personil'));
            $kamar = max(1, (int) $this->request->getPost('jumlah_kamar'));
            $tarifHarian = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('tarif_harian')));
            $tarifPenginapan = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('tarif_penginapan')));
            $tarifSewa = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('tarif_sewa_kendaraan')));
            $tarifLokal = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('tarif_transport_lokal')));
            $timPost = $this->request->getPost('tim_inti');
            if (is_array($timPost)) {
                $timArr = array_values(array_unique(array_filter(array_map('trim', $timPost), static fn ($v) => $v !== '')));
            } else {
                $timRaw = trim((string) $timPost);
                $timArr = array_values(array_unique(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $timRaw) ?: []), static fn ($v) => $v !== '')));
            }

            $overrides['global'] = [
                'jumlah_personil'       => $personil,
                'jumlah_kamar'          => $kamar,
                'tarif_harian'          => $tarifHarian,
                'tarif_penginapan'      => $tarifPenginapan,
                'tarif_sewa_kendaraan'  => $tarifSewa,
                'tarif_transport_lokal' => $tarifLokal,
                'tim_inti'              => $timArr,
                'periode_global'        => trim((string) $this->request->getPost('periode_global')),
            ];
            $msg = 'Pengaturan global RAB berhasil disimpan.';
        } elseif ($mode === 'trip_save') {
            if (! isset($overrides['trips']) || ! is_array($overrides['trips'])) {
                $overrides['trips'] = $this->seedDynamicTripsFromPayload();
            }

            $tripId = (int) $this->request->getPost('trip_id');
            $namaTim = trim((string) $this->request->getPost('nama_tim'));
            $tglMulai = trim((string) $this->request->getPost('tgl_mulai'));
            $tglSelesai = trim((string) $this->request->getPost('tgl_selesai'));
            if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglMulai)) {
                $tglMulai = '2026-12-14';
            }
            if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglSelesai) || $tglSelesai < $tglMulai) {
                $tglSelesai = $tglMulai;
            }
            $periode = trim((string) $this->request->getPost('periode'));
            if ($periode === '') {
                $periode = $this->formatPeriodeRangeIndo($tglMulai, $tglSelesai);
            }

            $validRouteTypes = ['darat', 'inhil', 'meranti', 'dumai_rupat', 'bengkalis'];
            $routeTypeRaw = trim((string) $this->request->getPost('route_type'));
            $routeType = in_array($routeTypeRaw, $validRouteTypes, true) ? $routeTypeRaw : 'darat';

            $color = trim((string) $this->request->getPost('color'));
            if (! preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
                $palette = ['#D81B60', '#1E88E5', '#00ACC1', '#43A047', '#8E24AA', '#FB8C00', '#3949AB', '#E53935', '#00897B', '#F4511E'];
                $color = $palette[count($overrides['trips']) % count($palette)];
            }

            $anggotaPost = $this->request->getPost('anggota');
            $anggotaArr = [];
            if (is_array($anggotaPost)) {
                $anggotaArr = array_values(array_unique(array_filter(array_map('trim', $anggotaPost), static fn ($v) => $v !== '')));
            }

            $sekNpsns = $this->request->getPost('sekolah_npsn');
            $sekTgls  = $this->request->getPost('sekolah_tgl');
            $sekInaps = $this->request->getPost('sekolah_inap');
            $sekolahArr = [];
            $seenNpsn = [];
            if (is_array($sekNpsns)) {
                $cntSek = count($sekNpsns);
                for ($i = 0; $i < $cntSek; $i++) {
                    $nKey = trim((string) ($sekNpsns[$i] ?? ''));
                    if ($nKey === '' || isset($seenNpsn[$nKey])) {
                        continue;
                    }
                    $seenNpsn[$nKey] = true;
                    $sekolahArr[] = [
                        'npsn' => $nKey,
                        'tgl'  => trim((string) ($sekTgls[$i] ?? '')),
                        'inap' => trim((string) ($sekInaps[$i] ?? '')),
                    ];
                }
            }

            $validCats = ['sewa', 'travel', 'bbm', 'tol', 'penyeberangan', 'lokal', 'lainnya'];
            $cats   = $this->request->getPost('item_kategori');
            $urais  = $this->request->getPost('item_uraian');
            $qtys   = $this->request->getPost('item_qty');
            $kalis  = $this->request->getPost('item_kali');
            $hargas = $this->request->getPost('item_harga');
            $items = [];
            if (is_array($cats)) {
                $cntIt = count($cats);
                for ($i = 0; $i < $cntIt; $i++) {
                    $catRaw = (string) ($cats[$i] ?? 'lainnya');
                    $cat = in_array($catRaw, $validCats, true) ? $catRaw : 'lainnya';
                    $uraian = trim((string) ($urais[$i] ?? ''));
                    $qty = max(0, (int) ($qtys[$i] ?? 0));
                    $kali = max(0, (int) ($kalis[$i] ?? 0));
                    $harga = max(0, (int) preg_replace('/\D/', '', (string) ($hargas[$i] ?? '0')));
                    if ($uraian === '' && $harga === 0) {
                        continue;
                    }
                    $items[] = [
                        'kategori' => $cat,
                        'uraian'   => $uraian !== '' ? $uraian : ucfirst($cat),
                        'qty'      => $qty,
                        'kali'     => $kali,
                        'harga'    => $harga,
                    ];
                }
            }

            $moda = trim((string) $this->request->getPost('moda'));
            if ($moda === '') {
                $modaMap = [
                    'darat'       => 'Kendaraan Sewa / Travel (Jalur Darat)',
                    'inhil'       => 'Kendaraan Darat + Speedboat',
                    'meranti'     => 'Kendaraan Darat + Speedboat + Lokal',
                    'dumai_rupat' => 'Kendaraan Darat + Kapal RORO KMP',
                    'bengkalis'   => 'Kendaraan Darat + Kapal RORO KMP',
                ];
                $moda = $modaMap[$routeType] ?? 'Kendaraan Operasional / Travel';
            }
            $koridor = trim((string) $this->request->getPost('koridor'));

            $maxId = 0;
            $foundIdx = null;
            foreach ($overrides['trips'] as $idx => $existing) {
                $eid = (int) ($existing['id'] ?? 0);
                if ($eid > $maxId) {
                    $maxId = $eid;
                }
                if ($tripId > 0 && $eid === $tripId) {
                    $foundIdx = $idx;
                }
            }
            $finalId = ($foundIdx !== null) ? $tripId : ($maxId + 1);
            if ($namaTim === '') {
                $namaTim = 'Tim ' . $finalId;
            }

            $tripRecord = [
                'id'              => $finalId,
                'nama_tim'        => $namaTim,
                'tgl_mulai'       => $tglMulai,
                'tgl_selesai'     => $tglSelesai,
                'periode'         => $periode,
                'route_type'      => $routeType,
                'koridor'         => $koridor !== '' ? $koridor : '-',
                'moda'            => $moda,
                'color'           => $color,
                'anggota'         => $anggotaArr,
                'hari_dinas'      => max(0, (int) $this->request->getPost('hari_dinas')),
                'malam_inap'      => max(0, (int) $this->request->getPost('malam_inap')),
                'jumlah_kamar'    => max(0, (int) $this->request->getPost('jumlah_kamar_manual')),
                'sekolah'         => $sekolahArr,
                'transport_items' => $items,
            ];

            if ($foundIdx !== null) {
                $overrides['trips'][$foundIdx] = $tripRecord;
                $msg = 'Data ' . $namaTim . ' berhasil diperbarui.';
            } else {
                $overrides['trips'][] = $tripRecord;
                $msg = $namaTim . ' berhasil ditambahkan.';
            }
        } elseif ($mode === 'trip_delete') {
            if (! isset($overrides['trips']) || ! is_array($overrides['trips'])) {
                $overrides['trips'] = $this->seedDynamicTripsFromPayload();
            }
            $tripId = (int) $this->request->getPost('trip_id');
            $overrides['trips'] = array_values(array_filter(
                $overrides['trips'],
                static fn ($t) => (int) ($t['id'] ?? 0) !== $tripId
            ));
            $msg = 'Jadwal tim berhasil dihapus.';
        } elseif ($mode === 'pekan') {
            $pekanId = (int) $this->request->getPost('pekan_id');
            if ($pekanId < 1 || $pekanId > 8) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'    => 'error',
                    'message'   => 'Pekan tidak valid.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            $defaultOrder = [1, 2, 3, 4, 5, 6, 7, 8];
            $curOrder = (isset($overrides['pekan_order']) && is_array($overrides['pekan_order']) && count($overrides['pekan_order']) === 8)
                ? array_values(array_map('intval', $overrides['pekan_order']))
                : $defaultOrder;
            $origIdPost = (int) $this->request->getPost('orig_id');
            $targetOrigId = ($origIdPost >= 1 && $origIdPost <= 8)
                ? $origIdPost
                : (int) ($curOrder[$pekanId - 1] ?? $pekanId);

            $anggotaPost = $this->request->getPost('anggota');
            $anggotaArr = [];
            if (is_array($anggotaPost)) {
                $anggotaArr = array_values(array_unique(array_filter(array_map('trim', $anggotaPost), static fn ($v) => $v !== '')));
            }

            $pekanPayload = [
                'periode'    => trim((string) $this->request->getPost('periode')),
                'anggota'    => $anggotaArr,
                'hari_dinas' => max(0, (int) $this->request->getPost('hari_dinas')),
                'malam_inap' => max(0, (int) $this->request->getPost('malam_inap')),
                'jumlah_kamar' => max(0, (int) $this->request->getPost('jumlah_kamar_manual')),
            ];

            $sekNpsns = $this->request->getPost('sekolah_npsn');
            $sekTgls  = $this->request->getPost('sekolah_tgl');
            $sekInaps = $this->request->getPost('sekolah_inap');
            if (is_array($sekNpsns)) {
                $sekJadwal = [];
                $cntSek = count($sekNpsns);
                for ($i = 0; $i < $cntSek; $i++) {
                    $npsnKey = trim((string) ($sekNpsns[$i] ?? ''));
                    if ($npsnKey === '') {
                        continue;
                    }
                    $sekJadwal[$npsnKey] = [
                        'tgl'  => trim((string) ($sekTgls[$i] ?? '')),
                        'inap' => trim((string) ($sekInaps[$i] ?? '')),
                    ];
                }
                if ($sekJadwal !== []) {
                    $pekanPayload['sekolah_jadwal'] = $sekJadwal;
                }
            }

            if ((string) $this->request->getPost('has_transport_items') === '1') {
                $validCats = ['sewa', 'travel', 'bbm', 'tol', 'penyeberangan', 'lokal', 'lainnya'];
                $cats   = $this->request->getPost('item_kategori');
                $urais  = $this->request->getPost('item_uraian');
                $qtys   = $this->request->getPost('item_qty');
                $kalis  = $this->request->getPost('item_kali');
                $hargas = $this->request->getPost('item_harga');

                $items = [];
                if (is_array($cats)) {
                    $count = count($cats);
                    for ($i = 0; $i < $count; $i++) {
                        $catRaw = (string) ($cats[$i] ?? 'lainnya');
                        $cat = in_array($catRaw, $validCats, true) ? $catRaw : 'lainnya';
                        $uraian = trim((string) ($urais[$i] ?? ''));
                        $qty = max(0, (int) ($qtys[$i] ?? 0));
                        $kali = max(0, (int) ($kalis[$i] ?? 0));
                        $harga = max(0, (int) preg_replace('/\D/', '', (string) ($hargas[$i] ?? '0')));
                        if ($uraian === '' && $harga === 0) {
                            continue;
                        }
                        $items[] = [
                            'kategori' => $cat,
                            'uraian'   => $uraian !== '' ? $uraian : ucfirst($cat),
                            'qty'      => $qty,
                            'kali'     => $kali,
                            'harga'    => $harga,
                        ];
                    }
                }
                $pekanPayload['transport_items'] = $items;
            } else {
                $pekanPayload['hari_sewa']     = max(0, (int) $this->request->getPost('hari_sewa'));
                $pekanPayload['travel_tarif']  = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('travel_tarif')));
                $pekanPayload['travel_kali']   = max(0, (int) $this->request->getPost('travel_kali'));
                $pekanPayload['bbm']           = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('bbm')));
                $pekanPayload['tol']           = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('tol')));
                $pekanPayload['penyeberangan'] = max(0, (int) preg_replace('/\D/', '', (string) $this->request->getPost('penyeberangan')));
                $pekanPayload['lokal_kali']    = max(0, (int) $this->request->getPost('lokal_kali'));
            }

            $overrides['pekan'][(string) $targetOrigId] = $pekanPayload;
            $msg = 'Rincian jadwal & RAB Pekan ' . $pekanId . ' berhasil disimpan.';
        } elseif ($mode === 'swap') {
            $pekanA = (int) $this->request->getPost('pekan_a');
            $pekanB = (int) $this->request->getPost('pekan_b');
            if ($pekanA < 1 || $pekanA > 8 || $pekanB < 1 || $pekanB > 8 || $pekanA === $pekanB) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'    => 'error',
                    'message'   => 'Pilih dua pekan yang berbeda untuk ditukar.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            $defaultOrder = [1, 2, 3, 4, 5, 6, 7, 8];
            $curOrder = $defaultOrder;
            if (isset($overrides['pekan_order']) && is_array($overrides['pekan_order'])) {
                $cand = array_values(array_map('intval', $overrides['pekan_order']));
                $sortedCand = $cand;
                sort($sortedCand);
                if ($sortedCand === $defaultOrder) {
                    $curOrder = $cand;
                }
            }

            $origA = $curOrder[$pekanA - 1];
            $origB = $curOrder[$pekanB - 1];
            $curOrder[$pekanA - 1] = $origB;
            $curOrder[$pekanB - 1] = $origA;
            $overrides['pekan_order'] = $curOrder;

            unset(
                $overrides['pekan'][(string) $origA]['periode'],
                $overrides['pekan'][(string) $origB]['periode'],
                $overrides['pekan'][(string) $origA]['sekolah_jadwal'],
                $overrides['pekan'][(string) $origB]['sekolah_jadwal']
            );

            $msg = 'Jadwal Pekan ' . $pekanA . ' berhasil ditukar dengan Pekan ' . $pekanB . '.';
        } elseif ($mode === 'reset_order') {
            $overrides['pekan_order'] = [1, 2, 3, 4, 5, 6, 7, 8];
            foreach ($overrides['pekan'] as $k => $v) {
                if (is_array($v)) {
                    unset($overrides['pekan'][$k]['periode'], $overrides['pekan'][$k]['sekolah_jadwal']);
                }
            }
            $msg = 'Urutan jadwal 8 pekan berhasil dikembalikan ke default.';
        } else {
            return $this->response->setStatusCode(422)->setJSON([
                'status'    => 'error',
                'message'   => 'Mode penyimpanan tidak dikenali.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $this->saveMapPerjalananOverrides($db, $overrides);

        return $this->response->setJSON([
            'status'    => 'ok',
            'message'   => $msg,
            'csrf_hash' => csrf_hash(),
            'data'      => $this->buildMapPerjalananPayload(),
        ]);
    }

    private function seedDynamicTripsFromPayload(): array
    {
        $payload = $this->buildMapPerjalananPayload();
        $trips = [];
        foreach (($payload['pekan'] ?? []) as $p) {
            $r = $p['rab'] ?? [];
            $sekArr = [];
            foreach (($p['sekolah'] ?? []) as $s) {
                $sekArr[] = [
                    'npsn' => (string) ($s['npsn'] ?? ''),
                    'tgl'  => (string) ($s['jadwal_tgl'] ?? ''),
                    'inap' => (string) ($s['status_inap'] ?? ''),
                ];
            }
            $tItems = [];
            foreach (($r['transport_items'] ?? []) as $it) {
                $tItems[] = [
                    'kategori' => (string) ($it['kategori'] ?? 'lainnya'),
                    'uraian'   => (string) ($it['uraian'] ?? ''),
                    'qty'      => (int) ($it['qty'] ?? 0),
                    'kali'     => (int) ($it['kali'] ?? 0),
                    'harga'    => (int) ($it['harga'] ?? 0),
                ];
            }
            $trips[] = [
                'id'              => (int) ($p['id'] ?? (count($trips) + 1)),
                'nama_tim'        => (string) ($p['label'] ?? ''),
                'tgl_mulai'       => (string) ($p['tgl_mulai'] ?? '2026-12-14'),
                'tgl_selesai'     => (string) ($p['tgl_selesai'] ?? '2026-12-17'),
                'periode'         => (string) ($p['periode'] ?? ''),
                'route_type'      => (string) ($p['route_type'] ?? 'darat'),
                'koridor'         => (string) ($p['koridor'] ?? '-'),
                'moda'            => (string) ($p['moda'] ?? ''),
                'color'           => (string) ($p['color'] ?? '#1E88E5'),
                'anggota'         => is_array($r['anggota'] ?? null) ? $r['anggota'] : [],
                'hari_dinas'      => (int) ($r['hari_dinas'] ?? 1),
                'malam_inap'      => (int) ($r['malam_inap'] ?? 0),
                'jumlah_kamar'    => (int) ($r['jumlah_kamar_manual'] ?? 0),
                'sekolah'         => $sekArr,
                'transport_items' => $tItems,
            ];
        }
        return $trips;
    }

    private function formatBulanLabelIndo(string $ym): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        if (! preg_match('/^(\d{4})-(\d{2})$/', $ym, $m)) {
            return $ym;
        }
        $mNum = (int) $m[2];
        return ($months[$mNum] ?? $m[2]) . ' ' . $m[1];
    }

    private function formatPeriodeRangeIndo(string $startIso, string $endIso): string
    {
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $ts1 = strtotime($startIso);
        $ts2 = strtotime($endIso);
        if (! $ts1 || ! $ts2) {
            return $startIso . ' - ' . $endIso;
        }
        $d1 = date('d', $ts1);
        $m1 = $months[(int) date('n', $ts1)] ?? date('M', $ts1);
        $y1 = date('Y', $ts1);
        $d2 = date('d', $ts2);
        $m2 = $months[(int) date('n', $ts2)] ?? date('M', $ts2);
        $y2 = date('Y', $ts2);

        if ($y1 === $y2 && $m1 === $m2) {
            return $d1 . ' - ' . $d2 . ' ' . $m2 . ' ' . $y2;
        }
        if ($y1 === $y2) {
            return $d1 . ' ' . $m1 . ' - ' . $d2 . ' ' . $m2 . ' ' . $y2;
        }
        return $d1 . ' ' . $m1 . ' ' . $y1 . ' - ' . $d2 . ' ' . $m2 . ' ' . $y2;
    }

    private function formatFullDateIndo(string $isoDate): string
    {
        $days = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu',
        ];
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $ts = strtotime($isoDate);
        if (! $ts) {
            return $isoDate;
        }
        $dayName = $days[(int) date('w', $ts)] ?? '';
        $d = date('d', $ts);
        $m = $months[(int) date('n', $ts)] ?? date('M', $ts);
        $y = date('Y', $ts);
        return $dayName . ', ' . $d . ' ' . $m . ' ' . $y;
    }

    private function buildCalendarMonthsData(array $pekanList): array
    {
        if ($pekanList === []) {
            return [];
        }

        $holidays = [
            '2026-12-24' => 'Cuti Bersama Natal',
            '2026-12-25' => 'Hari Raya Natal',
            '2027-01-01' => 'Tahun Baru 2027',
            '2027-01-05' => 'Isra Mikraj Nabi SAW',
            '2027-02-05' => 'Cuti Bersama Imlek',
            '2027-02-06' => 'Tahun Baru Imlek 2578',
        ];

        $monthLabelsIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $monthSet = [];
        $eventsByDate = [];

        foreach ($pekanList as $p) {
            $tripId = (int) ($p['id'] ?? 0);
            $rawLabel = (string) ($p['label'] ?? '');
            $shortTitle = trim((string) preg_replace('/^(?:Pekan|Tim)\s+\d+:\s*/i', '', $rawLabel));
            if ($shortTitle === '') {
                $shortTitle = 'Tim ' . $tripId;
            }
            $color = (string) ($p['color'] ?? '#1d4ed8');
            $anggota = is_array($p['rab']['anggota'] ?? null)
                ? $p['rab']['anggota']
                : (is_array($p['anggota'] ?? null) ? $p['anggota'] : []);
            $personil = (int) ($p['rab']['jumlah_personil'] ?? ($anggota !== [] ? count($anggota) : 0));

            $schoolsByDate = [];
            foreach (($p['sekolah'] ?? []) as $s) {
                $scIso = $this->parseIndoDateToIso((string) ($s['jadwal_tgl'] ?? ''));
                if ($scIso !== null) {
                    $scName = trim((string) ($s['nama'] ?? 'Sekolah'));
                    $schoolsByDate[$scIso][] = $scName;
                    $monthSet[substr($scIso, 0, 7)] = true;
                }
            }

            $coveredDates = [];
            $startIso = trim((string) ($p['tgl_mulai'] ?? ''));
            $endIso = trim((string) ($p['tgl_selesai'] ?? ''));
            $startTs = $startIso !== '' ? strtotime($startIso) : false;
            $endTs = $endIso !== '' ? strtotime($endIso) : false;

            if ($startTs && $endTs && $endTs >= $startTs) {
                $curTs = $startTs;
                $guard = 0;
                while ($curTs <= $endTs && $guard < 60) {
                    $iso = date('Y-m-d', $curTs);
                    $monthSet[substr($iso, 0, 7)] = true;
                    $dow = (int) date('N', $curTs); // 1=Mon..7=Sun
                    $isHoliday = isset($holidays[$iso]);
                    $hasExplicitSchool = ! empty($schoolsByDate[$iso]);

                    if ($hasExplicitSchool || (! $isHoliday && $dow !== 7)) {
                        $eventsByDate[$iso][] = [
                            'trip_id'     => $tripId,
                            'short_title' => $shortTitle,
                            'color'       => $color,
                            'personil'    => $personil,
                            'anggota'     => $anggota,
                            'schools'     => $hasExplicitSchool ? $schoolsByDate[$iso] : ['Perjalanan / Mobilisasi'],
                        ];
                        $coveredDates[$iso] = true;
                    }

                    $curTs = strtotime('+1 day', $curTs);
                    $guard++;
                }
            } elseif (! empty($p['bulan']) && preg_match('/^\d{4}-\d{2}$/', (string) $p['bulan'])) {
                $monthSet[(string) $p['bulan']] = true;
            }

            foreach ($schoolsByDate as $scIso => $scNames) {
                if (isset($coveredDates[$scIso])) {
                    continue;
                }
                $eventsByDate[$scIso][] = [
                    'trip_id'     => $tripId,
                    'short_title' => $shortTitle,
                    'color'       => $color,
                    'personil'    => $personil,
                    'anggota'     => $anggota,
                    'schools'     => $scNames,
                ];
            }
        }

        if ($monthSet === []) {
            return [];
        }

        $ymList = array_keys($monthSet);
        sort($ymList);

        $result = [];
        foreach ($ymList as $ym) {
            if (! preg_match('/^(\d{4})-(\d{2})$/', $ym, $m)) {
                continue;
            }
            $year = (int) $m[1];
            $month = (int) $m[2];
            $firstTs = strtotime($ym . '-01');
            if (! $firstTs) {
                continue;
            }

            $daysInMonth = (int) date('t', $firstTs);
            $firstDow = (int) date('N', $firstTs); // 1=Senin..7=Minggu
            $weeks = [];
            $week = array_fill(0, $firstDow - 1, null);

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $iso = sprintf('%04d-%02d-%02d', $year, $month, $d);
                $dow = (int) date('N', strtotime($iso));
                $week[] = [
                    'iso'     => $iso,
                    'day'     => $d,
                    'dow'     => $dow,
                    'is_sat'  => ($dow === 6),
                    'is_sun'  => ($dow === 7),
                    'holiday' => $holidays[$iso] ?? '',
                    'events'  => $eventsByDate[$iso] ?? [],
                ];
                if (count($week) === 7) {
                    $weeks[] = $week;
                    $week = [];
                }
            }
            if ($week !== []) {
                while (count($week) < 7) {
                    $week[] = null;
                }
                $weeks[] = $week;
            }

            $result[] = [
                'ym'    => $ym,
                'label' => ($monthLabelsIndo[$month] ?? date('F', $firstTs)) . ' ' . $year,
                'weeks' => $weeks,
            ];
        }

        return $result;
    }

    private function parseIndoDateToIso(string $text): ?string
    {
        $text = trim($text);
        if ($text === '') {
            return null;
        }
        if (preg_match('/\b(\d{4})-(\d{2})-(\d{2})\b/', $text, $m)) {
            return $m[1] . '-' . $m[2] . '-' . $m[3];
        }
        if (preg_match('/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/', $text, $m)) {
            $day = (int) $m[1];
            $monKey = strtolower($m[2]);
            $year = (int) $m[3];
            $map = [
                'jan' => 1, 'januari' => 1, 'january' => 1,
                'feb' => 2, 'februari' => 2, 'february' => 2,
                'mar' => 3, 'maret' => 3, 'march' => 3,
                'apr' => 4, 'april' => 4,
                'mei' => 5, 'may' => 5,
                'jun' => 6, 'juni' => 6, 'june' => 6,
                'jul' => 7, 'juli' => 7, 'july' => 7,
                'agu' => 8, 'agustus' => 8, 'aug' => 8, 'august' => 8,
                'sep' => 9, 'sept' => 9, 'september' => 9,
                'okt' => 10, 'oktober' => 10, 'oct' => 10, 'october' => 10,
                'nov' => 11, 'november' => 11,
                'des' => 12, 'desember' => 12, 'dec' => 12, 'december' => 12,
            ];
            if (isset($map[$monKey]) && checkdate($map[$monKey], $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $map[$monKey], $day);
            }
        }
        return null;
    }

    private function buildKetTransportFromItems(array $items): string
    {
        $fmt = static fn (int $n): string => 'Rp ' . number_format($n, 0, ',', '.');
        $parts = [];

        foreach ($items as $it) {
            $sub = (int) ($it['subtotal'] ?? 0);
            if ($sub <= 0) {
                continue;
            }
            $uraian = trim((string) ($it['uraian'] ?? 'Item'));
            $qty = (int) ($it['qty'] ?? 1);
            $kali = (int) ($it['kali'] ?? 1);
            $harga = (int) ($it['harga'] ?? 0);

            if ($qty > 1 && $kali > 1) {
                $parts[] = $uraian . ' (' . $qty . ' × ' . $kali . ' × ' . $fmt($harga) . ' = ' . $fmt($sub) . ')';
            } elseif ($qty > 1) {
                $parts[] = $uraian . ' (' . $qty . ' × ' . $fmt($harga) . ' = ' . $fmt($sub) . ')';
            } elseif ($kali > 1) {
                $parts[] = $uraian . ' (' . $kali . ' × ' . $fmt($harga) . ' = ' . $fmt($sub) . ')';
            } else {
                $parts[] = $uraian . ' (' . $fmt($sub) . ')';
            }
        }

        return $parts !== [] ? implode("\n", $parts) : '-';
    }

    public function mapPerjalananRabReset()
    {
        $db = db_connect();
        $this->ensureMapPerjalananRabTable($db);
        $db->table('map_perjalanan_rab_config')->where('config_key', 'default')->delete();

        return $this->response->setJSON([
            'status'    => 'ok',
            'message'   => 'Pengaturan & rincian RAB berhasil dikembalikan ke default.',
            'csrf_hash' => csrf_hash(),
            'data'      => $this->buildMapPerjalananPayload(),
        ]);
    }

    private function ensureMapPerjalananRabTable($db): void
    {
        if ($db->tableExists('map_perjalanan_rab_config')) {
            return;
        }
        $db->query("CREATE TABLE IF NOT EXISTS `map_perjalanan_rab_config` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `config_key` VARCHAR(64) NOT NULL,
            `config_json` LONGTEXT NULL,
            `updated_by` VARCHAR(150) NULL,
            `updated_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_config_key` (`config_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    private function loadMapPerjalananOverrides($db): array
    {
        try {
            if (! $db->tableExists('map_perjalanan_rab_config')) {
                return [];
            }
            $row = $db->table('map_perjalanan_rab_config')
                ->where('config_key', 'default')
                ->get()
                ->getRowArray();
            if (! $row || empty($row['config_json'])) {
                return [];
            }
            $decoded = json_decode((string) $row['config_json'], true);
            return is_array($decoded) ? $decoded : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function saveMapPerjalananOverrides($db, array $overrides): void
    {
        $this->ensureMapPerjalananRabTable($db);
        $user = (string) (session('nama') ?? session('username') ?? 'admin');
        $json = json_encode($overrides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $now = date('Y-m-d H:i:s');

        $exists = $db->table('map_perjalanan_rab_config')
            ->where('config_key', 'default')
            ->countAllResults();

        if ($exists > 0) {
            $db->table('map_perjalanan_rab_config')
                ->where('config_key', 'default')
                ->update([
                    'config_json' => $json,
                    'updated_by'  => $user,
                    'updated_at'  => $now,
                ]);
        } else {
            $db->table('map_perjalanan_rab_config')->insert([
                'config_key'  => 'default',
                'config_json' => $json,
                'updated_by'  => $user,
                'updated_at'  => $now,
            ]);
        }
    }

    public function mapKecamatanOptions()
    {
        $kabupaten = trim((string) $this->request->getGet('kabupaten'));
        if ($kabupaten === '' || $kabupaten === '*') {
            return $this->response->setJSON([
                'status' => 'ok',
                'kecamatan' => [],
            ]);
        }

        $db = db_connect();
        $kecamatan = $this->getKecamatanByKabupaten($db, $kabupaten);

        return $this->response->setJSON([
            'status' => 'ok',
            'kecamatan' => $kecamatan,
        ]);
    }

    private function getKecamatanByKabupaten($db, string $kabupaten): array
    {
        $fromMaster = $this->getKecamatanByKabupatenFromMaster($db, $kabupaten);
        if ($fromMaster !== []) {
            return $fromMaster;
        }

        if (! $db->tableExists('mst_sekolah')) {
            return [];
        }

        $rows = $db->table('mst_sekolah')
            ->select('kecamatan')
            ->where('kabupaten', $kabupaten)
            ->where('kecamatan IS NOT NULL', null, false)
            ->where('kecamatan !=', '')
            ->groupBy('kecamatan')
            ->orderBy('kecamatan', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_map(static function (array $row): string {
            return trim((string) ($row['kecamatan'] ?? ''));
        }, $rows), static fn (string $value): bool => $value !== ''));
    }

    public function mapData()
    {
        $db = db_connect();

        if (! $db->tableExists('mst_sekolah')) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Tabel mst_sekolah belum tersedia.',
            ]);
        }

        $mapTypes = $this->getMapTypes($db);
        $selectedMapTypeId = (int) $this->request->getGet('map_type');
        if ($selectedMapTypeId <= 0) {
            $defaultMapTypeId = 1;
            foreach ($mapTypes as $mapType) {
                if (stripos((string) ($mapType['map_name'] ?? ''), 'hybrid') !== false) {
                    $defaultMapTypeId = (int) ($mapType['id'] ?? 1);
                    break;
                }
            }
            $selectedMapTypeId = $defaultMapTypeId;
        }

        $selectedMapType = $mapTypes[0] ?? ['id' => 1, 'map_name' => 'Leaflet Map', 'map_script' => ''];
        foreach ($mapTypes as $mapType) {
            if ((int) ($mapType['id'] ?? 0) === $selectedMapTypeId) {
                $selectedMapType = $mapType;
                break;
            }
        }

        $hasSurveyTable = $db->tableExists('trn_survey_sekolah');
        $klasifikasi = trim((string) $this->request->getGet('klasifikasi'));

        if (! $hasSurveyTable && $klasifikasi !== '' && $klasifikasi !== '*') {
            return $this->response->setJSON([
                'status' => 'ok',
                'total' => 0,
                'markers' => [],
                'map_type' => $selectedMapType,
                'hasSurveyTable' => false,
            ]);
        }

        $builder = $db->table('mst_sekolah')
            ->select('mst_sekolah.npsn, mst_sekolah.nama, mst_sekolah.jenis, mst_sekolah.nsm, mst_sekolah.kabupaten, mst_sekolah.kecamatan, mst_sekolah.latitude, mst_sekolah.longitude')
            ->where('mst_sekolah.paket_id >', 0)
            ->where('mst_sekolah.paket_id IS NOT NULL', null, false);

        if ($hasSurveyTable) {
            $latestSurveySubQuery = "SELECT t1.npsn, t1.periode, t1.survey_klasifikasi_kerusakan, t1.survey_tingat_kerusakan, t1.status_lahan, t1.status_penanganan, t1.ekspos_status\n                FROM trn_survey_sekolah t1\n                INNER JOIN (\n                    SELECT npsn, MAX(periode) AS max_periode\n                    FROM trn_survey_sekolah\n                    GROUP BY npsn\n\n                ) latest ON latest.npsn = t1.npsn AND latest.max_periode = t1.periode";

            $builder
                ->select('survey_latest.periode, survey_latest.survey_klasifikasi_kerusakan, survey_latest.survey_tingat_kerusakan, survey_latest.status_lahan, survey_latest.status_penanganan, survey_latest.ekspos_status')
                ->join('(' . $latestSurveySubQuery . ') survey_latest', 'survey_latest.npsn = mst_sekolah.npsn', 'left', false);
        }

        $npsn = trim((string) $this->request->getGet('npsn'));
        if ($npsn !== '') {
            $builder->where('mst_sekolah.npsn', $npsn);
        }

        $nama = trim((string) $this->request->getGet('nama'));
        if ($nama !== '') {
            $builder->like('mst_sekolah.nama', $nama);
        }

        $kabupaten = trim((string) $this->request->getGet('kabupaten'));
        if ($kabupaten !== '' && $kabupaten !== '*') {
            $builder->where('mst_sekolah.kabupaten', $kabupaten);
        }

        $kecamatan = trim((string) $this->request->getGet('kecamatan'));
        if ($kecamatan !== '' && $kecamatan !== '*') {
            $builder->where('mst_sekolah.kecamatan', $kecamatan);
        }

        $paketId = (int) $this->request->getGet('paket_id');
        if ($paketId > 0) {
            $builder->where('mst_sekolah.paket_id', $paketId);
        }

        if ($hasSurveyTable && $klasifikasi !== '' && $klasifikasi !== '*') {
            if ($klasifikasi === 'non_klasifikasi') {
                $builder
                    ->groupStart()
                    ->where('survey_latest.survey_klasifikasi_kerusakan IS NULL', null, false)
                    ->orWhere('survey_latest.survey_klasifikasi_kerusakan', '')
                    ->groupEnd();
            } else {
                $builder->where('survey_latest.survey_klasifikasi_kerusakan', $klasifikasi);
            }
        }

        $rows = $builder
            ->orderBy('mst_sekolah.nama', 'ASC')
            ->get()
            ->getResultArray();

        $markers = [];
        foreach ($rows as $row) {
            $lat = $this->parseCoordinate($row['latitude'] ?? null);
            $lng = $this->parseCoordinate($row['longitude'] ?? null);

            if ($lat === null || $lng === null) {
                continue;
            }

            $markers[] = [
                'npsn' => (string) ($row['npsn'] ?? ''),
                'nama' => (string) ($row['nama'] ?? '-'),
                'jenis' => (string) ($row['jenis'] ?? '-'),
                'nsm' => (string) ($row['nsm'] ?? '-'),
                'kabupaten' => (string) ($row['kabupaten'] ?? '-'),
                'kecamatan' => (string) ($row['kecamatan'] ?? '-'),
                'latitude' => $lat,
                'longitude' => $lng,
                'periode' => (string) ($row['periode'] ?? '-'),
                'survey_klasifikasi_kerusakan' => (string) ($row['survey_klasifikasi_kerusakan'] ?? ''),
                'survey_tingat_kerusakan' => (string) ($row['survey_tingat_kerusakan'] ?? ''),
                'status_lahan' => (string) ($row['status_lahan'] ?? ''),
                'status_penanganan' => (string) ($row['status_penanganan'] ?? ''),
                'ekspos_status' => (string) ($row['ekspos_status'] ?? ''),
            ];
        }

        return $this->response->setJSON([
            'status' => 'ok',
            'total' => count($markers),
            'markers' => $markers,
            'map_type' => $selectedMapType,
            'hasSurveyTable' => $hasSurveyTable,
        ]);
    }

    public function mapDetail()
    {
        $npsn = trim((string) $this->request->getGet('npsn'));
        if ($npsn === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Parameter npsn wajib diisi.',
            ]);
        }

        $db = db_connect();
        if (! $db->tableExists('mst_sekolah')) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Tabel mst_sekolah belum tersedia.',
            ]);
        }

        $school = $db->table('mst_sekolah')
            ->select('npsn, nama, jenis, nsm, kabupaten, kecamatan, latitude, longitude')
            ->where('npsn', $npsn)
            ->get()
            ->getRowArray();

        if (! is_array($school)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Data sekolah tidak ditemukan.',
            ]);
        }

        $survey = [];
        if ($db->tableExists('trn_survey_sekolah')) {
            $availableColumns = $db->getFieldNames('trn_survey_sekolah');
            $desiredColumns = [
                'id', 'npsn', 'periode', 'emis_jumlah_siswa', 'survey_jumlah_siswa',
                'survey_tingat_kerusakan', 'survey_klasifikasi_kerusakan', 'status_lahan',
                'status_penanganan', 'ekspos_tingkat_kerusakan', 'ekspos_klasifikasi_kerusakan', 'ekspos_status',
            ];

            $columns = array_values(array_intersect($desiredColumns, $availableColumns));
            if ($columns !== []) {
                $builder = $db->table('trn_survey_sekolah')
                    ->select(implode(',', $columns))
                    ->where('npsn', $npsn);

                if (in_array('periode', $columns, true)) {
                    $builder->orderBy('periode', 'DESC');
                }
                if (in_array('id', $columns, true)) {
                    $builder->orderBy('id', 'DESC');
                }

                $survey = $builder->get()->getRowArray() ?? [];
            }
        }

        return $this->response->setJSON([
            'status' => 'ok',
            'school' => $school,
            'survey' => $survey,
        ]);
    }

    /**
     * API endpoint: get contour GeoJSON from database, adaptive by zoom/bbox.
     *
     * Parameters:
     *   zoom  - current map zoom level (determines detail level)
     *   south, west, north, east - bounding box of visible area
     */
            public function mapContourData()
    {
        $db = db_connect();

        if (! $db->tableExists('mst_kontur_geojson')) {
            return $this->response->setJSON([
                'status'  => 'ok',
                'geojson' => ['type' => 'FeatureCollection', 'features' => []],
                'meta'    => ['message' => 'Tabel kontur belum tersedia.'],
            ]);
        }

        $zoom  = (int) $this->request->getGet('zoom');
        $south = (float) $this->request->getGet('south');
        $west  = (float) $this->request->getGet('west');
        $north = (float) $this->request->getGet('north');
        $east  = (float) $this->request->getGet('east');

        ini_set('memory_limit', '2G');

        try {
            if ($zoom >= 14) {
                $detailLevel = 'detail';
            } elseif ($zoom >= 12) {
                $detailLevel = 'medium';
            } else {
                $detailLevel = 'overview';
            }

            $builder = $db->table('mst_kontur_geojson')
                ->select('id')
                ->where('detail_level', $detailLevel);

            if ($south != 0 || $west != 0 || $north != 0 || $east != 0) {
                $builder
                    ->where('bbox_max_lat >=', $south)
                    ->where('bbox_min_lat <=', $north)
                    ->where('bbox_max_lng >=', $west)
                    ->where('bbox_min_lng <=', $east);
            }

            $ids = $builder->get()->getResultArray();
            
            $allFeatures = [];
            $totalCount  = 0;
            $hardLimit = 15000; 

            foreach ($ids as $idRow) {
                $row = $db->table('mst_kontur_geojson')->select('geojson_data')->where('id', $idRow['id'])->get()->getRowArray();
                if (empty($row['geojson_data'])) continue;

                $data = json_decode($row['geojson_data'], true);
                if ($data && isset($data['features']) && is_array($data['features'])) {
                    foreach ($data['features'] as $feature) {
                        $coords = $feature['geometry']['coordinates'] ?? [];
                        $geomType = $feature['geometry']['type'] ?? '';

                        $inBounds = false;
                        if ($south == 0 && $west == 0 && $north == 0 && $east == 0) {
                            $inBounds = true;
                        } else {
                            if ($geomType === 'LineString') {
                                foreach ($coords as $pt) {
                                    if ($pt[1] >= $south && $pt[1] <= $north && $pt[0] >= $west && $pt[0] <= $east) {
                                        $inBounds = true;
                                        break;
                                    }
                                }
                            } elseif ($geomType === 'MultiLineString') {
                                foreach ($coords as $line) {
                                    foreach ($line as $pt) {
                                        if ($pt[1] >= $south && $pt[1] <= $north && $pt[0] >= $west && $pt[0] <= $east) {
                                            $inBounds = true;
                                            break 2;
                                        }
                                    }
                                }
                            }
                        }

                        if ($inBounds) {
                            $allFeatures[] = $feature;
                            $totalCount++;
                            if ($totalCount >= $hardLimit) {
                                break 2;
                            }
                        }
                    }
                }
                unset($data);
                unset($row);
            }

            return $this->response->setJSON([
                'status'  => 'ok',
                'geojson' => ['type' => 'FeatureCollection', 'features' => $allFeatures],
                'meta'    => [
                    'detail_level' => $detailLevel,
                    'count'        => $totalCount,
                ],
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'meta'    => ['message' => $e->getMessage() . ' at line ' . $e->getLine()],
            ]);
        }
    }

    private function getMapTypes($db): array
    {
        if ($db->tableExists('mst_map_type')) {
            $rows = $db->table('mst_map_type')
                ->select('id, map_name, map_script')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            if ($rows !== []) {
                return array_map(static function (array $row): array {
                    $script = str_replace('http://', 'https://', (string) ($row['map_script'] ?? ''));

                    return [
                        'id' => (int) ($row['id'] ?? 0),
                        'map_name' => (string) ($row['map_name'] ?? 'Leaflet Map'),
                        'map_script' => $script,
                    ];
                }, $rows);
            }
        }

        return [
            [
                'id' => 1,
                'map_name' => 'Leaflet Map',
                'map_script' => "L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);",
            ],
        ];
    }

    private function getRiauKabupatenOptions($db): array
    {
        $riauMasterKabupaten = $this->getRiauMasterKabupaten($db);
        if ($riauMasterKabupaten !== []) {
            return $riauMasterKabupaten;
        }

        if (! $db->tableExists('mst_sekolah')) {
            return [];
        }

        $kabupatenRows = $db->table('mst_sekolah')
            ->select('kabupaten')
            ->where('kabupaten IS NOT NULL', null, false)
            ->where('kabupaten !=', '')
            ->groupBy('kabupaten')
            ->orderBy('kabupaten', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_map(static function (array $row): string {
            return trim((string) ($row['kabupaten'] ?? ''));
        }, $kabupatenRows), static fn (string $value): bool => $value !== ''));
    }

    private function getRiauMasterKabupaten($db): array
    {
        if (! $db->tableExists('mst_kabupaten')) {
            return [];
        }

        $kodeProvinsiRiau = $this->detectRiauProvinceCode($db);
        if ($kodeProvinsiRiau === null) {
            return [];
        }

        $rows = $db->table('mst_kabupaten')
            ->select('nama_kabupaten')
            ->where('kode_provinsi', $kodeProvinsiRiau)
            ->where('nama_kabupaten IS NOT NULL', null, false)
            ->where('nama_kabupaten !=', '')
            ->groupBy('nama_kabupaten')
            ->orderBy('nama_kabupaten', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_map(static function (array $row): string {
            return trim((string) ($row['nama_kabupaten'] ?? ''));
        }, $rows), static fn (string $value): bool => $value !== ''));
    }

    private function detectRiauProvinceCode($db): ?string
    {
        if ($db->tableExists('mst_provinsi')) {
            $riau = $db->table('mst_provinsi')
                ->select('kode_provinsi')
                ->where('LOWER(TRIM(nama_provinsi))', 'riau')
                ->get()
                ->getRowArray();

            $kode = trim((string) ($riau['kode_provinsi'] ?? ''));
            if ($kode !== '') {
                return $kode;
            }
        }

        if ($db->tableExists('mst_kabupaten')) {
            $exists = $db->table('mst_kabupaten')
                ->where('kode_provinsi', self::RIAU_PROVINCE_CODE)
                ->countAllResults();

            if ($exists > 0) {
                return self::RIAU_PROVINCE_CODE;
            }
        }

        return null;
    }

    private function getKecamatanByKabupatenFromMaster($db, string $kabupaten): array
    {
        if (! $db->tableExists('mst_kabupaten') || ! $db->tableExists('mst_kecamatan')) {
            return [];
        }

        $kodeProvinsiRiau = $this->detectRiauProvinceCode($db);
        if ($kodeProvinsiRiau === null) {
            return [];
        }

        $kabupatenRows = $db->table('mst_kabupaten')
            ->select('kode_kabupaten, nama_kabupaten')
            ->where('kode_provinsi', $kodeProvinsiRiau)
            ->get()
            ->getResultArray();

        $selectedNormalized = $this->normalizeWilayahName($kabupaten);
        $kodeKabupaten = null;

        foreach ($kabupatenRows as $row) {
            $namaKabupaten = trim((string) ($row['nama_kabupaten'] ?? ''));
            $kode = trim((string) ($row['kode_kabupaten'] ?? ''));
            if ($namaKabupaten === '' || $kode === '') {
                continue;
            }

            $masterNormalized = $this->normalizeWilayahName($namaKabupaten);
            if ($masterNormalized === '') {
                continue;
            }

            if ($selectedNormalized === $masterNormalized || str_contains($selectedNormalized, $masterNormalized) || str_contains($masterNormalized, $selectedNormalized)) {
                $kodeKabupaten = $kode;
                break;
            }
        }

        if ($kodeKabupaten === null) {
            return [];
        }

        $rows = $db->table('mst_kecamatan')
            ->select('nama_kecamatan')
            ->where('kode_provinsi', $kodeProvinsiRiau)
            ->where('kode_kabupaten', $kodeKabupaten)
            ->where('nama_kecamatan IS NOT NULL', null, false)
            ->where('nama_kecamatan !=', '')
            ->groupBy('nama_kecamatan')
            ->orderBy('nama_kecamatan', 'ASC')
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_map(static function (array $row): string {
            return trim((string) ($row['nama_kecamatan'] ?? ''));
        }, $rows), static fn (string $value): bool => $value !== ''));
    }

    private function normalizeWilayahName(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '', $value) ?? '';

        return $value;
    }

    private function parseCoordinate($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $normalized = str_replace(',', '.', trim((string) $value));
        if (! is_numeric($normalized)) {
            return null;
        }

        return (float) $normalized;
    }

    /**
     * Get inventory and BMN asset summary statistics
     */
    private function getInventarisStats($db): array
    {
        $stats = [
            'total'          => 0,
            'baik'           => 0,
            'rusak_ringan'   => 0,
            'rusak_berat'    => 0,
            'dipinjam'       => 0,
            'diperbaharui'   => 0,
            'dikembalikan'   => 0,
            'pinjam_total'   => 0,
            'kategori'       => [],
            'ruangan'        => [],
        ];

        if ($db->tableExists('trn_inventaris_satker')) {
            try {
                $row = $db->table('trn_inventaris_satker')
                    ->select("COUNT(*) as total, 
                        SUM(CASE WHEN LOWER(kondisi) = 'baik' THEN 1 ELSE 0 END) as baik,
                        SUM(CASE WHEN LOWER(kondisi) LIKE '%ringan%' THEN 1 ELSE 0 END) as rusak_ringan,
                        SUM(CASE WHEN LOWER(kondisi) LIKE '%berat%' THEN 1 ELSE 0 END) as rusak_berat")
                    ->get()
                    ->getRowArray();

                if ($row) {
                    $stats['total']        = (int) ($row['total'] ?? 0);
                    $stats['baik']         = (int) ($row['baik'] ?? 0);
                    $stats['rusak_ringan'] = (int) ($row['rusak_ringan'] ?? 0);
                    $stats['rusak_berat']  = (int) ($row['rusak_berat'] ?? 0);
                }

                $katRows = $db->table('trn_inventaris_satker')
                    ->select("COALESCE(NULLIF(kategori, ''), 'Lainnya') as kat, COUNT(*) as c")
                    ->groupBy('kat')
                    ->orderBy('c', 'DESC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();
                $stats['kategori'] = $katRows ?? [];
            } catch (\Throwable $e) {
                // Keep default
            }

            if ($db->tableExists('mst_ruangan')) {
                try {
                    $ruangRows = $db->table('mst_ruangan r')
                        ->select('r.nama_ruangan, COUNT(i.id) as c')
                        ->join('trn_inventaris_satker i', 'r.id = i.ruangan_id', 'left')
                        ->groupBy('r.id, r.nama_ruangan')
                        ->orderBy('c', 'DESC')
                        ->limit(5)
                        ->get()
                        ->getResultArray();
                    $stats['ruangan'] = $ruangRows ?? [];
                } catch (\Throwable $e) {
                    $stats['ruangan'] = [];
                }
            }
        }

        if ($db->tableExists('trn_inventaris_pinjam_pakai')) {
            try {
                $pinjamRow = $db->table('trn_inventaris_pinjam_pakai')
                    ->select("COUNT(*) as total,
                        SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) as dipinjam,
                        SUM(CASE WHEN status = 'diperbaharui' THEN 1 ELSE 0 END) as diperbaharui,
                        SUM(CASE WHEN status = 'dikembalikan' THEN 1 ELSE 0 END) as dikembalikan")
                    ->get()
                    ->getRowArray();

                if ($pinjamRow) {
                    $stats['pinjam_total'] = (int) ($pinjamRow['total'] ?? 0);
                    $stats['dipinjam']     = (int) ($pinjamRow['dipinjam'] ?? 0);
                    $stats['diperbaharui'] = (int) ($pinjamRow['diperbaharui'] ?? 0);
                    $stats['dikembalikan'] = (int) ($pinjamRow['dikembalikan'] ?? 0);
                }
            } catch (\Throwable $e) {
                // Keep default
            }
        }

        return $stats;
    }

    /**
     * Get employee headcount statistics
     */
    private function getPegawaiStats($db): array
    {
        $stats = [
            'total'   => 0,
            'pns'     => 0,
            'pppk'    => 0,
            'lainnya' => 0,
        ];

        if ($db->tableExists('mst_pegawai')) {
            try {
                $row = $db->table('mst_pegawai')
                    ->select("COUNT(*) as total,
                        SUM(CASE WHEN LOWER(jenis_pegawai) = 'pns' THEN 1 ELSE 0 END) as pns,
                        SUM(CASE WHEN LOWER(jenis_pegawai) = 'pppk' THEN 1 ELSE 0 END) as pppk,
                        SUM(CASE WHEN LOWER(jenis_pegawai) NOT IN ('pns', 'pppk') THEN 1 ELSE 0 END) as lainnya")
                    ->where('is_active', 1)
                    ->get()
                    ->getRowArray();

                if ($row) {
                    $stats['total']   = (int) ($row['total'] ?? 0);
                    $stats['pns']     = (int) ($row['pns'] ?? 0);
                    $stats['pppk']    = (int) ($row['pppk'] ?? 0);
                    $stats['lainnya'] = (int) ($row['lainnya'] ?? 0);
                }
            } catch (\Throwable $e) {
                // Keep default
            }
        }

        return $stats;
    }

    /**
     * Get contracts, BAST, and swakelola package summary
     */
    private function getPaketStats($db): array
    {
        $stats = [
            'total_paket'     => 0,
            'total_bast'      => 0,
            'total_swakelola' => 0,
            'total_foto'      => 0,
        ];

        if ($db->tableExists('mst_paket')) {
            try {
                $stats['total_paket'] = (int) $db->table('mst_paket')->where('is_active', 1)->countAllResults();
            } catch (\Throwable $e) {}
        }

        if ($db->tableExists('trn_bast')) {
            try {
                $stats['total_bast'] = (int) $db->table('trn_bast')->countAllResults();
            } catch (\Throwable $e) {}
        }

        if ($db->tableExists('trn_swakelola_paket')) {
            try {
                $stats['total_swakelola'] = (int) $db->table('trn_swakelola_paket')->countAllResults();
            } catch (\Throwable $e) {}
        }

        if ($db->tableExists('kegiatan_lapangan_photos')) {
            try {
                $stats['total_foto'] = (int) $db->table('kegiatan_lapangan_photos')->countAllResults();
            } catch (\Throwable $e) {}
        }

        return $stats;
    }

    /**
     * Get latest field activity photos with activity details
     */
    private function getLatestFieldPhotos($db, int $limit = 6): array
    {
        if (! $db->tableExists('kegiatan_lapangan_photos') || ! $db->tableExists('kegiatan_lapangan')) {
            return [];
        }

        try {
            $selectCols = 'p.id, p.activity_id, p.photo_path, p.photo_name, k.title, k.activity_date, k.location';
            if ($db->fieldExists('kategori', 'kegiatan_lapangan')) {
                $selectCols .= ', k.kategori';
            }

            return $db->table('kegiatan_lapangan_photos p')
                ->select($selectCols)
                ->join('kegiatan_lapangan k', 'p.activity_id = k.id', 'inner')
                ->orderBy('p.id', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray() ?? [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Get latest system audit trail entries
     */
    private function getRecentAuditLogs($db, int $limit = 6): array
    {
        if (! $db->tableExists('audit_histories')) {
            return [];
        }

        try {
            return $db->table('audit_histories')
                ->select('id, action_type, module_path, table_name, username, role, happened_at, created_at')
                ->orderBy('id', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray() ?? [];
        } catch (\Throwable $e) {
            return [];
        }
    }
}
