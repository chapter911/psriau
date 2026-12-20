<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<style>
    .tutorial-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .role-badge-pill {
        cursor: pointer;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        border: 2px solid transparent;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .role-badge-pill:hover {
        transform: translateY(-2px);
    }

    .role-badge-pill.active {
        border-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.4);
    }

    .flowchart-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 24px;
        overflow: hidden;
    }

    .flowchart-card__header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 20px;
    }

    .flowchart-card__body {
        padding: 24px;
        overflow-x: auto;
    }

    .mermaid-container {
        display: flex;
        justify-content: center;
        background: #fafafa;
        border-radius: 8px;
        padding: 16px;
        border: 1px dashed #cbd5e1;
    }

    .step-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .step-item {
        position: relative;
        padding-left: 36px;
        margin-bottom: 16px;
    }

    .step-item:last-child {
        margin-bottom: 0;
    }

    .step-number {
        position: absolute;
        left: 0;
        top: 0;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #0A66C2;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.78rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .menu-tutorial-card {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .menu-tutorial-card:hover {
        border-color: #0A66C2;
        box-shadow: 0 4px 12px rgba(10, 102, 194, 0.1);
    }

    .search-tutorial-input {
        border-radius: 20px;
        padding-left: 40px;
    }
</style>

<?php
    // Helper function to check if a section should be rendered for current user
    $canRenderForUser = static function (array $allowedRoles) use ($is_super_admin, $session_role_key): bool {
        if ($is_super_admin) {
            return true;
        }

        return in_array($session_role_key, $allowedRoles, true);
    };
?>

<div class="container-fluid">
    <!-- Header Banner -->
    <div class="tutorial-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="font-weight-bold mb-1"><i class="fas fa-sitemap mr-2 text-warning"></i> Tutorial & Flowchart Sistem</h2>
                <p class="text-light mb-0" style="opacity: 0.9;">
                    Panduan alur kerja dan standar operasional khusus untuk role <strong><?= esc(ucwords($session_role)); ?></strong>.
                </p>
            </div>
            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <div class="bg-white text-dark p-2 px-3 rounded-pill d-inline-block font-weight-bold shadow-sm">
                    <i class="fas fa-user-shield text-primary mr-1"></i> Role Aktif: <span class="badge badge-primary text-uppercase"><?= esc($session_role); ?></span>
                </div>
            </div>
        </div>

        <hr style="border-top: 1px solid rgba(255,255,255,0.15);" class="my-3">

        <!-- Role Filter Selector (Superadmin sees all filters, other roles only see their own active role badge) -->
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <?php if ($is_super_admin): ?>
                <span class="mr-2 font-weight-bold text-light" style="font-size: 0.85rem;"><i class="fas fa-filter mr-1"></i> Filter Berdasarkan Role (Superadmin View):</span>
                <?php foreach ($roles_list as $roleItem): ?>
                    <button type="button" 
                            class="role-badge-pill btn btn-sm <?= $roleItem['badge']; ?> role-filter-btn <?= $roleItem['key'] === 'all' ? 'active' : ''; ?>" 
                            data-role="<?= esc($roleItem['key']); ?>">
                        <?= esc($roleItem['label']); ?>
                    </button>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="mr-2 font-weight-bold text-light" style="font-size: 0.85rem;"><i class="fas fa-lock mr-1"></i> Tampilan Alur Khusus Role Anda:</span>
                <?php foreach ($roles_list as $roleItem): ?>
                    <span class="role-badge-pill btn btn-sm <?= $roleItem['badge']; ?> active">
                        <i class="fas fa-check-circle mr-1"></i> <?= esc($roleItem['label']); ?>
                    </span>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Search Box -->
    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 10px;">
        <div class="card-body py-3">
            <div class="position-relative">
                <i class="fas fa-search position-absolute text-muted" style="left: 16px; top: 12px;"></i>
                <input type="text" id="tutorialSearchInput" class="form-control form-control-sm search-tutorial-input" placeholder="Cari tutorial menu atau alur kerja Anda...">
            </div>
        </div>
    </div>

    <!-- MAIN SECTION: FLOWCHART VISUAL DIAGRAMS -->
    <h4 class="font-weight-bold text-dark mb-3"><i class="fas fa-diagram-project text-primary mr-2"></i> Diagram Flowchart Alur Kerja</h4>

    <!-- FLOWCHART AI: MODUL ASISTEN AI (GEMINI) -->
    <div class="flowchart-card role-section" data-roles="all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-robot mr-2"></i> Alur Modul Asisten AI (Gemini)</h5>
                <small class="text-muted">Chat Data Satker berbasis konteks aktual, Pembuat Draf &amp; Ringkasan Otomatis, serta Analisis Dokumen Multimodal khusus Super Administrator.</small>
            </div>
            <div>
                <span class="badge badge-primary">Semua Role</span>
                <span class="badge badge-danger ml-1">Analisis Dokumen: Super Admin</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-3">
                <pre class="mermaid">
graph TD
    A["Buka Menu Asisten AI di Sidebar"] --> B{"Pilih Submenu Asisten AI"}
    B -->|1. Chat Data Satker| C1["Tanya Data Satker (/admin/ai/chat)"]
    C1 --> C2["Sistem Suntikkan Konteks Ringkasan Live (Sekolah, Pegawai, Paket, BMN, Perjadin)"]
    C2 --> C3["Gemini Interactions API Multi-Turn + Tombol Reset Chat"]
    C3 --> C4["Input Langsung Lupa Absen (Jam &amp; Alasan Template) / Surat Cuti &rarr; Kartu Konfirmasi 1 Klik (Cek FiturAdd menu_akses) &rarr; Simpan DB &amp; Unduh PDF/Word"]

    B -->|2. Draf &amp; Ringkasan| D1["Pilih Template Draf / Ringkasan (/admin/ai/draf)"]
    D1 --> D2["Atur Gaya Bahasa &amp; Panjang &rarr; Masukkan Poin Catatan"]
    D2 --> D3["Hasil Draf Siap Sunting, Salin Clipboard, atau Unduh .TXT"]

    B -->|3. Analisis Dokumen| E1{"Cek Role Super Administrator"}
    E1 -->|Bukan Super Admin| E0["Akses Ditolak (403 / Forbidden)"]
    E1 -->|Super Administrator| E2["Unggah PDF / Gambar / TXT / CSV Maks. 15 MB (/admin/ai/dokumen)"]
    E2 --> E3["Pilih Mode (Ringkasan, Ekstraksi SPJ/Nota, Cek Kelengkapan, Kustom)"]
    E3 --> E4["Gemini Multimodal Menganalisis &rarr; File Sementara Otomatis Dihapus"]
                </pre>
            </div>
            <div class="small text-muted">
                <strong>Avatar AI Mengambang, Input Suara &amp; Pencatatan Riwayat:</strong> Ikon Avatar AI perempuan berpakaian batik PU tersedia di pojok kanan bawah seluruh halaman admin (dengan info pengenalan otomatis 1 kali per pengguna), mendukung <strong>Input Suara Bahasa Indonesia (tahan tombol mikrofon untuk berbicara — direkam via MediaRecorder &amp; ditranskripsikan Gemini Audio agar kompatibel di Android Chrome, iPhone Chrome/Safari, dan Desktop)</strong>, serta tombol <strong>Bersihkan</strong> untuk mengosongkan tampilan chat tanpa menghapus arsip. Seluruh percakapan (dari Avatar Widget maupun halaman Chat) tercatat permanen pada tabel <code>trn_ai_chat_messages</code> dan dapat dilihat kembali di halaman <strong>Asisten AI &gt; Chat Data Satker</strong> (hanya <strong>Super Administrator</strong> yang dapat melihat seluruh riwayat pengguna dan menghapus riwayat percakapan).<br>
                <strong>Konfigurasi &amp; Keamanan:</strong> Super Administrator dapat mengatur <code>GEMINI_API_KEY</code> dan model Gemini (default <code>gemini-4-hydrogen</code>) melalui tombol <strong>Pengaturan AI</strong> atau file <code>.env</code>, lengkap dengan tombol <strong>Uji Koneksi</strong>.
            </div>
        </div>
    </div>

    <!-- FLOWCHART 0: DASHBOARD EKSEKUTIF & OPERASIONAL TERPADU -->
    <div class="flowchart-card role-section" data-roles="all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-gauge-high mr-2"></i> Alur Dashboard Eksekutif &amp; Monitoring Terpadu</h5>
                <small class="text-muted">Struktur informasi terpadu: Ringkasan KPI BMN &amp; Pegawai, Kalender Agenda, Dokumen SIMAK, Inventarisasi Aset, Galeri Lapangan, dan Log Aktivitas.</small>
            </div>
            <div>
                <span class="badge badge-primary">Semua Role</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Halaman Dashboard Admin (/admin/dashboard)"] --> B["Hero Banner &amp; 5 Kartu KPI Eksekutif"]
    B --> B1["Aset BMN Satker (Total Barang, Kondisi Baik, Status Dipinjam)"]
    B --> B2["Pegawai &amp; SDM (PNS, PPPK, Non-ASN)"]
    B --> B3["Prasarana Sekolah &amp; Persentase Hasil Survei"]
    B --> B4["Laporan Pekerjaan (Harian &amp; Mingguan)"]
    B --> B5["Paket &amp; Kontrak (BAST &amp; Swakelola)"]
    
    A --> C["Row 1: Kalender Terpadu &amp; Dokumentasi SIMAK"]
    C --> C1["FullCalendar Terpadu: Filter Libur, Cuti Bersama, Cuti Pegawai &amp; Perjadin"]
    C --> C2["SIMAK Dokumentasi: Bar Chart Persentase Dokumen Konstruksi &amp; Konsultasi"]
    
    A --> D["Row 2: Inventarisasi Aset BMN &amp; Kerusakan Sekolah"]
    D --> D1["Statistik Aset BMN: Sebaran Kategori, Penempatan Ruangan &amp; Pinjam Pakai"]
    D --> D2["Klasifikasi Kerusakan Sekolah: Donut Chart &amp; Tabel Persentase"]
    
    A --> E["Row 3: Galeri Dokumentasi Kegiatan"]
    E --> E1["Thumbnail Foto Proyek Terbaru &amp; Badge Tanggal/Lokasi/Kategori"]
    E1 --> E2["Klik Foto: Modal Preview Resolusi Penuh &amp; Tautan Modul Dokumentasi"]
    
    A --> F["Row 4: Log Aktivitas Sistem &amp; Aksi Cepat"]
    F --> F1["Audit Trail Terkini: Riwayat Tambah, Ubah, Hapus Data Pengguna Real-Time"]
    F --> F2["Pintasan Menu Cepat: Akses Kilat ke Modul-modul Operasional Utama"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 0B: PETA SEBARAN SEKOLAH & FITUR EXPORT PETA A3 -->
    <div class="flowchart-card role-section" data-roles="all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-map-marked-alt mr-2"></i> Alur Pemetaan Sekolah &amp; Fitur Export Peta A3</h5>
                <small class="text-muted">Navigasi peta sebaran sekolah, filter lokasi/paket proyek, kustomisasi judul export peta, dan unduh dokumen kartografi A3 Landscape.</small>
            </div>
            <div>
                <span class="badge badge-primary">Semua Role</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu Map di Sidebar"] --> A1{"Pilih Submenu Map"}
    A1 -->|Submenu 1: Sebaran Sekolah| B["Peta Sebaran Sekolah (/admin/map) &amp; Filter (Tipe Map, NPSN, Wilayah, Paket)"]
    A1 -->|Submenu 2: Rencana Perjalanan| B2["Peta Rencana Perjalanan (/admin/map/perjalanan): Visualisasi Koridor, Rute &amp; Jadwal 29 Sekolah"]
    B2 --> B3["Filter Perjalanan per Pekan (1 s/d 8), Jalur Darat/Tol vs Jalur Laut Roro/Speedboat"]
    B2 --> B4["Klik 'Edit Tim &amp; RAB': Atur Anggota, Hari, Malam Inap &amp; Jumlah Kamar"]
    B4 --> B5{"Kolom Jumlah Kamar Diisi?"}
    B5 -->|Kosong| B6["Otomatis: 2 Orang / 1 Kamar dari Jumlah Anggota"]
    B5 -->|Diisi Manual| B7["Pakai Angka Manual (mis. Membawa Pihak Luar Tidak Terdaftar)"]
    B6 --> B8["Penginapan = Kamar x Malam x Tarif SBM, Tersimpan ke RAB, Excel &amp; PDF"]
    B7 --> B8
    B --> C["Opsi 1: Klik Tombol 'Export Peta A3' di Header Halaman"]
    B --> D["Opsi 2: Klik Marker Sekolah &amp; Buka Modal Detail Sekolah"]
    D --> E["Klik Tombol 'Export Peta A3' pada Modal Detail"]
    C --> F["Muncul 1 Modal Dialog Terpadu 'Export Peta A3'"]
    E --> F
    F --> G["Kolom Judul Peta (Default: 'PETA SEBARAN SEKOLAH RAKYAT PROVINSI RIAU' / Kustom)"]
    G --> H{"Pilih Langsung Format Kartografi dalam Dialog yang Sama"}
    H -->|Tombol Hijau| I["Dengan Kontur Elevasi Topografi"]
    H -->|Tombol Abu-abu| J["Tanpa Kontur (Peta Bersih)"]
    I --> K["Sistem Merender Canvas &amp; Menyusun Layout A3 Landscape"]
    J --> K
    K --> L["Dokumen PDF Berhasil Diterbitkan: Buka di Tab Baru / Unduh Otomatis"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 0C: MASTER TANGGAL MERAH & REKOMENDASI AMBIL CUTI -->
    <?php if ($canRenderForUser(['admin', 'super_administrator'])): ?>
    <div class="flowchart-card role-section" data-roles="admin,super_administrator,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-calendar-alt mr-2"></i> Alur Master Tanggal Merah, Sinkronisasi API &amp; Rekomendasi Ambil Cuti</h5>
                <small class="text-muted">Manajemen kalender hari libur nasional SKB 3 Menteri, sinkronisasi API antar-tahun, serta fitur rekomendasi ambil cuti (Harpitnas Optimizer) terhubung ke formulir cuti.</small>
            </div>
            <div>
                <span class="badge badge-primary">Admin &amp; Super Admin</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu Master Tanggal Merah (/admin/master/tanggal-merah)"] --> B["Pilih Tahun Kalender (Toolbar / Modal)"]
    B --> C1["Tarik Data API / SKB 3 Menteri"]
    B --> C2["Eksplorasi Kalender Interaktif 12 Bulan"]
    B --> C3["Buka Fitur Rekomendasi Ambil Cuti"]

    C1 --> D1["Sistem Cek API Live / Fallback Otomatis SKB 3 Menteri (misal 2027: 18 Libur &amp; 8 Cuti Bersama)"]
    D1 --> D2["Pratinjau Data Baru vs Data Tersimpan di Modal"]
    D2 --> D3["Klik Simpan Data ke Database Satker"]

    C3 --> E1["Klik Tombol 'Rekomendasi Cuti' (Badge Indikator Total Peluang Emas)"]
    E1 --> E2["Sistem Menganalisis Harpitnas (Hari Kejepit) &amp; Jembatan Libur Terpanjang"]
    E2 --> E3["Modal Rekomendasi Cuti: Metrik Total Libur, Hemat Hari Cuti &amp; Efisiensi Multiplier"]
    E3 --> E4["Visual Timeline Strip (Hari Libur, Cuti Bersama, Weekend, &amp; Target Cuti)"]
    E4 --> E5["Klik Tombol 'Ajukan Cuti Ini' -> Otomatis Navigasi ke Form Pengajuan Cuti (/admin/surat/cuti)"]

    C2 --> F1["Indikator Khusus Sel Kalender: Ikon Bohlam 💡 &amp; Border Emas pada Hari Kejepit"]
    F1 --> F2["Klik Tanggal Harpitnas -> Modal Rincian Efisiensi &amp; Shortcut Ajukan Cuti"]
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 1: STAF / PELAKSANA - PENGAJUAN DISPOSISI, NOTA DINAS & PELAPORAN PERJADIN -->
    <?php if ($canRenderForUser(['staf_pelaksana'])): ?>
    <div class="flowchart-card role-section" data-roles="staf_pelaksana,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-info"><i class="fas fa-user-edit mr-2"></i> Alur Kerja Staf / Pelaksana Kegiatan Perjalanan Dinas</h5>
                <small class="text-muted">Proses dari pembuatan Nota Dinas permohonan SPT, pengajuan disposisi awal hingga penguncian laporan hasil kegiatan & bukti tiket/nota.</small>
            </div>
            <div>
                <span class="badge badge-info">Staf / Pelaksana</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A[Buka Menu Disposisi Perjadin] --> B[Klik Tambah Disposisi]
    B --> C[Isi Kota Tujuan, Tanggal & Maksud Perjadin]
    C --> D[Kirim Disposisi ke PPK/Kasatker]
    D --> E{Tunggu Approval Pejabat}
    E -->|Approved| F[Buka Menu Laporan Perjadin]
    F --> G[Isi Seluruh Data Tab Umum Terlebih Dahulu]
    G --> H["Unggah Foto Kegiatan (Drag & Drop Urutan 2 Kolom Menyerupai Dokumen PDF, Ganti Foto di Posisi Tetap & Preview Lightbox) serta Dokumentasi Tiket/Nota"]
    H --> I[Klik Simpan Final untuk Kunci Laporan]
    I --> J["Cetak PDF Laporan Pelaksanaan (Tabel Uraian Multi-Halaman Tertutup Border Atas & Bawah per Halaman)"]
    N1[Buka Menu Nota Dinas Perjadin] --> N2[Klik Buat Nota Dinas]
    N2 --> N3[Isi Paragraf Surat Rujukan & Tambah Baris Pegawai dengan Periode & Tujuan Masing-Masing]
    N3 --> N4[Simpan & Cetak PDF Nota Dinas SPT]
                </pre>
            </div>
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle mr-1"></i> <strong>Catatan Staf:</strong> Pada menu Laporan Perjalanan Dinas, Anda hanya dapat melihat data laporan yang melibatkan Anda sebagai pelaksana. Untuk membuat surat permohonan penerbitan SPT mandiri dari PPK ke Kepala Satker, gunakan sub-menu <strong>Nota Dinas</strong>.
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 1B: PENGAJUAN CUTI PEGAWAI -->
    <?php if ($canRenderForUser(['staf_pelaksana', 'admin'])): ?>
    <div class="flowchart-card role-section" data-roles="staf_pelaksana,admin,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="far fa-calendar-alt mr-2"></i> Alur Kerja Pengajuan & Approval Cuti Pegawai</h5>
                <small class="text-muted">Proses pengajuan cuti melalui modal, kalkulasi otomatis hari kerja efektif (mengecualikan Sabtu, Minggu, Hari Libur Nasional & Cuti Bersama SKB 3 Menteri), ekspor form Word (.docx) kosong resmi, ekspor matriks horizontal rekapitulasi cuti pegawai (.xlsx) dengan indikator warna kalender &amp; freeze panes, hingga ekspor dokumen Word (.docx) dan PDF terisi.</small>
            </div>
            <div>
                <span class="badge badge-primary">Staf & Admin</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A[Buka Menu Surat-Surat -> Cuti] --> B[Klik Tombol Ajukan Cuti]
    A --> B2[Klik Tombol Form Cuti Kosong .docx]
    B2 --> H2[Unduh Langsung Template Word Kosong Resmi]
    A --> B5[Klik Tombol Rekap Cuti .xlsx]
    A --> B3[Lihat Rekomendasi Cuti di Master Tanggal Merah]
    B3 -->|Klik Ajukan Cuti Ini| B4[Otomatis Buka Modal & Isi Tanggal Cuti]
    B4 --> D1
    B5 --> B6[Pilih Rentang Tanggal, Filter Pegawai Cuti Saja / Semua & Status]
    B6 --> B7[Klik Pratinjau Matriks: Tampilan Interaktif di Browser dengan Sticky Freeze Panes, Badges & Tooltips]
    B6 --> H3[Unduh Langsung File Excel .xlsx]
    B7 --> H3
    B --> C[Sistem Otomatis Mengisi Tanggal Pengajuan Terkunci & Data Pegawai]
    C --> D[Pilih Jenis Cuti & Alasan Cuti]
    D --> D1[Pilih Tanggal Mulai & Tanggal Selesai Cuti]
    D1 --> D2[Sistem Otomatis Menghitung Total Hari Kerja: Mengecualikan Sabtu, Minggu, Libur Nasional & Cuti Bersama]
    D2 --> D3{Validasi Hari Kerja Aktif}
    D3 -->|Hari Kerja > 0| E[Isi Alamat & Kontak Selama Cuti]
    D3 -->|Hari Kerja = 0 / Libur Semua| D4[Peringatan: Seluruh Tanggal Libur/Akhir Pekan]
    D4 --> D1
    E --> F[Klik Simpan Pengajuan Cuti]
    F --> G{Persetujuan Atasan / Admin}
    G -->|Disetujui| H[Ekspor Dokumen Terisi: Word .docx & PDF Form Surat Cuti]
    G -->|Ditolak| I[Status Ditolak]
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 1C: PENGAJUAN LUPA ABSEN PEGAWAI -->
    <?php if ($canRenderForUser(['staf_pelaksana', 'admin'])): ?>
    <div class="flowchart-card role-section" data-roles="staf_pelaksana,admin,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-user-clock mr-2"></i> Alur Kerja Pengajuan & Export PDF Lupa Absen (Format 24 Jam)</h5>
                <small class="text-muted">Proses pengajuan lupa absen / izin terlambat / pulang cepat dengan input waktu 24 jam (HH:mm) dan pencetakan otomatis pada dokumen PDF resmi (contoh: "Lupa Absen Pulang, Pukul 16:00").</small>
            </div>
            <div>
                <span class="badge badge-primary">Staf & Admin</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu Surat-Surat -> Lupa Absen (/admin/surat/lupa-absen)"] --> B["Klik Tombol Ajukan Lupa Absen"]
    B --> C["Pilih Kop Surat, Tanggal Absen & Jenis Absen (Masuk / Pulang)"]
    C --> D["Isi Jam Absen Format 24 Jam (HH:mm, contoh: 07:30 atau 16:00)"]
    D --> E["Pilih Template Alasan (Lupa Absen Masuk / Lupa Absen Pulang / Terlambat Masuk / Pulang Sebelum Waktunya) atau Ketik Manual"]
    E --> F["Pratinjau Otomatis Hasil PDF: 'Lupa Absen Pulang, Pukul 16:00'"]
    F --> G["Klik Ajukan untuk Menyimpan"]
    G --> H{"Persetujuan Admin / Atasan"}
    H -->|Disetujui / Cetak| I["Klik Tombol PDF: Cetak Surat Permohonan Izin/Pemberitahuan Resmi Lengkap dengan Jam 24J"]
    H -->|Ditolak| J["Status Ditolak"]
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 2: PPK & KASATKER - APPROVAL DISPOSISI & PENGESAHAN -->
    <?php if ($canRenderForUser(['ppk_kasatker'])): ?>
    <div class="flowchart-card role-section" data-roles="ppk_kasatker,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-warning"><i class="fas fa-signature mr-2"></i> Alur Kerja PPK / Kasatker (Approval Disposisi)</h5>
                <small class="text-muted">Proses pemeriksaan, penolakan, atau persetujuan pengajuan disposisi perjalanan dinas.</small>
            </div>
            <div>
                <span class="badge badge-warning text-dark">PPK / Kasatker</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A[Menerima Email Notifikasi Disposisi / Buka Aplikasi] --> B[Periksa Rincian Maksud Perjadin & Pelaksana]
    B --> C{Keputusan Approval}
    C -->|Tolak| D[Klik Tombol Tolak + Isi Alasan Penolakan]
    C -->|Setujui| E[Klik Tombol Setujui]
    E --> F[Disposisi Disetujui: Notifikasi Terkirim &amp; PDF Dilengkapi Stempel Approved]
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 3: KEUANGAN - VERIFIKASI BIAYA & CETAK KWITANSI/SPPD -->
    <?php if ($canRenderForUser(['admin', 'super_administrator', 'keuangan'])): ?>
    <div class="flowchart-card role-section" data-roles="admin,super_administrator,keuangan,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-success"><i class="fas fa-calculator mr-2"></i> Alur Kerja Tim Keuangan / Verifikator</h5>
                <small class="text-muted">Proses verifikasi MAK, KOP, tarif transport/penginapan per periode, upload SPT TTD, dan pencetakan kwitansi/SPPD.</small>
            </div>
            <div>
                <span class="badge badge-success">Keuangan</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A[Buka Halaman Surat Tugas] --> B[Pilih Laporan Perjadin yang Disetujui]
    B --> C[Klik Tombol Update Verifikasi]
    C --> D[Pilih KOP Surat, MAK, Dasar SPT & Tarif Periode]
    D --> E[Upload File SPT TTD PDF]
    E --> F[Cetak Dokumentasi Resmi: SPT, SPPD 2 Hal, Kwitansi & Rincian Biaya Excel Multi-Pelaksana 1 File, Nominatif]
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 4: ADMIN OPERASIONAL - MANAJEMEN DATA MASTER & PAKET -->
    <?php if ($canRenderForUser(['admin'])): ?>
    <div class="flowchart-card role-section" data-roles="admin,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-folder-open mr-2"></i> Alur Kerja Admin Operasional & Data Master</h5>
                <small class="text-muted">Proses pengelolaan master pegawai, paket pekerjaan, SIMAK, dan pengawasan operasional.</small>
            </div>
            <div>
                <span class="badge badge-primary">Admin Operasional</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Kelola Master Data: Pegawai (Pencarian Cepat via Tap NFC HP & Quick Profile Card, Auto-Convert Web NFC ke Desimal 10-Digit USB Reader Mifare 4B/7B, RFID Dual-Format Converter, Masa Kerja TMT CPNS, Foto ID Card), Tanggal Merah & Libur SKB 3 Menteri (Pilih Tahun Dinamis, Sinkronisasi API & Rekomendasi Cuti Harpitnas), Struktur Organisasi, MAK, Dasar SPT"] --> B[Kelola Paket Pekerjaan SIMAK Fisik & Konsultasi]
    B --> C[Kelola RAB Gedung Strategis]
    C --> D[Pantau Rekap Mingguan & Dokumentasi Lapangan]
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 5: SUPER ADMINISTRATOR - PENGATURAN SISTEM & AKSES MENU -->
    <?php if ($canRenderForUser(['super_administrator'])): ?>
    <div class="flowchart-card role-section" data-roles="super_administrator,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-danger"><i class="fas fa-shield-alt mr-2"></i> Alur Kerja Super Administrator</h5>
                <small class="text-muted">Pengaturan hak akses, menu_akses RBAC, konfigurasi sistem, dan manajemen pengguna.</small>
            </div>
            <div>
                <span class="badge badge-danger">Super Admin</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A[Buka Manajemen User &amp; Role] --> B["Atur Role Aktif (access_roles) &amp; Hak Akses Menu (menu_akses RBAC)"]
    B --> B1["AuthFilter Memvalidasi Seluruh Role Aktif (Admin, Editor, Keuangan/Bendahara, Tata Usaha) Sesuai menu_akses"]
    B1 --> C[Audit Log &amp; Riwayat Login]
    C --> D[Konfigurasi KOP Surat &amp; Pengaturan Sistem Global]
    D --> E["Unduh File Word (.docx) Template Kop Surat Resmi"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 5B: KEAMANAN LOGIN, RATE LIMITING & AUDIT TRAIL -->
    <div class="flowchart-card role-section" data-roles="super_administrator,admin,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-danger"><i class="fas fa-user-lock mr-2"></i> Alur Keamanan Otentikasi, Rate Limiting &amp; Monitoring Riwayat Login</h5>
                <small class="text-muted">Mekanisme proteksi brute-force (maks 5 percobaan gagal per 15 menit), parameterized query (anti SQL Injection), verifikasi hash password, dan pencatatan audit log lengkap.</small>
            </div>
            <div>
                <span class="badge badge-danger">Keamanan &amp; Audit</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Pengguna / Bot Submit Form Login (Web /masuk atau API /api/auth/login)"] --> B{"Pengecekan Rate Limiting Throttler (IP Address)"}
    B -- "Gagal &gt; 5x dalam 15 Menit" --> C["BLOKIR SEMENTARA (HTTP 429 / Flash Error)"]
    C --> C1["Catat Log Gagal: 'Terlalu banyak percobaan (Rate Limit)'"]
    C --> C2["Tampilkan Pesan Peringatan Waktu Tunggu (Menit/Detik)"]
    
    B -- "Percobaan &lt;= 5x (Aman)" --> D["Validasi Input (Username &amp; Password Wajib Diisi)"]
    D -- "Input Kosong" --> D1["Catat Log Gagal: 'Input login tidak lengkap'"]
    
    D -- "Valid" --> E["Cari Akun via Parameterized Query (Anti SQL Injection)"]
    E --> F{"Verifikasi Password Hash (password_verify)"}
    F -- "Salah / Tidak Ditemukan" --> F1["Catat Log Gagal: 'Kredensial tidak valid'"]
    F1 --> F2["Konsumsi Kuota Token Throttle IP &amp; Tampilkan Notifikasi Error"]
    
    F -- "Cocok" --> G{"Status Akun &amp; Izin Akses Platform"}
    G -- "Nonaktif" --> G1["Catat Log: 'Akun nonaktif'"]
    G -- "Akses Web/Mobile Nonaktif" --> G2["Catat Log: 'Tidak memiliki akses platform'"]
    
    G -- "Aktif &amp; Berizin" --> H["LOGIN SUKSES"]
    H --> H1["Reset Kuota Throttler IP (Token Bucket Kembali Penuh)"]
    H --> H2["Simpan Sesi / Terbitkan Token API"]
    H --> H3["Catat Log Sukses ke Audit Riwayat Login (/admin/history/login)"]
                </pre>
            </div>
        </div>
    </div>
    <!-- FLOWCHART 5C: ACTIVITY HISTORY & AUDIT TRAIL ENGINE -->
    <div class="flowchart-card role-section" data-roles="super_administrator,admin,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-history mr-2"></i> Alur Rekam Jejak Aktivitas Pengguna (Activity History &amp; Audit Trail)</h5>
                <small class="text-muted">Intersepsi global otomatis via AuthFilter: Pencatatan kunjungan halaman (View), penambahan data (Create), perubahan data (Edit), dan penghapusan data (Delete).</small>
            </div>
            <div>
                <span class="badge badge-primary">Audit Log Real-Time</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Pengguna Berinteraksi di Panel Admin (/admin/*)"] --> B{"Metode &amp; Tipe Request HTTP"}
    
    B -- "GET (Buka Halaman Modul)" --> C{"Evaluasi Kunjungan Halaman"}
    C -- "Akses Pertama / Berpindah Menu" --> C1["Catat Aksi 'View' ke audit_histories"]
    C -- "Refresh Berulang &lt; 15 Detik / File Aset / AJAX" --> C2["Lewati (Cegah Duplikasi Log)"]
    
    B -- "POST / PUT / PATCH / DELETE" --> D{"Deteksi Operasi Data"}
    D -- "Tambah Data (/tambah, /create, /store)" --> D1["Catat Aksi 'Create' + Simpan Request Payload"]
    D -- "Ubah Data (/ubah, /update, /status)" --> D2["Catat Aksi 'Edit' + Ambil Data 'Before' &amp; 'After'"]
    D -- "Hapus Data (/hapus, /delete, /destroy)" --> D3["Catat Aksi 'Delete' + Ambil Snapshot 'Before'"]
    
    C1 --> E["Penyimpanan Database (audit_histories)"]
    D1 --> E
    D2 --> E
    D3 --> E
    
    E --> F["Tersaji di Activity History (/admin/history)"]
    F --> F1["Widget Dashboard: Log Aktivitas Pengguna Terkini"]
    F --> F2["Filter Cepat 1-Klik via Stat Cards (Total, Tambah, Ubah, Hapus, Akses, Hari Ini)"]
    F --> F3["Opsi Sembunyikan Super Admin (Default) &amp; Fitur Kecualikan User Tertentu"]
    F --> F4["Tabel Kronologis Presisi Berbasis ISO Timestamp (Anti-Salah Urutan DD/MM/YYYY)"]
    F --> F5["Modal Viewer Rincian JSON (Request, Before &amp; After Diff)"]
                </pre>
            </div>
        </div>
    </div>
    <!-- FLOWCHART 6: JADWAL & KLASEMEN GATEBALL -->
    <div class="flowchart-card role-section" data-roles="all,admin,super_administrator,staf_pelaksana,ppk_kasatker">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-trophy mr-2 text-warning"></i> Alur Pertandingan & Klasemen Gateball</h5>
                <small class="text-muted">Akses publik jadwal pertandingan & klasemen live, serta alur operator update skor dengan password otorisasi.</small>
            </div>
            <div>
                <span class="badge badge-info">Publik / Operator</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Akses Portal /gateball"] --> B["Pilih Tab Kategori: PUTRA / PUTRI"]
    B --> C["Lihat Jadwal Pertandingan & Klasemen Live (Auto-Sync 3 Detik & Animasi Perpindahan Posisi)"]
    B --> D["Klik Pertandingan / Tombol Update Skor"]
    B --> D0["Drag & Drop Badge UNOR (Kiri-Kanan) di Jadwal untuk Tukar Posisi Tim"]
    B --> D1["Drag & Drop Baris Laga (Atas-Bawah) untuk Mengubah Urutan Jadwal Pertandingan"]
    D0 --> E
    D1 --> E
    D --> E["Input Password Otorisasi (Mode Operator)"]
    E --> F["Pilih Mode: Update Cepat ATAU Buka Halaman Timer & Papan Skor (/gateball/match/{id})"]
    F --> G1["Hasil Undian: Drag & Drop Kartu Tim / Tombol 'Tukar Posisi' (Merah ⇄ Putih)"]
    G1 --> G["Di Halaman Pertandingan: Kontrol Timer 30:00 (Start, Pause, Reset, Peluit/Buzzer)"]
    G --> H["Catat Poin per Bola (G1, G2, G3, Agari) / Tombol Skor (+1, +2, -1)"]
    H --> I["Klik Selesaikan & Kunci Hasil Pertandingan"]
    I --> J["Klasemen & Urutan Peringkat di Seluruh Monitor Terupdate Real-Time Otomatis"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART: TURNAMEN TENIS MEJA SISTEM GUGUR -->
    <div class="flowchart-card role-section" data-roles="operator,admin,super_administrator,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-table-tennis-paddle-ball mr-2 text-warning"></i> Alur Turnamen Tenis Meja Sistem Gugur (Putra, Putri, Ganda Putra, Ganda Putri) (/tenismeja)</h5>
                <small class="text-muted">Akses publik bagan turnamen sistem gugur 4 kategori, mode Pas Layar, cetak &amp; ekspor PDF 1 halaman A4; Pengelolaan peserta, acak posisi, reset skor, input skor, dan penentuan pemenang hanya dapat dilakukan setelah masuk (login).</small>
            </div>
            <div>
                <span class="badge badge-info">Publik (View/Cetak/PDF) &bull; Login (Kelola/Skor/Acak)</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Akses Portal /tenismeja (Publik Tanpa Perlu Login)"] --> B["Pilih Tab Kategori: Putra, Putri, Ganda Putra, atau Ganda Putri"]
    B --> C["Tinjau Bagan Interaktif: Mode 'Pas Layar' (Tanpa Geser) atau Skala Penuh"]
    C --> D1["Fitur Publik Terpadu: Tombol 'Cetak / Ekspor PDF' (Pilihan Landscape / Portrait 1 Halaman A4 Penuh Identik Web, Penamaan File: Turnamen Tenis Meja [Kategori])"]
    C --> E{"Status Autentikasi Pengguna"}
    E -- "Belum Login (Pengunjung Publik)" --> F1["Tampilan Read-Only: Skor &amp; Pemenang Berupa Badge Statis, Tombol Kelola Disembunyikan"]
    F1 --> F2["Klik Tombol 'Masuk' di Header -> Arahkan ke Halaman Login (/masuk)"]
    E -- "Sudah Login (Pengelola / Admin / Superadmin)" --> G1["Aktifkan Fitur Pengelolaan Turnamen"]
    G1 --> G2["Tombol 'Atur Peserta': Susun Daftar Nama &amp; Asal Balai (Skema 5, 10, atau Custom)"]
    G1 --> G3["Input Skor &amp; Simpan Skor Pertandingan"]
    G1 --> G4["Tandai Pemenang Pertandingan (Lolos Otomatis ke Babak Selanjutnya hingga Juara)"]
    G1 --> G5["Tombol 'Reset Skor': Kembalikan Skor ke Awal tanpa Menghapus Peserta"]
    G1 --> G6["Tombol 'Acak Posisi': Verifikasi Password Superadmin -> Pengacakan Posisi Adil"]
    G2 --> H["Bagan Diperbarui Otomatis dengan Penyejajaran Kartu Antar Babak &amp; Garis Alir SVG Presisi"]
    G3 --> H
    G4 --> H
    G5 --> H
    G6 --> H
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 7: INVENTARISASI - PENDATAAN ASET SATKER, DBR, PINJAM PAKAI & SARPRAS SEKOLAH -->
    <div class="flowchart-card role-section" data-roles="admin,super_administrator,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold mb-1 text-primary"><i class="fas fa-boxes-stacked mr-2 text-primary"></i> Alur Pengelolaan Inventarisasi Satker, DBR, Pinjam Pakai &amp; Sekolah</h5>
                <small class="text-muted">Alur import SIMAN/SAKTI BMN, pendataan fisik barang, penempatan aset ruangan (DBR), administrasi pinjam pakai aset dinas pegawai, cetak dokumen resmi (PDF/Excel), serta monitoring sarpras sekolah binaan.</small>
            </div>
            <div>
                <span class="badge badge-primary">Inventarisasi</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Menu Utama Inventarisasi"] --> B1["1. Daftar Barang (/admin/inventaris/barang)"]
    A --> B2["2. Inventaris Kantor (/admin/inventaris/dbr)"]
    A --> B3["3. Pinjam Pakai Aset (/admin/inventaris/pinjam-pakai)"]
    A --> B4["4. Inventaris Sekolah (/admin/inventaris/sekolah)"]
    A --> B5["5. Aset Tidak Terdata (/admin/inventaris/tidak-terdata)"]
    A --> B6["6. Audit &amp; Stock Opname (/admin/inventaris/audit)"]
    A --> B7["7. Pengaturan Dokumen (/admin/inventaris/pengaturan)"]
    A --> B8["8. Pemeliharaan Aset (/admin/inventaris/pemeliharaan)"]

    B1 --> C1["Klasifikasi Peruntukan Aset: Kantor (Satker - Aset Ruangan DBR), Belum Ditentukan (Transit / Belum Berlokasi), Mobiler (Sekolah), &amp; Item Lainnya (Peminjaman / Renovasi / Non-Ruangan)"]
    B1 --> C2["Standar BMN: 1 Kode Barang + 1 NUP = Tepat 1 Unit Fisik (Validasi Ketat Form &amp; Import)"]
    B1 --> C3["Update Peruntukan Massal: Opsi Pilih Semua Barang Sekaligus / Per Item, Filter Sumber Belum Berlokasi vs Semua Barang, Pilihan Seluruh / Rentang NUP, serta Opsi Langsung Alokasi ke Ruangan Kantor DBR"]
    B1 --> C4["Import SIMAN / Excel High-Speed XMLReader Streaming Engine &amp; Batch Upsert: Mampu Memproses Berkas Raksasa &gt;13.500 Aset / XML &gt;30MB Hanya dalam 2–3 Detik (RAM &lt;40MB Bebas Libxml OOM), Kode &amp; NUP Sama = Update, Beda = Insert &amp; Export Excel"]
    B1 --> C5["Cetak Sticker Barcode / QR BMN (Pilihan 2 Format Ukuran Presisi: Standar PU 10&times;4 cm &amp; Kotak 8&times;8 cm dengan QR Code Besar 3,5&times;3,5 cm; Pilihan Kertas Label 8&times;8 cm Pas, A4 &amp; A3+/SRA3, Orientasi Portrait &amp; Landscape, Pengaturan Margin Fleksibel / 0 mm, Cetak Satuan / Terpilih / Filter &amp; Rentang NUP)"]
    B1 --> C6["Sanitasi Otomatis &amp; Proteksi Anti-Duplikasi Nama Barang / Spesifikasi BMN (Bersih di Seluruh Tabel &amp; Cetakan PDF)"]
    B1 --> C7["⚡ Server-Side DataTables AJAX: Pemuatan Data Instan &amp; Ringan untuk 10.000+ Aset BMN, Multi-Page Checkbox Persistence, Pencarian Cepat &amp; Sorting NUP Numerik"]

    B2 --> D1["Kelola Master Ruangan Kantor Satker &amp; Penanggung Jawab (Fleksibel: Opsi Kosongkan / Belum Ditentukan)"]
    B2 --> D2["Kalkulasi Unit DBR Berbasis NUP Unik (COUNT DISTINCT nup, Bebas Anomali Duplikasi)"]
    B2 --> D3["Alokasi Aset ke DBR via Scan QR Kamera HP Cerdas / Manual (Otomatis Ubah Status Jadi Kantor Saat Masuk Ruangan &amp; Reset Jadi Belum Ditentukan Saat Dikeluarkan)"]
    B2 --> D4["Cetak Dokumen DBR PDF (Per Ruangan / Seluruh Ruangan Detail NUP A4 Portrait) &amp; Export Excel"]
    B2 --> D5["Integrasi Metrik Real-time: Monitoring Aset Sedang Dipinjam Pakai dari Modul Pinjam Pakai"]
    B2 --> D6["Shortcut 1-Klik 'Audit Ruangan Ini' Terkoneksi ke Modul Audit &amp; Stock Opname"]

    B3 --> F1["Pencatatan &amp; Pengubahan Pinjam Pakai: Kelola Multi-Aset Interaktif (Tambah / Kurang Aset Saat Edit, Validasi Minimal 1 Aset &amp; Sinkronisasi Fisik BMN), Kop Surat Dinamis (Opsi Otomatis Periode Tanggal / Pilihan Kop Spesifik), Nomor Surat (2025 Opsional, 2026+ Otomatis &amp; Terkunci PS.03.01/B/Gs7/{tahun}/{001}), Deteksi Benturan Peminjaman"]
    B3 --> F2["Penerbitan Surat Pinjam Pakai BMN 3 Halaman Resmi Sesuai Standar Word contoh_spp.docx (Font Arial 12pt, Margin 2.5cm/2.0cm, Hlm 1: Kop Base64 Terpilih s/d Pasal 4, Hlm 2: Pasal 5-8 &amp; TTD, Hlm 3 Landscape: Tabel 10 Kolom &amp; Rekap Total)"]
    B3 --> F3["Pembaruan Pinjaman Awal Tahun (Annual Renewal) &amp; Proteksi Rollback Otomatis: Melanjutkan Nomor Registrasi Berjalan di Tahun Baru, Transfer Aset Otomatis, Transaksi Lama Diarsipkan 'Diperbaharui' &amp; Pemulihan Otomatis Saat Dihapus"]
    B3 --> F4["Indikator Baris Merah &amp; Pemisahan Kolom: Kolom Dokumen (Cetak/Upload), Kolom Kelola Pinjam (Perbaharui/Kembalikan) &amp; Kolom Aksi Khusus (Edit/Hapus)"]
    B3 --> F5["Upload Scan Dokumen Resmi &amp; Monitoring Status (Sedang Dipinjam / Diperbaharui / Selesai Dikembalikan)"]
    B3 --> F6["Proses Pengembalian Aset Sekaligus (Update Kondisi Fisik, Catatan &amp; Pemulihan Seluruh Status Aset Induk ke Gudang)"]
    B3 --> F7["Filter Interaktif Tahun &amp; Status: Penyaringan Berdasarkan Tahun Anggaran Pinjam, Status Transaksi, Penyesuaian Metrik Widgets Otomatis &amp; Export Excel Terfilter"]

    B4 --> E1["Sistem Tab 100% Sesuai Berkas Asli BMN: Tab Riau All, Rekap PHTC, Riau 1 s/d Riau 9, Acuan DED &amp; RAB Fisik, serta Master Sekolah"]
    B4 --> E2["Tabel Riau All &amp; Rekap PHTC: Rekapitulasi 9 Paket ATR (17 Kolom Resmi) &amp; Rekapitulasi Lokasi Wilayah (ATR, ASP, Total ATR+PM)"]
    B4 --> E3["Tabel Rincian Riau 1 s/d 9: Format 1:1 Dokumen Asli (Baris ATR, Sub-baris Madrasah Negeri/Swasta, Subtotal ATR, Rincian Meubelair ASP, Subtotal ASP &amp; Total ATR+PM)"]
    B4 --> E4["Ekspor Excel Multi-Sheet 100% Identik Berkas RINCIAN_PHTC_PPS-Riau.xlsx (11 Sheet Asli: Riau All, Rekap PHTC, Riau 1-9 + DED/RAB &amp; Katalog ASP) &amp; Cetak PDF"]

    B5 --> G1["Pencatatan Inventaris Non-BMN / Operasional Satker (P.C Unit, Printer, AC, Lemari Es, dll.)"]
    B5 --> G2["Penetapan Lokasi Penempatan Aset (Terintegrasi Master Ruangan Kantor &amp; Input Detail Ruang)"]
    B5 --> G3["Cetak &amp; Ekspor PDF Format Lampiran (A4 Portrait Tanpa Kop, Total Buah &amp; TTD Petugas Aset)"]
    B5 --> G4["Export Spreadsheet Excel (.xlsx) Lengkap dengan Lokasi &amp; Kondisi Fisik Barang"]

    B6 --> H1["Fleksibilitas Lingkup Audit: 1 Kantor Dibagi Per Ruangan DBR, Single Ruangan, atau Mobiler Sekolah"]
    B6 --> H2["Deteksi Otomatis Status Pinjam Pakai Pegawai (Mencegah Salah Vonis Hilang pada Aset Kedinasan)"]
    B6 --> H3["Partisi Ruangan Dropdown &amp; Penyatuan Aset Dipinjam: Selector Ringkas Terstruktur, Progress Real-time, &amp; Verifikasi Sisa"]
    B6 --> H4["Verifikasi Cepat &amp; Scanner Kamera HP: Scan QR Kode Register SIMAN, Centang Reaktif Auto-Pindah ke Tab Sudah Diperiksa, &amp; Sinkronisasi Dropdown Real-time"]
    B6 --> H5["Pencatatan Status Temuan Lapangan: Sesuai, Kondisi Berubah, Salah Ruangan/Pindah, &amp; Selisih Kurang"]
    B6 --> H6["Penerbitan Berita Acara Stock Opname BMN (BAP PDF A4 Portrait per Ruangan &amp; Export Excel Terkelompok)"]

    B7 --> I1["Pengaturan Masa Berlaku Kop Surat BMN (Auto-Select Sesuai Tanggal Transaksi Surat)"]
    B7 --> I2["Riwayat Masa Jabatan Kasatker Kuasa Pengguna Barang (Sinkronisasi Otomatis Dokumen Lintas Periode)"]

    B8 --> J1["Pencatatan Surat Keterangan Pemeliharaan Peralatan &amp; Mesin (TIK / Non-TIK / Umum)"]
    B8 --> J2["Pemilihan Barang BMN Fleksibel: Filter Peruntukan (Aset Kantor vs Mobiler Sekolah) &amp; Auto-Grouping 6 Kriteria"]
    B8 --> J3["Format Ringkas NUP Kompak: Rentang Cerdas Format Tanpa Spasi (misal '1-2' atau '1-35')"]
    B8 --> J4["Tabel Terpadu 13 Kolom Terintegrasi Lokasi/Ruangan: Kolom Khusus Lokasi/Ruangan Riil BMN, Slot 5 Foto (Depan, Atas, Bawah, Belakang, NUP) dengan Icon Hijau/Merah &amp; Penanganan Cerdas Multi-Lokasi"]
    B8 --> J5["Dua Opsi Akuisisi Foto: Unggah Berkas &amp; Pemotretan Langsung Kamera Ber-Watermark Real-time"]
    B8 --> J6["Wizard Kamera Terpandu Berurutan: Pengambilan 5 Sudut Terarah (Depan &rarr; Atas &rarr; Bawah &rarr; Belakang &rarr; Label NUP)"]
    B8 --> J7["Watermark TimeMark Otomatis: Logo PU, Tanggal/Jam Nyata, Koordinat GPS, Identitas Aset &amp; NUP"]
    B8 --> J8["Indikator Visual Status Kelengkapan Foto: Hijau (Lengkap 5/5), Kuning (Sebagian 1-4), Merah (Kosong 0/5)"]
    B8 --> J9["Auto-Save Instan per Sudut Kamera &amp; Konversi Format (JPG, PNG, WebP, HEIC/HEIF)"]
    B8 --> J10["Penerbitan Surat Resmi PDF A4: Seluruh Tabel Terurut Otomatis (Nama Barang ASC &amp; NUP Numerik) + Lampiran Foto 5 Sudut"]
    B8 --> J11["Shortcut Terintegrasi 1-Klik dari Menu Daftar Barang (/admin/inventaris/barang)"]

    A --> B9["9. BMN Sekolah Rakyat (/admin/inventaris/sekolah-rakyat)"]
    B9 --> K1["Submenu Lv3.1: Daftar Barang (/admin/inventaris/sekolah-rakyat/barang) - 327 Rincian Aset BMN (Peralatan 3.xx, Gedung 4.xx, Jaringan 5.xx) Nilai Kontrak Rp 239,4 Miliar (Non-NUP) &amp; Unduh Excel Kertas Kerja 13 Kolom + Foto Terlampir"]
    B9 --> K2["Submenu Lv3.2: Dokumentasi Foto (/admin/inventaris/sekolah-rakyat/foto) - Filter Hierarkis per Gedung &amp; Material/Jenis BMN, Quick Filter Pills, Grouping Rapi, Watermark GPS, Kamera HP &amp; Unduh Excel per Gedung"]
    B9 --> K3["Submenu Lv3.3: Rekapitulasi &amp; Nilai (/admin/inventaris/sekolah-rakyat/rekapitulasi) - Kertas Kerja Dasar Perhitungan 33 Aset, Alokasi Biaya Umum Rp 6,4 Miliar, Unduh Excel 2-Sheet Resmi &amp; Cetak PDF Berita Acara"]
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 8: KONSULTAN INDIVIDUAL - KONTRAK & LAPORAN BULANAN -->
    <?php if ($canRenderForUser(['all', 'admin', 'super_administrator', 'staf_pelaksana'])): ?>
    <div class="flowchart-card role-section" data-roles="all,admin,super_administrator,staf_pelaksana">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-user-tie text-primary mr-2"></i>Flowchart: Alur Kerja Konsultan Individual (Kontrak &amp; Laporan Bulanan)
            </h5>
            <div>
                <span class="badge badge-primary">Konsultan Individual</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Pengguna Masuk / Login"] --> B{"Jenis Pegawai Pengguna?"}
    
    B -- "Konsultan Individual" --> C["Akses Penuh Input Menu Konsultan Individual"]
    B -- "Administrator / Pengawas" --> D["Akses Monitoring &amp; Unduh Berkas"]

    C --> C1["1. Submenu Kontrak (/admin/konsultan-individual/kontrak)"]
    C --> C2["2. Submenu Laporan Bulanan (/admin/konsultan-individual/laporan-bulanan)"]

    C1 --> E1["Klik 'Unggah Kontrak Baru'"]
    E1 --> E2["Input Periode: Tanggal Mulai s/d Tanggal Selesai (Tanpa Nomor Kontrak)"]
    E2 --> E3["Pilih File PDF Kontrak (Maks 20MB, Validasi Otomatis &amp; Preview Berkas) &amp; Keterangan"]
    E3 --> E4["Validasi Berkas &amp; Simpan ke Sistem"]
    E4 --> E5["Tersimpan Otomatis di Daftar Kontrak Pribadi"]

    C2 --> F1["Klik 'Unggah Laporan Bulanan'"]
    F1 --> F2["Pilih Periode: Bulan &amp; Tahun (Tanpa Judul Laporan)"]
    F2 --> F3["Pilih Berkas PDF Laporan (Maks 20MB, Validasi Otomatis &amp; Preview Berkas) &amp; Keterangan"]
    F3 --> F4["Validasi Berkas &amp; Simpan ke Sistem"]
    F4 --> F5["Tersimpan di Repositori Arsip Laporan Bulanan"]

    D --> G1["Monitoring Arsip Kontrak Seluruh Konsultan"]
    D --> G2["Monitoring Laporan Bulanan Seluruh Konsultan"]
    G1 --> H1["Filter Berdasarkan Konsultan Individual"]
    G2 --> H2["Filter Berdasarkan Tahun, Bulan, &amp; Konsultan"]
    H1 --> I1["Pratinjau (Preview Modal) &amp; Unduh Dokumen PDF Resmi"]
    H2 --> I1
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 9: KONTRAK - SURKET KINERJA TENAGA AHLI -->
    <?php if ($canRenderForUser(['admin', 'super_administrator', 'editor'])): ?>
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-file-signature text-primary mr-2"></i>Flowchart: Alur Kerja Surat Keterangan Kinerja Tenaga Ahli (SURKET KINERJA TA)
            </h5>
            <div>
                <span class="badge badge-primary">Kontrak</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu: Kontrak > SURKET KINERJA TA (/admin/kontrak/surket-kinerja-ta)"] --> FL["Filter Data: Dropdown Paket &amp; Lingkup Jasa (Terapkan / Reset)"]
    FL --> TBL["Daftar Data Tersaring (Terurut: Paket > Lingkup Jasa > Nama Tenaga Ahli)"]
    TBL --> EXP["Export Semua PDF Sekaligus (Konsolidasi Multi-Halaman Sesuai Filter)"]
    A --> B1["Klik 'Buat Surket Kinerja TA Baru' di Pojok Kanan (Form Baru)"]
    A --> B2["Klik Ikon 'Duplikat' di Tabel atau Modal Pratinjau (Salin Data Eksisting)"]
    B1 --> C["Isi / Sesuaikan Data Tenaga Ahli &amp; Badan Usaha"]
    B2 --> C
    C --> D["Pilih Kop Surat Resmi (Default: Kop Aktif), Nomor Surat (Opsional / Bersih Tanpa Titik-Titik Jika Dikosongkan) &amp; Tentukan Pejabat PPK"]
    D --> E["Isi / Sesuaikan Paket &amp; Kontrak (Dropdown Lingkup, No/Tgl Kontrak, Nilai Rp, Masa Dari s.d. Tgl &amp; Total Hari, Status %)"]
    E --> F["Validasi Form &amp; Simpan Dokumen (Insert Data Baru)"]
    F --> G["Data Tersimpan di Database (Sub-Judul, Teks Pengantar &amp; Penutup Otomatis Sesuai Lingkup Jasa)"]
    G --> H1["Unduh Word (.docx) Format Presisi, Indentasi Masuk &amp; Pas Tepat 1 Halaman"]
    G --> H2["Cetak / Pratinjau PDF Satuan (Tata Letak Presisi Pas Tepat 1 Halaman)"]
    G --> H3["Pratinjau Detail Modal, Duplikat Data, Ubah, atau Hapus"]
    H3 -.-> B2
    TBL -.-> H3
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 10: KONTRAK - BERITA ACARA SERAH TERIMA (BAST) -->
    <?php if ($canRenderForUser(['admin', 'super_administrator', 'editor'])): ?>
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-file-contract text-primary mr-2"></i>Flowchart: Alur Kerja Berita Acara Serah Terima (BAST)
            </h5>
            <div>
                <span class="badge badge-primary">Kontrak</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu: Kontrak > BAST (/admin/kontrak/bast)"] --> FL["Filter Data: Dropdown Paket &amp; Lingkup Jasa (Terapkan / Reset)"]
    FL --> TBL["Daftar BAST Tersaring (Nomor, Paket, Para Pihak, Status &amp; Bayar)"]
    TBL --> EXP["Export Semua PDF Sekaligus (Konsolidasi Multi-Halaman Sesuai Filter)"]
    SEED["Database Seeder (BastSeeder): 18 Berkas Kontrak Asli (9 Fisik, 8 MK, 1 SPV)"] -.->|Seed ke DB| TBL
    A --> B1["Klik 'Buat BAST Baru' di Pojok Kanan (Form Input Baru Kosong Bersih)"]
    A --> B2["Klik Ikon 'Duplikat' di Tabel atau Modal Pratinjau (Salin Data Eksisting)"]
    B1 --> C["Pilih Preset Paket SIMAK (Opsional Auto-fill) atau Input Manual Paket &amp; Lingkup"]
    B2 --> C
    C --> D["Pilih Kop Surat Resmi, Isi Identitas BAST &amp; Tentukan Pejabat PPK"]
    D --> E["Isi Pihak Kedua (Nama, Wakil, Jabatan Penyedia, Alamat) &amp; Tambah Dasar Pelaksanaan"]
    E --> F["Pasal 1: Isi Rincian Hasil Pekerjaan (+ Tambah Baris / Klik 'Muat Preset Standar MK')"]
    F --> G["Pasal 2 &amp; 3: Tentukan Kesesuaian Pekerjaan (Telah Sesuai) &amp; Persentase Pembayaran (100%)"]
    G --> H["Validasi Form &amp; Simpan BAST ke Database (AJAX Single Notification)"]
    H --> I1["Unduh Word (.docx) Format Presisi (Halaman Baru &amp; Tanda Tangan Sejajar)"]
    H --> I2["Cetak / Pratinjau PDF Satuan (Layout 2 Halaman Resmi, Kop Surat &amp; Tanda Tangan Rapi)"]
    H --> I3["Pratinjau Detail Modal, Duplikat BAST, Ubah Data, atau Hapus"]
    I3 -.-> B2
    TBL -.-> I3
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 11: KONTRAK - KONTRAK KI (KONSULTAN INDIVIDUAL PAKET) -->
    <?php if ($canRenderForUser(['admin', 'super_administrator', 'editor'])): ?>
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-file-invoice text-primary mr-2"></i>Flowchart: Alur Kerja Kontrak KI (Konsultan Individual) &amp; Pengelolaan Data
            </h5>
            <div>
                <span class="badge badge-primary">Kontrak</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu: Kontrak > Paket (/admin/kontrak/paket)"] --> PKT_ACT{"Pilih Aksi pada Paket"}
    PKT_ACT -->|Tombol 'UPDATE' Syarat Umum SPK| MOD_SU["Modal Update Syarat Umum SPK &amp; Tim Teknis PPK"]
    MOD_SU --> SU_TAB1["Tab Laporan / Produk / Tugas (Per Jabatan)"]
    MOD_SU --> SU_TAB2["Tab Tim Teknis PPK (BAPHP) - Per Paket (Nama &amp; Jabatan Dinamis, default: Tim Pengawas Swakelola)"]
    MOD_SU --> SU_TAB3["Tab Uraian Pekerjaan (BAPHP) - Per Paket (Daftar Pekerjaan Dinamis)"]
    SU_TAB1 --> SU_SAVE["Klik 'Simpan' -> POST /admin/kontrak/syarat-umum/save"]
    SU_TAB2 --> SU_SAVE
    SU_TAB3 --> SU_SAVE
    PKT_ACT -->|Tombol 'DETAIL'| B["Halaman Daftar Kontrak KI Paket (/admin/kontrak/ki/{paketId})"]
    B --> C["Kelola Kontrak KI Paket"]
    C --> V1["Opsi Tampilan: Beralih Antara 'Tampilan Utama' &amp; 'Show All' Kolom"]
    C --> V2["Opsi Import: Klik 'Import Excel' (.xls / .xlsx) dengan Format Baku"]
    C --> V3["Opsi Tambah: Klik 'Tambah Data' (Modal Form 5 Tab Lengkap)"]
    C --> V4["Opsi Export Batch: Klik 'Export Batch' (Modal Dialog Terintegrasi)"]
    C --> TBL["Tabel Daftar Kontrak KI (Nomor Kontrak, Personil, Anggaran, Dokumen)"]
    
    V4 --> MOD_BATCH["Modal Export Batch Terbuka:"]
    MOD_BATCH --> B1["Pilih Dokumen: Checklist 11 Berkas (Penawaran, Pakta Integritas, Kualifikasi, BOQ, Kesediaan, SPBBJ, Evaluasi, BAPHP, BAST, SPMK, SPK)"]
    MOD_BATCH --> B2["Pilih Personil: Opsi 'Semua Anggota' atau Centang Anggota Tertentu"]
    MOD_BATCH --> B3["Pilih Format: PDF (.pdf), Word (.doc), atau Keduanya"]
    MOD_BATCH --> B4["Pilihan Halaman: Semua Halaman (Lengkap) atau Halaman Tertentu (Preset Hal 3 Lembar TTD SPK, Hal 1-3 Inti, atau Rentang Kustom)"]
    MOD_BATCH --> B5["Bentuk Hasil Berkas: Arsip ZIP (Berkas Terpisah) ATAU Gabung Menjadi 1 File Saja Siap Cetak (Single File PDF/Word)"]
    B5 --> SUBMIT_BATCH["Klik 'Download ZIP' atau 'Download 1 File Gabungan' -> POST /admin/kontrak/ki/{paketId}/export-batch"]
    SUBMIT_BATCH --> ZIP_GEN["Sistem Generate &amp; Gabungkan File (FPDI Merged PDF / Multipart Word DOC / ZIP)"]
    ZIP_GEN --> ZIP_DL["Berkas Terunduh Otomatis (1 File Gabungan atau Arsip ZIP) &amp; File Temp Dibersihkan"]

    TBL --> ACT1["Kolom ACTION: Klik Tombol 'EDIT' (Warna Kuning)"]
    MOD --> M1["Tab 1 (Utama &amp; Personil): No/Tgl Kontrak, Kode, Nama, Jabatan, Durasi, Tgl Awal/Akhir, Pekerjaan, Kategori"]
    MOD --> M2["Tab 2 (DIPA &amp; Anggaran): No/Tgl DIPA, Mata/Tahun Anggaran, Total Penawaran, Nilai Kontrak, HPS, Jenis Bayar"]
    MOD --> M3["Tab 3 (Dokumen &amp; Kontrak): Undangan, BAP, Penawaran, SPPBJ, SPMK, BAPHP, BAST, Permohonan"]
    MOD --> M4["Tab 4 (Pejabat PPK &amp; SK): Pejabat PPK, NIP, Kedudukan, SK Menteri &amp; Tgl, Perubahan SK"]
    MOD --> M5["Tab 5 (Data Diri, Bank &amp; Kontak): NIK, NPWP, Alamat, Pendidikan, Sertifikat, Bank &amp; Rekening, Telp, Email"]
    
    MOD --> SAVE["Klik 'Simpan Perubahan' -> POST /admin/kontrak/ki/{paketId}/{kiId}/ubah"]
    SAVE --> DB["Validasi Hak Akses menu_akses (FiturEdit) &amp; Update Database"]
    DB --> DONE["Data Kontrak KI Berhasil Diperbarui &amp; Tampil di Tabel"]
    
    TBL --> ACT2["Kolom ACTION: Tombol 'Export' Dropdown"]
    ACT2 --> EXP["Export Berkas Satuan: PDF, Word (.doc), Excel (.xlsx) (BAPHP otomatis memuat 'Konsultan Individual {Jabatan}, Pekerjaan {nama paket}', sistem pembayaran Lumsum, tata letak adaptif 1 halaman penuh &amp; Tim Teknis PPK; BAST otomatis format tanggal terbilang berbasis tanggal_akhir &amp; nomor surat)"]
                </pre>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- FLOWCHART 12: KOMPU - KOMUNIKASI PUBLIK, AKUN SOSMED & PENGATURAN AKSES -->
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-bullhorn text-primary mr-2"></i>Flowchart: Alur Kerja Modul KOMPU, Kredensial Medsos &amp; Otorisasi Pengguna
            </h5>
            <div>
                <span class="badge badge-primary">KOMPU</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu Utama: KOMPU"] --> B{"Pilih Submenu"}
    B -->|Media Sosial Satker| C["Akses Daftar Akun (/admin/kompu/sosmed)"]
    B -->|Log Pengiriman Kredensial| D["Akses Riwayat Log (/admin/kompu/log-kredensial)"]
    B -->|Pengaturan (Khusus Super Admin)| E["Akses Konfigurasi (/admin/kompu/pengaturan)"]

    C --> C1["Lihat Direktori Akun (Instagram, Threads, TikTok, X, FB, YouTube, Email)"]
    C1 --> C2["Salin Username / Email Terkait dengan 1 Klik"]
    C1 --> C3{"Permintaan Password Kredensial"}
    C3 -->|Akun SSO / Gmail| C4["Info: Login Otomatis via Akun Google Satker"]
    C3 -->|Akun dengan Password Mandiri| C5["Klik Tombol 'Kirim ke Email'"]
    C5 --> C6{"Pengecekan Email Login di Data Pegawai"}
    C6 -->|Email Belum Terdaftar| C7["Notifikasi Peringatan: Lengkapi Profil Pegawai Terlebih Dahulu"]
    C6 -->|Email Valid &amp; Aktif| C8["Sistem Mengirim Email Kredensial Terenkripsi via SMTP"]
    C8 --> C9{"Status Pengiriman"}
    C9 -->|Berhasil| C10["Pesan Sukses: Password Terkirim ke Inbox Email Pegawai"]
    C9 -->|Gagal Kirim| C11["Pesan Error: Detail Kegagalan SMTP &amp; Catat di Log Audit"]
    C10 --> LOG["Catat Otomatis ke Tabel Log Audit Trail"]
    C11 --> LOG

    D --> D1["Monitoring Seluruh Aktivitas Permintaan Password (Waktu, Akun, Pegawai, IP)"]
    D1 --> D2["Filter Status (Sukses / Gagal) &amp; Pencarian Kata Kunci"]
    D1 --> D3["Export Rekaman Log Audit ke Berkas CSV"]

    E --> E1["Otorisasi Pengguna: Pilih Pegawai yang Berhak Mengakses Modul KOMPU"]
    E --> E2["Matriks Hak Akses Role: Konfigurasi Fitur View, Add, Edit, Delete, Export di menu_akses"]
    E --> E3["Pemeriksaan Konfigurasi Server SMTP &amp; Uji Coba Pengiriman Email Langsung"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 12B: DOKUMENTASI - PENGELOLAAN DOKUMENTASI KEGIATAN -->
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-images text-primary mr-2"></i>Flowchart: Alur Pengelolaan Dokumentasi Kegiatan (Kategori Lapangan/Rapat Internal/Rapat External/Kustom, Unggah &amp; Kompresi, Share Link Publik &amp; Unduh ZIP)
            </h5>
            <div>
                <span class="badge badge-success">Dokumentasi</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu: Dokumentasi &gt; Kegiatan (/admin/dokumentasi/kegiatan-lapangan)"] --> B["Daftar Kegiatan: Tabel Server-Side, Filter &amp; Pencarian"]
    B --> F_SRC["Filter Data: Judul, Kategori (Semua/Lapangan/Rapat Internal/Rapat External/Kustom), Rentang Tanggal &amp; Lokasi"]
    
    B --> ACT{"Interaksi Pengguna"}
    
    ACT -->|Tambah Kegiatan (FiturAdd)| C["Modal Tambah Kegiatan: Input Cepat &amp; Kompresi Foto di Browser"]
    C --> C1["Isi Judul Kegiatan, Tanggal &amp; Lokasi"]
    C --> C2{"Pilih / Input Kategori"}
    C2 -->|Pilihan Cepat Dropdown| C3["Pilih: Kegiatan Lapangan / Rapat Internal / Rapat External / Kategori Kustom Tersimpan"]
    C2 -->|Input Manual Select2 Tags| C4["Ketik Nama Kategori Baru langsung di Select2 lalu tekan Enter"]
    C2 -->|Mode Input Bebas| C5["Klik 'Input Manual' &gt; Ketik Teks Bebas Kategori Baru"]
    
    C1 --> C6["Pilih Persentase Kompresi Foto (30% s/d 100%)"]
    C6 --> C7["Unggah Foto Dokumentasi (Drag &amp; Drop / Pilih Berkas, s/d 200 Foto)"]
    C7 --> C8["Kompresi Otomatis di Browser &amp; Simpan via AJAX (Tanpa Reload Halaman)"]
    C8 --> B
    
    ACT -->|Klik Thumbnail Foto Langsung| G["Modal Galeri Foto: Carousel Resolusi Penuh &amp; Thumbnail Navigasi (Info Jumlah Foto di Bawah Foto)"]
    
    ACT -->|Kolom: Bagikan &amp; Unduh| SH_COL["Grup Aksi Publikasi &amp; Unduhan"]
    SH_COL -->|Bagikan Foto (Icon fa-share-alt)| S["Modal Bagikan Galeri: Tautan Permanen Tanpa Batas Kedaluwarsa &amp; Salin Pesan WA"]
    SH_COL -->|Buka Link Publik (Icon fa-external-link-alt)| PUB["Akses Langsung Halaman Galeri Publik di Tab Baru"]
    SH_COL -->|Unduh Arsip ZIP (Icon fa-file-archive, FiturExport)| Z["Unduh Seluruh Foto dalam Format .ZIP"]
    
    ACT -->|Kolom: Aksi| AC_COL["Grup Aksi Pengelolaan Rekaman"]
    AC_COL -->|Ubah Kegiatan (Icon fa-edit Kuning Kontras, FiturEdit)| E["Modal Ubah Kegiatan: Edit Data, Kelola/Hapus Foto Tersimpan, Tambah Foto Baru"]
    E --> E1["Hapus Satuan Foto Tersimpan via AJAX / Tambah Foto Baru &amp; Simpan"]
    E1 --> B
    AC_COL -->|Hapus Kegiatan (Icon fa-trash-alt Merah, FiturDelete)| D["Konfirmasi SweetAlert2: Hapus Kegiatan &amp; Seluruh Berkas Foto"]
                </pre>
            </div>
        </div>
    </div>
    <!-- FLOWCHART 13: DOKUMENTASI - WATERMARK FOTO MULTI-FORMAT ALA TIMEMARK -->
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-stamp text-primary mr-2"></i>Flowchart: Alur Pembuatan Watermark Foto Multi-Format Ala TimeMark (EXIF Auto-Detect, Edit Metadata, Penulisan EXIF Biner PEL, Bulk &amp; ZIP)
            </h5>
            <div>
                <span class="badge badge-success">Dokumentasi</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu: Dokumentasi &gt; Watermark Foto (/admin/dokumentasi/watermark-foto)"] --> W1["Langkah 1: Format, Mini Peta &amp; Unggah Foto"]
    W1 --> B{"Pilih Format Template Watermark"}
    B -->|Format 1 - Default| C1["Gaya Marki Minimalis: Jam Putih Besar, Hari-Tanggal, Garis Horizontal Putih, Ikon Pin &amp; Peta Lipat Koordinat (Bersih Tanpa Branding)"]
    B -->|Format 2| C2["Gaya Timemark Kamera: Kotak Pill Putih Jam + Aksen Bar Kuning Kiri &amp; Alamat Lengkap (Bersih Tanpa Teks Verifikasi)"]
    B -->|Format 3| C3["Gaya Klasik PU: Kapsul Putih Logo Kementerian PU, Jam Putih Besar, Garis Vertikal Kuning &amp; Pin Lokasi"]

    C1 --> MM{"Saklar Mini Peta Lokasi GPS"}
    C2 --> MM
    C3 --> MM
    MM -->|Aktif| MM1["Sematkan Kotak Mini Peta OSM + Pin Merah di Pojok Kanan Bawah Foto (Tanpa Altitude/Index)"]
    MM -->|Nonaktif| AUTO_SZ["Skala Proporsional Otomatis: Menyesuaikan Resolusi &amp; Orientasi Foto Tanpa Pilih Ukuran Manual"]
    MM1 --> AUTO_SZ

    AUTO_SZ --> G{"Metode Unggah Foto Dokumentasi"}

    G -->|Pilih Berkas Foto| G1["Unggah Foto Satuan / Multi-Foto (JPG, PNG, WebP, HEIC/HEIF)"]
    G -->|Pilih Satu Folder| G2["Pilih Folder Langsung dari Laptop/PC (webkitdirectory)"]
    G -->|Tarik &amp; Lepas Folder| G3["Drag-and-Drop Folder (Rekursif File System API)"]
    G -->|Arsip ZIP| G4["Unggah File Arsip .ZIP"]

    G1 --> PRE_SEL["Galeri Preview Foto Terpilih: Klik untuk Preview Penuh (Prev/Next), Tombol X untuk Membatalkan Foto Tertentu, Batal Semua, atau Tambah Foto Lagi"]
    PRE_SEL --> SIZE_CHK{"Pemeriksaan Ukuran Berkas"}
    G2 --> SIZE_CHK
    G3 --> SIZE_CHK
    G4 --> SIZE_CHK

    SIZE_CHK -->|Ukuran Normal &lt; 100MB| EXIF_IN["Deteksi Metadata EXIF Foto (Dual Pipeline: Browser exifr &amp; JSZip, Fallback Server)"]
    SIZE_CHK -->|Ukuran Besar &gt; 100MB| WARN_SIZE["Peringatan Dini Ukuran: Rekomendasi Split Batch 20-30 Foto"]
    WARN_SIZE --> EXIF_IN
    EXIF_IN --> PREV["Interactive Live Simulator: Pratinjau Watermark Real-Time di Kanvas Kanan"]

    G1 --> W2["Langkah 2: Pengaturan Waktu, Lokasi &amp; Pengelompokan"]
    G2 --> W2
    G3 --> W2
    G4 --> W2

    W2 --> REF_TIME["Acuan Rentang Waktu Foto: Pindai EXIF Seluruh Foto (Jam Paling Awal, Paling Akhir, Durasi &amp; Estimasi Hasil)"]
    REF_TIME --> EDIT_META["Pengeditan Metadata Bebas: Sesuaikan Tanggal, Jam, Lokasi, GPS &amp; Catatan"]
    EDIT_META --> L{"Pengaturan Waktu &amp; Tanggal Independen"}
    L -->|Opsi 1: Asli EXIF| M["Gunakan Tanggal &amp; Jam Asli Kamera per Foto (+ Offset)"]
    L -->|Opsi 2: Ganti Tanggal Saja| N1["Ganti Tanggal Saja: Tanggal Diubah Manual, Jam Tetap Jam Pemotretan Asli Masing-Masing Foto"]
    L -->|Opsi 3: Ganti Jam Saja| N2["Ganti Jam Saja: Jam Manual/Sekarang + Pilih Mode Urutan Jam Manual"]
    L -->|Opsi 4: Ubah Keduanya| N3["Ganti Tanggal &amp; Jam Sekaligus + Pilih Mode Urutan Jam Manual"]
    N2 --> SEQ{"Mode Urutan Jam Manual (Urut EXIF Awal &rarr; Akhir, Fallback Nama File)"}
    N3 --> SEQ
    SEQ -->|Geser Relatif EXIF| SEQ1["Mulai dari Jam Manual, Foto Berikutnya Ikuti Jeda EXIF Asli (+1 Hari Jika Lewat 00:00)"]
    SEQ -->|Interval Tetap/Acak| SEQ2["Berurutan dengan Jeda Menit Tetap atau Acak Natural (Cocok untuk Foto Tanpa EXIF)"]
    SEQ -->|Sama Semua| SEQ3["Seluruh Foto Memakai Jam Manual Identik"]
    M --> O{"Terapkan Penyesuaian Jam (Offset)"}
    N1 --> O
    SEQ1 --> O
    SEQ2 --> O
    SEQ3 --> O
    O -->|Tombol Cepat| P["Pilih Offset: -3j, -2j, -1j, +0j, +1j, +2j, +3j, +5j, atau Kustom"]

    P --> Q{"Penentuan Lokasi &amp; Koordinat GPS"}
    Q -->|Otomatis Reverse Geocoding| Q0["Identifikasi Terstruktur: Kabupaten &amp; Kecamatan Resmi + Koordinat Bersih (Bebas Mojibake)"]
    Q -->|Popup Peta Leaflet| Q2["Pilih Titik di Peta Interaktif Leaflet &amp; OpenStreetMap"]
    Q -->|Daftar Sekolah| Q_SEK["Pilih Sekolah dari Dropdown Select2 (Otomatis Isi Nama Sekolah, Kecamatan, Kabupaten &amp; Koordinat GPS)"]
    Q -->|Deteksi Cepat| Q1["Deteksi Koordinat via Tombol 'GPS Saya'"]
    Q -->|Edit Manual| Q_MAN["Ketik Bebas Nama Lokasi / Alamat &amp; Koordinat"]
    Q2 --> Q3["Terapkan Koordinat GPS / Alamat ke Formulir"]
    Q_SEK --> Q3
    Q3 --> JIT{"Variasikan Koordinat GPS per Foto?"}
    JIT -->|Aktif| JIT1["Geser Titik GPS Acak per Foto dalam Radius 10–25m / 25–50m (Default) / 50–100m (Teks, Mini Peta &amp; EXIF Mengikuti)"]
    JIT -->|Nonaktif| PREV
    JIT1 --> PREV
    Q0 --> PREV
    Q1 --> PREV
    Q3 --> PREV
    Q_MAN --> PREV

    W2 --> CLUSTER_OPT{"Kelompokkan Berdasarkan Lokasi Koordinat (GPS Clustering)"}
    CLUSTER_OPT -->|Aktif| HIERARCHY{"Pilih Format Hierarki Folder ZIP"}
    HIERARCHY -->|Opsi 1| H_KEL["Kabupaten &gt; Kecamatan &gt; Kelurahan / Desa (3 Tingkat)"]
    HIERARCHY -->|Opsi 2| H_KEC["Kabupaten &gt; Kecamatan (Standar Rekomendasi)"]
    HIERARCHY -->|Opsi 3| H_SPOT["Kabupaten &gt; Kecamatan &gt; Spot Radius GPS (STA/Titik)"]
    HIERARCHY -->|Opsi 4| H_KAB["Kabupaten / Kota Saja (1 Tingkat)"]
    H_KEL --> CLUSTER_ON["Clustering Otomatis (Haversine 50m/100m/250m/500m/1km): Pisahkan Foto ke Subfolder Lokasi Riil"]
    H_KEC --> CLUSTER_ON
    H_SPOT --> CLUSTER_ON
    H_KAB --> CLUSTER_ON
    CLUSTER_OPT -->|Nonaktif| CLUSTER_OFF["Gunakan Susunan Folder Asli / Standar"]

    W2 --> EXIF_TOGGLE{"Opsi Penulisan Metadata EXIF Berkas (PEL)"}
    EXIF_TOGGLE -->|Centang Aktif| EXIF_ON["Sinkronisasi Aktif: Tanggal, GPS &amp; Deskripsi Ditulis ke File JPEG"]
    EXIF_TOGGLE -->|Nonaktif| EXIF_OFF["Hanya Watermark Visual Tanpa Mengubah Tag EXIF File"]

    PREV --> W3["Langkah 3: Logo Kustom &amp; Eksekusi Proses"]
    W3 --> U["Klik 'Proses Watermark Sekarang'"]

    U --> CHK_MODE{"Jumlah Foto Terpilih?"}
    CHK_MODE -->|1 s/d 5 Foto atau Arsip .ZIP| MONO["Unggah Standar (Monolithic POST)"]
    CHK_MODE -->|Lebih dari 5 Foto / Folder Penuh| CHUNK["Engine Pemrosesan Bertahap (Chunked Processing: 5 Foto per Tahap)"]

    MONO --> PROG["Monitoring Upload: Progress Bar Real-Time Persentase &amp; MB"]
    CHUNK --> PROG_CHUNK["Monitoring Detail Real-Time: Stopwatch Timer, 4 Metrik Stat Wilayah, Status Geocoding &amp; Live Terminal Activity Log"]

    PROG --> V["Sistem Merender Watermark: Spatial Engine Offline Riau (0.01 ms), Format Terstruktur Kabupaten &amp; Kecamatan, Koordinat GPS, Sanitasi Anti-Mojibake &amp; Tag EXIF Biner (PEL)"]
    PROG_CHUNK --> V
    V --> VIEW["Dual-View: Otomatis Beralih ke Tab 'Hasil Akhir'"]
    VIEW --> W{"Preview &amp; Centang Foto Sebelum Download"}
    W -->|Foto Tunggal| X["Preview Resolusi Penuh + Edit Manual + Centang Foto &amp; Unduh Berkas Bersih Tanpa Awalan 'watermark_'"]
    W -->|Banyak Foto / ZIP / Folder| Y["Galeri Preview + Edit per Foto / Edit Terpilih + Navigasi Prev/Next + Centang per Foto/Folder"]
    Y -->|Edit Manual| Y_EDIT["Modal Edit Hasil: Ubah Jam (Sama / +1 Menit Berurutan), Tanggal, Format, Mini Peta, Lokasi, GPS &amp; Catatan &rarr; Render Ulang dari Foto Asli"]
    Y_EDIT --> Y
    Y -->|1 Foto Dicentang| Y1["Unduh Langsung 1 Berkas Foto Terpilih"]
    Y -->|2+ atau Semua Foto Dicentang| Y2["Unduh File ZIP Selektif / Lengkap Sesuai Foto yang Dicentang (Subfolder Lokasi Tetap Utuh)"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 13B: DOKUMENTASI - ORGANISIR FOTO GPS (PENGELOMPOKAN SUB-FOLDER TANPA WATERMARK) -->
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-layer-group text-primary mr-2"></i>Flowchart: Alur Kerja Organisir &amp; Pengelompokan Foto GPS (100% Lossless, Tanpa Watermark, GPS Clustering &amp; Peta Leaflet)
            </h5>
            <div>
                <span class="badge badge-success">Dokumentasi</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu: Dokumentasi &gt; Organisir Foto GPS (/admin/dokumentasi/organisir-foto-gps)"] --> U1["Pilih Berkas Foto Lapangan / Folder Survei"]
    U1 --> U2{"Metode Pemilihan Berkas"}
    U2 -->|Pilih Berkas Foto| F1["Multi-Pilih Foto (JPG, PNG, WebP, iPhone HEIC/HEIF)"]
    U2 -->|Pilih Satu Folder| F2["Direktori Penuh (webkitdirectory): Baca Subfolder Rekursif"]
    U2 -->|Tarik &amp; Lepas| F3["Drag &amp; Drop Foto / Folder Langsung ke Dropzone"]

    F1 --> DEDUP["Smart Anti-Duplikasi: Deteksi &amp; Filter Berkas Identik (Client Signature &amp; Server MD5)"]
    F2 --> DEDUP
    F3 --> DEDUP

    DEDUP --> HIERARCHY_B{"Pilih Format Hierarki Folder ZIP"}
    HIERARCHY_B -->|Opsi 1| HB_KEL["Kabupaten &gt; Kecamatan &gt; Kelurahan / Desa (3 Tingkat)"]
    HIERARCHY_B -->|Opsi 2| HB_KEC["Kabupaten &gt; Kecamatan (Standar Rekomendasi)"]
    HIERARCHY_B -->|Opsi 3| HB_SPOT["Kabupaten &gt; Kecamatan &gt; Spot Radius GPS (STA/Titik)"]
    HIERARCHY_B -->|Opsi 4| HB_KAB["Kabupaten / Kota Saja (1 Tingkat)"]
    HB_KEL --> RAD["Atur Toleransi Radius Titik Lokasi GPS (25m s/d 1000m, Default 100m)"]
    HB_KEC --> RAD
    HB_SPOT --> RAD
    HB_KAB --> RAD

    RAD --> CHK{"Verifikasi Hak Akses &amp; Jumlah Foto"}
    CHK -->|Hak Akses Terverifikasi| EXEC["Klik 'Mulai Organisir Foto GPS'"]
    CHK -->|Tanpa Izin menu_akses| DENIED["Akses Ditolak (Rule #4)"]

    EXEC --> CHUNK_ENGINE["Chunked Execution Engine (Auto-Slicing 10 Foto per Tahap)"]
    CHUNK_ENGINE --> CHUNK_LOOP["Kirim Chunk POST &amp; Update Live Monitor (Stopwatch, 4 Metrik Stat Wilayah, Status Geocoding &amp; Terminal Activity Log)"]
    CHUNK_LOOP --> EXIF_EXTRACT["Ekstraksi EXIF GPS &amp; Spatial Engine Offline Riau (Instant ~0.01ms, Sub-millisecond Wilayah Resmi Kabupaten &amp; Kecamatan)"]
    EXIF_EXTRACT --> HAVERSINE["Hitung Matriks Jarak Haversine &amp; GPS Clustering Otomatis"]
    HAVERSINE --> LOSSLESS["Lossless File Handling: Duplikasi Berkas Asli (100% Piksel &amp; EXIF Utuh, Tanpa Watermark)"]

    LOSSLESS --> PACK["Kemas ke Sub-Folder Hierarkis Sesuai Mode Pilihan atau Tanpa_Koordinat_GPS/"]
    PACK --> FINAL{"Tahap Terakhir (is_last_chunk = 1)?"}
    FINAL -->|Belum| CHUNK_LOOP
    FINAL -->|Selesai| ZIP["Generate Arsip ZIP (foto-terorganisir-gps-*.zip) Berisi Subfolder Hierarkis &amp; Thumbnail Ringan"]

    ZIP --> RES["Tampilan Hasil Terpadu (Dual Output)"]
    RES --> MAP["Peta Interaktif Leaflet: Marker Pin Rincian Kabupaten, Kecamatan, Kelurahan &amp; Jumlah Foto"]
    RES --> GAL["Galeri Visual Berdasarkan Header Hierarkis Wilayah + Modal Zoom &amp; Unduh Foto Asli"]
    RES --> DL_ZIP["Unduh ZIP Arsip (Terkelompok Hierarkis)"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART: PEMBERSIH WATERMARK FOTO (AI INPAINTING STUDIO) -->
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-eraser text-primary mr-2"></i>Flowchart: Alur Kerja Studio Pembersih Watermark Foto (AI Inpainting, Preset Zona TimeMark &amp; Batch Massal)
            </h5>
            <div>
                <span class="badge badge-success">Dokumentasi</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu: Dokumentasi &gt; Pembersih Watermark (/admin/dokumentasi/hapus-watermark)"] --> MODE{"Pilih Mode Pembersihan"}
    
    MODE -->|Mode Satuan| S1["Mode Satuan: Studio Kanvas Interaktif"]
    MODE -->|Mode Massal| B1["Mode Massal / Batch: Rutinitas Banyak Foto"]

    S1 --> S_UP["Unggah 1 Foto (JPG, PNG, WebP, iPhone HEIC)"]
    S_UP --> S_MASK{"Tentukan Area Masker Watermark"}
    S_MASK -->|Preset Cepat| S_P1["Pilih Preset: Kiri Bawah (TimeMark Klasik), Kanan Bawah, Tepi Bawah, Kiri Atas"]
    S_MASK -->|Kuas Manual| S_P2["Gunakan Kuas Interaktif: Atur Ukuran Kuas &amp; Bauran Tepi (Feathering)"]
    S_P1 --> S_RUN["Klik 'Bersihkan Watermark Sekarang'"]
    S_P2 --> S_RUN
    S_RUN --> INPAINT_ENGINE["Client-Side Inpainting Engine (HTML5 Canvas &amp; Multi-Pass Edge Interpolation)"]
    INPAINT_ENGINE --> S_RES["Tampilkan Hasil Bersih &amp; Sebelum/Sesudah (Split Slider)"]
    S_RES --> S_DL["Unduh Foto Bersih (JPG Kualitas Tinggi)"]

    B1 --> B_UP["Unggah Puluhan Foto Sekaligus / 1 Folder / Berkas ZIP"]
    B_UP --> B_ZONE{"Pilih Zona Watermark Seragam"}
    B_ZONE -->|Preset Seragam| B_P1["Atur Posisi (Kiri Bawah) &amp; Slider Lebar/Tinggi Zona (%) pada Foto Sampel"]
    B_P1 --> B_START["Klik 'Bersihkan Semua Foto (Batch Inpaint)'"]
    B_START --> B_LOOP["Looping Rekonstruksi Foto Satu per Satu di Browser"]
    B_LOOP --> B_PROG["Live Progress Bar &amp; Indikator Sisa Waktu"]
    B_PROG --> B_FINISH["Kemas Seluruh Hasil ke 1 Berkas ZIP via JSZip Client-Side"]
    B_FINISH --> B_RES["Galeri Thumbnail Grid Hasil Bersih &amp; Unduh Semua (ZIP)"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 14: SWAKELOLA - SIKLUS ADMINISTRASI 5 TAHAPAN & 4 PAKET (LHA NO. 9) -->
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,editor,keuangan,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-clipboard-check text-primary mr-2"></i>Flowchart: Alur Kerja Modul Swakelola Multi-Paket (4 Paket Mandat LHA No. 9) &amp; Pemenuhan 28 Dokumen Checklist
            </h5>
            <div>
                <span class="badge badge-primary">SWAKELOLA</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu Utama: Swakelola"] --> B{"Pilih Submenu"}
    B -->|Paket Kegiatan| C["Daftar 4 Paket LHA No. 9 (/admin/swakelola/paket)"]
    B -->|Checklist Dokumen| D["28 Checklist Dokumen (/admin/swakelola/dokumen)"]
    B -->|Realisasi Anggaran| E["Realisasi SPM &amp; SP2D (/admin/swakelola/realisasi)"]
    B -->|Rekapitulasi &amp; Laporan| F["Rekap RAB vs Realisasi (/admin/swakelola/laporan)"]
    B -->|Daftar Perjadin| G["Daftar Personel Perjadin (/admin/swakelola/perjadin)"]

    C --> C1["Monitoring 4 Paket LHA No. 9: Seluruh 4 Paket Terverifikasi Selesai 100% (28/28 Dokumen Lengkap): Paket 1 PHTC Thp 3 (PIC: Amsal), Paket 2 SPPG Riau (PIC: bg Agung), Paket 3 Madrasah Riau (PIC: bg Jefri), Paket 4 Madrasah Riau 5 (PIC: bg Syahridwan)"]
    C1 --> C2["Indikator Progres Kelengkapan (28/28 Dokumen - 100%), Pagu POK Rev 16/RAB, Realisasi SP2D &amp; Shortcut 1-Klik per Paket"]

    D --> PS["Paket Switcher (Tab &amp; Dropdown Paket 1 s/d Paket 4)"]
    PS --> D1["Pengelompokan 28 Dokumen ke 5 Tahapan Standar LKPP &amp; LHA No. 9"]
    D1 --> T1["Tahap A: Perencanaan (5 Dokumen &amp; Sub-Berkas: POK Rev 16 &amp; Petikan DIPA, RUP SiRUP, KAK, RAB &amp; Penetapan Tipe I, Identifikasi Kebutuhan)"]
    D1 --> T2["Tahap B: Persiapan (6 Dokumen &amp; Sub-Berkas: SK Tim KPA, Uraian Tugas, Poin 8 Jadwal &amp; Poin 9 KAK/RAB Final dengan TTD Menetapkan PPK sejajar Menyusun Ketua Tim Persiapan, Poin 10 BA Pembahasan Judul 2 Baris &amp; Tabel TTD Berbingkai, Rencana Kebutuhan)"]
    D1 --> T3["Tahap C: Pelaksanaan (7 Dokumen &amp; Multi-Berkas: Surat Tugas/SPK, Logbook/SPD/Daftar Hadir, Laporan Progres &amp; C.8 Penggunaan Bahan/SDM, Bukti Belanja Penyedia, Kuitansi/Pajak, Album 8 Foto Fisik C.6, SPPD/PTUP)"]
    D1 --> T4["Tahap D: Pengawasan (4 Dokumen &amp; Sub-Berkas: Laporan Pengawasan &amp; Catatan Was, Lembar Checklist Pemeriksaan, Rekon Fisik-Keu &amp; BA Hasil Was, Evaluasi Deviasi &amp; Rekomendasi)"]
    D1 --> T5["Tahap E: Pertanggungjawaban (6 Dokumen &amp; Sub-Berkas: Laporan Akhir &amp; Rekap SP2D KPPN, BAST Format Resmi ke PPK + Lampiran Output, BAPHP Format Resmi Checklist Sesuai/Tidak Sesuai &amp; 4 Penandatangan PPK/Tim Teknis, Rekap POK Rev 16 vs Realisasi, BA Pajak &amp; SP2D, BA Persediaan &amp; Daftar Arsip)"]
    
    T1 --> DL["Badge Progres per Tahap, Label Tipe Berkas (PDF/DOCX), Pratinjau Modal Lengkap Ukuran/Uraian, Editor Penanda Tangan Dinamis (Tombol TTD per Poin/Sub-Berkas .docx), Tombol Ganti/Update Sub-Berkas Digital (Ganti File Baru / Timpa Isi File Lama / Tambah Sub-Berkas), Unduh &amp; Upload (Sesuai FiturAdd/FiturEdit menu_akses)"]
    T2 --> DL
    T3 --> DL
    T4 --> DL
    T5 --> DL

    E --> E_SW["Paket Switcher &amp; Pencatatan Transaksi SPM, SP2D &amp; PTUP per Paket"]
    E_SW --> E1["Total 81 Transaksi SPM/SP2D/PTUP Terverifikasi Asli (Rp 638.420.100): Paket 1 PHTC 3 (10 SPM Rp 87.955.000), Paket 2 SPPG (16 SPM Rp 141.159.100), Paket 3 Madrasah Riau (43 SPM Rp 322.773.000), Paket 4 Madrasah Riau 5 (12 SPM Rp 86.533.000)"]
    E1 --> E2["Kalkulasi Otomatis Realisasi per Akun POK Revisi 16 (521211, 521213, 521811, 522191, 524111, 524113, 524114) &amp; Tautan Pintas ke Personel Perjadin"]

    F --> F1["Matriks Perbandingan Real-Time per Paket: Pagu POK Rev 16/RAB vs Realisasi SP2D/PTUP &amp; Sisa Pagu Efisiensi"]
    F1 --> F3["Export Checklist Lengkap (.xlsx) Multi-Sheet Dinamis untuk Masing-Masing Paket (Sesuai Hak Akses FiturExport menu_akses)"]

    G --> G1["Inventarisasi Personel Perjalanan Dinas (Akun 524111, 524113, 524114) dari Seluruh 4 Paket Swakelola"]
    G1 --> G2["Pencocokan Otomatis dengan Database Master Pegawai (NIP, Nama Resmi, Golongan, Jabatan)"]
    G2 --> G3["Dukungan Personel Non-Master / Eksternal (Kemenag, Kejaksaan TP4D, Tenaga Pendukung Tetap Lengkap Dicatat)"]
    G3 --> G4["Filter Multi-Kriteria, Pratinjau PDF Berkas Fisik SPPD/SPT/Kuitansi, Sinkronisasi Master Pegawai &amp; Export Excel/PDF"]
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 15: ATK & SUPPLIES (TANDA TANGAN BASAH & 6 DOKUMEN SPJ) -->
    <div class="card flowchart-card mb-4 role-section" data-roles="admin,super_administrator,keuangan,ppk_kasatker,staf_pelaksana,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-boxes text-primary mr-2"></i>Flowchart: Modul ATK &amp; Supplies (Pengadaan, 6 Dokumen SPJ &amp; Verifikasi Tanda Tangan Basah)
            </h5>
            <div>
                <span class="badge badge-primary">ATK &amp; SUPPLIES</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Buka Menu Utama: ATK &amp; Supplies"] --> B{"Pilih Submenu"}
    B -->|Katalog Barang &amp; Harga| K1["Kelola Master Item &amp; Harga Satuan (/admin/atk/katalog)"]
    B -->|Penyedia / Vendor| V1["Kelola Data Penyedia &amp; Direktur (/admin/atk/penyedia)"]
    B -->|Pengadaan &amp; SPJ| P1["Buat Pengadaan Baru per Bulan &amp; Kategori: ATK / Supplies Komputer (/admin/atk/pengadaan)"]
    B -->|Rekapitulasi &amp; Laporan| R1["Pantau Rekap Bulanan &amp; Cetak PDF / Export Excel (/admin/atk/laporan)"]

    P1 --> P2["Pilih Item dari Katalog (Harga Otomatis) &amp; Masukkan Volume"]
    P2 --> P3["Sistem Hitung Subtotal, Total &amp; Terbilang Otomatis (Status: Draft)"]
    P3 --> P4["Cetak 6 Dokumen SPJ (PDF / Excel 6-Sheet): Usulan PPK, SPB, BAST, Lamp. BASTP, Faktur, Kuitansi LS"]
    P4 --> P5["Penandatanganan Basah oleh PPK, Bendahara Pengeluaran &amp; Penyedia"]
    P5 --> P6["Upload Scan/Foto Dokumen Bertanda Tangan Basah"]
    P6 --> P7{"Opsi Verifikasi Upload"}
    P7 -- "Tandai Anggap Disetujui" --> S1["Status: Disetujui (TTD Basah)"]
    P7 -- "Menunggu Verifikasi" --> S2["Status: Menunggu TTD / Verifikasi"]
    S2 --> V2{"Review Pejabat Berwenang (FiturApproval)"}
    S1 --> V2
    V2 -- "Setujui / Tandai Lunas" --> S3["Status: Disetujui / Lunas Dibayar"]
    V2 -- "Tolak / Minta Revisi" --> S4["Status: Ditolak (Catat Alasan Revisi)"]
    S4 --> P5
                </pre>
            </div>
        </div>
    </div>

    <!-- FLOWCHART 16: MODE DEVELOPMENT & SINKRONISASI DATABASE PRODUCTION KE LOKAL -->
    <div class="card flowchart-card mb-4 role-section" data-roles="super_administrator,all">
        <div class="flowchart-card__header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-dark">
                <i class="fas fa-laptop-code text-warning mr-2"></i>Flowchart: Mode Development &amp; Tarik Database Production ke Lokal
            </h5>
            <div>
                <span class="badge badge-warning text-dark">DEV ONLY • SUPER ADMIN</span>
            </div>
        </div>
        <div class="flowchart-card__body">
            <div class="mermaid-container mb-4">
                <pre class="mermaid">
graph TD
    A["Aplikasi Berjalan di CI_ENVIRONMENT = development"] --> B["Tampil Penanda Visual: Prefix [DEV] di Tab, Garis Kuning Navbar, Badge DEV MODE • LOKAL"]
    B --> C{"Login sebagai Super Administrator?"}
    C -- Ya --> D["Tampil Tombol Navbar: Ambil DB Production"]
    C -- Tidak --> E["Hanya Tampil Badge DEV MODE • LOKAL"]
    D --> F["Klik Ambil DB Production &amp; Isi Token Sync (PROD_DB_SYNC_TOKEN)"]
    F --> G["Server Lokal Verifikasi Token ke Production (/dev-sync-api/prod-db-tables)"]
    G --> H{"Cari, Sortir &amp; Pilih Cakupan Tabel"}
    H -- "Pilih Semua" --> I["Sinkronisasi Seluruh Tabel Database"]
    H -- "Pilih per Modul / Tabel Tertentu" --> J["Pilih Modul (Inventaris, ATK, Kontrak, Perjadin, dll) atau Centang Manual"]
    I --> K["Proses Tarik Data Bertahap per 500 Baris (/prod-db-dump)"]
    J --> K
    K --> L["Simpan ke Database Lokal (Replace / Truncate + Insert) + Tampil Ringkasan Hasil"]
                </pre>
            </div>
            <div class="alert alert-light border small mb-0">
                <strong>Catatan Keamanan:</strong> Fitur tarik database ini <strong>hanya aktif di <code>ENVIRONMENT = development</code></strong> (diblokir 403 di server production). Data di server production hanya dibaca secara <em>read-only</em> tanpa mengubah data production sama sekali.
            </div>
        </div>
    </div>

    <!-- PANDUAN PENGGUNAAN SISTEM (ACCORDION STYLE) -->
    <div class="mt-4">
        <!-- MODUL KEUANGAN & SURAT TUGAS -->
        <?php if ($canRenderForUser(['admin', 'super_administrator'])): ?>
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-success">
                    <i class="fas fa-calculator mr-2"></i> Modul Keuangan: Verifikasi SPT, Kwitansi, SPPD & Nominatif
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-success"><i class="fas fa-print mr-1"></i> Verifikasi & Cetak Dokumen Keuangan</h6>
                        <p class="small text-muted mb-2"><code>/admin/surat/perjalanan-dinas/surat-tugas</code></p>
                        <ol class="pl-3 small mb-0">
                            <li>Buka menu Surat Tugas (`/admin/surat/perjalanan-dinas/surat-tugas`). <em>(Catatan: Seluruh header dan baris isi tabel (termasuk kolom Periode) dibuat rapi 1 baris. Teks pada kolom Tujuan & Pelaksana dipersingkat pada tampilan 1 baris, dan tooltip interaktif akan muncul saat disorot/hover untuk melihat teks lengkap).</em></li>
                            <li>Gunakan tombol <strong>Setting Nomor Terakhir SPPD/Kwitansi</strong> untuk mengatur nomor awal auto-increment jika ingin melanjutkan dari penomoran sebelumnya (misal: isi <code>15</code> untuk memulai dari <code>016</code>).</li>
                            <li>Klik tombol kuning <strong>Update Verifikasi</strong> pada baris laporan untuk menentukan atau memperbarui Nomor Surat Tugas, KOP Surat, MAK, Dasar SPT, Kode Nomor, dan tarif Transport & Penginapan. <em>(Catatan: Nomor Surat Tugas & Kode Nomor ter-prefill otomatis dengan format <code>/SPT/Gs7/{Tahun}</code> dan <code>/SPD/SATKER/PPS-RIAU/{Tahun}</code>, untuk perjalanan dinas 1 hari baris penginapan dihilangkan secara otomatis namun dapat ditambahkan manual jika diperlukan, serta seluruh data yang pernah disimpan sebelumnya akan terisi otomatis).</em></li>
                            <li>Upload file PDF <strong>SPT TTD</strong> yang telah disahkan.</li>
                            <li>Cetak dokumen resmi: <strong>Surat Tugas (SPT)</strong> (otomatis dilengkapi blok tanda tangan pejabat penandatangan Kasatker/Kepala Satuan Kerja beserta Nama, Jabatan, dan NIP), <strong>SPPD (2 Halaman)</strong> (dengan Maksud Perjalanan Dinas diambil langsung dari Perihal Disposisi, nama Pejabat yang Berwenang Memberi Perintah dibuat 1 baris, bagian 2 hanya menampilkan Nama Pegawai yang melaksanakan perjalanan dinas (tanpa NIP), format ringkas Golongan pada bagian 3.a seperti <code>III/a</code> untuk PNS/CPNS dan prefiks <code>Golongan</code> khusus untuk pegawai PPPK seperti <code>Golongan IX</code> tanpa teks di dalam kurung seperti <code>(Terampil)</code> dan Jabatan pelaksana, bagian 5 Alat angkutan yang dipergunakan menyesuaikan jenis transportasi pada Disposisi/Rincian Biaya, serta blok tanda tangan Pejabat Berwenang beserta nama/NIP dibuat rata tengah), <strong>Kwitansi & Rincian Biaya (Format Excel .xls yang ter-download langsung tanpa HTML preview; jika terdapat beberapa nama pelaksana maka otomatis dibuatkan sheet untuk masing-masing pelaksana seperti <code>RINCI (1)</code>, <code>KWITANSI (1)</code>, <code>RINCI (2)</code>, <code>KWITANSI (2)</code>, dst. tetap dalam 1 file .xls)</strong> (dengan "Kode Nomor" SPPD & "Nomor Bukti" Kwitansi terhubung otomatis, nama penerima kapital sesuai pelaksana masing-masing sheet, serta untuk perjalanan dinas 1 hari tanggal "Berangkat dari tanggal" hanya menampilkan tanggal tanpa tambahan "s/d"), serta <strong>Daftar Nominatif</strong> (NIP otomatis hanya ditampilkan untuk personil berstatus PNS, CPNS, atau PPPK). Seluruh tombol dokumen disajikan ringkas tanpa kata "Cetak" (seperti <code>SPT</code>, <code>Nominatif</code>, <code>SPPD</code>, <code>Kwitansi</code>).</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- DETAILED TUTORIAL PER MENU CATEGORY -->
    <h4 class="font-weight-bold text-dark mt-4 mb-3"><i class="fas fa-book-open text-primary mr-2"></i> Panduan Tutorial Menu Anda</h4>

    <div class="accordion" id="tutorialAccordion">

        <!-- MODUL STAF / PELAKSANA -->
        <?php if ($canRenderForUser(['staf_pelaksana'])): ?>
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="staf_pelaksana,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-info">
                    <i class="fas fa-envelope-open-text mr-2"></i> Modul Staf / Pelaksana: Disposisi, Laporan Perjadin, Nota Dinas, Lupa Absen & Pengajuan Cuti
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-paper-plane mr-1"></i> Disposisi Perjalanan Dinas</h6>
                                <p class="small text-muted mb-2"><code>/admin/surat/perjalanan-dinas/disposisi</code></p>
                                <ol class="pl-3 small mb-0">
                                    <li>Klik <strong>Tambah Disposisi</strong>.</li>
                                    <li>Pilih Pegawai Pelaksana, Kasatker, dan PPK Penandatangan.</li>
                                    <li>Isi Kota Tujuan, Tanggal Mulai/Selesai, dan Maksud Perjadin.</li>
                                    <li>Sistem mengirimkan email approval ke Pejabat Penandatangan.</li>
                                    <li>Klik tombol merah <strong>Cetak</strong> pada tabel untuk mengunduh PDF Disposisi resmi yang dilengkapi <strong>Stempel Approved</strong>.</li>
                                    <li>Filter periode data secara default disetel dari <strong>awal tahun (1 Januari)</strong> hingga akhir bulan berjalan, serta dapat difilter berdasarkan <strong>Status Disposisi</strong> (Selesai/Disetujui, Belum Selesai/Pending, Ditolak). <em>(Catatan: Seluruh header dan baris isi tabel Disposisi dibuat rapi 1 baris. Teks pada kolom Pelaksana, Tujuan, dan Perihal dipersingkat pada tampilan 1 baris, dan tooltip interaktif tanpa kedip akan muncul saat disorot/hover untuk melihat teks lengkap).</em></li>
                                    <li>Gunakan tombol biru <strong>Ubah</strong> pada kolom Aksi untuk memperbarui data disposisi (pelaksana, tanggal, tujuan, transportasi, perihal, atau pejabat penandatangan).</li>
                                    <li>Gunakan tombol merah <strong>Hapus</strong> pada kolom Aksi jika ingin menghapus disposisi. Sistem akan menghapus data disposisi beserta seluruh dokumen dan laporan terkait hingga benar-benar bersih.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-file-invoice mr-1"></i> Laporan Perjalanan Dinas</h6>
                                <p class="small text-muted mb-2"><code>/admin/surat/perjalanan-dinas</code></p>
                                <ol class="pl-3 small mb-0">
                                    <li>Filter periode data secara default disetel dari <strong>awal tahun (1 Januari)</strong> hingga akhir bulan berjalan, serta dapat difilter berdasarkan <strong>Status Laporan</strong> (Selesai/Final atau Belum Selesai/Draft).</li>
                                    <li>Pilih Disposisi yang sudah disetujui, klik <strong>Buat Laporan</strong>.</li>
                                    <li>Wajib mengisi seluruh data pada <strong>Tab Umum</strong> terlebih dahulu (Pelaksana, Diketahui Oleh, Periode, Tujuan, Sasaran, & Hasil Perjadin). Pada Format Baru (v2), bagian <strong>III. Waktu dan Tempat</strong> akan terisi otomatis dari Periode &amp; Kota Tujuan yang dipilih (tetap bisa diedit manual atau di-reset lewat tombol <em>Isi Otomatis</em>). Urutan Pelaksana Perjalanan Dinas secara otomatis tersinkronisasi dengan hirarki <strong>Struktur Organisasi</strong> (`/admin/master/struktur-organisasi`).</li>
                                    <li>Setelah Tab Umum lengkap, buka tab <strong>Dokumentasi Kegiatan</strong> (foto kegiatan) &amp; tab <strong>Dokumentasi Tiket &amp; Pendukung</strong> (tiket/nota). Setiap foto yang dipilih/diunggah akan <strong>dikompresi otomatis</strong> (baik di browser sebelum dikirim maupun di server) agar ukuran file tetap ringan tanpa mengurangi kejelasan dokumen. Pada grid <strong>DOKUMENTASI KEGIATAN</strong> (tampilan 2 kolom menyerupai hasil akhir PDF), Anda dapat mengatur urutan foto dengan <strong>drag &amp; drop</strong> atau tombol geser (kiri/kanan), mengganti foto tertentu tanpa mengubah posisinya lewat tombol <strong>Ganti Foto</strong> (<i class="fas fa-sync-alt"></i>), serta mengklik foto atau ikon kaca pembesar untuk melihat <strong>Preview Lightbox</strong> ukuran penuh.</li>
                                    <li>Klik <strong>Simpan Final</strong> untuk mengunci laporan.</li>
                                    <li>Gunakan kolom <strong>Lihat Dokumen</strong> untuk mencetak PDF Laporan Pelaksanaan (Format Baru v2 otomatis memecah tabel uraian multi-halaman secara rapi tanpa halaman kosong dengan border penutup atas &amp; bawah tabel yang utuh di setiap pergantian halaman, dilengkapi blok tanda tangan Pelaksana SPD berborder serta lampiran grid foto Dokumentasi Kegiatan maksimal <strong>8 foto per halaman</strong> [2 kolom &times; 4 baris] sesuai standar DOCX), dan kolom <strong>Dokumen SPT</strong> pada tabel Laporan Perjalanan Dinas (`/admin/surat/perjalanan-dinas`) untuk mengunduh/melihat berkas SPT TTD terverifikasi.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-file-alt mr-1"></i> Nota Dinas Perjalanan Dinas</h6>
                                <p class="small text-muted mb-2"><code>/admin/surat/perjalanan-dinas/nota-dinas</code></p>
                                <ol class="pl-3 small mb-0">
                                    <li>Buka menu <strong>Surat-surat &rarr; Perjalanan Dinas &rarr; Nota Dinas</strong> (sub-menu urutan terakhir).</li>
                                    <li>Klik <strong>Buat Nota Dinas</strong>.</li>
                                    <li>Isi Nomor &amp; Tanggal Nota Dinas (opsional, jika dikosongkan dapat diisi manual saat cetak). Header <em>Yth.</em>, <em>Dari</em>, dan <em>Hal</em> sudah terisi otomatis sesuai format standar Satker PPS Riau.</li>
                                    <li>Ketik atau sesuaikan <strong>Paragraf Pembuka</strong> (contoh: <em>Menunjuk Surat dari PT...</em>).</li>
                                    <li>Pada bagian <strong>Usulan Pegawai, Periode &amp; Tujuan Perjalanan</strong>, klik <strong>+ Tambah Baris Pegawai</strong> untuk memilih masing-masing pegawai dari Master Pegawai (Nama, NIP, dan Pangkat/Golongan diambil otomatis) beserta <strong>Periode Mulai/Selesai</strong> dan dropdown <strong>Tujuan (Kabupaten/Kota)</strong> dari Master Kabupaten masing-masing pegawai.</li>
                                    <li>Pilih <strong>Pejabat Pembuat Komitmen</strong> penandatangan, lalu klik <strong>Simpan</strong>.</li>
                                    <li>Klik tombol merah <strong>Cetak</strong> untuk mengunduh PDF Nota Dinas dengan rincian Nama, Periode Perjalanan, dan Tujuan per baris pegawai. Hak akses tambah, ubah, hapus, dan cetak mengikuti pengaturan tabel <code>menu_akses</code> (ID <code>10-03-04</code>).</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-user-clock mr-1"></i> Pengajuan Lupa Absen</h6>
                                <p class="small text-muted mb-2"><code>/admin/surat/lupa-absen</code></p>
                                <ol class="pl-3 small mb-0">
                                    <li>Klik <strong>Ajukan Lupa Absen</strong>.</li>
                                    <li>Pilih Kop Surat, Tanggal Absen, dan Jenis Absen (Masuk/Pulang).</li>
                                    <li>Isi <strong>Jam Absen (Format 24 Jam)</strong> (<code>00:00</code> s/d <code>23:59</code>, contoh: <code>07:30</code> atau <code>16:00</code>) melalui dropdown Jam &amp; Menit, ketik langsung, atau tombol pilih cepat.</li>
                                    <li>Pilih Template Alasan: <strong>Lupa Absen Masuk</strong>, <strong>Lupa Absen Pulang</strong>, <strong>Terlambat Masuk</strong>, atau <strong>Pulang Sebelum Waktunya</strong> (atau Ketik Manual). Tersedia pratinjau hasil teks PDF secara langsung.</li>
                                    <li>Klik <strong>Ajukan</strong> untuk menyimpan.</li>
                                    <li>Unduh PDF Surat Permohonan Izin/Pemberitahuan resmi melalui tombol ikon PDF (Format Nomor Surat: <code>KP0602/B/Gs7/{Tahun}/</code>, dengan hasil alasan tercetak otomatis seperti: <code>Lupa Absen Pulang, Pukul 16:00</code>).</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="far fa-calendar-alt mr-1"></i> Pengajuan Cuti</h6>
                                <p class="small text-muted mb-2"><code>/admin/surat/cuti</code></p>
                                <ol class="pl-3 small mb-0">
                                    <li>Klik tombol <strong>Form Cuti Kosong (.docx)</strong> di bagian atas untuk mengunduh template formulir cuti kosong resmi Satker PPS Riau (format Word .docx).</li>
                                    <li>Klik tombol <strong>Rekap Cuti (.xlsx)</strong> di bagian atas untuk mengekspor atau melihat rekapitulasi permohonan cuti dalam format matriks horizontal memanjang ke samping berdasarkan rentang tanggal fleksibel (dilengkapi pilihan cepat Bulan Ini, Bulan Lalu, Bulan Depan, 1 Tahun Berjalan, opsi daftar pegawai: <strong>Hanya Pegawai yang Mengambil Cuti Saja</strong> atau <strong>Semua Pegawai Aktif</strong>, serta filter status cuti). Pengguna dapat mengklik tombol <strong>Pratinjau (Preview) Matriks</strong> untuk langsung melihat tabel visual kalender secara interaktif di layar browser tanpa harus mendownload file Excel terlebih dahulu (dilengkapi <em>Sticky Freeze Panes</em>, kartu statistik ringkas, indikator warna kalender, dan rincian permohonan saat kursor diarahkan ke sel tanggal), atau mengklik tombol <strong>Unduh File Excel (.xlsx)</strong> untuk mengunduh spreadsheet resmi.</li>
                                    <li>Klik tombol <strong>Ajukan Cuti</strong> untuk membuat permohonan cuti baru secara digital, atau klik tombol <em>Ajukan Cuti Ini</em> pada rekomendasi Harpitnas di Master Tanggal Merah untuk otomatis mengisi tanggal permohonan.</li>
                                    <li><strong>Tanggal Pengajuan</strong> otomatis terkunci pada tanggal hari ini.</li>
                                    <li>Data pegawai (Nama, NIP, Jabatan, dan kalkulasi Masa Kerja real-time dari NIP TMT CPNS) terisi secara otomatis.</li>
                                    <li>Pilih <strong>Jenis Cuti</strong> (Tahunan, Besar, Sakit, Melahirkan, Alasan Penting, atau Luar Tanggungan) dan isi alasan cuti.</li>
                                    <li><strong>Kalkulasi Otomatis Hari Kerja Efektif:</strong> Pilih <em>Mulai Tanggal</em> dan <em>s/d Tanggal</em>. Sistem secara otomatis menghitung jumlah hari cuti aktif pada satuan Hari dengan <strong>mengecualikan hari Sabtu, Minggu (akhir pekan), Tanggal Merah (hari libur nasional), dan Cuti Bersama</strong> sesuai SKB 3 Menteri di database master kalender. Dilengkapi tombol <em>Rincian Hari Dikecualikan</em> serta validasi jika seluruh tanggal yang dipilih adalah hari libur.</li>
                                    <li>Isi Alamat & Telepon selama menjalankan cuti.</li>
                                    <li>Klik <strong>Simpan Pengajuan Cuti</strong>.</li>
                                    <li>Gunakan tombol <strong>Word</strong> atau <strong>PDF</strong> pada tabel untuk mengekspor formulir cuti resmi yang telah terisi data permohonan dan persetujuan.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- MODUL PPK / KASATKER -->
        <?php if ($canRenderForUser(['ppk_kasatker'])): ?>
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="ppk_kasatker,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-warning">
                    <i class="fas fa-signature mr-2"></i> Modul PPK / Kasatker: Persetujuan (Approval) Disposisi
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-warning"><i class="fas fa-check-double mr-1"></i> Verifikasi Disposisi Masuk</h6>
                        <p class="small text-muted mb-2"><code>/admin/surat/perjalanan-dinas/disposisi</code></p>
                        <ul class="pl-3 small mb-0">
                            <li>Buka email notifikasi atau masuk ke menu Disposisi Perjadin.</li>
                            <li>Periksa detail kota tujuan, periode tanggal, dan daftar pegawai pelaksana.</li>
                            <li>Tombol <strong>Setujui</strong> dan <strong>Tolak</strong> secara ketat hanya ditampilkan dan dapat dieksekusi oleh pengguna yang memiliki akses approval (Role dengan <code>FiturApproval</code> aktif, Super Administrator, atau Pejabat Penandatangan PPK/Kasatker yang ditunjuk). Pengguna tanpa akses approval hanya akan melihat status <em>Pending</em>.</li>
                            <li>Klik tombol hijau <strong>Setujui</strong> atau tombol merah <strong>Tolak</strong>.</li>
                            <li>Setelah disetujui, PDF Disposisi akan tersemat <strong>Stempel Approved</strong> dari PPK &amp; Kasatker.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>


        <!-- MODUL ADMIN & SUPERADMIN -->
        <?php if ($canRenderForUser(['admin', 'super_administrator'])): ?>
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-cogs mr-2"></i> Modul Data Master, Utility User & Pengaturan Sistem
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-id-card mr-1"></i> Master Data Pegawai</h6>
                                <p class="small text-muted mb-2"><code>/admin/master/pegawai</code></p>
                                <p class="small mb-0">Pengelolaan data seluruh personil kantor Satker PPS Riau mencakup PNS, CPNS, PPPK, PPNPN, <strong>Konsultan Individual</strong>, <strong>Security (Tenaga Keamanan)</strong>, <strong>Cleaning Service (Tenaga Kebersihan)</strong>, dan Non-ASN Lainnya. Dilengkapi integrasi <strong>ID Card (Kartu RFID Mifare Dual-Format)</strong> yang mendukung <strong>Pencarian Cepat Pegawai via Tap NFC Smartphone (Quick Identity Card)</strong> melalui tombol <em>[Cari via NFC]</em> di atas tabel (menempelkan kartu langsung menyaring tabel dan memunculkan pop-up profil pegawai dengan foto, NIP, jabatan, dan status), <strong>Scan NFC HP Langsung dari Browser (Web NFC API) dengan Auto-Convert ke Desimal 10-Digit</strong> pada smartphone Android ber-NFC via Google Chrome (cukup klik tombol <em>[Scan NFC]</em> pada modal tambah/ubah dan tempelkan kartu ke bodi belakang HP; hasil scan NFC otomatis langsung dikonversi ke format angka desimal 10-digit Little-Endian seragam dengan alat USB Reader desktop seperti <code>3184350777</code> untuk Mifare 4-Byte maupun <code>3124826372</code> untuk kartu 7-Byte/Ultralight/NTAG/e-KTP; jika muncul peringatan izin ditolak, buka ikon gembok di sebelah kiri URL Chrome lalu aktifkan izin NFC; jika kartu Mifare Classic tidak merespons, pastikan kartu telah diformat NDEF sekali menggunakan aplikasi NFC Tools atau gunakan scanner USB Reader di PC), deteksi cerdas dan konversi otomatis dua arah antara format <strong>Scanner USB Desktop (10-Digit Desimal / Little-Endian, contoh: <code>3188450969</code>)</strong> dan sensor <strong>NFC Smartphone Android (Heksadesimal / Big-Endian, contoh: <code>99:e6:0b:be</code>)</strong>, lengkap dengan <strong>Live RFID Converter</strong> di modal form (tombol pilih cepat 1-klik untuk beralih antara desimal dan heksadesimal), <strong>validasi duplikasi ganda lintas format</strong> (mencegah kartu yang sama didaftarkan dengan format desimal maupun heksadesimal berbeda), modal pemindaian NFC interaktif dengan indikator animasi sinyal gelombang, tampilan badge ganda di tabel pegawai, dukungan pencarian DataTables untuk kedua format, <strong>Upload Foto Fisik ID Card</strong> (dengan modal pop-up preview beresolusi penuh), kalkulasi <strong>Masa Kerja</strong> otomatis real-time dari TMT CPNS (NIP 18-digit, digit 9-14), pengisian manual untuk pegawai non-NIP, <strong>filter interaktif Multi-Select Jenis Pegawai</strong> (dengan tombol aksi cepat <em>[Semua]</em> dan <em>[Reset]</em>)/Eselon/Golongan/Status, penambahan data NIP/NIK/ID Kontrak, unggah foto profil, pengosongan NIP otomatis untuk non-ASN (selain PNS, CPNS, PPPK), serta fitur Import, <strong>Export Excel (.xlsx)</strong>, dan <strong>Export PDF (.pdf)</strong> lengkap dengan nomor RFID/ID Card dan format padanannya, foto profil personil, dan sinkronisasi filter aktif.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-sitemap mr-1"></i> Struktur Organisasi Satker</h6>
                                <p class="small text-muted mb-2"><code>/admin/master/struktur-organisasi</code></p>
                                <p class="small mb-0">Pemetaan hirarki bagan piramida / vertikal Top-Down pejabat Satker PPS Riau terintegrasi langsung dengan Master Pegawai, dilengkapi fitur <strong>Grab/Drag to Pan</strong> (navigasi kanvas dengan klik & geser mouse agar bagan sisi kiri/kanan tidak terpotong), perbesaran Zoom In/Out/Reset & Wheel, penambahan anggota sekaligus (*Blok Tim*), mode preview/edit & cetak/export PDF.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-users mr-1"></i> Manajemen User & Hak Akses Role / Group</h6>
                                <p class="small text-muted mb-2"><code>/admin/utility/user</code> & <code>/admin/utility/user-group</code></p>
                                <p class="small mb-0">Tambah, edit, dan perbarui data user serta perubahan role secara dinamis dari master pegawai maupun input manual. Dilengkapi validasi role terintegrasi dan modal <strong>Atur Akses Menu</strong> berfitur <em>Sticky Header</em> untuk kenyamanan navigasi centang hak akses per menu (Akses, Add, Edit, Delete, Export, Import, Approval).</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-calendar-alt mr-1"></i> Master Tanggal Merah, Kalender Libur &amp; Rekomendasi Cuti</h6>
                                <p class="small text-muted mb-2"><code>/admin/master/tanggal-merah</code></p>
                                <p class="small mb-1">Pengelolaan kalender hari libur nasional &amp; cuti bersama terintegrasi live dengan API <code>https://tanggalmerah.upset.dev/api/holidays?year={year}</code> serta <em>fallback</em> resmi ketetapan SKB 3 Menteri (termasuk tahun 2027: 18 Libur Nasional &amp; 8 Cuti Bersama). Dilengkapi fitur unggulan:</p>
                                <ul class="pl-3 small mb-0">
                                    <li><strong>Dropdown Pemilihan Tahun di Toolbar &amp; Modal:</strong> Memilih tahun secara fleksibel (2023 s/d 2027+) langsung dari header halaman maupun switcher tahun di dalam modal Tarik Data API dan modal Rekomendasi Cuti.</li>
                                    <li><strong>Tarik Data API &amp; Fallback SKB 3 Menteri:</strong> Sinkronisasi data otomatis dengan modal preview konfirmasi dinamis (pembeda data baru vs data yang sudah tersimpan). Jika API eksternal belum merilis data (seperti tahun 2027), sistem secara cerdas menggunakan dataset resmi SKB 3 Menteri (No. 1205/2026, No. 3/2026, No. 2/2026).</li>
                                    <li><strong>💡 Fitur Rekomendasi Ambil Cuti (Harpitnas &amp; Long Weekend Optimizer):</strong> Fitur cerdas yang otomatis menganalisis pola hari kejepit nasional (Harpitnas) dan jembatan libur akhir pekan/cuti bersama. Tombol <em>Rekomendasi Cuti</em> di toolbar dilengkapi badge counter jumlah peluang emas. Menampilkan modal interaktif dengan metrik ringkasan (Total Hari Libur Diperoleh, Hari Cuti Terpakai, Efisiensi Rata-Rata Multiplier hingga 5.0x&ndash;9.0x) serta kartu visual berisi timeline strip hari per hari. Dilengkapi tombol <em>Ajukan Cuti Ini</em> yang langsung mengarahkan pengguna ke formulir pengajuan cuti (<code>/admin/surat/cuti</code>).</li>
                                    <li><strong>Indikator Kalender Interaktif 12 Bulan:</strong> Sel kalender hari kejepit yang direkomendasikan diberi tanda khusus (ikon 💡 dan border putus-putus emas). Saat sel diklik, sistem menampilkan popup rincian kalkulasi efisiensi libur beserta tombol cepat untuk mengajukan cuti.</li>
                                    <li><strong>Tabel Data, CRUD Manual &amp; Ekspor Excel:</strong> Tampilan tabel lengkap, penambahan/perubahan hari libur manual, pembersihan data tahun berjalan, serta ekspor file Excel.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-gauge-high mr-1"></i> Dashboard Eksekutif &amp; Monitoring Terpadu</h6>
                                <p class="small text-muted mb-2"><code>/admin/dashboard</code></p>
                                <p class="small mb-0">Halaman utama dashboard menyajikan pemantauan terpadu komprehensif yang tersusun berurutan:
                                    <br>1. <strong>5 Kartu Metrik Eksekutif</strong>: Ringkasan Aset BMN, Pegawai Aktif (PNS/PPPK/Non-ASN), Prasarana Sekolah &amp; Survei, Laporan Lapangan, dan Paket BAST/Swakelola.
                                    <br>2. <strong>Kalender Terpadu &amp; SIMAK</strong>: Integrasi FullCalendar (Libur, Cuti, Perjadin) berdampingan dengan Bar Chart kelengkapan berkas SIMAK Konstruksi &amp; Konsultasi.
                                    <br>3. <strong>Inventarisasi Aset BMN &amp; Kerusakan Sekolah</strong>: Sebaran kategori aset, aset dipinjam pakai, dan distribusi ruangan bersanding dengan donut chart tingkat kerusakan sekolah.
                                    <br>4. <strong>Galeri Kegiatan Terkini</strong>: Thumbnail foto kegiatan real-time (kegiatan lapangan, rapat internal, rapat external, dan kategori kustom) dengan dialog modal pratinjau foto resolusi penuh.
                                    <br>5. <strong>Log Aktivitas Pengguna (Live Audit Feed) &amp; Pintasan Menu</strong>: Rekaman riwayat aksi penambahan/perubahan/penghapusan data pengguna real-time serta akses cepat ke modul operasional utama.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-map-marked-alt mr-1"></i> Peta Sebaran Sekolah (GIS &amp; Export Peta A3)</h6>
                                <p class="small text-muted mb-2"><code>/admin/map</code></p>
                                <p class="small mb-0">Halaman pemetaan interaktif sebaran sekolah binaan berbasis Leaflet Map dengan filter Tipe Map, NPSN, Nama Sekolah, Wilayah Administratif, Klasifikasi Kerusakan, dan Paket Proyek. Dilengkapi fasilitas <strong>Export Peta A3 Landscape</strong> dengan dialog input kustomisasi <strong>Judul Peta</strong> (default: <em>PETA SEBARAN SEKOLAH RAKYAT PROVINSI RIAU</em>), pilihan opsi kartografi <em>Dengan Kontur</em> atau <em>Tanpa Kontur</em>, kompas mata angin, skala bar dinamis, legenda sebaran sekolah, peta indeks (inset) Provinsi Riau, serta blok tanda tangan pengesahan resmi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-route mr-1"></i> Peta Rencana Perjalanan Labelisasi Aset BMN</h6>
                                <p class="small text-muted mb-2"><code>/admin/map/perjalanan</code></p>
                                <p class="small mb-0">Halaman visualisasi spasial rencana perjalanan monitoring dan pemasangan label aset BMN mencakup 29 sekolah sasaran (11.455 aset) pada paket PHTC Riau 2, 5, 6, 7, dan 8. Dilengkapi filter interaktif 8 Pekan Dinas (Target Selesai Pra-Ramadan per 4 Februari 2027), garis rute perjalanan darat/tol dan jalur perairan (RORO/Speedboat), penanda urutan sekolah, rincian jadwal kunjungan, moda transportasi, status menginap/PP, dan tautan unduh draf jadwal Excel resmi. Pada modal <strong>Edit Tim &amp; Rincian RAB</strong>, kolom <strong>Jumlah Kamar</strong> dapat diisi manual per tim (mis. bila membawa pihak luar yang tidak terdaftar); jika dikosongkan, kamar dihitung otomatis 2 orang/kamar dari jumlah anggota.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-database mr-1"></i> Database Merge & Extract</h6>
                                <p class="small text-muted mb-2"><code>/admin/pengaturan/application</code></p>
                                <p class="small mb-0">Ekstraksi dan penggabungan skema database serta sinkronisasi aplikasi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-file-image mr-1"></i> Master Kop Surat & Unduh Template Word (.docx)</h6>
                                <p class="small text-muted mb-2"><code>/admin/master/kop-surat</code></p>
                                <p class="small mb-0">Pengelolaan berkas kop surat resmi Satker PPS Riau (unggah gambar banner, pratinjau resolusi penuh, dan aktivasi kop instansi). Dilengkapi fitur <strong>Unduh File Word (.docx)</strong> baik langsung melalui tombol di header halaman (mengunduh kop surat aktif), tombol baris tabel per kop surat, maupun tombol aksi di dalam modal pratinjau. Dokumen Word yang diunduh berformat A4 dengan margin standar kedinasan (Top 1.5 cm, Left/Right/Bottom 2.0 cm), gambar banner kop surat proporsional resolusi tajam, serta draf surat kedinasan lengkap (Nomor, Sifat, Lampiran, Hal, Tanggal, Tujuan Yth., Salam Pembuka, Poin Isi Surat, Penutup, Blok Tanda Tangan Kasatker, dan Tembusan) yang <em>100% editable</em> di Microsoft Word.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-history mr-1"></i> Activity History (Log Aktivitas Pengguna)</h6>
                                <p class="small text-muted mb-2"><code>/admin/history</code></p>
                                <p class="small mb-1">Pusat pemantauan rekam jejak aktivitas operasional seluruh pengguna sistem secara real-time dan terpadu:</p>
                                <ul class="pl-3 small mb-0">
                                    <li><strong>4 Kategori Aktivitas:</strong> Mencatat Tambah Data (🟢 <em>Create</em>), Perubahan Data (🟡 <em>Edit</em>), Penghapusan Data (🔴 <em>Delete</em>), serta Kunjungan Halaman (🟣 <em>View</em>).</li>
                                    <li><strong>Stat Cards Interaktif 1-Klik:</strong> 6 kartu metrik ringkasan di bagian atas dapat langsung ditekan untuk memfilter tabel secara instan (Total, Tambah Data, Ubah Data, Hapus Data, Akses Halaman, dan Hari Ini), lengkap dengan efek hover dan indikator badge aktif.</li>
                                    <li><strong>Penyaringan Cerdas Super Administrator:</strong> Secara default, log aktivitas role <em>Super Administrator</em> disembunyikan agar admin dapat berfokus meninjau aktivitas staf dan operator. Tersedia tombol *switch toggle* untuk menampilkan kembali aktivitas Super Admin sewaktu-waktu dibutuhkan.</li>
                                    <li><strong>Fitur Kecualikan User Tertentu:</strong> Dilengkapi kolom input filter untuk mengecualikan (*exclude*) aktivitas dari pengguna tertentu berbasis NIP/nama.</li>
                                    <li><strong>Pengurutan Kronologis Presisi:</strong> Kolom tanggal menggunakan atribut standar ISO <code>data-order</code> sehingga pengurutan DataTables selalu akurat secara kronologis (tidak tertukar oleh urutan string hari/bulan).</li>
                                    <li><strong>Snapshot Perubahan Data (Before &amp; After):</strong> Pada setiap aksi edit atau hapus, sistem merekam perbandingan nilai sebelum dan sesudah perubahan data dalam format JSON yang dapat ditinjau via modal interaktif.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-danger"><i class="fas fa-shield-alt mr-1"></i> Keamanan Login, Rate Limiting &amp; Riwayat Login</h6>
                                <p class="small text-muted mb-2"><code>/admin/history/login</code></p>
                                <p class="small mb-1">Audit trail keamanan autentikasi dan sistem pertahanan otomatis terhadap serangan brute force dan SQL injection:</p>
                                <ul class="pl-3 small mb-0">
                                    <li><strong>Rate Limiting / Login Throttling (CodeIgniter Throttler):</strong> Membatasi maksimal 5 kali kegagalan login per 15 menit dari satu alamat IP address (berlaku untuk form login Web maupun API). Jika terdeteksi percobaan beruntun, sistem secara otomatis memblokir sementara dan menampilkan estimasi waktu tunggu (menit/detik). Kuota throttle otomatis di-reset saat login berhasil.</li>
                                    <li><strong>Anti SQL Injection &amp; Password Hashing:</strong> Autentikasi menggunakan parameterized query PDO dan fungsi kriptografi <code>password_verify()</code> sehingga kebal dari payload bypass login (seperti <code>' OR 1=1</code>).</li>
                                    <li><strong>Monitoring Audit Lengkap:</strong> Merekam seluruh percobaan login (Waktu, Status Sukses/Gagal, Username Input, IP Address, User Agent, Referer, Payload Request, dan Alasan Gagal seperti Kredensial Tidak Valid, Input Tidak Lengkap, Akun Nonaktif, atau Rate Limited).</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- MODUL INVENTARISASI -->
        <!-- MODUL INVENTARISASI & DBR -->
        <?php if ($canRenderForUser(['admin', 'super_administrator'])): ?>
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-boxes-stacked mr-2"></i> Modul Inventarisasi: Barang Satker, DBR, Pinjam Pakai, Sekolah &amp; Audit Aset
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <div class="col-lg-6 col-md-12 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-boxes mr-1"></i> 1. Daftar Barang Inventaris</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/barang</code> (Menu Lv2 Inventarisasi)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Masuk ke menu <strong>Inventarisasi &gt; Daftar Barang</strong>. Seluruh aset fisik BMN berada langsung di menu utama ini.</li>
                                    <li><strong>Klasifikasi Peruntukan Aset (Pemisahan Tegas Aset Belum Berlokasi):</strong> Setiap barang memiliki status peruntukan yang jelas dan transparan:
                                        <ul class="pl-3 mt-1">
                                            <li><span class="badge badge-secondary px-1">Belum Ditentukan</span> : Aset transit / belum berlokasi di ruangan DBR kantor maupun sekolah (misalnya aset hasil impor SIMAN yang belum didistribusikan secara fisik). Item pada status ini <strong>tidak dimasukkan / dihitung sebagai aset operasional kantor</strong> sebelum secara sah dialokasikan ke suatu ruangan DBR.</li>
                                            <li><span class="badge badge-primary px-1">Kantor</span> : Aset operasional kantor satker yang sah telah berlokasi di ruangan-ruangan kantor (DBR). Status ini otomatis terpasang saat aset dialokasikan ke ruangan DBR dan otomatis kembali ke <em>Belum Ditentukan</em> bila aset dikeluarkan dari ruangan.</li>
                                            <li><span class="badge badge-warning text-dark px-1">Mobiler</span> : Aset bantuan sarana pendidikan yang didistribusikan ke sekolah-sekolah penerima.</li>
                                            <li><span class="badge badge-purple text-white px-1" style="background:#7c3aed;">Item Lainnya</span> : Aset non-operasional ruangan / khusus (seperti peminjaman aset kedinasan, aset tetap dalam perbaikan/renovasi, atau aset non-ruangan).</li>
                                        </ul>
                                    </li>
                                    <li><strong>Bilah Filter Cepat Peruntukan:</strong> Di atas daftar data tersedia 6 ubin metrik filter instan: <em>Semua Barang</em>, <em>Kantor / Satker</em> (hanya aset operasional yang sah berada di ruangan DBR), <em>Belum Ditentukan</em> (aset transit / belum berlokasi), <em>Mobiler / Sekolah</em>, <em>Item Lainnya</em>, dan <em>Kondisi Fisik</em> lengkap dengan penghitung total unit riil secara langsung.</li>
                                    <li><strong>Standar Kuantitas BMN (1 Kode Barang + 1 NUP = 1 Unit Fisik):</strong> Sesuai dengan kaidah penatausahaan BMN Kementerian Keuangan (SIMAN DJKN / SAKTI), setiap 1 baris yang memiliki pasangan Kode Barang dan NUP (Nomor Urut Pendaftaran) secara fisik selalu bernilai tepat 1 Unit. Pada formulir Tambah maupun Ubah Aset, field <em>Jumlah</em> dikunci otomatis menjadi 1 Unit untuk menjaga integritas data register fisik BMN.</li>
                                    <li><strong>⚡ Update Peruntukan Massal (Opsi Semua Barang, Filter Belum Berlokasi, Rentang NUP &amp; Opsi Alokasi DBR):</strong> Klik tombol <em>Update Peruntukan Massal</em> untuk mengubah status peruntukan banyak barang sekaligus dalam 1 kali klik:
                                        <ul class="pl-3 mt-1">
                                            <li><strong>Pilihan Semua Barang (1-Klik Massal Seluruh Aset):</strong> Tersedia opsi <em>★ PILIH SEMUA BARANG (SEMUA ITEM)</em> di urutan teratas dropdown pilihan barang. Anda dapat memindahkan seluruh aset yang belum berlokasi (misal seluruh 8.481 unit) ke Mobiler Sekolah maupun Kantor secara instan dalam 1 kali simpan dengan eksekusi database berkecepatan tinggi tanpa hambatan memori.</li>
                                            <li><strong>Filter Sumber Barang Cerdas:</strong> Tersedia pilihan <em>Hanya Barang Belum Berlokasi</em> (secara otomatis menyaring dropdown agar hanya menampilkan barang-barang yang masih ada di gudang / belum memiliki ruangan DBR) serta <em>Tampilkan Semua Barang</em>. Hal ini melindungi aset kantor yang sudah tertata di ruangan kerja agar tidak tersentuh secara tidak sengaja.</li>
                                            <li><strong>Isolasi Presisi per Item:</strong> Dropdown membedakan barang berdasarkan <strong>Kode Barang, Nama Barang, dan Merk/Tipe</strong> secara mandiri jika ingin memperbarui per jenis barang tertentu.</li>
                                            <li><strong>Pilihan Lingkup NUP:</strong> Mendukung pembaruan <em>Seluruh NUP (Semua Unit Belum Berlokasi)</em> maupun <em>Sebagian NUP (Rentang NUP Awal s.d Akhir)</em> secara spesifik.</li>
                                            <li><strong>Opsi Langsung Alokasikan ke Ruangan DBR:</strong> Bila target peruntukan dipilih <em>Kantor (Satker)</em>, sistem menyediakan dropdown pemilihan ruangan kantor. Anda dapat memilih nama ruangan kantor (misal: <em>Ruang Rapat</em>) agar aset langsung tercatat dan masuk ke DBR ruangan tersebut, atau membiarkannya kosong agar masuk ke antrean DBR siap alokasi via Scan QR / Manual.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Pencatatan Aset, Kode Register Unik &amp; Dropdown Satuan/Ruangan:</strong> Formulir penambahan maupun pengubahan data inventaris dilengkapi: (1) <em>Kode Register</em> fisik SIMAN BMN dengan validasi keunikan ketat di database dan form (namun tetap opsional/boleh kosong jika belum memiliki stiker QR SIMAN), serta tombol salin instan di modal ubah; (2) Dropdown <em>Satuan</em> berbasis Select2 yang menyediakan opsi standar dan mendukung pengetikan satuan baru secara manual; (3) Dropdown <em>Lokasi Ruangan</em> cerdas yang merangkum seluruh ruangan kantor Satker sekaligus mendukung pengetikan nama ruangan baru; (4) Pilihan radio peruntukan aset.</li>
                                    <li><strong>Import SIMAN &amp; Export Excel (Arsitektur High-Speed XMLReader Pull-Streaming, Chunked Batch Upsert &amp; Progress Real-Time):</strong> Fasilitas impor data master aset BMN dari SIMAN / SAKTI BMN Kementerian Keuangan (mendukung berkas raksasa hingga puluhan ribu baris seperti <code>daftar-aset-1.xlsx</code>) yang dirancang dengan performa ultra cepat dan efisiensi memori tingkat tinggi:
                                        <ul class="pl-3 mt-1">
                                            <li><strong>High-Speed XMLReader Streaming Engine:</strong> Alur impor berkas <code>.xlsx</code> kini menggunakan XMLReader streaming berkecepatan tinggi yang membaca data baris demi baris secara pull-stream dari XML internal tanpa memuat seluruh pohon DOM/SimpleXML ke dalam RAM server. Konsumsi memori server tetap sangat rendah (~30–40MB) dan proses membaca 13.500+ aset tuntas hanya dalam 2–3 detik, terbebas sepenuhnya dari batas memori libxml (<code>XML_ERR_NO_MEMORY</code>) maupun PHP memory exhausted.</li>
                                            <li><strong>Dukungan Fallback Fleksibel:</strong> Jika berkas diunggah dalam format binary legacy (<code>.xls</code>), sistem secara otomatis beralih secara mulus ke PhpSpreadsheet reader dengan proteksi <code>LIBXML_PARSEHUGE</code> sehingga seluruh jenis file Excel resmi tetap didukung 100%.</li>
                                            <li><strong>Atomic Transaction &amp; Chunked Batch Upsert:</strong> Seluruh proses dikemas dalam transaksi database tunggal (ACID) dengan batching per 250 baris (<code>insertBatch</code> &amp; <code>updateBatch</code>). Eksekusi belasan ribu aset tuntas dalam ~5–8 detik tanpa risiko HTTP 504 Gateway Timeout.</li>
                                            <li><strong>Pencocokan Cerdas (Smart Upsert):</strong> Mengutamakan pencocokan Kode Register unik SIMAN BMN serta kombinasi Kode Barang dan NUP. Jika aset sudah ada, data diperbarui (update) tanpa mereset ruangan DBR atau peruntukan; jika baru, ditambahkan (insert) sebagai data aset baru dengan kuantitas baku 1 unit.</li>
                                            <li><strong>Loading Progress Real-Time:</strong> Dilengkapi pelacak persentase progres 0–100%, ukuran upload file, pengukur waktu berjalan/timer, dan kartu ringkasan hasil impor (total diproses, aset baru ditambahkan, dan aset diperbarui). Anda juga dapat mengunduh seluruh data inventaris melalui tombol <strong>Export Excel</strong>.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Cetak Sticker Barcode / QR BMN (Pilihan Format Ukuran 10 &times; 4 cm &amp; 8 &times; 8 cm, Kertas A4 &amp; A3, Orientasi Portrait &amp; Landscape):</strong> Fasilitas cetak label fisik aset siap tempel berformat PDF resolusi tinggi dengan pilihan 2 variasi ukuran presisi:
                                        <ul class="pl-3 mt-1">
                                            <li><strong>Pilihan Format Ukuran Stiker:</strong>
                                                <ul class="pl-3">
                                                    <li><strong>Format 10 &times; 4 cm (Standar Persegi Panjang Resmi Kementerian PU):</strong> Dimensi tepat 100 &times; 40 mm (kotak atas 1,5 cm, kotak bawah 2,5 cm, dan QR Code 2 &times; 2 cm di sisi kanan). Kapasitas:
                                                        <ul class="pl-3">
                                                            <li><em>A4 Portrait:</em> 2 kolom (12 stiker/halaman).</li>
                                                            <li><em>A4 Landscape:</em> 2 kolom (8 stiker/halaman).</li>
                                                            <li><em>A3+/SRA3 Portrait:</em> 3 kolom &times; 10 baris (30 stiker/halaman konsisten).</li>
                                                            <li><em>A3 Landscape:</em> 4 kolom &times; 6 baris (24 stiker/halaman).</li>
                                                        </ul>
                                                    </li>
                                                    <li><strong>Format 8 &times; 8 cm (Format Kotak / Persegi Presisi):</strong> Dimensi tepat 80 &times; 80 mm (kotak atas 1,5 cm dengan logo PU &amp; instansi, kotak bawah 6,5 cm dengan Kode Barang, NUP, Nama Baku BMN, Deskripsi/Merk/Tipe, serta <strong>QR Code besar presisi 3,5 &times; 3,5 cm</strong> di tengah bawah untuk kemudahan pemindaian jarak jauh/kamera smartphone). Kapasitas:
                                                        <ul class="pl-3">
                                                            <li><em>Kertas Stiker 8 &times; 8 cm (Ukuran Pas / Standalone Label):</em> 1 stiker pas per lembar/label (ideal untuk printer label / roll thermal sticker tanpa terpotong).</li>
                                                            <li><em>A4 Portrait:</em> 2 kolom &times; 3 baris (6 stiker/halaman).</li>
                                                            <li><em>A4 Landscape:</em> 3 kolom &times; 2 baris (6 stiker/halaman).</li>
                                                            <li><em>A3+/SRA3 Portrait:</em> 3 kolom &times; 5 baris (15 stiker/halaman).</li>
                                                            <li><em>A3 Landscape:</em> 5 kolom &times; 3 baris (15 stiker/halaman).</li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li><strong>Pengaturan Margin Halaman Fleksibel (mm):</strong> Modal cetak menyediakan input <em>Margin Atas / Bawah (mm)</em> dan <em>Margin Kiri / Kanan (mm)</em> sehingga Anda dapat menyesuaikan margin sesuai lembar kertas label fisik atau mengisinya <strong>0 mm</strong> untuk mencetak tanpa margin halaman (otomatis terisi <code>0 mm</code> saat memilih A3/SRA3).</li>
                                        </ul>
                                        Setiap sticker memuat logo resmi PU di kiri atas, nama instansi <em>Kementerian Pekerjaan Umum</em> rata tengah dan kode UAKPB + tahun perolehan dinamis (<code>145060900691285000KP.[Tahun]</code>), garis pemisah horizontal, Kode Barang &amp; NUP, Nama Baku Barang BMN, Deskripsi Fisik / Merk / Tipe, serta <strong>QR Code beresolusi tajam berformat <code>#{Kode Register}</code></strong> (atau <code>#{Kode Barang}.{NUP}</code>). Anda dapat mencetak sticker dengan 3 cara fleksibel: (1) <strong>Cetak Satuan:</strong> Klik tombol ikon QR Code pada kolom Aksi di baris aset bersangkutan; (2) <strong>Cetak Massal Berdasarkan Centang:</strong> Centang satu atau beberapa aset pada tabel lalu klik tombol <em>Cetak Sticker Terpilih</em> pada toolbar pilihan; (3) <strong>Cetak Berdasarkan Filter / Rentang:</strong> Klik tombol <em>Cetak Sticker</em> di header untuk mencetak seluruh aset hasil filter aktif (termasuk filter <em>Semua Barang</em> maupun filter peruntukan/kategori tertentu) atau memasukkan Kode Barang beserta rentang NUP Awal hingga NUP Akhir tertentu.</li>
                                    <li><strong>Sanitasi Otomatis &amp; Proteksi Anti-Duplikasi Nama Barang / Spesifikasi BMN:</strong> Sistem dilengkapi algoritma <em>auto-deduplication</em> terpusat (<code>clean_inventaris_text</code>) yang secara otomatis mendeteksi dan memangkas teks berulang (seperti string spesifikasi pada file SIMAN yang terisi ganda di kolom Merk dan Tipe, misal: <em>"SAMSUNG GALAXY TAB S11 (5G) 12/256 GB SAMSUNG GALAXY TAB S11 (5G) 12/256 GB"</em>). Sistem otomatis memangkas teks berulang menjadi 1 kali penulisan yang bersih, memulihkan nama umum baku BMN (misal <em>Tablet PC</em>) di kolom Nama Barang, serta menempatkan spesifikasi fisik di kolom Merk/Tipe baik pada tabel Daftar Barang, form Tambah/Ubah, DBR, Berita Acara Audit, Cetak Stiker, hingga Lampiran PDF Pinjam Pakai.</li>
                                    <li><strong>⚡ Server-Side DataTables AJAX (Pemuatan Instan &amp; Responsif untuk 10.000+ Aset BMN):</strong> Untuk menangani volume data master BMN berskala besar (10.000+ aset) tanpa membebani peramban (browser) atau memicu lag/freeze, tabel Daftar Barang menggunakan arsitektur <em>Server-Side DataTables AJAX</em>:
                                        <ul class="pl-3 mt-1">
                                            <li><strong>Payload Ringan &amp; Waktu Muat Kilat:</strong> Halaman awal dimuat secara instan tanpa merender puluhan ribu baris DOM HTML sekaligus (ukuran dokumen awal terpangkas drastis dari 16MB menjadi &lt; 100KB). Data aset ditarik secara dinamis dari database hanya untuk halaman yang aktif (10, 25, 50, 100, atau 250 data per halaman).</li>
                                            <li><strong>Pencarian Cepat &amp; Pengurutan NUP Numerik:</strong> Kotak pencarian global memfilter secara real-time langsung di database mencakup Nama Barang, Kode Barang, NUP, Kode Register, Merk/Tipe, Lokasi Ruangan, Kategori, dan Keterangan. Pengurutan kolom NUP menggunakan konversi numerik (<code>CAST AS UNSIGNED</code>) sehingga urutan NUP 1, 2, 10 tersusun rapi sesuai urutan angka sebenarnya.</li>
                                            <li><strong>Multi-Page Checkbox Persistence:</strong> Fitur centang pilihan aset untuk <em>Cetak Sticker Terpilih</em> dan <em>Buat Surat Pemeliharaan</em> tetap tersimpan utuh saat pengguna berpindah halaman pagination maupun mengubah ukuran data yang ditampilkan. Toolbar pemilihan aset akan menampilkan total aset terpilih di seluruh halaman secara konsisten.</li>
                                            <li><strong>Filter Dinamis Terpadu:</strong> Perubahan filter (Peruntukan, Kategori, Kondisi, Lokasi Ruangan) otomatis memuat ulang tabel via AJAX tanpa me-refresh seluruh halaman web, serta secara dinamis memperbarui target tautan Export Excel.</li>
                                        </ul>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-success"><i class="fas fa-door-open mr-1"></i> 2. Inventaris Kantor (DBR)</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/dbr</code> (Menu Lv2 Inventarisasi)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Masuk ke menu <strong>Inventarisasi &gt; Inventaris Kantor</strong>. Menampilkan seluruh ruangan kerja kantor Satker PPS Riau beserta penanggung jawab ruangan. Halaman ini dilengkapi 4 ubin metrik ringkasan terintegrasi: <em>Total Ruangan</em>, <em>Aset Berlokasi (DBR)</em>, <em>Sedang Dipinjam Pakai</em> (mengambil data real-time aset yang sedang dipinjam pegawai dari modul Pinjam Pakai beserta tombol navigasi cepat), dan <em>Belum Masuk Ruangan</em>. Dilengkapi pula fitur <strong>Tambah Ruangan</strong>, <strong>Ubah Data Ruangan</strong> (terintegrasi otomatis dengan master pegawai, kode, nama, lantai, keterangan, serta tombol &amp; opsi fleksibel <em>Kosongkan / Belum Ditentukan</em> jika penanggung jawab ruangan belum ditetapkan), serta <strong>Hapus Ruangan</strong>.</li>
                                    <li>Klik tombol <strong>Kelola / Detail Barang</strong> pada ruangan untuk membuka penatausahaan aset. Tampilan detail dilengkapi 4 ubin KPI terstruktur (Penanggung Jawab, Lokasi Ruangan, Total Unit Fisik, dan Nilai Perolehan Total Aset BMN) serta navigasi tab rapi antara <em>Rekapitulasi DBR (Format Resmi)</em> dan <em>Daftar Detail Fisik Barang</em>.</li>
                                    <li><strong>Perhitungan Jumlah Unit DBR Berbasis NUP Unik:</strong> Pada rekapitulasi DBR, kolom <em>JUMLAH</em> dihitung murni berdasarkan banyaknya pasangan Kode Barang dan NUP unik (<code>COUNT(DISTINCT nup)</code>). Kode barang dan NUP yang sama tidak akan pernah dihitung lebih dari 1 unit, sehingga rekapitulasi DBR di layar, cetak PDF, dan export Excel selalu akurat mencerminkan unit fisik riil.</li>
                                    <li><strong>Alokasi Aset &amp; Siklus Otomatis Peruntukan:</strong> Sistem menyediakan pool aset belum berlokasi (berstatus <em>Belum Ditentukan</em> maupun <em>Kantor</em> tanpa ruangan) agar dapat dialokasikan ke ruangan DBR. Saat aset dialokasikan ke suatu ruangan DBR (baik via scan QR live maupun alokasi manual), sistem secara otomatis menetapkan status peruntukan menjadi <strong>Kantor</strong>. Sebaliknya, bila aset dikeluarkan dari ruangan DBR, sistem otomatis mereset status peruntukannya kembali menjadi <strong>Belum Ditentukan</strong> sehingga tidak lagi terhitung sebagai aset operasional kantor sebelum dialokasikan ulang.</li>
                                    <li><strong>Alokasikan Barang (Scan QR Code &amp; Alokasi Manual):</strong>
                                        <ul class="pl-3 mt-1">
                                            <li><strong>Scan QR Code / Register (Mobile Scanner Cepat Paritas Audit):</strong> Memindai stiker fisik QR SIMAN BMN atau barcode aset menggunakan arsitektur scanner kamera HP modern yang terpadu dan identik dengan modul Audit (continuous live scanning tanpa reload atau konfirmasi klik manual berulang, modal gelap elegan dengan laser reticle animasi presisi tinggi, umpan balik Web Audio API beep, auto rear-camera, tombol senter/flashlight, dan dukungan multi-format: URL SIMAN BMN, 32-hex register, Kode.NUP, Kode|NUP, maupun barcode USB). Aset yang discan otomatis langsung dialokasikan ke ruangan secara real-time dan modal dapat terus digunakan memindai aset berikutnya tanpa jeda.</li>
                                            <li><strong>Alokasikan Manual:</strong> Modal alokasi aset dengan bilah pencarian cepat (Nama, Kode, NUP, Merk, Register), filter kondisi, retention centang lintas halaman/pencarian, selection summary toolbar, serta <strong>pengurutan NUP numerik murni yang selalu berurutan (1, 2, 3... 13, 14...)</strong> secara terintegrasi dengan kode barang.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Cetak Dokumen Resmi DBR Per Ruangan (PDF Standar PU &amp; Kotak Paraf Multi-Halaman):</strong> Klik tombol <em>Cetak PDF</em> pada detail ruangan untuk mencetak dokumen DBR resmi format A4 Portrait (header instansi Kementerian Pekerjaan Umum, judul DAFTAR BARANG RUANGAN (DBR), kartu info ruangan ringkas, tabel barang agregat, dan kotak paraf otomatis di lembar-lembar awal).</li>
                                    <li><strong>Cetak PDF Seluruh Ruangan (A4 Portrait, Tabel Terpisah Per Ruangan &amp; Smart Page-Break):</strong> Klik tombol merah <span class="badge badge-danger px-1">Cetak PDF Seluruh Ruangan</span> di header halaman utama DBR (<code>/admin/inventaris/dbr/cetak-pdf</code>) untuk mencetak seluruh aset berlokasi di seluruh ruangan kantor dalam format PDF resmi A4 Portrait. Dokumen ditata secara modular dengan <strong>kotak tabel terpisah per ruangan</strong> yang diawali banner judul ruangan, lantai, dan penanggung jawab (kolom nama ruangan dan lantai pada tabel dihilangkan agar tabel bersih dan lega), penulisan masing-masing NUP tersendiri per baris, tanpa kop surat, tanpa kode register, dan tanpa nilai perolehan. Dilengkapi <em>smart page-breaking</em>: jika muat beberapa tabel ruangan dalam satu halaman maka disatukan, namun jika tabel ruangan lanjutannya tanggung/terpotong canggung maka otomatis berpindah rapi ke halaman baru, diakhiri ringkasan total aset dan tanda tangan pengesahan.</li>
                                    <li><strong>Export Excel (Per Ruangan &amp; Seluruh Ruangan Detail NUP):</strong> Tersedia dua fasilitas ekspor spreadsheet: (1) Tombol <em>Export Excel Seluruh Ruangan</em> di halaman utama DBR untuk mengunduh seluruh aset berlokasi di seluruh ruangan secara lengkap di mana setiap NUP ditulis tersendiri per baris (individual NUP) beserta lembar kerja rekapitulasi per ruangan; (2) Tombol <em>Excel</em> pada tabel ruangan atau tombol <em>Export Excel</em> di halaman kelola barang ruangan untuk mengunduh rekapitulasi DBR format resmi per ruangan tertentu.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-warning text-dark"><i class="fas fa-hand-holding mr-1 text-warning"></i> 3. Pinjam Pakai Aset BMN</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/pinjam-pakai</code> (Menu Lv2 Inventarisasi)</p>
                                <ol class="pl-3 small mb-0">
                                    <li><strong>Peminjaman Baru (Pinjamkan Aset - Mendukung Multi-Barang Sekaligus):</strong> Klik tombol <em>Pinjamkan Aset</em>. Sistem mendukung <strong>1 orang pegawai meminjam beberapa barang sekaligus</strong> dalam satu surat perjanjian pinjam pakai. Pilih satu atau beberapa aset BMN yang tersedia dari dropdown multi-select Select2 (aset yang sedang dipinjam aktif otomatis disaring), pilih nama pegawai peminjam dari master pegawai (nama lengkap, NIP, jabatan, dan no. HP terisi otomatis, atau isi manual jika diperlukan), tentukan <strong>Kop Surat Instansi</strong> yang ingin digunakan (sistem langsung menyajikan dan memilih nama kop surat instansi yang berlaku sesuai tanggal pinjam dari Pengaturan Dokumen BMN), tentukan <strong>Nomor Surat Perjanjian Pinjam Pakai</strong>: untuk transaksi <strong>tahun 2025 boleh tidak menggunakan nomor surat (opsional, pada berkas PDF header tampil bersih tanpa titik-titik nomor surat)</strong>, sedangkan untuk transaksi <strong>tahun 2026 ke atas nomor surat terisi secara otomatis dan dikunci rapat (tidak bisa diedit lagi)</strong> dengan format baku resmi <code>PS.03.01/B/Gs7/{tahun}/{nomor auto increment 3 digit}</code> (contoh: <code>PS.03.01/B/Gs7/2026/001</code>) guna menjamin keabsahan dan konsistensi penomoran dokumen BMN. Masukkan tanggal pinjam, estimasi rencana pengembalian, kondisi fisik barang, dan uraian keperluan dinas. Anda juga dapat langsung mengunggah file scan PDF surat peminjaman jika dokumen fisik sudah ditandatangani. Kop surat serta daftar aset BMN yang dipinjam dapat disesuaikan kembali sewaktu-waktu melalui tombol <em>Ubah (Edit)</em>; dropdown kop surat selalu langsung menampilkan nama kop surat instansi yang terpilih/berlaku (tanpa opsi berlabel teks otomatis), dan langsung ter-update pada hasil cetak PDF resmi, sedangkan nomor surat tahun 2026+ akan tetap terkunci. Selain itu, daftar aset BMN yang dipinjam juga dapat diedit, ditambah, dan dikurangi secara fleksibel melalui pemilih multi-aset Select2 (dengan validasi ketat <strong>minimal wajib ada 1 aset terpilih</strong>), di mana aset yang dilepas otomatis dipulihkan status fisiknya ke gudang, dan aset baru langsung beralih menjadi Dipinjam Pakai.</li>
                                    <li><strong>Penerbitan Surat Perjanjian Pinjam Pakai BMN (Cetak PDF 3 Halaman Sama Persis Format Word Resmi contoh_spp.docx):</strong> Klik tombol merah <em>Cetak PDF</em> pada baris transaksi untuk menerbitkan dokumen resmi format 3 halaman standar Kementerian Pekerjaan Umum secara <em>pixel-perfect</em> sesuai tata letak, margin, jenis font Arial, dan ukuran font pada berkas acuan <code>contoh_spp.docx</code>:
                                        <ul class="pl-3 mt-1 mb-1">
                                            <li><strong>Tata Letak, Margin &amp; Tipografi Baku:</strong> Menggunakan font <strong>Arial</strong> (ukuran 11pt untuk teks isi surat dan 10.5–11pt untuk sel tabel lampiran), margin portrait dan landscape yang presisi sesuai standar naskah dinas Kementerian PUPR, serta jarak antar paragraf dan pasal yang lega dan proporsional (tidak dempet).</li>
                                            <li><strong>Halaman 1 (Kop Surat s/d Pasal 4):</strong> Memuat KOP Surat terpilih (di-render via Base64 data URI secara dinamis dan presisi sesuai kop yang disimpan), Judul <em>SURAT PERJANJIAN PINJAM PAKAI</em>, Nomor Surat (bersih tanpa titik-titik jika nomor tidak diisi pada transaksi tahun 2025), pembukaan resmi terbilang hari dan tanggal (<em>"Pada hari ini [Hari] tanggal [Terbilang] bulan [Bulan] tahun [Terbilang] ([DD/MM/YYYY]), kami yang bertandatangan di bawah ini:"</em>), data lengkap identitas PIHAK PERTAMA (Kepala Satker / Kuasa Pengguna Barang) &amp; PIHAK KEDUA (Peminjam), serta kesepakatan Pasal 1 s/d Pasal 4 yang tertata pas dalam 1 halaman dengan 1 baris kosong pemisah setelah judul Pasal.</li>
                                            <li><strong>Halaman 2 (Pasal 5 s/d Pasal 8 &amp; Tanda Tangan):</strong> Memuat ketentuan lanjutan Pasal 5 s/d Pasal 8, kalimat penutup resmi, serta blok tanda tangan resmi PIHAK KEDUA dan PIHAK PERTAMA dengan format nama sejajar horizontal rata (satu baseline) dan bergaris bawah (<u>underline</u>).</li>
                                            <li><strong>Halaman 3 (Orientasi Landscape - Tabel 10 Kolom Lengkap &amp; Rekapitulasi Total):</strong> Memuat Lampiran <em>DAFTAR BARANG MILIK NEGARA YANG DIPINJAM PAKAI</em> dalam orientasi halaman <em>Landscape A4</em> murni. Jika dalam 1 surat dipinjam beberapa barang, seluruh barang ditampilkan lengkap baris per baris bernomor urut 1, 2, 3, dst. (tabel 10 kolom: No, Kode Barang, Nama Barang, NUP, Merk / Tipe, Tahun Perolehan, Jumlah, Nilai Aset per Unit Rp, Kondisi Barang, dan Keterangan) beserta <strong>baris rekapitulasi Total Kuantitas dan Total Nilai Aset</strong> serta blok tanda tangan resmi PIHAK KEDUA &amp; PIHAK PERTAMA yang juga sejajar rata dan bergaris bawah. Dokumen digabungkan secara otomatis dalam satu berkas PDF tunggal (Halaman 1-2 Portrait dan Halaman 3 Landscape).</li>
                                            <li><strong>Ketentuan Khusus Konsultan / Non-ASN:</strong> Jika peminjam berstatus Konsultan Individu / Tenaga Ahli Non-ASN, bagian NIP pada berkas cetak PDF (pada tabel identitas PIHAK KEDUA Halaman 1 serta di bawah nama peminjam pada blok tanda tangan Halaman 2 dan Halaman 3) secara otomatis digantikan dengan teks baku <strong>Tenaga Penunjang Kegiatan</strong> sehingga dokumen resmi terbit dengan tertib administrasi tanpa NIP kosong atau kode dummy.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Pembaruan Pinjam Aset BMN (Annual Renewal / Perpanjangan Awal Tahun Anggaran):</strong> Sesuai tata kelola administrasi BMN Kementerian PU, masa berlaku surat perjanjian pinjam pakai dinas berakhir per 31 Desember tahun berjalan. Pada awal tahun anggaran baru, untuk aset yang secara fisik masih tetap dipegang pegawai untuk kelancaran tugas dinas, barang tidak perlu dikembalikan secara fisik ke gudang. Cukup klik tombol kuning <span class="badge badge-warning text-white font-weight-bold px-1.5"><i class="fas fa-sync-alt mr-1"></i>Perbaharui</span> pada transaksi yang sedang aktif:
                                        <ul class="pl-3 mt-1 mb-1">
                                            <li><strong>Kelanjutan Penomoran Registrasi Surat:</strong> Nomor Surat Perjanjian Pinjam Pakai baru secara otomatis melanjutkan nomor urut registrasi satker yang sedang berjalan pada tahun baru tersebut (format resmi: <code>PS.03.01/B/Gs7/{tahun_baru}/{nomor_urut_berikutnya}</code>).</li>
                                            <li><strong>Periode Masa Pinjam Baru:</strong> Tanggal mulai pinjam baru default ke awal tahun (02 Januari tahun baru atau hari kerja pertama) dan estimasi selesai default ke 31 Desember tahun anggaran berjalan.</li>
                                            <li><strong>Transfer Aset Otomatis (Carry-Over):</strong> Seluruh daftar barang yang dipinjam otomatis disalin ke transaksi baru dengan status <em>Sedang Dipinjam</em> tanpa perlu input ulang aset satu per satu.</li>
                                            <li><strong>Pengarsipan Transaksi Lama:</strong> Status transaksi lama beralih menjadi <em>Diperbaharui</em> dan terhubung secara transparan dengan nomor surat baru untuk rekam jejak audit BMN yang rapi.</li>
                                            <li><strong>Rollback Otomatis Saat Hapus Pembaruan:</strong> Jika transaksi hasil pembaruan tahun baru dihapus (karena pembatalan atau revisi), sistem secara cerdas melakukan <em>rollback otomatis</em>: surat perjanjian induk sebelumnya otomatis dipulihkan kembali statusnya menjadi <strong>Sedang Dipinjam</strong> (tgl realisasi &amp; catatan diperbaharui dibersihkan), seluruh item lama aktif kembali, dan status fisik master aset BMN tetap terjaga aman sebagai <strong>Dipinjam Pakai</strong> atas nama pegawai yang bersangkutan (tidak terlempar ke gudang).</li>
                                        </ul>
                                    </li>
                                    <li><strong>Tata Letak Tabel 9 Kolom (Pemisahan Kolom Dokumen, Kelola Pinjam &amp; Aksi Khusus Edit/Hapus):</strong> Tabel disajikan dalam 9 kolom terstruktur rapi: <em>No</em>, <em>Surat Perjanjian</em>, <em>Rincian Aset BMN</em>, <em>Pegawai Peminjam</em>, <em>Masa Pinjam &amp; Keperluan</em>, <strong>Status &amp; Berkas TTD</strong>, <strong>Dokumen</strong>, <strong>Kelola Pinjam</strong>, dan <strong>Aksi</strong>.
                                        <ul class="pl-3 mt-1 mb-1">
                                            <li><strong>Pemisahan Kolom 'Status &amp; Berkas TTD':</strong> Status peminjaman (<em>Sedang Dipinjam</em> / <em>Diperbaharui</em> / <em>Telah Dikembalikan</em>) dan indikator ketersediaan scan naskah dinas (<em>Scan PDF</em> / <em>Belum Upload</em>) disajikan dalam kolom tersendiri di tengah tabel sehingga status kelengkapan berkas fisik langsung terpantau jelas.</li>
                                            <li><strong>Highlight Baris Merah:</strong> Baris transaksi yang belum memiliki file scan dokumen resmi bertanda tangan secara otomatis diberi latar belakang warna merah lembut (<code>table-danger</code>) serta badge merah peringatan <strong>Belum Upload</strong>.</li>
                                            <li><strong>Kolom Dokumen (Cetak PDF &amp; Upload Cepat):</strong> Dikhususkan untuk naskah dinas, menyediakan tombol merah <span class="badge badge-danger px-1.5"><i class="fas fa-file-pdf mr-1"></i>Cetak PDF</span> untuk mengunduh dokumen resmi 3 halaman, serta tombol <span class="badge badge-outline-danger px-1.5"><i class="fas fa-upload mr-1"></i>Upload / Ganti Scan</span> untuk mengunggah atau mengganti berkas scan bertanda tangan tanpa perlu masuk form edit.</li>
                                            <li><strong>Kolom Kelola Pinjam (Perbaharui &amp; Kembalikan):</strong> Dikhususkan untuk siklus perpanjangan dan pengembalian aset BMN: tombol kuning <span class="badge badge-warning text-white px-1.5"><i class="fas fa-sync-alt mr-1"></i>Perbaharui</span> (annual renewal awal tahun) dan tombol hijau <span class="badge badge-success px-1.5"><i class="fas fa-undo-alt mr-1"></i>Kembalikan</span> (proses serah terima pengembalian aset fisik ke gudang).</li>
                                            <li><strong>Kolom Aksi (Khusus Edit &amp; Hapus):</strong> Dikhususkan untuk pemeliharaan data dasar transaksi: tombol biru <span class="badge badge-outline-primary px-1.5"><i class="fas fa-pen"></i></span> (edit rincian data peminjam, tanggal, kop surat, serta <strong>kelola aset BMN yang dipinjam: bisa menambah atau mengurangi aset dengan syarat minimal 1 aset terpilih</strong>) dan tombol merah <span class="badge badge-outline-danger px-1.5"><i class="fas fa-trash-alt"></i></span> (hapus transaksi).</li>
                                        </ul>
                                    </li>
                                    <li><strong>Sinkronisasi Status Aset Terintegrasi:</strong> Saat peminjaman disimpan, status seluruh aset BMN yang terpilih otomatis beralih menjadi <em>Dipinjam Pakai</em> dan lokasi tercatat sebagai <em>Pinjam Pakai: [Nama Pegawai]</em> sehingga tidak dapat dialokasikan ganda ke ruangan DBR.</li>
                                    <li><strong>Proses Pengembalian Aset Sekaligus:</strong> Setelah peminjaman berakhir, klik tombol hijau <em>Kembalikan</em>. Dialog konfirmasi menampilkan rincian seluruh unit barang yang dipinjam. Tentukan tanggal realisasi pengembalian, kondisi fisik saat barang kembali (Baik / Rusak Ringan / Rusak Berat), dan catatan kelengkapan. Status transaksi berganti menjadi <em>Telah Dikembalikan</em>, dan seluruh aset inventaris induk otomatis dipulihkan sekaligus menjadi <em>Digunakan Sendiri</em> dengan lokasi <em>Gudang / Belum Berlokasi</em> sehingga siap digunakan kembali.</li>
                                    <li><strong>Filter Interaktif Tahun &amp; Status Peminjaman:</strong> Gunakan <em>Filter Card</em> di atas tabel untuk menyaring transaksi pinjam pakai berdasarkan <strong>Tahun Pinjam</strong> (seluruh tahun yang terdata di database tersedia secara otomatis, terurut menurun, disertai indikator Tahun Berjalan) dan <strong>Status Peminjaman</strong> (<em>Sedang Dipinjam</em> / <em>Telah Dikembalikan</em> / <em>Diperbaharui</em>). Filter langsung diterapkan secara otomatis (<em>auto-submit</em>) saat dropdown dipilih atau melalui tombol <em>Saring</em>. Kartu ringkasan metrik statistik (<em>Sedang Dipinjam</em>, <em>Telah Dikembalikan</em>, <em>Pegawai Peminjam</em>, dan <em>Nilai Aset Dipinjam</em>) di bagian atas secara otomatis merefleksikan tahun anggaran yang sedang dipilih.</li>
                                    <li><strong>Export Excel Rekap Pinjam Pakai Terfilter:</strong> Klik tombol hijau <em>Export Excel</em> di bagian atas untuk mengunduh rekaman transaksi peminjaman aset dalam format spreadsheet (.xlsx). Jika filter tahun atau status sedang aktif, berkas Excel yang diunduh secara otomatis menyesuaikan dengan data terfilter dan mencantumkan keterangan filter tahun/status pada kop judul spreadsheet.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-info"><i class="fas fa-school mr-1"></i> 4. Inventaris Sarpras &amp; Hasil Penelitian BMN Madrasah (PHTC)</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/sekolah</code> (Menu Lv2 Inventarisasi)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Masuk ke menu <strong>Inventarisasi &gt; Inventaris Sekolah</strong>. Modul ini difungsikan untuk penatausahaan hasil penelitian Barang Milik Negara (BMN) pekerjaan Rehabilitasi &amp; Renovasi Madrasah (PHTC) Paket Riau 1 s/d 9 dengan struktur tab dan tabel yang <strong>100% sama persis</strong> dengan berkas acuan resmi <code>RINCIAN_PHTC_PPS-Riau.xlsx</code>.</li>
                                    <li><strong>Sistem Tab &amp; Tabel 100% Identik Berkas Asli BMN:</strong>
                                        <ul class="pl-3 mt-1 mb-1">
                                            <li><strong>Tab 1: Riau All:</strong> Menampilkan tabel resmi 17 kolom rekapitulasi seluruh 9 Paket ATR Provinsi Riau (No, Uraian, Tahun, Jenis BMN, Kode BMN, Merk/Type, Kondisi Baik/RR/RB, Satuan, Jumlah, Harga Satuan, Total Nilai Fisik, DED, MK/Supervisi, Nilai Perolehan, Keterangan) beserta baris Subtotal ATR (Rp 245,71 Miliar) dan Total ATR + PM.</li>
                                            <li><strong>Tab 2: Rekap PHTC:</strong> Menampilkan tabel rekapitulasi per wilayah/lokasi (No, Lokasi, Jumlah ATR, Jumlah ASP, Total ATR + PM) dengan akumulasi Rp 270,83 Miliar.</li>
                                            <li><strong>Tab 3 s/d 11: Riau 1 s/d Riau 9:</strong> Menampilkan rincian paket per sheet individual secara hierarkis: Baris 1 Kontrak Fisik ATR $\rightarrow$ sub-baris nama-nama madrasah sasaran dengan status Negeri/Swasta $\rightarrow$ Subtotal ATR $\rightarrow$ rincian item Peralatan &amp; Mesin ASP (Lemari Besi, White Board, Meja Siswa, Meja Guru, Kursi Guru, Kursi Siswa) $\rightarrow$ Subtotal ASP $\rightarrow$ TOTAL ATR + PM per paket.</li>
                                            <li><strong>Tab Acuan Dokumen (DED &amp; RAB Fisik Final):</strong> Menampilkan pemetaan 53 madrasah sasaran dengan alokasi Nilai Fisik ATR per sekolah, status berkas perencanaan DED (49 berkas PDF &amp; RAR), dan berkas RAB Fisik Final (Adendum Kontrak).</li>
                                            <li><strong>Tab Katalog Meubelair (ASP):</strong> Menampilkan katalog lengkap 18.881 unit barang dengan fitur filter paket dan jenis meubelair.</li>
                                            <li><strong>Tab Master Sekolah Binaan:</strong> Data master madrasah untuk pemetaan wilayah kabupaten/kecamatan dan paket proyek.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Ekspor Laporan Excel 11 Sheet (Sesuai Asli):</strong> Tombol <strong>Ekspor Excel</strong> mengunduh file spreadsheet dengan sheet-sheet yang persis sama dengan berkas resmi: <code>Riau All</code>, <code>Rekap PHTC</code>, <code>Riau 1</code> s/d <code>Riau 9</code>, ditambah sheet <code>DED_DAN_RAB_FISIK</code> dan <code>KATALOG_MEUBELAIR_ASP</code>, serta tombol <strong>Cetak PDF</strong> resmi landscape A4.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-3">
                        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #1E3A8A !important;">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-navy" style="color: #1E3A8A;"><i class="fas fa-clipboard-list mr-1"></i> 5. Aset Tidak Terdata (Non-BMN)</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/tidak-terdata</code> (Menu Lv2 Inventarisasi)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Masuk ke menu <strong>Inventarisasi &gt; Aset Tidak Terdata</strong>. Menu ini difungsikan khusus untuk mencatat aset fisik operasional kantor yang belum/tidak terdaftar dalam aplikasi SIMAN BMN (contoh: aset perolehan saat masih status PPK PS di BPPW Cipta Karya seperti P.C Unit, Printer HP/Epson, AC Split, AC Floor Stand, Lemari Es, dsb).</li>
                                    <li><strong>Ubin Metrik Ringkasan:</strong> Dilengkapi 4 indikator KPI otomatis: <em>Jenis Barang</em>, <em>Total Kuantitas (Buah)</em>, <em>Kondisi Baik</em>, dan <em>Perlu Perbaikan / Rusak</em>.</li>
                                    <li><strong>Pencatatan &amp; Penetapan Lokasi Aset:</strong> Klik tombol <em>Tambah Aset</em>. Masukkan Nama Barang, Kuantitas (Buah), Satuan, Merk/Spesifikasi, Tahun Perolehan, dan Kondisi Fisik. Tentukan <strong>Lokasi Aset</strong>: pilih dari dropdown resmi <em>Master Ruangan</em> kantor Satker dan/atau lengkapi detail lokasi spesifik (misal: Ruang Tata Usaha, Ruang Staf, Aula Pertemuan, Pantry/Dapur). Masukkan keterangan riwayat perolehan aset.</li>
                                    <li><strong>Tampilan Tabel &amp; Card Responsif (Tanpa Tombol Expand):</strong> Seluruh 9 kolom data (No, Nama Barang, Kuantitas, Merk/Type, Tahun, Lokasi Aset, Kondisi, Keterangan Perolehan, Aksi) ditampilkan secara utuh tanpa tombol sembunyi/expand (+), dilengkapi navigasi tabel horizontal responsif, filter ruangan/kondisi instan, serta baris rekapitulasi Total Kuantitas yang presisi.</li>
                                    <li><strong>Pengubahan &amp; Penghapusan Data:</strong> Tombol <em>Ubah</em> (kuning) untuk memperbarui data fisik atau mutasi lokasi barang, dan tombol <em>Hapus</em> (merah) dengan dialog konfirmasi aman.</li>
                                    <li><strong>Cetak &amp; Ekspor PDF Format Lampiran (Tanpa Kop Surat):</strong> Sesuai format lampiran asli, dokumen PDF disajikan tanpa kop surat, diawali langsung dengan judul DAFTAR ASET TIDAK TERDATA, tabel data lengkap (No, Nama Barang, Buah, Merk/Type, Tahun Perolehan, Lokasi Aset, Keterangan), baris rekapitulasi Total Buah, serta blok tanda tangan Petugas Aset Tetap Hendrick Bastiar (NIP. 197810162025211023). Tersedia tombol <em>Cetak PDF</em> (pratinjau di tab baru) dan <em>Ekspor PDF</em> (unduh langsung file .pdf).</li>
                                    <li><strong>Export Excel (.xlsx):</strong> Klik tombol <em>Ekspor Excel</em> untuk mengunduh rekapitulasi lengkap dalam format spreadsheet yang rapi dan siap saji.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 mb-3">
                        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #0A66C2 !important;">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-clipboard-check mr-1"></i> 6. Audit &amp; Stock Opname Aset BMN</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/audit</code> (Menu Lv2 Inventarisasi)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Masuk ke menu <strong>Inventarisasi &gt; Audit &amp; Stock Opname</strong>. Modul ini difungsikan khusus untuk pelaksanaan pemeriksaan fisik periodik (stock opname) seluruh aset BMN kantor maupun aset bantuan mobiler sekolah binaan Satker PPS Riau.</li>
                                    <li><strong>Ubin Metrik Global KPI:</strong> Memantau secara real-time: <em>Total Sesi Audit</em>, <em>Sedang Berjalan</em>, <em>Selesai &amp; Terkunci</em>, dan <em>Total Aset Diperiksa</em>.</li>
                                    <li><strong>Mulai Sesi Audit Baru (3 Pilihan Lingkup Fleksibel):</strong> Klik tombol <em>Mulai Sesi Audit Baru</em>. Tentukan Judul Kegiatan, Tanggal, dan <strong>Nama Petugas Auditor</strong> (dapat dipilih langsung dari dropdown daftar pegawai aktif dengan auto-fill NIP, atau diketik manual nama baru). Pilih lingkup audit yang diinginkan:
                                        <ul class="pl-3 mt-1">
                                            <li><strong>1 Kantor (Dibagi Per Ruangan) [Rekomendasi Utama]:</strong> Mengaudit seluruh aset kantor satker dalam 1 sesi terpadu, namun secara otomatis dipartisi per ruangan DBR. Petugas dapat berpindah memeriksa ruangan demi ruangan tanpa perlu membuat banyak sesi terpisah.</li>
                                            <li><strong>Kantor - Khusus 1 Ruangan:</strong> Memilih 1 ruangan kantor target spesifik dari Master DBR (misal: Ruang Tata Usaha saja).</li>
                                            <li><strong>Aset Sekolah / Mobiler:</strong> Menarik seluruh data aset sarana pendidikan binaan sekolah.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Shortcut Cepat 1-Klik dari Menu DBR:</strong> Pada halaman Detail DBR (<code>/admin/inventaris/dbr/{id}</code>) dan tabel daftar ruangan utama, tersedia tombol kuning <span class="badge badge-warning text-dark px-1.5"><i class="fas fa-clipboard-check mr-1"></i>Audit Ruangan Ini</span> yang secara otomatis langsung membuka dan menginisiasi sesi audit untuk ruangan bersangkutan tanpa perlu input manual.</li>
                                    <li><strong>Deteksi Otomatis Aset Sedang Dipinjam Pakai Pegawai:</strong> Saat sesi audit dibentuk, sistem secara otomatis mengecek relasi ke modul <em>Pinjam Pakai</em>. Aset yang sedang sah dipinjam pegawai akan diberi badge oranye <em>Dipinjam</em> lengkap dengan nama peminjam dan nomor surat izin, sehingga petugas auditor tidak salah menetapkan aset tersebut sebagai barang hilang.</li>
                                    <li><strong>Dropdown Partisi Ruangan &amp; Workspace Audit:</strong>
                                        <ul class="pl-3 mt-1">
                                            <li><strong>Dropdown Partisi Ruangan Kompak:</strong> Di atas tabel audit tersedia <em>Dropdown Selector Partisi Ruangan</em> yang praktis dan hemat ruang. Pilihan dipisahkan rapi dalam grup <em>Ruangan Kantor Satker</em> dan <em>Peminjaman &amp; Lainnya</em>, lengkap dengan jumlah unit, persentase progress, dan tanda centang hijau bagi ruangan yang sudah 100% selesai diperiksa.</li>
                                            <li><strong>Penyatuan Grup "Aset yang Dipinjam":</strong> Seluruh aset yang berstatus pinjam pakai disatukan ke dalam satu kelompok partisi tunggal bernama <em>"Aset yang Dipinjam"</em> (tidak lagi terpecah-pecah per nama peminjam), sehingga memudahkan auditor memeriksa kepatuhan peminjaman aset kedinasan secara terpusat.</li>
                                            <li><strong>Kartu Konteks Partisi &amp; Tombol Verifikasi Cepat:</strong> Saat memilih partisi tertentu, muncul kartu info kontekstual (Penanggung Jawab &amp; Lantai untuk ruangan fisik; Keterangan Status Pinjam untuk aset dipinjam) beserta tombol verifikasi cepat per partisi seperti <span class="badge badge-light border text-success font-weight-bold"><i class="fas fa-check-double mr-1"></i>Tandai Sisa Ruangan Ini Selesai</span> atau <span class="badge badge-warning text-dark font-weight-bold"><i class="fas fa-check-double mr-1"></i>Konfirmasi Sisa Aset Pinjam Selesai</span>.</li>
                                            <li><strong>Verifikasi Centang 1-Klik Auto-Pindah ke "Sudah Diperiksa":</strong> Klik tombol centang hijau <i class="fas fa-check text-success"></i> pada baris barang untuk memverifikasi kondisi fisik aset sebagai <em>Sesuai &amp; Ada</em>. Baris aset yang telah diverifikasi akan menyala hijau sejenak (300ms) lalu secara otomatis meluncur hilang (slide-up) dari tabel antrean kerja aktif dan berpindah ke tab <strong>✅ Sudah Diperiksa</strong>, sehingga tabel kerja tetap rapi dan fokus pada sisa barang yang belum diperiksa. Seluruh metrik KPI (Target, Sesuai, Belum Dicek), badge counter tab, serta nilai persentase pada <em>Dropdown Partisi Ruangan (Select2)</em> akan langsung ter-update secara real-time di layar tanpa me-reload halaman sama sekali.</li>
                                            <li><strong>Scanner Kamera Smartphone (QR SIMAN / Kode Register):</strong> Tersedia tombol <span class="badge badge-light border text-primary font-weight-bold"><i class="fas fa-camera mr-1"></i>Scan Kamera HP</span> yang dapat memanfaatkan kamera belakang ponsel auditor secara live. Kamera secara otomatis membaca QR stiker BMN Kementerian Keuangan berbasis Kode Register 32-hex maupun barcode fisik, membunyikan audio konfirmasi, dan memverifikasi barang secara estafet (continuous scan) tanpa reload.</li>
                                            <li><strong>Mode Scan Cepat USB / Manual:</strong> Kotak pemindai di bagian atas mendukung scanner barcode USB atau ketikan NUP/Kode Barang untuk input cepat di meja kerja.</li>
                                            <li><strong>Pencatatan Temuan Khusus:</strong> Klik tombol edit biru <i class="fas fa-edit text-primary"></i> untuk mencatat temuan: (1) <em>Kondisi Berubah</em> (misal di buku tercatat Baik, fisik ditemukan Rusak Ringan/Rusak Berat); (2) <em>Salah Lokasi / Pindah Ruangan</em> (memilih ruangan fisik tempat barang ditemukan); (3) <em>Terkonfirmasi Dipinjam Sah</em>; atau (4) <em>Tidak Ditemukan / Hilang (Selisih Kurang)</em> beserta catatan keterangan.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Verifikasi Sisa Sesuai Massal:</strong> Klik tombol <em>Verifikasi Sisa Sesuai</em> di toolbar utama untuk menandai seluruh sisa barang kantor yang belum diperiksa sekaligus menjadi status Sesuai (aset pinjam pakai otomatis terkonfirmasi dipinjam).</li>
                                    <li><strong>Penyelesaian &amp; Penguncian Sesi Audit:</strong> Setelah seluruh fisik terverifikasi, klik tombol <em>Selesaikan Audit</em> untuk mengunci data agar tidak berubah. Tersedia pula tombol <em>Buka Kembali Sesi</em> jika sewaktu-waktu diperlukan perbaikan/revisi.</li>
                                    <li><strong>Cetak Berita Acara Stock Opname (PDF Resmi A4 Portrait Terkelompok per Ruangan):</strong> Klik tombol <em>Cetak BAP (PDF)</em> untuk mencetak Berita Acara Pemeriksaan Fisik BMN resmi. Tabel rincian barang otomatis terkelompok rapi dengan Banner Ruangan, informasi penanggung jawab ruangan, rincian fisik, serta subtotal unit per ruangan, ditutup dengan kolom tanda tangan pengesahan resmi.</li>
                                    <li><strong>Export Excel Spreadsheet Terkelompok (.xlsx):</strong> Klik tombol <em>Export Excel</em> untuk mengunduh rekapitulasi lengkap hasil audit dalam format spreadsheet Excel dengan banner ruangan terpisah dan pewarnaan status temuan yang rapi.</li>
                                    <li><strong>Penghapusan Sesi Audit:</strong> Pengguna dengan izin <code>FiturDelete</code> (sesuai aturan tabel <code>menu_akses</code>) dapat menghapus sesi audit baik langsung dari tombol hapus di tabel utama maupun dari dalam workspace audit. Konfirmasi dilakukan melalui modal interaktif yang aman untuk mencegah ketidaksengajaan.</li>
                                </ol>
                            </div>
                        </div>
                    <div class="col-lg-6 col-md-12 mb-3">
                        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #6366F1 !important;">
                            <div class="card-body">
                                <h6 class="font-weight-bold" style="color: #4F46E5;"><i class="fas fa-sliders-h mr-1"></i> 7. Pengaturan Dokumen &amp; Pejabat BMN</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/pengaturan</code> (Menu Lv2 Inventarisasi)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Masuk ke menu <strong>Inventarisasi &gt; Pengaturan Dokumen</strong>. Modul ini dikhususkan untuk mengelola konfigurasi penerbitan berkas resmi BMN (Surat Perjanjian Pinjam Pakai, DBR, dan BAP Audit) secara mandiri di dalam modul Inventarisasi tanpa bercampur dengan Master Data umum instansi.</li>
                                    <li><strong>Tab 1: Masa Berlaku Kop Surat BMN:</strong> Mengelola berkas gambar Kop Surat resmi instansi lengkap dengan rentang tanggal berlaku (<em>Berlaku Dari</em> s/d <em>Berlaku Sampai</em>). Sistem secara cerdas memilih kop surat yang sesuai dengan tanggal transaksi surat saat formulir dibuka atau dicetak.</li>
                                    <li><strong>Tab 2: Riwayat Jabatan Kasatker (Kuasa Pengguna Barang):</strong> Mencatat daftar nama pejabat Kasatker, NIP, gelar, jabatan resmi, dan rentang masa jabatan (TMT Mulai s/d TMT Selesai). Berkas arsip transaksi masa lampau yang dicetak ulang otomatis mencantumkan nama Kasatker yang menjabat pada masa tersebut, bukan pejabat saat ini.</li>
                                    <li><strong>Ketentuan Penandatanganan Dokumen Pinjam Pakai:</strong> Tanda tangan penerima (PIHAK KEDUA) dan penyerah (PIHAK PERTAMA) diperbolehkan sama. Apabila <em>Kepala Satuan Kerja (Kuasa Pengguna Barang)</em> meminjam aset BMN untuk keperluan operasional kedinasannya, dokumen perjanjian pinjam pakai langsung ditandatangani oleh Kasatker selaku Kuasa Pengguna Barang pada kedua belah pihak tanpa memerlukan delegasi ke pejabat lain.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-3">
                        <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid #f59e0b !important;">
                            <div class="card-body">
                                <h6 class="font-weight-bold" style="color: #d97706;"><i class="fas fa-wrench mr-1"></i> 8. Pemeliharaan Aset BMN (Surat Keterangan &amp; Lampiran Foto Fisik)</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/pemeliharaan</code> (Menu Lv2 Inventarisasi)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Masuk ke menu <strong>Inventarisasi &gt; Pemeliharaan Aset</strong>. Modul ini difungsikan khusus untuk penatausahaan dan penerbitan <em>Surat Keterangan Pemeliharaan Peralatan &amp; Mesin (TIK / Non-TIK / Umum)</em> beserta berkas arsip dan lampiran foto fisik 5 sudut pengambilan (Depan, Atas, Bawah, Belakang, dan Foto Label/Stiker NUP).</li>
                                    <li><strong>Shortcut 1-Klik dari Menu Daftar Barang:</strong> Pada menu <em>Daftar Barang</em> (<code>/admin/inventaris/barang</code>), pengguna dapat mencentang beberapa aset BMN yang akan diajukan pemeliharaannya melalui checkbox tabel, lalu mengeklik tombol biru <strong>Buat Surat Pemeliharaan</strong> pada toolbar melayang. Seluruh aset terpilih langsung otomatis terisi ke formulir surat baru.</li>
                                    <li><strong>Pemilihan Barang &amp; Pengelompokan Cerdas (6 Kriteria):</strong> Tersedia tombol <strong>Pilih dari Inventaris Satker</strong> yang dilengkapi filter peruntukan cepat (<em>Aset Kantor (DBR)</em>, <em>Mobiler Sekolah</em>, <em>Aset Lainnya</em>, atau <em>Semua Barang</em>). Tabel modal disajikan secara terkelompok rapi berdasarkan 6 kriteria utama: <strong>Peruntukan</strong>, <strong>Kode Barang</strong>, <strong>Nama Barang</strong>, <strong>Merk / Tipe / Spesifikasi</strong>, <strong>Rentang NUP</strong>, dan <strong>Jumlah Barang</strong>, lengkap dengan kolom <strong>Lokasi / Ruangan</strong> dan tooltip lokasi pada setiap chip unit NUP. Tersedia pula tombol <strong>Tambah Manual</strong> via modal pintar yang mendukung input lokasi ruangan serta rentang NUP otomatis (misal isi <code>1-5</code> untuk otomatis membuat 5 unit).</li>
                                    <li><strong>Tabel Terpadu 13 Kolom Terintegrasi Lokasi / Ruangan:</strong> Pada formulir tambah maupun ubah surat (<code>/admin/inventaris/pemeliharaan/tambah</code>) dan menu kelola foto (<code>/admin/inventaris/pemeliharaan/{id}/foto</code>), tampilan <em>Daftar Barang yang Dipelihara</em> disajikan seragam dengan 13 kolom: <strong>No</strong>, <strong>Nama Barang</strong>, <strong>Kategori</strong>, <strong>Merek / Tipe / Spesifikasi</strong>, <strong>Rentang NUP</strong> (format kompak tanpa spasi <code>1-2</code> beserta jumlah unit), <strong>Lokasi / Ruangan</strong> (indikator pin merah lokasi ruangan fisik BMN; cerdas mendeteksi jika aset berada di 1 ruangan yang sama maupun beberapa ruangan berbeda lengkap dengan tooltip rincian per NUP), <strong>Depan</strong>, <strong>Atas</strong>, <strong>Bawah</strong>, <strong>Belakang</strong>, <strong>NUP</strong>, <strong>Kelengkapan</strong>, dan <strong>Aksi</strong> (tombol rincian unit NUP &amp; hapus kelompok).</li>
                                    <li><strong>Indikator Tombol Icon Sudut Foto (Merah / Hijau) &amp; Penginputan Fleksibel:</strong> Tiap sudut/slot foto (Depan, Atas, Bawah, Belakang, NUP) diwakili oleh tombol icon praktis 36x36px: berwarna <span class="badge badge-danger px-1.5"><i class="fas fa-camera mr-0.5"></i>Merah</span> jika belum ada foto (klik untuk opsi foto kamera langsung ber-watermark TimeMark atau unggah berkas), dan berwarna <span class="badge badge-success px-1.5"><i class="fas fa-check-circle mr-0.5"></i>Hijau</span> jika foto sudah tersedia (klik untuk modal pratinjau foto dengan opsi foto ulang kamera, ganti file, atau hapus). Pada modal pratinjau foto maupun modal aksi kosong, sistem menyajikan informasi nama barang beserta lokasi ruangan fisik barang secara jelas. Foto bersifat fleksibel dan dapat dilengkapi bertahap kapan saja baik saat membuat surat maupun belakangan melalui tombol <span class="badge badge-outline-info px-1.5"><i class="fas fa-camera mr-0.5"></i>Foto</span> di daftar arsip.</li>
                                    <li><strong>Wizard Pemotretan Terpandu Berurutan &amp; Watermark TimeMark Otomatis:</strong> Saat menggunakan fitur foto langsung, sistem memandu pengguna secara terarah langkah demi langkah:
                                        <ul class="pl-3 mt-1 mb-1">
                                            <li>Alur pemotretan berurutan: <strong>1. Tampak Depan &rarr; 2. Tampak Atas &rarr; 3. Tampak Bawah &rarr; 4. Tampak Belakang &rarr; 5. Foto Label / Stiker NUP</strong>, dengan header wizard yang menampilkan identitas barang dan <strong>Lokasi / Ruangan</strong> fisik tempat barang berada.</li>
                                            <li>Dilengkapi bingkai reticle pemandu posisi aset, tombol ganti kamera (depan/belakang), dan fallback kamera bawaan perangkat.</li>
                                            <li><strong>Watermark TimeMark Resmi:</strong> Setiap jepretan foto langsung otomatis disematkan watermark standar dinas (Logo PU, stempel tanggal &amp; jam pemotretan real-time, koordinat GPS riil lokasi, serta nama aset &amp; NUP) persis seperti pada <em>Menu Watermark Foto</em> tanpa memerlukan edit manual.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Indikator Visual Warna Status Kelengkapan Foto:</strong> Baik pada daftar arsip maupun kartu kelompok di formulir input, sistem memberikan indikator warna dinamis:
                                        <ul class="pl-3 mt-1 mb-1">
                                            <li><span class="badge badge-success px-1.5"><i class="fas fa-check-circle mr-1"></i>Hijau</span>: Foto sudah lengkap (5 dari 5 slot terisi).</li>
                                            <li><span class="badge badge-warning text-dark px-1.5"><i class="fas fa-exclamation-circle mr-1"></i>Kuning</span>: Foto masih belum lengkap (1 sampai 4 slot terisi).</li>
                                            <li><span class="badge badge-danger px-1.5"><i class="fas fa-times-circle mr-1"></i>Merah</span>: Belum ada foto sama sekali (0 slot terisi). Ikon kamera dan border kartu menyala merah.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Penerbitan Surat Resmi PDF (A4 Portrait Lengkap):</strong> Klik tombol <strong>PDF</strong> pada arsip surat (<code>/admin/inventaris/pemeliharaan/{id}/cetak-pdf</code>) untuk mencetak dokumen resmi 3 halaman persis standar dinas: Halaman 1-2 memuat Kop Surat resmi, Judul &amp; Nomor Surat, Data Pejabat Kasatker KPB, <strong>Tabel Rekapitulasi Aset yang otomatis dikelompokkan berdasarkan 4 kriteria (Jenis Barang, Kode Barang, Nama Barang, dan Merk) serta diurutkan rapi berdasarkan Nama Barang (A-Z) dan nomor NUP (numerik)</strong> dengan format rentang kompak tanpa spasi (contoh: <code>1-2</code> atau <code>1-35</code>), Poin Pernyataan &amp; Alasan Teknis Pemeliharaan, serta Kolom Tanda Tangan Kasatker (stempel &amp; meterai); Halaman 3+ memuat Lampiran Surat berisi tabel komparasi foto fisik 5 sudut per kelompok barang (Depan, Atas, Bawah, Belakang, dan Foto NUP) yang juga <strong>otomatis diurutkan berdasarkan Nama Barang dan NUP</strong> lengkap dengan keterangan <strong>Lokasi Ruangan</strong> fisik aset, resolusi optimal serta penomoran NUP kompak yang seragam.</li>
                                    <li><strong>Pengelolaan Arsip &amp; Izin Akses:</strong> Arsip surat yang tersimpan dapat diubah atau dihapus kapan saja oleh pengguna yang memiliki hak akses sesuai aturan tabel <code>menu_akses</code> (View, Add, Edit, Delete, Export).</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- SUBMENU 9: BMN SEKOLAH RAKYAT (LEVEL 3) -->
                    <div class="col-12 mb-3">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #007bff !important;">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-university mr-1"></i> 9. BMN Sekolah Rakyat (Submenu Level 3 Terpadu)</h6>
                                <p class="small text-muted mb-2"><code>/admin/inventaris/sekolah-rakyat/barang</code> | <code>/admin/inventaris/sekolah-rakyat/foto</code> | <code>/admin/inventaris/sekolah-rakyat/rekapitulasi</code> (Menu Lv2 &amp; Lv3 Inventarisasi)</p>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <div class="p-2 border rounded bg-white h-100">
                                            <span class="font-weight-bold text-dark d-block small"><i class="fas fa-boxes text-info mr-1"></i> 1. Daftar Barang (Lv3)</span>
                                            <small class="text-muted d-block mt-1">Pengelolaan <strong>327 item rincian BMN</strong> hasil pekerjaan konstruksi &amp; pengadaan mebel kawasan Sekolah Rakyat Kuansing (Nilai Kontrak Rp 239,44 Miliar):</small>
                                            <ul class="pl-3 small text-muted mt-1 mb-0">
                                                <li>Kelompok I: Peralatan &amp; Mesin (294 item kode 3.xx)</li>
                                                <li>Kelompok II: Gedung &amp; Bangunan (29 item kode 4.xx)</li>
                                                <li>Kelompok III: Jalan, Irigasi &amp; Jaringan (4 item kode 5.xx)</li>
                                                <li>Filter berdasarkan 35 Gedung/Zona, Kelompok, &amp; Status Foto</li>
                                                <li>Pencatatan rincian BMN berbasis volume kontrak &amp; spesifikasi teknis (non-NUP)</li>
                                                <li><strong>Ekspor Excel Kertas Kerja Resmi:</strong> Format 13 kolom identik template Kementerian, foto fisik terlampir di sel kolom K, subtotal kelompok, tanda tangan 3 pihak, dan Sheet 2 Dasar Perhitungan</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="p-2 border rounded bg-white h-100">
                                            <span class="font-weight-bold text-dark d-block small"><i class="fas fa-camera text-success mr-1"></i> 2. Dokumentasi Foto (Lv3)</span>
                                            <small class="text-muted d-block mt-1">Pencatatan foto fisik lapangan terstruktur per Gedung &amp; Material, ramah smartphone:</small>
                                            <ul class="pl-3 small text-muted mt-1 mb-0">
                                                <li><strong>Filter Hierarkis:</strong> Pilih Gedung/Zona &amp; saring per Material / Jenis Barang (misal: Kursi, Meja, Lemari, AC)</li>
                                                <li><strong>Quick Filter Pills:</strong> Kapsul navigasi cepat antar-material dalam gedung aktif</li>
                                                <li><strong>Pengelompokan Rapi:</strong> Kartu barang otomatis dikelompokkan per sub-header Material/Jenis BMN</li>
                                                <li>Tombol langsung buka kamera HP (kamera belakang)</li>
                                                <li>Watermark TimeMark otomatis: Nama Barang, Spesifikasi, Gedung, Waktu &amp; GPS</li>
                                                <li>Fleksibel multi-foto per item tanpa batas &amp; modal zoom</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <div class="p-2 border rounded bg-white h-100">
                                            <span class="font-weight-bold text-dark d-block small"><i class="fas fa-chart-pie text-warning mr-1"></i> 3. Rekapitulasi &amp; Nilai (Lv3)</span>
                                            <small class="text-muted d-block mt-1">Kertas kerja perhitungan nilai perolehan dan pelaporan resmi:</small>
                                            <ul class="pl-3 small text-muted mt-1 mb-0">
                                                <li>Kertas kerja dasar perhitungan 33 aset gedung &amp; prasarana</li>
                                                <li>Alokasi proporsional biaya umum (SMKK, pematangan lahan, persiapan, mobilisasi, uji teknis, PLN) senilai Rp 6,47 Miliar</li>
                                                <li>Rekapitulasi total nilai pembukuan klop Rp 239.445.195.000,-</li>
                                                <li>Cetak Dokumen Resmi PDF Rekapitulasi Ber-Kop Satker untuk lampiran Berita Acara Serah Terima (BAST)</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- MODUL PERTANDINGAN GATEBALL -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="all,admin,super_administrator,staf_pelaksana,ppk_kasatker">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-trophy mr-2 text-warning"></i> Modul Jadwal & Klasemen Pertandingan Gateball
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-globe mr-1"></i> Akses Publik & Tampilan Real-time</h6>
                                <p class="small text-muted mb-2"><code>/gateball</code> (satkerpps-riau.online/gateball)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Buka URL <code>/gateball</code> dari browser pada smartphone, tablet, laptop, atau layar display TV monitor.</li>
                                    <li>Pilih tab <strong>PUTRA</strong> atau <strong>PUTRI</strong> di bagian atas banner untuk melihat jadwal dan klasemen masing-masing kategori.</li>
                                    <li>Tabel kiri menampilkan 10 daftar jadwal pertandingan beserta skor & status pertandingan.</li>
                                    <li>Tabel kanan menampilkan klasemen 5 UNOR (PS, BWSS III, BPBPK, BP2JK, BPJN) lengkap dengan kolom Main, M (Menang), K (Kalah), S (Seri), POINT, dan SCORE (Selisih Skor).</li>
                                    <li>Halaman dilengkapi fitur <strong>Live Sync Real-time</strong> (3 detik) dengan <strong>Notifikasi Alert Auto-Close</strong> saat terjadi pembaruan skor di lapangan, serta tombol <strong>Fullscreen</strong> dan <strong>Cetak PDF</strong>.</li>
                                    <li><strong>Tukar Posisi Tim via Drag & Drop di Jadwal (Kiri-Kanan):</strong> Operator dapat langsung menyeret (<em>drag and drop</em>) lencana nama UNOR 1 ke UNOR 2 (atau ke badge VS di tengah) pada baris jadwal untuk menukar posisi tim sesuai hasil undian bola ganjil/genap tanpa harus membuka halaman skor.</li>
                                    <li><strong>Ubah Urutan Laga via Drag & Drop Atas-Bawah:</strong> Operator dapat menggeser urutan pertandingan ke atas atau ke bawah dengan menarik pegangan nomor laga (<em>grip icon</em>) pada kolom pertama tabel jadwal. Susunan baris jadwal dan penomoran laga otomatis diperbarui secara urut.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-stopwatch mr-1"></i> Timer & Papan Skor Live per Pertandingan</h6>
                                <p class="small text-muted mb-2"><code>/gateball/match/{id}</code> (Otorisasi Operator Turnamen)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Klik baris pertandingan mana saja pada tabel jadwal untuk langsung membuka halaman <strong>Papan Skor & Timer Pertandingan</strong> (bebas dilihat siapa saja secara live tanpa password).</li>
                                    <li>Saat operator ingin melakukan perubahan (menjalankan timer, menambah poin bola, atau mereset), sistem akan meminta verifikasi password otorisasi resmi turnamen.</li>
                                    <li>Klasemen turnamen otomatis ter-update secara <em>real-time</em> saat pertandingan sedang berlangsung meskipun laga belum selesai, lengkap dengan <strong>Animasi Meluncur Halus (FLIP)</strong> saat posisi klasemen berubah.</li>
                                    <li><strong>Tukar Posisi Tim (Merah ⇄ Putih) dengan Drag & Drop:</strong> Gunakan fitur <strong>Drag & Drop</strong> (tarik pegangan / kartu tim ke arah tim lawan atau lingkaran VS di tengah) ataupun klik tombol <strong>Tukar Posisi</strong> untuk menukar posisi tim sesuai hasil undian bola ganjil/genap sebelum laga dimulai.</li>
                                    <li>Gunakan <strong>Digital Timer 30:00</strong> dengan kontrol Start, Pause, Reset, Tambah/Kurang Waktu, serta Suara Peluit / Buzzer.</li>
                                    <li>Jalankan timer terlebih dahulu, lalu catat poin tim dengan menekan kartu bola yang masuk (sistem mewajibkan timer sedang berjalan sebelum poin dapat diinput, serta otomatis menghitung siklus resmi: <strong>1 pt &rarr; 2 pts &rarr; 3 pts &rarr; 5 pts (Agari)</strong> dengan indikator target gate).</li>
                                    <li>Klik <strong>Selesaikan & Kunci Hasil Pertandingan</strong> untuk menyelesaikan laga dan mengunci hasil akhir turnamen.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODUL TURNAMEN TENIS MEJA SISTEM GUGUR -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="all,admin,super_administrator,staf_pelaksana,ppk_kasatker">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-table-tennis-paddle-ball mr-2 text-warning"></i> Modul Turnamen Tenis Meja: Sistem Gugur 4 Kategori (Putra, Putri, Ganda Putra, Ganda Putri), Skema 5 &amp; 10 Peserta, Acak Posisi &amp; Ekspor PDF
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-globe mr-1"></i> Akses Publik vs Hak Akses Pengelolaan</h6>
                                <p class="small text-muted mb-2"><code>/tenismeja</code> (Bagan publik, pengelolaan wajib login)</p>
                                <ol class="pl-3 small mb-0">
                                    <li>Buka URL <code>/tenismeja</code> dari peramban pada smartphone, tablet, laptop, atau display monitor. Halaman ini dapat ditinjau oleh masyarakat dan peserta secara publik tanpa login.</li>
                                    <li>Gunakan tab navigasi di bagian atas untuk beralih antara 4 kategori turnamen: <strong>Putra</strong>, <strong>Putri</strong>, <strong>Ganda Putra</strong>, dan <strong>Ganda Putri</strong> (masing-masing memiliki bagan, daftar peserta/pasangan, dan hasil pertandingan mandiri).</li>
                                    <li><strong>Hak Akses Pengelolaan (Wajib Login):</strong> Sesuai kebijakan otorisasi sistem, fitur <strong>Atur Peserta</strong>, <strong>Acak Posisi</strong>, <strong>Reset Skor</strong>, serta <strong>Mengubah Skor dan Menentukan Pemenang</strong> hanya dapat dilakukan oleh pengguna yang <strong>sudah masuk (login)</strong> ke dalam sistem. Bagi pengunjung umum (belum login), bagan ditampilkan secara <em>read-only</em> dengan badge skor statis dan tersedia tombol <strong>Masuk</strong> di header untuk masuk ke akun pengelola.</li>
                                    <li><strong>Input Peserta &amp; Balai (Pengguna Login):</strong> Klik tombol <strong>Atur Peserta</strong>. Pada setiap baris peserta/pasangan terdapat kolom terpisah untuk <strong>Nama Peserta / Pasangan</strong> dan <strong>Asal Balai</strong>, sehingga satu balai dapat mendaftarkan dua nama peserta atau lebih (misal: <em>Budi Santoso - BPJN Riau</em> dan <em>Hendri Gunawan - BPJN Riau</em>, atau pasangan ganda).</li>
                                    <li><strong>Pilihan Cepat Jumlah Peserta:</strong> Tersedia tombol pilihan cepat:
                                        <ul class="pl-3 mt-1 mb-1">
                                            <li><strong>5 Peserta (Bagan Atas):</strong> Skema 5 peserta dengan kartu Menang Bye simetris (Babak 1: Match #1, Match #2, Match #BYE 1; Semifinal: Match #BYE A, Match #5; Final: Match #7).</li>
                                            <li><strong>10 Peserta (Gabungan Atas &amp; Bawah):</strong> Menggabungkan <strong>Bagan Atas (5 peserta)</strong> dan <strong>Bagan Bawah (5 peserta)</strong> yang masing-masing melaju melewati Babak 1, Semifinal, dan Final Bagan, kemudian kedua pemenang bagan dipertemukan pada <strong>Grand Final (Match #9)</strong> untuk penentuan Juara 1 dan Runner-Up.</li>
                                            <li><strong>4, 8, 16 Peserta:</strong> Skema sistem gugur standar dinamis.</li>
                                        </ul>
                                    </li>
                                    <li>Klik <strong>Generate Bagan Turnamen</strong> untuk menyusun bagan turnamen otomatis dengan garis alir rapi presisi dan visual pembatas bagan.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-shield-halved mr-1"></i> Skor, Acak Posisi (Superadmin) &amp; Cetak/Ekspor PDF</h6>
                                <p class="small text-muted mb-2"><code>/tenismeja</code> (Otorisasi Login &amp; Cetak Resmi Pas 1 Halaman A4)</p>
                                <ol class="pl-3 small mb-0">
                                    <li><strong>Catat Skor &amp; Tentukan Pemenang (Pengguna Login):</strong> Masukkan skor pada kartu pertandingan dan klik tombol simpan atau klik tanda centang pemenang. Pemenang otomatis melaju ke babak berikutnya hingga babak Final/Grand Final dan podium juara. Akses API endpoint <code>/tenismeja/api/update-match</code> diproteksi ketat pada sisi server dengan status HTTP 401 jika diakses tanpa autentikasi session.</li>
                                    <li><strong>Acak Posisi Peserta (Shuffle Bracket):</strong> Klik tombol merah <strong>Acak Posisi</strong> pada toolbar atas (hanya muncul saat login). Untuk menjaga sportivitas dan integritas pengundian, sistem meminta verifikasi dengan <strong>memasukkan password akun Superadministrator</strong> sebelum bagan diacak secara adil.</li>
                                    <li><strong>Reset Skor:</strong> Tersedia tombol <strong>Reset Skor</strong> (hanya muncul saat login) untuk mengulang skor pertandingan kembali ke posisi awal tanpa menghapus daftar peserta.</li>
                                    <li><strong>Tampilan Pas Layar (Tanpa Geser):</strong> Tersedia tombol <strong>Pas Layar</strong> pada toolbar yang secara otomatis menyesuaikan ukuran bagan agar pas dan terlihat penuh di layar monitor/laptop tanpa perlu menggeser horizontal maupun vertikal. Pengguna dapat mengklik tombol tersebut kapan saja untuk beralih antara mode Pas Layar atau Skala Penuh.</li>
                                    <li><strong>Cetak &amp; Ekspor PDF Terpadu (Pilihan Landscape / Portrait 1 Halaman Penuh):</strong> Tombol cetak bagan dan ekspor PDF kini telah digabungkan menjadi satu tombol <strong>Cetak / Ekspor PDF</strong> untuk membuka dialog pilihan orientasi kertas (<strong>Landscape</strong> mendatar atau <strong>Portrait</strong> tegak). Seluruh tampilan cetak maupun PDF diratakan dan diskalakan secara otomatis agar <strong>pas dalam 1 halaman A4 tunggal</strong>, <strong>memanfaatkan seluruh lebar dan tinggi kertas hingga terisi penuh</strong>, menampilkan desain visual yang <strong>sama persis dengan tampilan web</strong> (header, banner turnamen, podium juara, kartu pertandingan, badge balai, catatan alur, serta garis alir bagan SVG yang sejajar sempurna dan tidak teracak-acak), serta <strong>penamaan file cetak/PDF otomatis terstandarisasi</strong> persis sesuai kategori yang aktif (<code>Turnamen Tenis Meja Putra</code>, <code>Turnamen Tenis Meja Putri</code>, <code>Turnamen Tenis Meja Ganda Putra</code>, atau <code>Turnamen Tenis Meja Ganda Putri</code>).</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODUL KONSULTAN INDIVIDUAL -->
        <?php if ($canRenderForUser(['all', 'admin', 'super_administrator', 'staf_pelaksana'])): ?>
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="all,admin,super_administrator,staf_pelaksana">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-user-tie mr-2 text-primary"></i> Modul Konsultan Individual: Kontrak Kerja &amp; Laporan Bulanan
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary"><i class="fas fa-file-contract mr-1"></i> 1. Pengelolaan Dokumen Kontrak</h6>
                                <p class="small text-muted mb-2"><code>/admin/konsultan-individual/kontrak</code></p>
                                <ol class="pl-3 small mb-0">
                                    <li><strong>Ketentuan Akses Unggah:</strong> Formulir pengunggahan dokumen kontrak kerja hanya dapat diakses dan dieksekusi oleh pengguna yang terdaftar sebagai <strong>Konsultan Individual</strong>. Pengguna Administrator dan peran lainnya bertindak sebagai pengawas yang dapat memantau dan mengunduh berkas.</li>
                                    <li>Klik tombol <strong>Unggah Kontrak Baru</strong> pada sudut kanan atas.</li>
                                    <li>Data nama dan NIP konsultan otomatis terisi sesuai akun login yang aktif.</li>
                                    <li>Isi <strong>Tanggal Mulai Kontrak</strong> dan <strong>Tanggal Selesai Kontrak</strong>. (Catatan: Sesuai ketentuan, kolom nomor kontrak tidak diperlukan).</li>
                                    <li>Pilih berkas dokumen fisik dalam format <strong>PDF</strong> (maksimum 20 MB). Sistem dilengkapi penampil informasi berkas otomatis (nama file, kalkulasi ukuran berkas, serta tombol reset/hapus jika ingin mengganti berkas yang dipilih).</li>
                                    <li>Tambahkan catatan keterangan atau addendum jika diperlukan, lalu klik <strong>Simpan &amp; Unggah</strong>.</li>
                                    <li>Sistem secara otomatis menghitung durasi kontrak serta menampilkan indikator status aktif (<em>Aktif</em>, <em>Akan Datang</em>, atau <em>Berakhir</em>).</li>
                                    <li>Klik tombol <strong>Lihat</strong> untuk pratinjau PDF langsung di peramban atau tombol <strong>Unduh</strong> untuk menyimpan berkas.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-info"><i class="fas fa-calendar-check mr-1"></i> 2. Pengelolaan Laporan Bulanan</h6>
                                <p class="small text-muted mb-2"><code>/admin/konsultan-individual/laporan-bulanan</code></p>
                                <ol class="pl-3 small mb-0">
                                    <li><strong>Ketentuan Akses Unggah:</strong> Formulir pengunggahan laporan bulanan dikhususkan bagi pegawai berjenis <strong>Konsultan Individual</strong> untuk pelaporan progres kerja berkala.</li>
                                    <li>Klik tombol <strong>Unggah Laporan Bulanan</strong> pada sudut kanan atas.</li>
                                    <li>Data identitas konsultan otomatis terisi dari sesi pengguna aktif.</li>
                                    <li>Pilih <strong>Bulan Laporan</strong> (Januari s/d Desember) dan <strong>Tahun Anggaran</strong>.</li>
                                    <li>Unggah berkas dokumen laporan kegiatan dalam format <strong>PDF</strong> (maksimum 20 MB). Sistem secara interaktif menampilkan label nama berkas, rincian ukuran file, dan tombol batal/hapus berkas sebelum disimpan. <em>(Catatan: Sesuai ketentuan, formulir laporan bulanan tidak menggunakan judul laporan).</em></li>
                                    <li>Isi keterangan singkat (opsional), lalu klik <strong>Simpan &amp; Unggah</strong>. Dokumen langsung tersimpan rapi dalam repositori arsip berkas tanpa memerlukan alur persetujuan (approval) berjenjang.</li>
                                    <li>Gunakan filter <strong>Tahun</strong>, <strong>Bulan</strong>, dan <strong>Konsultan</strong> pada bagian atas tabel untuk mempermudah penelusuran arsip laporan bulanan.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- MODUL KONTRAK: SURKET KINERJA TA -->
        <?php if ($canRenderForUser(['all', 'admin', 'super_administrator', 'editor'])): ?>
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="all,admin,super_administrator,editor">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-file-signature mr-2 text-primary"></i> Modul Kontrak: Surat Keterangan Kinerja Tenaga Ahli (SURKET KINERJA TA)
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary">
                            <i class="fas fa-file-contract mr-1"></i> Penerbitan Surat Keterangan / Referensi Kinerja Tenaga Ahli
                        </h6>
                        <p class="small text-muted mb-2"><code>/admin/kontrak/surket-kinerja-ta</code></p>
                        <ol class="pl-3 small mb-0">
                            <li><strong>Akses Menu:</strong> Buka menu samping <strong>Kontrak &gt; SURKET KINERJA TA</strong>.</li>
                            <li><strong>Filter &amp; Pengurutan Data (Paket, Lingkup Jasa &amp; Nama Tenaga Ahli):</strong>
                                <ul>
                                    <li><strong>Urutan Data Otomatis:</strong> Daftar data dalam tabel secara default terurut rapi bertingkat berdasarkan: <strong>1. Paket Pekerjaan</strong>, kemudian <strong>2. Lingkup Jasa</strong> (Fisik / Manajemen Konstruksi), lalu <strong>3. Nama Tenaga Ahli</strong> secara alfabetis (A-Z).</li>
                                    <li><strong>Filter Paket:</strong> Menyaring berdasarkan paket pekerjaan yang dipilih (misal: <em>Riau 2</em>, <em>Riau 3</em>, dst.).</li>
                                    <li><strong>Filter Lingkup Jasa:</strong> Menyaring berdasarkan lingkup penugasan (<em>Manajemen Konstruksi</em>, <em>Supervisi</em>, atau <em>Fisik</em>).</li>
                                    <li><strong>Interaksi Cepat:</strong> Tabel otomatis memfilter saat opsi dropdown dipilih, atau dengan menekan tombol <strong>"Terapkan"</strong>. Untuk mengembalikan ke seluruh data, klik tombol <strong>"Reset"</strong> atau tombol <strong>"Hapus Filter"</strong> pada notifikasi filter aktif.</li>
                                </ul>
                            </li>
                            <li><strong>Export PDF Sekaligus (Konsolidasi Sesuai Filter):</strong>
                                <ul>
                                    <li>Pengguna dapat mengunduh seluruh berkas surat keterangan yang sedang ditampilkan sekaligus melalui tombol merah <strong>"Export Semua PDF"</strong> di header atas atau <strong>"Cetak Hasil Filter"</strong> pada banner filter aktif.</li>
                                    <li>Sistem menyatukan seluruh berkas ke dalam 1 dokumen PDF konsolidasi di mana setiap surat keterangan tetap tampil presisi dalam <strong>tepat 1 halaman per lembar</strong>.</li>
                                </ul>
                            </li>
                            <li><strong>Buat Dokumen Baru:</strong> Klik tombol biru <strong>"Buat Surket Kinerja TA Baru"</strong> yang terletak di <strong>pojok kanan atas</strong> halaman.</li>
                            <li><strong>Bagian 1 - Identitas Tenaga Ahli &amp; Badan Usaha:</strong>
                                <ul>
                                    <li>Isi <strong>Nama Tenaga Ahli</strong> lengkap beserta gelar akademis/profesi.</li>
                                    <li>Isi <strong>Jabatan dalam Pekerjaan</strong> (contoh: <em>Ahli Struktur</em>, <em>Team Leader</em>, <em>Tenaga Pendukung</em>).</li>
                                    <li>Isi <strong>Nama Badan Usaha</strong> konsultan penyedia jasa (PT/CV).</li>
                                    <li>Isi <strong>Alamat Badan Usaha</strong> secara lengkap.</li>
                                </ul>
                            </li>
                            <li><strong>Bagian 2 - Nomor Surat, Kop Surat &amp; Pejabat Penandatangan (PPK):</strong>
                                <ul>
                                    <li><strong>Kop Surat Resmi:</strong> Dapat dipilih dari master Kop Surat instansi, secara default otomatis memilih kop surat yang berstatus aktif. Kop ini akan diterapkan baik pada pratinjau, cetak PDF, maupun unduhan Word (.docx).</li>
                                    <li><strong>Nomor Surat Fleksibel (Opsional):</strong> Nomor Surat bersifat fleksibel dan dapat diisi sesuai agenda penomoran resmi kantor. Bila nomor surat dikosongkan, dokumen cetak PDF maupun unduh Word (.docx) akan tercetak bersih rapi (<code>Nomor: </code>) tanpa deretan titik-titik placeholder sehingga dokumen resmi siap dibubuhi cap basah atau nomor register manual oleh sekretariat TU.</li>
                                    <li>Pihak Penandatangan (PPK) otomatis ter-default atas nama <strong>Nurhidayat Nugroho, S.Ars (NIP. 199012212018021001)</strong> dengan Jabatan resmi <em>"Pejabat Penanda Tangan Kontrak Pelaksanaan Prasarana Strategis, Satuan Kerja Pelaksanaan Prasarana Strategis Riau"</em>, serta pada bagian blok tanda tangan tercetak rapi: <em>"PPK Pelaksanaan Prasarana Strategis"</em> (baris pertama) dan <em>"Satuan Kerja Pelaksanaan Prasarana Strategis Riau"</em> (baris kedua).</li>
                                </ul>
                            </li>
                            <li><strong>Bagian 3 - Paket Pekerjaan &amp; Penugasan Kontrak:</strong>
                                <ul>
                                    <li>Pilih dari dropdown <strong>Master Paket</strong> untuk pengisian cepat otomatis nama paket, atau pilih <em>Ketik Nama Paket Manual</em> jika paket belum terdaftar.</li>
                                    <li>Pilih <strong>Lingkup Jasa</strong> melalui dropdown:
                                        <ul>
                                            <li><strong>Fisik:</strong> Sub-judul dokumen otomatis menjadi <em>"TENAGA AHLI DAN PENDUKUNG KONSTRUKSI"</em>, teks pengantar otomatis tercetak <em>"telah melaksanakan pekerjaan konstruksi dengan data sebagai berikut:"</em>, dan kalimat penutup otomatis <em>"...antara lain sebagai bukti pengalaman dalam proses pengadaan pekerjaan konstruksi."</em></li>
                                            <li><strong>Manajemen Konstruksi / Supervisi:</strong> Sub-judul dokumen otomatis menjadi <em>"TENAGA AHLI DAN PENDUKUNG KONSULTANSI KONSTRUKSI"</em>, teks pengantar otomatis tercetak <em>"telah melaksanakan pekerjaan jasa konsultansi dengan data sebagai berikut:"</em>, dan kalimat penutup otomatis <em>"...antara lain sebagai bukti pengalaman dalam proses pengadaan jasa konsultansi."</em></li>
                                        </ul>
                                    </li>
                                    <li>Isi <strong>Lokasi Pekerjaan</strong>.</li>
                                    <li>Isi <strong>Nomor Kontrak</strong> dan <strong>Tanggal Kontrak</strong> secara terpisah (format tanggal otomatis dirangkai dengan penanggalan resmi Indonesia). Pada seluruh hasil ekspor (PDF satuan, PDF bulk/semua, Word .docx) dan pratinjau modal, tanggal kontrak otomatis ditampilkan di baris baru tepat di bawah nomor kontrak tanpa kata <em>"tanggal"</em>, sehingga susunan penomoran tampak rapi, proporsional, dan tidak terpotong canggung.</li>
                                    <li>Isi <strong>Nilai Kontrak</strong> (termasuk addendum bila ada) berupa angka (format mata uang Rupiah <code>Rp X.XXX.XXX,-</code> otomatis terbentuk).</li>
                                    <li>Isi <strong>Sumber Dana</strong> (default: <em>APBN DIPA Satker Pelaksanaan Prasarana Strategis Riau</em>).</li>
                                    <li>Isi <strong>Masa Penugasan Tenaga Ahli</strong>:
                                        <ul>
                                            <li>Tentukan <strong>Dari Tanggal (Mulai)</strong> dan <strong>Hingga Tanggal (Selesai)</strong> penugasan.</li>
                                            <li>Sistem secara otomatis menghitung <strong>Total Masa Penugasan</strong> dalam jumlah hari (kalender inklusif), dan angka ini tetap dapat disesuaikan manual bila penugasan dihitung berdasarkan hari kerja.</li>
                                            <li>Format teks tercetak pada seluruh dokumen resmi (Word, PDF, Pratinjau, dan Tabel) otomatis dirangkai rapi: <code>[Tanggal Mulai] s.d. [Tanggal Selesai] ([X] Hari)</code> (contoh: <em>01 Februari 2026 s.d. 31 Juli 2026 (180 Hari)</em>).</li>
                                        </ul>
                                    </li>
                                    <li>Isi <strong>Status Pekerjaan</strong> dalam angka persen (0-100%). Jika diisi <code>100%</code> maka pada surat keterangan akan otomatis tercetak teks <strong>"Selesai"</strong> (jika di bawah 100% akan tercetak persentasenya).</li>
                                    <li><em>(Catatan: Bagian Penilaian Keseluruhan telah dihilangkan sesuai ketentuan format resmi).</em></li>
                                </ul>
                            </li>
                            <li><strong>Fitur Duplikat / Salin Data (Quick Duplicate):</strong>
                                <ul>
                                    <li>Untuk menerbitkan surat baru menggunakan data yang sudah pernah diinput sebelumnya (misal paket sama namun tenaga ahli beda, atau perpanjangan penugasan), klik tombol hijau <strong>Duplikat</strong> (<i class="fas fa-copy text-success"></i>) pada tabel data atau tombol <strong>Duplikat Data</strong> di dalam modal Pratinjau.</li>
                                    <li>Seluruh data otomatis tersalin ke form modal dan judul form berganti menjadi <em>"Duplikat Surket Kinerja TA (Data Baru)"</em>.</li>
                                    <li>Pengguna hanya perlu menyesuaikan data yang ingin diubah (misal nama tenaga ahli atau nomor surat) kemudian klik <strong>"Simpan Sebagai Data Baru"</strong>. Sistem akan menyimpannya sebagai rekaman data baru tanpa menimpa data aslinya.</li>
                                </ul>
                            </li>
                            <li><strong>Simpan Data:</strong> Klik tombol <strong>"Simpan Dokumen"</strong> (atau <strong>"Simpan Sebagai Data Baru"</strong> saat duplikasi). Sistem memvalidasi kelengkapan form dan menyimpan berkas tanpa notifikasi ganda.</li>
                            <li><strong>Unduh &amp; Cetak Dokumen Resmi (Format Pas 1 Halaman):</strong>
                                <ul>
                                    <li><i class="fas fa-file-word text-primary mr-1"></i><strong>Unduh Word (.docx):</strong> Menghasilkan berkas Word yang 100% presisi dan identik dengan template resmi Satker PPS (termasuk kop surat dinamis dari master, tabel dengan indentasi masuk ke dalam yang rapi, teks dinamis berdasarkan lingkup jasa, dan blok tanda tangan PPK). Berkas telah dioptimasi tata letak dan spasingnya sehingga <strong>pasti muat dalam tepat 1 halaman A4</strong> tanpa sisa paragraf kosong atau halaman kedua.</li>
                                    <li><i class="fas fa-file-pdf text-danger mr-1"></i><strong>Cetak PDF (.pdf):</strong> Membuka pratinjau dokumen PDF resmi beresolusi tinggi siap cetak langsung di peramban dengan kop surat yang menjaga rasio gambar asli secara presisi (aspek rasio proporsional tanpa terdistorsi atau melebar), layout tabel yang masuk ke dalam (indented), blok tanda tangan PPK yang tertata rapi rata tengah (center-aligned) dengan jarak proporsional dan elegan dari paragraf penutup, serta teks dinamis yang sesuai. Margin dan ukuran spasi telah disesuaikan agar <strong>seluruh dokumen tampil tuntas dalam 1 halaman utuh</strong>.</li>
                                    <li><i class="fas fa-eye text-info mr-1"></i><strong>Pratinjau (Preview Modal):</strong> Menampilkan ringkasan surat langsung di halaman tanpa harus mengunduh file terlebih dahulu, serta dilengkapi tombol cepat <strong>Duplikat Data</strong>, <strong>Unduh Word</strong>, dan <strong>Cetak PDF</strong>.</li>
                                </ul>
                            </li>
                        </ol>
                    </div>
                </div>

                <!-- SUB-TUTORIAL: BAST -->
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary">
                            <i class="fas fa-file-contract mr-1"></i> Penerbitan Berita Acara Serah Terima (BAST)
                        </h6>
                        <p class="small text-muted mb-2"><code>/admin/kontrak/bast</code></p>
                        <ol class="pl-3 small mb-0">
                            <li><strong>Akses Menu:</strong> Buka menu samping <strong>Kontrak &gt; BAST</strong>.</li>
                            <li><strong>Filter Data (Paket &amp; Lingkup Jasa):</strong>
                                <ul>
                                    <li>Saring daftar dokumen BAST berdasarkan paket pekerjaan yang dipilih atau lingkup jasa (<em>Manajemen Konstruksi</em>, <em>Supervisi</em>, <em>Fisik</em>, <em>Perencanaan</em>).</li>
                                    <li>Klik tombol <strong>"Terapkan"</strong> untuk memfilter, atau tombol <strong>"Reset"</strong> untuk menampilkan kembali seluruh data.</li>
                                </ul>
                            </li>
                            <li><strong>Export PDF Sekaligus (Konsolidasi Berdasarkan Filter):</strong>
                                <ul>
                                    <li>Klik tombol merah <strong>"Export Semua PDF"</strong> di bagian header atau <strong>"Cetak Hasil Filter"</strong> pada banner filter untuk mengunduh satu berkas PDF gabungan seluruh dokumen BAST yang tersaring.</li>
                                </ul>
                            </li>
                            <li><strong>Buat Dokumen BAST Baru:</strong> Klik tombol biru <strong>"Buat BAST Baru"</strong> di pojok kanan atas halaman.</li>
                            <li><strong>Bagian 1 - Identitas Dokumen &amp; Kop Surat:</strong>
                                <ul>
                                    <li>Formulir dimulai dalam kondisi bersih (kosong). Isi <strong>Judul Berita Acara</strong> (misal: <em>BERITA ACARA SERAH TERIMA I</em> atau <em>BAST AKHIR</em>), <strong>Nomor BAST</strong> resmi kantor, <strong>Tanggal BAST</strong>, dan <strong>Kota Penerbitan</strong> (misal: <em>Pekanbaru</em>). Pada seluruh dokumen resmi (PDF dan Word), tanggal otomatis diterjemahkan ke format penanggalan terbilang lengkap: <code>Pada hari ini [Hari] tanggal [Tanggal Terbilang] bulan [Bulan Terbilang] tahun [Tahun Terbilang] (DD-MM-YYYY)</code>.</li>
                                    <li>Pilih <strong>Kop Surat Resmi</strong> dari dropdown.</li>
                                </ul>
                            </li>
                            <li><strong>Bagian 2 - Paket Pekerjaan &amp; Lingkup Jasa:</strong>
                                <ul>
                                    <li>Formulir dimulai dalam kondisi kosong. Anda dapat menginput nama paket, memilih <strong>Lingkup Jasa</strong> (<em>Manajemen Konstruksi</em>, <em>Supervisi</em>, <em>Fisik</em>, <em>Perencanaan</em>), dan sub-judul jenis pekerjaan secara manual, atau memilih paket dari dropdown <strong>Preset Paket</strong> untuk auto-fill instan dari data SIMAK.</li>
                                </ul>
                            </li>
                            <li><strong>Bagian 3 - PIHAK PERTAMA (PPK):</strong>
                                <ul>
                                    <li>Otomatis ter-default atas nama <strong>Nurhidayat Nugroho, S.Ars (NIP. 199012212018021001)</strong> beserta jabatan resmi dan alamat satker.</li>
                                </ul>
                            </li>
                            <li><strong>Bagian 4 - PIHAK KEDUA (Penyedia Jasa / Rekanan):</strong>
                                <ul>
                                    <li>Formulir dimulai dalam kondisi kosong. Isi Nama Badan Usaha / KSO, Nama Direktur / Wakil Penandatangan, <strong>Jabatan Penyedia</strong> (misal: <em>Direktur</em>, <em>Direktur Utama</em>, <em>Kuasa KSO</em>), dan Alamat penyedia.</li>
                                </ul>
                            </li>
                            <li><strong>Bagian 5 - Dasar Pelaksanaan:</strong>
                                <ul>
                                    <li>Dimulai dalam kondisi kosong bersih. Nomor dan tanggal Kontrak, SPMK, serta Addendum Kontrak dapat ditambahkan secara fleksibel melalui tombol <strong>"+ Tambah Dasar"</strong>.</li>
                                </ul>
                            </li>
                            <li><strong>Bagian 6 - Pasal 1 (Rincian Hasil Pekerjaan):</strong>
                                <ul>
                                    <li>Tabel rincian barang/laporan bersifat dinamis (tambah baris / hapus baris).</li>
                                    <li>Tersedia tombol kilat <strong>"Muat Preset Standar MK (6 Item)"</strong> untuk langsung mengisi 6 butir laporan standar (Laporan Mingguan, Bulanan, Akhir Pengawasan, Khusus Profil, Khusus SLF, dan SSD Eksternal) sesuai dokumen acuan resmi.</li>
                                </ul>
                            </li>
                            <li><strong>Bagian 7 - Pasal 2 &amp; 3 (Hasil Pemeriksaan &amp; Pembayaran):</strong>
                                <ul>
                                    <li>Pilih status pemeriksaan (<em>telah sesuai</em> / <em>belum sepenuhnya sesuai</em>).</li>
                                    <li>Tentukan persentase pembayaran yang dapat diproses (default: <em>100%</em>).</li>
                                </ul>
                            </li>
                            <li><strong>Fitur Duplikat BAST:</strong> Klik tombol hijau <i class="fas fa-copy text-success"></i> untuk menyalin seluruh isi BAST menjadi dokumen baru secara instan.</li>
                            <li><strong>Unduh Word (.docx) &amp; Cetak PDF (.pdf):</strong>
                                <ul>
                                    <li><i class="fas fa-file-word text-primary mr-1"></i><strong>Unduh Word (.docx):</strong> Dokumen Word presisi hasil generate dari template resmi Satker. Paragraf <em>"PARA PIHAK menyatakan sepakat sebagai berikut:"</em> otomatis dimulai pada halaman baru (Halaman 2), dan blok tanda tangan dua belah pihak diformat sejajar horizontal sempurna dengan spasi tanda tangan yang proporsional.</li>
                                    <li><i class="fas fa-file-pdf text-danger mr-1"></i><strong>Cetak PDF (.pdf):</strong> Dokumen PDF resmi siap cetak dan pratinjau browser dengan struktur 2 halaman standar dokumen negara, kop surat resmi, pemisah halaman otomatis sebelum kesepakatan, dan blok tanda tangan PIHAK KEDUA serta PIHAK PERTAMA yang simetris dan rapi.</li>
                                </ul>
                            </li>
                            <li><strong>Master Data BAST via Seeder (Database Seeder):</strong>
                                <ul>
                                    <li>Tersedia seeder resmi <code>BastSeeder</code> yang menginput otomatis 18 dokumen BAST lengkap hasil ekstraksi dokumen kontrak asli Satker PPS Riau: <strong>9 Paket Fisik (Riau 1 s/d 9)</strong>, <strong>8 Paket Manajemen Konstruksi (Riau 2 s/d 9)</strong>, dan <strong>1 Paket Supervisi (Riau 1)</strong>.</li>
                                    <li>Perintah eksekusi seeder di terminal: <code>php spark db:seed BastSeeder</code>. Seeder bersifat idempoten (aman dijalankan berkali-kali tanpa menghasilkan data ganda).</li>
                                </ul>
                            </li>
                        </ol>
                    </div>
                </div>

                <!-- SUB-TUTORIAL: KONTRAK KI -->
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary">
                            <i class="fas fa-file-invoice mr-1"></i> Pengelolaan Kontrak KI (Konsultan Individual) &amp; Fitur Edit Data
                        </h6>
                        <p class="small text-muted mb-2"><code>/admin/kontrak/ki/{paket_id}</code></p>
                        <ol class="pl-3 small mb-0">
                            <li><strong>Akses Menu:</strong> Buka menu samping <strong>Kontrak &gt; Paket</strong> (<code>/admin/kontrak/paket</code>), lalu pada paket pekerjaan yang diinginkan klik tombol hijau <strong>DETAIL</strong> untuk masuk ke daftar kontrak KI paket tersebut (<code>/admin/kontrak/ki/{id}</code>).</li>
                            <li><strong>Pengaturan Syarat Umum SPK &amp; Tim Teknis PPK (BAPHP) per Paket:</strong>
                                <ul>
                                    <li>Pada halaman <code>/admin/kontrak/paket</code>, klik tombol kuning <strong>UPDATE</strong> di kolom <strong>SYARAT UMUM (SPK)</strong> untuk membuka modal pengaturan paket.</li>
                                    <li><strong>Tab Laporan, Produk, dan Tugas (Per Jabatan):</strong> Pilih <em>Jabatan</em> terlebih dahulu lalu isi/perbarui syarat umum SPK lengkap dengan preview otomatis.</li>
                                    <li><strong>Tab Tim Teknis PPK (BAPHP):</strong> Berlaku untuk <strong>seluruh personil dalam satu paket</strong> (tidak perlu memilih Jabatan). Tersedia 3 baris input <strong>Nama</strong> &amp; <strong>Jabatan</strong> (default jabatan: <em>Tim Pengawas Swakelola</em>) secara default serta tombol <strong>+ Tambah Tim Teknis PPK</strong> / hapus baris secara dinamis. Data yang disimpan otomatis tampil pada tabel penandatangan dokumen <strong>BAPHP</strong> di bawah Pejabat Penandatangan Kontrak.</li>
                                    <li><strong>Tab Uraian Pekerjaan (BAPHP):</strong> Berlaku untuk <strong>seluruh personil dalam satu paket</strong> (tidak perlu memilih Jabatan). Digunakan untuk menginput, menambah, mengubah, atau menghapus daftar uraian pekerjaan yang otomatis tampil bernomor urut (<code>1, 2, 3, dst.</code>) pada tabel Hasil Pemeriksaan dokumen <strong>BAPHP</strong>.</li>
                                </ul>
                            </li>
                            <li><strong>Pengaturan Tampilan Kolom:</strong>
                                <ul>
                                    <li>Klik tombol <strong>"Tampilan Utama"</strong> untuk menyaring tabel agar hanya menampilkan informasi inti (Nomor Kontrak, Tanggal, Personil, NIK/NPWP, Jabatan, DIPA).</li>
                                    <li>Klik tombol <strong>"Show All"</strong> untuk membuka seluruh kolom detail kontrak (hingga 38 kolom komprehensif).</li>
                                </ul>
                            </li>
                            <li><strong>Fitur Edit Data KI (Tabel Kolom ACTION):</strong>
                                <ul>
                                    <li>Pada kolom <strong>ACTION</strong> di setiap baris kontrak KI, klik tombol kuning <strong><i class="fas fa-edit mr-1"></i> Edit</strong>.</li>
                                    <li>Modal interaktif <strong>Edit Data KI</strong> akan terbuka dengan judul berlabel nomor kontrak yang sedang diedit dan tombol simpan berubah menjadi <strong>"Simpan Perubahan"</strong>.</li>
                                    <li>Seluruh data kontrak terisi otomatis ke dalam 5 tab formulir:
                                        <ul>
                                            <li><strong>Tab Utama &amp; Personil:</strong> Nomor &amp; Tanggal Kontrak, Kode Personil, Nama Personil, Jabatan, Durasi Pelaksanaan, Tanggal Awal &amp; Akhir, Nama Pekerjaan, dan Kategori.</li>
                                            <li><strong>Tab DIPA &amp; Anggaran:</strong> Nomor &amp; Tanggal DIPA, Mata Anggaran, Tahun Anggaran, Total Penawaran, Nominal Kontrak, Nominal HPS, dan Jenis Pembayaran.</li>
                                            <li><strong>Tab Dokumen Pengadaan &amp; Kontrak:</strong> Nomor &amp; Tanggal Undangan, Berita Acara Pengadaan, Surat Penawaran, Nomor Undangan, SPPBJ, SPMK, BAPHP, Surat Permohonan, dan BAST.</li>
                                            <li><strong>Tab Pejabat PPK &amp; SK:</strong> Pejabat PPK, NIP, Kedudukan, Nomor &amp; Tanggal SK Menteri, serta Nomor Perubahan SK.</li>
                                            <li><strong>Tab Data Diri, Bank &amp; Kontak:</strong> NIK, NPWP, Alamat, Pendidikan, Sertifikat, Nama Bank, Nomor Rekening, Atas Nama, Bank Pembayaran, Nomor Telepon, dan Email KI.</li>
                                        </ul>
                                    </li>
                                    <li>Sesuaikan kolom yang ingin diperbarui lalu klik tombol <strong>"Simpan Perubahan"</strong>. Sistem akan memvalidasi bahwa <em>Nomor Kontrak</em> dan <em>Nama Personil</em> terisi — jika kosong, modal akan berpindah ke tab yang bermasalah dan menampilkan peringatan. Jika valid, muncul animasi <em>loading</em> dan data disimpan ke database; notifikasi sukses akan tampil setelah halaman diperbarui.</li>
                                </ul>
                            </li>
                            <li><strong>Fitur Tambah Data &amp; Import Excel:</strong>
                                <ul>
                                    <li>Klik tombol <strong>"Tambah Data"</strong> di header untuk menambahkan personil kontrak KI baru dengan formulir modal 5 tab yang sama.</li>
                                    <li>Klik tombol <strong>"Import Excel"</strong> untuk mengunggah file spreadsheet (.xlsx/.xls) massal setelah mengunduh template format baku melalui tautan <strong>"Download Format (XLSX)"</strong>.</li>
                                </ul>
                            </li>
                            <li><strong>Export Dokumen Kontrak KI (Satuan &amp; Batch):</strong>
                                <ul>
                                    <li><strong>Export Dokumen Satuan (PDF, Word, Excel):</strong> Pada kolom <strong>ACTION</strong> di tabel kontrak, klik dropdown hijau <strong>Export</strong>. Menu terbagi rapi menjadi 3 kelompok format:
                                        <ul>
                                            <li><strong>Bagian PDF:</strong> Mengunduh dokumen resmi format PDF (Penawaran, Pakta Integritas, Kualifikasi, Kesediaan, SPBBJ, BAPHP, BAST, SPMK, SPK). Khusus dokumen <strong>BAPHP</strong> hanya mencantumkan dasar SPK/Kontrak (poin 1), menggunakan tanggal pemeriksaan berbasis <code>tanggal_akhir</code> (sama dengan BAST, tanpa dikurangi 1 hari), memuat nama pekerjaan berstandar resmi <em>Konsultan Individual {Jabatan}, Pekerjaan {nama paket}</em>, sistem pembayaran otomatis <em>Lumsum</em>, redaksi kalimat baku tata naskah dinas (penelitian dan pemeriksaan bersama PPK, Tim Pengawas/Teknis, dan Penyedia Jasa, serta penegasan bahwa pekerjaan telah selesai dilaksanakan), dilengkapi tata letak adaptif proporsional yang mengisi 1 halaman penuh hingga batas bawah (tinggi kotak tanda tangan, spasi baris, dan margin menyesuaikan jumlah penandatangan secara cerdas agar nyaman ditandatangani dan dipastikan tetap 1 halaman tanpa tumpah ke halaman 2), serta otomatis mengisi daftar penandatangan Tim Teknis PPK dari pengaturan paket; sedangkan dokumen <strong>BAST</strong> otomatis menggunakan format tanggal terbilang lengkap berbasis <code>tanggal_akhir</code> yang sama (tanpa dikurangi 1 hari, mis. <em>Senin, tanggal Sepuluh bulan November tahun Dua Ribu Dua Puluh Lima (10-11-2025)</em>), penomoran otomatis berformat <code>{NoUrut}/BAST/{KodePaket}/PPK/PPS-RIAU/{Tahun}</code> apabila kolom <code>nomor_bast</code> kosong, dan menampilkan nama paket pada baris <em>Jabatan</em> PIHAK KEDUA (mis. <em>Team Leader {Nama Paket}</em>).</li>
                                            <li><strong>Bagian Word (.doc):</strong> Mengunduh dokumen yang sama dalam format Microsoft Word (.doc / MHTML multipart self-contained) yang dapat langsung diedit di aplikasi Word, lengkap dengan gambar kop surat embedded yang jernih, margin halaman A4 presisi, spasi paragraf teratur, tabel borderless, dan posisi tanda tangan yang rapi sesuai tampilan PDF asli.</li>
                                            <li><strong>Bagian Excel:</strong> Mengunduh berkas tabel kalkulasi dalam format Excel .xlsx (BOQ dan Evaluasi).</li>
                                        </ul>
                                    </li>
                                    <li><strong>Export Batch (Kolektif Seluruh / Pilihan Anggota):</strong> Klik tombol hijau <strong><i class="fas fa-file-archive mr-1"></i> Export Batch</strong> di bilah atas halaman untuk membuka dialog pengunduhan massal terintegrasi:
                                        <ul>
                                            <li><strong>Pilihan Dokumen:</strong> Centang dokumen yang diinginkan dari 11 tipe dokumen resmi (dilengkapi tombol jalan pintas <em>Pilih Semua</em> dan <em>Kosongkan</em>).</li>
                                            <li><strong>Pilihan Anggota:</strong> Pilih opsi <em>"Semua Anggota"</em> untuk mengekspor seluruh personil di paket tersebut, atau beralih ke <em>"Pilih Anggota Tertentu"</em> untuk mencentang nama personil secara spesifik.</li>
                                            <li><strong>Pilihan Format Dokumen:</strong> Tersedia opsi radio untuk memilih format berkas berupa <strong>PDF (.pdf)</strong>, <strong>Word (.doc)</strong>, atau <strong>Keduanya (PDF &amp; Word)</strong>. Berkas BOQ dan Evaluasi otomatis tetap diekspor sebagai Excel (.xlsx).</li>
                                            <li><strong>Pilihan Halaman Dokumen (Semua Halaman vs Halaman Tertentu):</strong>
                                                <ul class="mt-1">
                                                    <li><em>Semua Halaman (Lengkap):</em> Mengekspor seluruh lembar dokumen secara utuh.</li>
                                                    <li><em>Halaman Tertentu Saja:</em> Mengunduh lembar dokumen spesifik yang diinginkan (baik dalam format PDF via FPDI maupun Word via section-split). Tersedia tombol jalan pintas preset khusus dokumen SPK seperti <strong>Halaman 3 Saja (Lembar Tanda Tangan SPK &amp; Sumber Dana)</strong>, <strong>Halaman 1–3 (SPK Inti: Cover s/d Tanda Tangan tanpa SSUK)</strong>, <strong>Halaman 1 (Cover Saja)</strong>, atau rentang kustom (contoh: <code>3</code> atau <code>1-3</code>). Nama berkas otomatis diberi tanda pengenal (contoh: <code>SPK_Hal3_[Nama].pdf</code>).</li>
                                                </ul>
                                            </li>
                                            <li><strong>Bentuk Hasil Berkas (Arsip ZIP vs 1 File Saja Siap Cetak):</strong>
                                                <ul class="mt-1">
                                                    <li><em>Arsip ZIP (File Terpisah per Dokumen / Personil):</em> Berkas disimpan terpisah-pisah dan dapat dikelompokkan ke dalam folder per personil di dalam satu file ZIP (misal: <code>[Nama Personil]/PENAWARAN_[Nama].doc</code>).</li>
                                                    <li><em>Simpan / Gabung Menjadi 1 File Saja Siap Cetak (Single File):</em> Seluruh berkas dokumen untuk personil yang dipilih otomatis digabungkan secara berurutan menjadi <strong>1 file dokumen tunggal</strong> (PDF via FPDI atau Word .doc via MHTML). Sangat praktis untuk kebutuhan cetak massal (misalnya: mencetak lembar Halaman 3 Tanda Tangan SPK untuk 10 personil langsung dalam 1 file PDF 10 halaman siap cetak tanpa harus ekstrak ZIP satu per satu).</li>
                                                </ul>
                                            </li>
                                            <li>Seluruh berkas diproses secara instan dan aman, serta file sementara di server langsung dibersihkan otomatis.</li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li><strong>Otorisasi Hak Akses (menu_akses):</strong> Fitur Tambah, Edit, Import, dan Export diproteksi secara dinamis mengikuti matriks hak akses peran pengguna (<code>FiturAdd</code>, <code>FiturEdit</code>, <code>FiturImport</code>, <code>FiturExport</code>) pada menu Paket Kontrak.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- MODUL KOMPU (KOMUNIKASI PUBLIK) -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,editor,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-bullhorn mr-2"></i> Modul KOMPU: Media Sosial Satker, Kredensial &amp; Otorisasi Pengguna
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Modul KOMPU (Komunikasi Publik) dirancang khusus untuk mengelola seluruh aset akun media sosial dan platform publikasi resmi Satker Prasarana Strategis Provinsi Riau secara terpusat, aman, dan akuntabel.
                </p>

                <h6 class="font-weight-bold text-dark mt-3"><i class="fas fa-hashtag text-info mr-1"></i> 1. Submenu: Media Sosial Satker</h6>
                <ol class="text-secondary pl-3">
                    <li><strong>Melihat Daftar Akun:</strong> Seluruh media sosial resmi Satker (Instagram, Threads, TikTok, X/Twitter, Facebook, YouTube, dan Email Satker) ditampilkan lengkap dengan username, email login, metode akses, tautan profil, dan keterangan.</li>
                    <li><strong>Fitur Salin Cepat:</strong> Klik pada label username atau email login untuk langsung menyalin ke clipboard tanpa perlu seleksi manual.</li>
                    <li><strong>Pengamanan Password Kredensial:</strong>
                        <ul>
                            <li>Password seluruh akun dirahasiakan (hidden/masked sebagai <code>••••••••</code>) di halaman antarmuka demi mencegah kebocoran visual.</li>
                            <li>Untuk mengetahui password, pegawai yang sedang login cukup menekan tombol <strong>"Kirim ke Email"</strong>.</li>
                            <li>Sistem secara otomatis mendeteksi alamat email kedinasan pegawai yang sedang login (berdasarkan NIP / Nama di data master kepegawaian).</li>
                            <li>Jika email belum terdaftar di profil pegawai, sistem akan memberi informasi jelas agar pegawai melengkapi profilnya terlebih dahulu.</li>
                            <li>Jika pengiriman berhasil, sistem memberikan notifikasi sukses dan mengirimkan format kredensial resmi ke kotak masuk email.</li>
                            <li>Jika pengiriman gagal (misal kendala jaringan/server SMTP), sistem akan menampilkan pesan peringatan kegagalan secara transparan tanpa notifikasi ganda.</li>
                        </ul>
                    </li>
                    <li><strong>Kelola Data Akun (Add/Edit/Delete):</strong> Pengguna dengan hak akses yang diizinkan dapat menambah akun publikasi baru, memperbarui tautan profil, atau mengubah data login melalui modal form.</li>
                    <li><strong>Ekspor Data:</strong> Daftar akun dapat diunduh dalam format CSV dengan password tetap dirahasiakan (masked).</li>
                </ol>

                <h6 class="font-weight-bold text-dark mt-3"><i class="fas fa-envelope-open-text text-warning mr-1"></i> 2. Submenu: Log Pengiriman Kredensial</h6>
                <ol class="text-secondary pl-3">
                    <li><strong>Audit Trail Otomatis:</strong> Setiap ada pegawai yang meminta password akun medsos, sistem mencatat waktu permintaan, nama platform, nama &amp; NIP pegawai, email tujuan, status (Sukses / Gagal), keterangan respon server, dan alamat IP.</li>
                    <li><strong>Filter &amp; Monitoring:</strong> Petugas dapat menyaring riwayat berdasarkan status keberhasilan atau mencari berdasarkan nama/NIP pegawai.</li>
                    <li><strong>Ekspor Log:</strong> Rekaman audit log dapat diekspor ke berkas CSV sebagai bukti akuntabilitas pemanfaatan akun resmi instansi.</li>
                </ol>

                <h6 class="font-weight-bold text-dark mt-3"><i class="fas fa-user-shield text-danger mr-1"></i> 3. Submenu: Pengaturan (Eksklusif Super Administrator)</h6>
                <ol class="text-secondary pl-3">
                    <li><strong>Akses Terproteksi Khusus:</strong> Submenu ini hanya dapat dilihat dan diakses oleh pengguna dengan role <strong>Super Administrator</strong>. Pengguna lain akan otomatis dialihkan jika mencoba mengakses URL ini.</li>
                    <li><strong>Otorisasi Pengguna Spesifik:</strong> Super Administrator dapat menentukan secara spesifik pegawai mana saja yang diizinkan mengakses menu KOMPU serta memberikan izin khusus untuk melihat seluruh log audit trail.</li>
                    <li><strong>Matriks Hak Akses Role (menu_akses):</strong> Super Administrator dapat mengatur hak akses fitur (View, Add, Edit, Delete, Export) untuk masing-masing role pengguna secara dinamis dan tersimpan di database <code>menu_akses</code>.</li>
                    <li><strong>Server Email &amp; Uji Coba:</strong> Menyediakan pemantauan konfigurasi SMTP dan fitur uji coba pengiriman email langsung untuk memastikan fungsi pengiriman password selalu siap digunakan.</li>
                </ol>
            </div>
        </div>

        <!-- MODUL DOKUMENTASI: KEGIATAN (KEGIATAN LAPANGAN, RAPAT INTERNAL, RAPAT EXTERNAL & KATEGORI KUSTOM) -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,editor,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-images mr-2"></i> Modul Dokumentasi: Pengelolaan Dokumentasi Kegiatan Satker
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary"><i class="fas fa-folder-open mr-1"></i> Alur Kerja &amp; Fitur Unggulan Modul Kegiatan</h6>
                        <p class="small text-muted mb-2"><code>/admin/dokumentasi/kegiatan-lapangan</code> (Alias: <code>/admin/dokumentasi/kegiatan</code>)</p>
                        <ol class="pl-3 small mb-0 text-secondary">
                            <li><strong>Pembaruan Nama Menu &amp; Standarisasi Cakupan:</strong>
                                Menu yang sebelumnya bernama <em>Kegiatan Lapangan</em> kini diperluas dan distandarisasi menjadi <strong>Kegiatan</strong> saja untuk menampung seluruh dokumentasi visual satuan kerja, baik dokumentasi kegiatan fisik lapangan, rapat internal koordinasi, rapat dinas external bersama stakeholder/kementerian/pemda, maupun kegiatan kedinasan lainnya.
                            </li>
                            <li><strong>Fitur Kategori Dinamis &amp; Input Manual:</strong>
                                <ul>
                                    <li><strong>Opsi Default:</strong> Tersedia pilihan instan seperti <code>Kegiatan Lapangan</code>, <code>Rapat Internal</code>, dan <code>Rapat External</code>.</li>
                                    <li><strong>Input Manual via Select2 Tags:</strong> Pengguna dapat mengetikkan nama kategori baru secara langsung pada kotak pilihan pilihan lalu menekan tombol <strong>Enter</strong>. Kategori baru akan langsung terpilih.</li>
                                    <li><strong>Mode Input Teks Bebas:</strong> Disediakan tombol <code>Input Manual</code> untuk beralih ke kotak input teks biasa bagi pengguna yang lebih menyukai pengetikan langsung, dan dapat beralih kembali ke mode dropdown kapan saja.</li>
                                    <li><strong>Kategori Tersimpan Otomatis:</strong> Setiap kategori baru yang tersimpan akan otomatis muncul pada opsi dropdown dan filter pencarian berikutnya.</li>
                                </ul>
                            </li>
                            <li><strong>Antarmuka Dialog Modal Interaktif &amp; Kompresi Sisi Klien:</strong>
                                Penambahan dan pengubahan kegiatan kini dilakukan langsung menggunakan dialog modal terpadu tanpa perlu berpindah halaman (tanpa reload halaman). Dialog modal dirancang responsif dan dapat di-scroll lancar (<em>scrollable modal</em> dengan header dan tombol simpan footer yang tetap tersemat / <em>sticky</em>) meskipun kegiatan memiliki puluhan hingga ratusan foto dokumentasi. Didukung kompresi otomatis foto di sisi browser pengguna (default 30% untuk efisiensi penyimpanan &amp; kecepatan transmisi data) dengan fitur <em>Drag &amp; Drop</em> hingga 200 foto. Pada mode ubah, pengguna dapat melihat daftar foto tersimpan dan menghapus foto lama satuan secara langsung via AJAX.
                            </li>
                            <li><strong>Thumbnail Foto Interaktif Sekali Klik:</strong>
                                Foto kegiatan pada tabel dapat langsung diklik untuk membuka modal galeri foto resolusi penuh (tanpa tombol teks 'Lihat' yang memakan ruang), disertai lencana jumlah foto yang rapi dan informatif di bawah foto (contoh: <code><i class="fas fa-camera"></i> 5 foto</code>).
                            </li>
                            <li><strong>Pemisahan Kolom "Bagikan &amp; Unduh" dari Kolom "Aksi":</strong>
                                Tabel kegiatan memisahkan aksi publikasi dokumentasi dari aksi pengelolaan rekaman internal untuk tata letak yang lebih terorganisir:
                                <ul>
                                    <li><strong>Kolom Bagikan &amp; Unduh:</strong> Memuat tombol Bagikan Galeri Permanen (<code>fas fa-share-alt</code>), Buka Galeri Publik di Tab Baru jika tautan aktif (<code>fas fa-external-link-alt</code>), dan Unduh Seluruh Foto dalam format ZIP (<code>fas fa-file-archive</code>).</li>
                                    <li><strong>Kolom Aksi:</strong> Khusus diperuntukkan bagi pengelolaan record data dengan warna kontras tinggi: tombol <strong>Ubah</strong> kuning solid terang (<code>btn-warning text-dark</code>) yang sangat jelas terlihat di atas latar tabel, serta tombol <strong>Hapus</strong> merah tegas (<code>btn-danger</code>) dengan konfirmasi SweetAlert2.</li>
                                </ul>
                            </li>
                            <li><strong>Tautan Berbagi Galeri Foto Publik Permanen:</strong>
                                Fitur bagikan galeri foto kini dibuat <strong>permanen</strong> secara default tanpa batas waktu masa berlaku / kedaluwarsa. Dilengkapi kemudahan tombol salin link cepat, pratinjau format pesan resmi WhatsApp terstruktur sekali klik (acara, tanggal, link galeri), tombol akses langsung di tab baru, serta opsi nonaktifkan tautan kapan saja jika sewaktu-waktu ingin dicabut.
                            </li>
                            <li><strong>Unduh Arsip ZIP Sekali Klik:</strong>
                                Seluruh foto kegiatan dapat diunduh sekaligus dalam format arsip <code>.zip</code> terstruktur dan bersih.
                            </li>
                            <li><strong>Proteksi Otorisasi Hak Akses (menu_akses):</strong>
                                Mengikuti aturan matriks hak akses pada tabel <code>menu_akses</code> (Rule #4): tombol <em>Tambah Kegiatan</em> diproteksi oleh <code>FiturAdd</code>, aksi <em>Ubah</em> oleh <code>FiturEdit</code>, aksi <em>Hapus</em> oleh <code>FiturDelete</code>, dan aksi <em>Download ZIP</em> oleh <code>FiturExport</code>.
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODUL DOKUMENTASI: WATERMARK FOTO MULTI-FORMAT ALA TIMEMARK -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,editor,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-stamp mr-2"></i> Modul Dokumentasi: Watermark Foto Multi-Format Ala TimeMark
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary"><i class="fas fa-camera mr-1"></i> Alur Kerja &amp; Fitur Unggulan Watermark Foto</h6>
                        <p class="small text-muted mb-2"><code>/admin/dokumentasi/watermark-foto</code></p>
                        <ol class="pl-3 small mb-0 text-secondary">
                            <li><strong>Antarmuka Studio Modern Berbasis Tab Langkah (Step Wizard):</strong>
                                <ul>
                                    <li><strong>Preview &amp; Batalkan Foto Sebelum Diproses:</strong> Setelah memilih foto/folder, seluruh berkas tampil sebagai galeri thumbnail. Klik foto untuk preview ukuran penuh (navigasi Sebelumnya/Berikutnya &amp; panah keyboard), gunakan tombol <strong>X</strong> pada kartu atau tombol <strong>Batalkan Foto Ini</strong> di modal untuk mengeluarkan foto tertentu, <strong>Batal Semua</strong> untuk mengosongkan pilihan, serta <strong>Pakai di Simulasi</strong> untuk menjadikan foto tersebut latar simulator. Memilih berkas lagi via tombol <em>Pilih Berkas Foto</em> akan menambahkan foto ke daftar (duplikat otomatis dilewati).</li>
                                    <li><strong>Langkah 1 (Foto, Format &amp; Mini Peta):</strong> Memilih salah satu dari 3 gaya template watermark (<strong>Marki</strong> sebagai default, <strong>Timemark</strong>, atau <strong>Klasik PU</strong>), mengaktifkan/menonaktifkan saklar <strong>Tampilkan Mini Peta Lokasi GPS</strong> di pojok kanan bawah, dan memilih/tarik-lepas file foto (JPG, PNG, WebP, iPhone HEIC, arsip ZIP, atau <strong>pilih satu folder langsung</strong>) tanpa perlu lagi memilih ukuran watermark secara manual.</li>
                                    <li><strong>Langkah 2 (Waktu, Lokasi &amp; Pengelompokan):</strong> Deteksi EXIF &amp; <strong>Acuan Rentang Waktu Foto (Awal–Akhir)</strong> beserta estimasi hasil real-time, <strong>Mode Urutan Jam Manual Berurutan</strong> (Geser Relatif EXIF / Interval Tetap &amp; Acak), tombol cepat offset jam (-3j, -2j, -1j, +0j, +1j, +2j, +3j, +5j, kustom), penentuan titik lokasi &amp; koordinat GPS via popup peta interaktif Leaflet atau dropdown <strong>Pilih dari Daftar Sekolah</strong> (otomatis mengisi nama sekolah, kecamatan, kabupaten, dan koordinat GPS sekolah), saklar <strong>Variasikan Koordinat GPS per Foto</strong> (menggeser acak koordinat tiap foto dalam radius <code>25–50 meter</code>, <code>10–25 meter</code>, atau <code>50–100 meter</code> dari titik acuan sehingga tiap foto tidak identik baik pada teks watermark, Mini Peta, maupun EXIF GPS), serta opsi <strong>GPS Clustering</strong>.</li>
                                    <li><strong>Langkah 3 (Logo &amp; Proses):</strong> Opsi unggah logo instansi kustom opsional (pada Marki &amp; Timemark tampilan default bersih tanpa logo dan hanya muncul jika logo kustom diunggah; pada Klasik PU otomatis memakai logo resmi Kementerian PU jika dikosongkan), tinjauan ringkasan konfigurasi sebelum memproses, serta tombol eksekusi pemrosesan watermark.</li>
                                </ul>
                            </li>
                            <li><strong>Interactive Live Preview Simulator (1:1 Sinkron dengan Hasil Render Server):</strong>
                                <ul>
                                    <li>Menyediakan simulator visual realistis di panel kanan yang diselaraskan persis dengan output engine GD server untuk seluruh template (termasuk kapsul putih Kementerian PU pada <strong>Klasik PU</strong>, garis pemisah putih pada <strong>Marki</strong>, pill jam pada <strong>Timemark</strong>, logo kustom, serta pratinjau tile <strong>Mini Peta GPS</strong> live).</li>
                                    <li>Dilengkapi <strong>Dual-View Switcher</strong> (<em>Simulasi Live</em> vs <em>Hasil Akhir</em>). Ketika pemrosesan selesai, sistem otomatis beralih menampilkan pratinjau resolusi asli atau galeri unduh ZIP.</li>
                                </ul>
                            </li>
                            <li><strong>Pilihan 3 Format Watermark &amp; Opsi Mini Peta GPS:</strong>
                                <ul>
                                    <li><strong>Gaya Marki Minimalis (Default):</strong> Format bersih tanpa kotak latar dan tanpa teks branding/verifikasi, menampilkan jam putih berukuran besar, hari &amp; tanggal (<code>DD-MM-YYYY</code>), garis horizontal putih tegas, serta baris berikon pin lokasi dan ikon peta lipat koordinat kardinal (<code>0.480029°N, 101.395764°E</code>).</li>
                                    <li><strong>Gaya Timemark Kamera (Bersih):</strong> Menampilkan kotak pill putih berisi aksen bar vertikal kuning dan jam biru tua tegas di atas blok tanggal lengkap (<code>Hari, DD Bulan YYYY</code>) dan alamat wilayah yang dibingkai garis vertikal kuning di sisi kiri (tanpa teks branding pojok kanan atas maupun kode verifikasi tepi kanan).</li>
                                    <li><strong>Gaya Klasik PU:</strong> Format resmi Kementerian PU dengan kapsul putih logo Kementerian Pekerjaan Umum di bagian atas, angka jam putih besar dengan pemisah vertikal kuning terhadap tanggal (<code>DD/MM/YYYY</code>) &amp; hari, serta pin kuning lokasi wilayah dan koordinat di bagian bawah.</li>
                                    <li><strong>Saklar Mini Peta Lokasi GPS (Pojok Kanan Bawah):</strong> Opsi tambahan pada semua template untuk menyematkan kotak thumbnail peta OpenStreetMap titik koordinat GPS lengkap dengan pin merah penanda lokasi di pojok kanan bawah foto (dilengkapi cache tile lokal cepat &amp; fallback peta vektor offline, tanpa data teknis altitude/index number).</li>
                                    <li><strong>Skala Ukuran Watermark Proporsional Otomatis (Tanpa Pilih Ukuran Manual):</strong>
                                        <ul class="mt-1">
                                            <li><strong>Terkalibrasi Langsung terhadap Standar Kamera Lapangan:</strong> Seluruh ukuran huruf jam, tanggal, ketebalan garis pemisah, ikon vektor, pill jam putih, hingga kotak Mini Peta dihitung otomatis secara linier berdasarkan sisi pendek dan orientasi (portrait/landscape) foto.</li>
                                            <li><strong>Konsisten di Semua Resolusi:</strong> Baik foto kompresi WhatsApp (<code>720x960</code>, <code>1152x1536</code>) maupun foto resolusi penuh kamera HP/DSLR (<code>3024x4032</code>, 12MP–48MP), proporsi visual watermark selalu seragam tanpa perlu mengatur Kecil/Sedang/Besar secara manual.</li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li><strong>Ekstraksi EXIF Otomatis &amp; Fleksibilitas Pengeditan Waktu Independen (Ganti Tanggal Saja / Jam Saja):</strong>
                                <ul>
                                    <li><strong>Deteksi Instan Client-Side (exifr):</strong> Menggunakan pustaka <code>exifr</code> pada peramban yang dipatch khusus agar mengenali kontainer <code>ftyp</code> iPhone modern. Metadata <em>DateTimeOriginal</em> dan <em>GPS</em> langsung dibaca dari berkas asli sebelum konversi kanvas.</li>
                                    <li><strong>Fallback Ekstraksi Server-Side Otomatis:</strong> Apabila berkas foto memiliki format unik atau peramban tidak dapat mem-parsing (misal kesalahan <em>Unknown file format</em>), sistem secara otomatis mengalihkan ekstraksi ke server melalui endpoint <code>/admin/dokumentasi/watermark-foto/extract-meta</code> yang didukung parser biner TIFF dan modul konversi server, sehingga EXIF tetap terbaca 100%.</li>
                                    <li><strong>Pengeditan Mandiri (Ganti Tanggal Saja / Jam Saja):</strong> Pengguna dapat secara independen memilih untuk:
                                        <ul class="mt-1">
                                            <li><strong>Ganti Tanggal Saja:</strong> Mengubah tanggal kegiatan (misal menyesuaikan tanggal Surat Tugas / SPT), sementara jam pemotretan asli masing-masing foto (atau seluruh berkas di dalam ZIP) tetap dipertahankan sesuai kronologi pemotretan kamera.</li>
                                            <li><strong>Ganti Jam Saja / Jam Manual Berurutan:</strong> Saat saklar <em>Gunakan Jam EXIF</em> dimatikan, sistem menampilkan <strong>Mode Urutan Jam Manual</strong> agar foto-foto dalam satu batch tidak menumpuk di jam yang sama:
                                                <ul class="mt-1">
                                                    <li><strong>Geser Relatif (Ikuti Jeda EXIF Asli — Rekomendasi):</strong> Foto paling awal dimulai dari jam manual yang diinput, lalu foto berikutnya otomatis melanjutkan sesuai selisih jeda waktu asli EXIF masing-masing (foto tanpa EXIF otomatis berlanjut berurutan).</li>
                                                    <li><strong>Berurutan dengan Interval (Tetap / Acak Natural):</strong> Mengatur jeda menit tetap (misal +2 menit/foto) atau acak natural (misal +1 s/d 3 menit/foto), ideal untuk foto tanpa metadata EXIF.</li>
                                                    <li><strong>Sama Semua (Jam Identik):</strong> Menyeragamkan seluruh foto ke satu jam yang sama.</li>
                                                </ul>
                                                Seluruh foto otomatis diurutkan kronologis berdasarkan waktu EXIF paling awal &rarr; akhir (fallback nama file A–Z), dan tanggal otomatis maju (+1 hari) apabila urutan jam melewati tengah malam (00:00).
                                            </li>
                                            <li><strong>Acuan Rentang Waktu Foto (Awal &amp; Akhir):</strong> Saat foto/folder/ZIP dipilih, sistem memindai metadata waktu seluruh foto dan menampilkan jam paling awal, jam paling akhir, jumlah EXIF, durasi rentang, serta <strong>Estimasi Hasil</strong> secara live sebelum diproses.</li>
                                            <li><strong>Ganti Tanggal &amp; Jam Sekaligus:</strong> Mengubah tanggal dan jam awal sekaligus secara manual dengan tetap mendukung mode berurutan di atas.</li>
                                            <li><strong>Ikuti EXIF Asli (Default):</strong> Mempertahankan tanggal dan jam pemotretan asli per foto, ditambah penyesuaian offset jika dibutuhkan.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Tombol Pemulih EXIF Mandiri:</strong> Tersedia tombol cepat pemulih tanggal asli (<strong>EXIF Tanggal</strong>), jam asli (<strong>EXIF Jam</strong>), maupun tombol <strong>"Pulihkan Waktu EXIF (Semua)"</strong>.</li>
                                    <li><strong>Tombol Penyesuaian Offset Cepat:</strong> Tersedia tombol cepat (<strong>-3j, -2j, -1j, +0j, +1j, +2j, +3j, +5j</strong>, atau offset kustom jam/menit) untuk mengoreksi zona waktu atau deviasi jam kamera.</li>
                                </ul>
                            </li>
                            <li><strong>Deteksi Koordinat GPS, Reverse Geocoding &amp; Pengeditan Lokasi:</strong>
                                <ul>
                                    <li><strong>Otomatisasi Nama Lokasi dari GPS Foto:</strong> Koordinat GPS yang terbaca dari EXIF foto langsung diproses dengan <em>Reverse Geocoding</em> (OpenStreetMap) untuk otomatis mengisi nama jalan, kelurahan, dan kota pada kolom nama lokasi.</li>
                                    <li><strong>Pengeditan Bebas:</strong> Pengguna dapat secara leluasa mengetikkan nama lokasi kustom atau mengedit koordinat GPS sesuai kebutuhan lapangan.</li>
                                    <li><strong>Pulihkan GPS EXIF:</strong> Tersedia tombol <strong>"Pulihkan GPS EXIF"</strong> untuk mengembalikan titik koordinat ke posisi GPS asli berkas foto.</li>
                                    <li><strong>Pilihan Peta Interaktif Leaflet:</strong> Pengguna dapat membuka jendela popup peta interaktif untuk menggeser pin lokasi secara visual atau memanfaatkan tombol <strong>"GPS Saya"</strong> untuk mendeteksi GPS perangkat secara langsung.</li>
                                </ul>
                            </li>
                            <li><strong>Fitur Cerdas Pengelompokan Berdasarkan Lokasi Koordinat (GPS Coordinate Clustering):</strong>
                                <ul>
                                    <li><strong>Otomatisasi Subfolder Lokasi Survei Lapangan:</strong> Untuk kegiatan survei atau inspeksi lapangan yang mencakup beberapa titik/spot pekerjaan sekaligus dalam satu hari, sistem menyediakan saklar cerdas <em>"Kelompokkan Hasil Berdasarkan Lokasi Koordinat (GPS Clustering)"</em> pada Langkah 2.</li>
                                    <li><strong>Algoritma Jarak Spasial Haversine:</strong> Sistem menghitung selisih jarak geografis antar foto secara presisi menggunakan formula trigonometri bola bumi (<em>Haversine Great-Circle Distance</em>) berdasarkan koordinat GPS EXIF asli masing-masing berkas foto.</li>
                                    <li><strong>Pilihan Radius Toleransi Fleksibel:</strong> Pengguna dapat memilih radius toleransi pengelompokan yang paling sesuai dengan karakteristik survei:
                                        <ul class="mt-1">
                                            <li><strong>50 Meter:</strong> Titik akurat / spot yang sama (misal STA jalan yang berdekatan atau satu bangunan gedung).</li>
                                            <li><strong>100 Meter (Rekomendasi Standar):</strong> Area kerja lapangan / lingkungan survei langsung.</li>
                                            <li><strong>250 Meter:</strong> Kawasan pekerjaan / segmen proyek infrastruktur permukiman.</li>
                                            <li><strong>500 Meter:</strong> Zona proyek / satu blok perumahan atau kawasan terpadu.</li>
                                            <li><strong>1.000 Meter (1 Km):</strong> Radius kelurahan / desa untuk survei makro kewilayahan.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Format Hierarki Pengelompokan Folder Fleksibel (4 Mode Opsi):</strong> Pengguna dapat memilih sendiri struktur susunan subfolder pengelompokan yang paling sesuai dengan kebutuhan laporan survei:
                                        <ul class="mt-1">
                                            <li><strong>Kabupaten &rsaquo; Kecamatan &rsaquo; Kelurahan / Desa (3 Tingkat - Sangat Detail):</strong> Struktur subfolder <code>Kabupaten_{Nama}/Kecamatan_{Nama}/Desa_{Nama}/</code>. Sangat cocok untuk survei permukiman, sanitasi, PKT/IBM, bedah rumah, atau sensus per desa. Jika nama desa tidak tercatat pada titik koordinat, sistem secara otomatis menerapkan <em>smart fallback</em> ke wilayah sekitar.</li>
                                            <li><strong>Kabupaten &rsaquo; Kecamatan (2 Tingkat - Standar Rekomendasi):</strong> Struktur subfolder <code>Kabupaten_{Nama}/Kecamatan_{Nama}/</code>. Format paling stabil, ringkas, dan super cepat (~0.01 ms) karena didukung basis data spasial offline Provinsi Riau.</li>
                                            <li><strong>Kabupaten &rsaquo; Kecamatan &rsaquo; Spot Radius GPS (3 Tingkat - Berdasarkan STA / Titik):</strong> Struktur subfolder <code>Kabupaten_{Nama}/Kecamatan_{Nama}/Spot_{NN}_{Lat}_{Lng}/</code>. Mengelompokkan foto-foto survei yang berdekatan dalam toleransi radius meter (misal 100m) di dalam kecamatan yang sama, sangat ideal untuk proyek jalan dan jembatan dengan banyak patok STA.</li>
                                            <li><strong>Kabupaten / Kota Saja (1 Tingkat - Ringkas):</strong> Struktur subfolder <code>Kabupaten_{Nama}/</code> untuk pemilahan makro kewilayahan.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Pengelompokan Rapi pada Galeri Visual &amp; Berkas ZIP:</strong> Di panel Hasil Akhir, foto dikelompokkan dalam kartu header lokasi yang memuat nama Kabupaten/Kota, Kecamatan, Kelurahan/Desa, koordinat GPS, dan jumlah foto. Di dalam berkas arsip ZIP unduhan, seluruh foto otomatis dikemas ke dalam susunan folder wilayah tersebut tanpa perlu pemilahan manual.</li>
                                    <li><strong>Format Stempel Watermark Terstruktur (Kabupaten, Kecamatan &amp; Kelurahan Resmi):</strong> Teks stempel lokasi pada foto kini secara otomatis terstruktur menjadi baris <strong>Kabupaten / Kota</strong>, <strong>Kecamatan</strong>, dan <strong>Kelurahan / Desa</strong> resmi dari hasil reverse geocoding koordinat GPS foto asli, disertai baris angka koordinat GPS yang bersih.</li>
                                    <li><strong>Spatial Engine Terintegrasi &amp; Optimasi Kecepatan Ekstrem (Sub-Millisecond Geocoding):</strong>
                                        <ul class="mt-1">
                                            <li><strong>Dataset Spasial Offline Riau (160+ Kecamatan, 12 Kabupaten/Kota):</strong> Untuk mencegah pelambatan atau freeze akibat pembatasan koneksi internet (rate limit HTTP 429 <em>Too Many Requests</em> pada OpenStreetMap saat memproses banyak foto), sistem kini dilengkapi basis data spasial offline mandiri mencakup seluruh 12 Kabupaten/Kota dan 160+ Kecamatan di Provinsi Riau.</li>
                                            <li><strong>Kecepatan Instan ~0.01 ms (100.000x Lebih Cepat):</strong> Pencarian wilayah dilakukan melalui perhitungan jarak spasial Haversine di memori lokal, hanya membutuhkan waktu &lt; 0.1 milidetik per foto (dibandingkan request internet luar yang memakan 1.5–3 detik per berkas).</li>
                                            <li><strong>Cache Persisten Multi-Tier:</strong> Dilengkapi penyimpanan cache bertingkat (Memory RAM &rarr; File JSON Disk Persisten &rarr; Toleransi Jarak Proksimitas 350 meter) sehingga foto-foto kegiatan yang berdekatan tidak perlu dihitung berulang kali.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Pembersihan Menyeluruh Mojibake Karakter (Anti-Karakter Rusak 'ð???'):</strong> Sistem menerapkan pembersihan ketat (sanitasi multi-tahap) pada string koordinat GPS dan teks lokasi, membuang byte mojibake (seperti <code>ð???</code> atau sisa awalan byte non-ASCII rusak akibat salah interpretasi unicode emoji pin), serta merender ikon pin penanda peta secara vektor native murni GD tanpa ketergantungan font eksternal.</li>
                                </ul>
                            </li>
                            <li><strong>Monitor Kemajuan Real-Time Lengkap (Stopwatch, Counter Statistik, Progress Nama Lokasi &amp; Live Log Console):</strong>
                                <ul>
                                    <li><strong>Stopwatch Waktu Berjalan (Elapsed Time):</strong> Menampilkan penghitung waktu presisi detik demi detik (<code>00:00</code>) selama proses berlangsung.</li>
                                    <li><strong>4 Kartu Metrik Statistik:</strong> Memantau secara dinamis jumlah <strong>Total Foto</strong>, foto yang <strong>Terproses</strong> (hijau), <strong>Sisa Antrean</strong> (oranye), serta <strong>Wilayah Terdeteksi</strong> (jumlah Kabupaten/Kecamatan unik yang berhasil diidentifikasi dari koordinat GPS).</li>
                                    <li><strong>Bilah Status Identifikasi Nama Wilayah (Live Reverse Geocoding Tracker):</strong> Menampilkan indikator real-time dengan status pulsing yang memperlihatkan nama Kabupaten dan Kecamatan dari foto yang sedang aktif diproses secara bertahap.</li>
                                    <li><strong>Bilah Kemajuan (Progress Bar) Animasi:</strong> Menampilkan persentase akurat (0% s/d 100%) dan nomor tahapan batch yang sedang diproses.</li>
                                    <li><strong>Konsol Log Aktivitas Real-Time (Terminal Feed):</strong> Kotak terminal dengan pengguliran otomatis (auto-scroll) yang mencatat setiap berkas foto yang berhasil diunggah, diekstrak koordinat GPS-nya, nama Kabupaten/Kecamatan yang berhasil diperoleh, dan pembubuhan watermark secara langsung.</li>
                                </ul>
                            </li>
                            <li><strong>Penulisan &amp; Sinkronisasi Metadata EXIF Berkas Foto Hasil (PEL Library):</strong>
                                <ul>
                                    <li><strong>Tulis EXIF Biner ke File JPEG:</strong> Berbeda dengan watermark gambar konvensional yang menghapus EXIF, sistem ini didukung library murni PHP <code>lsolesen/pel</code> yang menuliskan kembali tag EXIF internal berstandar internasional ke berkas JPEG hasil.</li>
                                    <li><strong>Tag EXIF yang Diperbarui:</strong> Mencakup <code>DateTimeOriginal</code> (tanggal &amp; jam asli), <code>DateTimeDigitized</code>, <code>GPSLatitude</code> &amp; <code>GPSLongitude</code> (koordinat GPS desimal &amp; DMS), <code>ImageDescription</code> (nama lokasi &amp; catatan proyek), serta <code>Software</code> (identitas resmi TimeMark Satker PPS Riau).</li>
                                    <li><strong>Pratinjau Live Metadata:</strong> Pada Langkah 2 formulir, tersedia kartu <em>Pratinjau Metadata yang Akan Disimpan</em> yang memperlihatkan nilai string tag EXIF secara langsung (real-time) sebelum berkas diproses atau diunduh.</li>
                                    <li><strong>Saklar Kontrol:</strong> Tersedia saklar <em>"Tulis &amp; Sinkronkan Metadata EXIF ke Berkas Foto"</em> yang dapat dinonaktifkan jika pengguna hanya ingin stempel visual tanpa memodifikasi metadata internal file.</li>
                                </ul>
                            </li>
                            <li><strong>Unggah Fleksibel &amp; Monitoring Progress Upload (Single, Multi-Foto, Folder, HEIC, ZIP):</strong>
                                <ul>
                                    <li><strong>Pilih Satu Folder Langsung dari Komputer (Folder Directory Picker &amp; Drag-and-Drop Folder):</strong> Pengguna tidak perlu lagi repot mengompresi foto ke arsip ZIP secara manual jika ingin memproses satu folder penuh. Cukup klik tombol biru <strong>"Pilih Satu Folder"</strong> (didukung atribut HTML5 <code>webkitdirectory</code>) atau tarik &amp; lepas (drag-and-drop) seluruh folder kegiatan langsung ke kotak dropzone. Sistem secara rekursif membaca seluruh hierarki folder, memfilter hanya berkas gambar valid (JPG, PNG, WebP, HEIC), otomatis mengabaikan file sistem tersembunyi (seperti <code>.DS_Store</code> dan <code>Thumbs.db</code>), serta menampilkan nama folder terpilih beserta jumlah foto siap olah.</li>
                                    <li><strong>Dukungan Format Luas:</strong> Mendukung berkas foto standar (<strong>JPG, JPEG, PNG, WebP</strong>) serta format resolusi tinggi Apple iPhone / iOS (<strong>HEIC dan HEIF</strong>).</li>
                                    <li><strong>Konversi Ganda (Client-Side &amp; Server-Side):</strong> Berkas foto HEIC iPhone otomatis dikonversi ke JPEG secara instan melalui WebAssembly <code>heic-to</code> pada peramban sehingga pratinjau dan metadata langsung terbaca. Di sisi server, sistem didukung konverter multi-strategi (<code>sips</code> macOS, <code>heif-convert</code> Linux, atau ImageMagick).</li>
                                    <li><strong>Dukungan Arsip ZIP, Preservasi Sub-Folder &amp; Auto Reverse Geocoding Alamat:</strong> Dapat mengunggah satu file arsip <strong>.ZIP</strong> (yang berisi foto JPEG, PNG, maupun berkas HEIC). Sistem secara otomatis membaca sampel foto dari ZIP di browser melalui <code>JSZip</code> untuk mengisi formulir dan pratinjau simulator. Di sisi server, setiap foto di dalam ZIP secara cerdas diekstrak koordinat GPS-nya dan di-<em>reverse geocode</em> secara otomatis menjadi nama jalan, kelurahan, kecamatan, dan kabupaten/kota resmi sehingga stempel watermark memuat nama lokasi lengkap dan koordinat GPS riil. Selain itu, seluruh susunan hierarki <strong>folder, sub-folder, hingga sub-sub folder</strong> yang ada di dalam berkas ZIP asli dipertahankan secara utuh pada berkas ZIP unduhan.</li>
                                    <li><strong>Monitoring Upload Real-Time:</strong> Saat mengunggah berkas besar, sistem menampilkan indikator progress bar persentase (0%–100%) dan perhitungan megabyte (MB) yang terunggah secara langsung.</li>
                                    <li><strong>Manajemen Ukuran Berkas, Kapasitas Hard Disk &amp; Konfigurasi Batas Upload:</strong> Berkas ZIP dengan ukuran sangat besar (seperti 350–400 MB) dapat menimbulkan kendala transfer (<code>Warning: POST Content-Length exceeds the limit</code> atau <code>ERR_HTTP2_PROTOCOL_ERROR / Connection Reset</code>).
                                        <ul class="mt-1">
                                            <li><strong>Kapasitas Ruang Hard Disk (Disk Space):</strong> Pemrosesan ZIP 350 MB membutuhkan ruang disk sementara minimal 1.5–2 GB (mencakup buffer request PHP, ekstraksi puluhan/ratusan foto asli, penyimpanan foto hasil watermark, dan kompresi arsip ZIP unduhan). Jika sisa disk server/komputer lokal menipis (&lt; 1 GB tersisa), sistem operasi atau server dapat memutus koneksi secara paksa (broken pipe). Pastikan ruang hard disk memiliki ruang bebas minimal 3–5 GB (kosongkan Trash / direktori sementara).</li>
                                            <li><strong>Optimasi Memori Browser &amp; Pembersihan Disk Seketika:</strong> Pada peramban, pembacaan struktur JSZip otomatis dilewati jika berkas ZIP &gt; 40 MB agar peramban tidak mengalami lonjakan RAM atau macet. Di sisi server, setiap file foto mentah yang diekstrak langsung dihapus (<em>immediate unlink</em>) tepat setelah selesai diproses agar beban ruang penyimpanan disk tetap stabil dan hemat.</li>
                                            <li><strong>Diagnostik Kesalahan Akurat (Tanpa Masking):</strong> Penanganan galat (error handler) membedakan secara cerdas antara pesan balasan spesifik dari server (status 413, 422, 507, 500) dan kasus putus koneksi riil (status 0 / timeout / ERR_HTTP2_PROTOCOL_ERROR). Ukuran total berkas dihitung secara presisi untuk semua tipe unggahan sehingga informasi yang ditampilkan akurat (bukan 0 B).</li>
                                            <li><strong>Pada Server Hosting (Production):</strong> Dikelola melalui <code>.htaccess</code> dengan arahan <code>upload_max_filesize 512M</code> dan <code>post_max_size 512M</code>.</li>
                                            <li><strong>Pada Server Lokal (<code>php spark serve</code>):</strong> Web server bawaan PHP mengabaikan <code>.htaccess</code> dan membaca file <code>php.ini</code> langsung (disetel <code>post_max_size = 512M</code> dan <code>upload_max_filesize = 512M</code> di <code>/opt/homebrew/etc/php/8.3/php.ini</code>). <em>Perlu restart server lokal (Ctrl+C lalu jalankan ulang) jika ada perubahan php.ini.</em></li>
                                            <li><strong>Rekomendasi Praktis Terbaik:</strong> Sangat disarankan mengunggah foto dalam kelompok berkas wajar (misal 50–100 MB atau 20–30 foto per batch file ZIP) agar proses unggah cepat, lancar, dan aman dari risiko jaringan terputus.</li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li><strong>Preview Interaktif, Edit Manual Hasil, Centang Selektif &amp; Unduh Hasil Tanpa Awalan "watermark_":</strong>
                                <ul>
                                    <li><strong>Edit Manual Satu atau Beberapa Foto Setelah Hasil Keluar:</strong> Baik pada hasil tunggal maupun galeri batch, pengguna dapat mengeklik tombol kuning <strong>Edit</strong> (pada kartu foto, toolbar <em>Edit Terpilih</em> untuk banyak foto yang dicentang sekaligus, maupun tombol <em>Edit Foto Ini</em> di dalam modal preview) untuk mengubah <strong>Jam</strong> (mendukung <em>Sama Semua</em> atau <em>Berurutan +1 Menit per Foto</em>), <strong>Tanggal</strong>, <strong>Format Watermark</strong>, <strong>Mini Peta GPS</strong>, <strong>Lokasi</strong>, <strong>Koordinat</strong>, dan <strong>Catatan</strong>. Server otomatis merender ulang langsung dari berkas foto asli (tanpa menurunkan kualitas) dan memperbarui galeri serta arsip ZIP seketika.</li>
                                    <li><strong>Preview Penuh &amp; Navigasi Antar-Foto Sebelum Download:</strong> Pengguna dapat mengeklik foto atau tombol kaca pembesar (<i class="fas fa-search-plus"></i>) pada galeri hasil untuk membuka <strong>Modal Preview Resolusi Penuh</strong> lengkap dengan tombol navigasi Sebelumnya/Berikutnya (serta panah keyboard <code>&larr;</code> / <code>&rarr;</code>) dan kotak centang langsung di dalam modal preview.</li>
                                    <li><strong>Centang / Seleksi Foto Terlebih Dahulu:</strong> Setiap kartu foto (maupun header kelompok folder lokasi GPS) dilengkapi kotak centang serta toolbar <strong>Pilih Semua</strong> dan <strong>Batal Semua</strong>. Jika pengguna hanya mencentang sebagian foto:
                                        <ul class="mt-1">
                                            <li><strong>1 Foto Dicentang:</strong> Langsung mengunduh 1 berkas foto tersebut tanpa perlu mengekstrak ZIP.</li>
                                            <li><strong>2+ Foto Dicentang:</strong> Server otomatis mengemas file <strong>ZIP Selektif</strong> yang hanya berisi foto-foto yang dicentang dengan struktur subfolder tetap utuh.</li>
                                            <li><strong>Semua Foto Dicentang:</strong> Langsung mengunduh arsip ZIP lengkap secara instan.</li>
                                        </ul>
                                    </li>
                                    <li><strong>Nama Berkas Asli Dipertahankan (Clean Filename):</strong> Seluruh berkas yang diekspor atau diunduh (baik foto tunggal maupun di dalam arsip ZIP) tetap menggunakan nama berkas aslinya tanpa tambahan awalan teks <code>watermark_</code>, sehingga penamaan file dokumentasi tetap rapi dan konsisten dengan penamaan kamera awal.</li>
                                    <li><strong>Struktur Folder &amp; Sub-Folder Utuh / Pengelompokan Lokasi (Full Directory Tree Preserved):</strong> Jika diunggah dengan struktur subfolder atau menggunakan fitur pengelompokan koordinat GPS, saat berkas ZIP hasil diunduh dan diekstrak, seluruh susunan folder tersebut tetap tertata rapi persis seperti semula.</li>
                                    <li><strong>Galeri Foto Visual Responsif Berkelompok (Semua Foto 100% Terlihat):</strong> Seluruh foto hasil pemrosesan menampilkan visual foto ber-watermark secara instan menggunakan thumbnail terkompresi ringan (~8 KB) dengan indikator border hijau saat dicentang.</li>
                                </ul>
                            </li>
                            <li><strong>Proteksi Otorisasi Hak Akses (menu_akses):</strong>
                                <ul>
                                    <li>Akses menu dan fitur pemrosesan terintegrasi penuh dengan tabel <code>menu_akses</code> (izin <code>FiturAdd</code> dan <code>FiturEdit</code>), mencegah akses tak terotorisasi secara aman (Rule #4).</li>
                                </ul>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODUL DOKUMENTASI: ORGANISIR FOTO GPS (PENGELOMPOKAN SUB-FOLDER TANPA WATERMARK) -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,editor,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-layer-group mr-2"></i> Modul Dokumentasi: Organisir &amp; Pengelompokan Foto GPS (Lossless, Tanpa Watermark)
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary"><i class="fas fa-folder-tree mr-1"></i> Alur Kerja &amp; Fitur Unggulan Organisir Foto GPS</h6>
                        <p class="small text-muted mb-2"><code>/admin/dokumentasi/organisir-foto-gps</code></p>
                        <ol class="pl-3 small mb-0 text-secondary">
                            <li><strong>100% Lossless, Asli &amp; Tanpa Watermark:</strong>
                                <ul>
                                    <li>Menu ini khusus didedikasikan untuk merapikan dan mengelompokkan ribuan foto dokumentasi survei lapangan ke dalam folder lokasi masing-masing <strong>tanpa menambahkan stempel visual watermark</strong>.</li>
                                    <li>Berkas foto tidak dirender ulang melalui kanvas grafis (lossless binary copy), sehingga resolusi asli, ketajaman piksel, dan metadata kamera tetap terjaga 100% utuh tanpa penurunan kualitas.</li>
                                </ul>
                            </li>
                            <li><strong>Metode Pemilihan Berkas Fleksibel &amp; Smart Anti-Duplikasi Otomatis:</strong>
                                <ul>
                                    <li><strong>Pilih Satu Folder Langsung:</strong> Tombol <em>"Pilih Satu Folder"</em> memanfaatkan atribut <code>webkitdirectory</code> peramban untuk membaca seluruh foto di dalam suatu direktori di komputer tanpa perlu membuat ZIP terlebih dahulu.</li>
                                    <li><strong>Tarik &amp; Lepas (Drag-and-Drop):</strong> Pengguna dapat menyeret berkas foto atau satu folder kerja survei langsung ke dalam kotak dropzone.</li>
                                    <li><strong>Smart Anti-Duplikasi Otomatis (Deduplication Guard):</strong> Apabila folder kerja memuat foto yang sama di subfolder yang berbeda (misalnya salinan cadangan OneDrive/Google Drive), sistem secara otomatis mendeteksi dan mengabaikan berkas duplikat identik (berdasarkan signature file &amp; MD5 hash), sehingga hasil folder dan ZIP bersih tanpa berkas ganda berimbuhan kode acak.</li>
                                    <li><strong>Dukungan Multi-Format:</strong> Mendukung format foto umum (JPG, JPEG, PNG, WebP) serta format Apple iPhone (HEIC/HEIF).</li>
                                </ul>
                            </li>
                            <li><strong>Algoritma GPS Clustering Berbasis Jarak Haversine:</strong>
                                <ul>
                                    <li>Sistem membaca koordinat lintang (Latitude) dan bujur (Longitude) dari metadata EXIF kamera tiap foto.</li>
                                    <li>Menghitung jarak spasial di permukaan bumi menggunakan formula matematis <em>Haversine</em> dengan radius toleransi yang dapat disesuaikan (25 m, 100 m standar, 250 m, 500 m, hingga 1 km).</li>
                                    <li>Foto-foto survei yang diambil di sekitar titik lokasi yang berdekatan otomatis disatukan ke dalam satu subfolder cluster yang sama.</li>
                                </ul>
                            </li>
                            <li><strong>Format Hierarki Pengelompokan Folder Fleksibel (4 Mode Pilihan):</strong>
                                <ul>
                                    <li>Pengguna bebas memilih struktur pengorganisasian berkas foto sesuai karakter survei lapangan:
                                        <ul class="mt-1">
                                            <li><strong>Kabupaten &rsaquo; Kecamatan &rsaquo; Kelurahan / Desa (3 Tingkat - Sangat Detail):</strong> Membentuk susunan subfolder <code>Kabupaten_{Nama}/Kecamatan_{Nama}/Desa_{Nama}/</code> untuk pemilahan mikro tingkat desa (dilengkapi <em>smart fallback</em> jika nama desa tidak terdaftar pada koordinat luar permukiman).</li>
                                            <li><strong>Kabupaten &rsaquo; Kecamatan (2 Tingkat - Standar Rekomendasi):</strong> Membentuk susunan <code>Kabupaten_{Nama}/Kecamatan_{Nama}/</code> yang paling cepat, rapi, dan stabil berkat <em>Spatial Engine Offline Riau</em>.</li>
                                            <li><strong>Kabupaten &rsaquo; Kecamatan &rsaquo; Spot Radius GPS (3 Tingkat - Berdasarkan STA / Titik):</strong> Membentuk susunan <code>Kabupaten_{Nama}/Kecamatan_{Nama}/Spot_{NN}_{Lat}_{Lng}/</code> untuk memisahkan spot pekerjaan fisik yang berbeda dalam satu kecamatan.</li>
                                            <li><strong>Kabupaten / Kota Saja (1 Tingkat - Ringkas):</strong> Memisahkan berkas foto langsung per kabupaten/kota <code>Kabupaten_{Nama}/</code>.</li>
                                        </ul>
                                    </li>
                                    <li>Foto yang tidak memiliki koordinat GPS secara otomatis dipisahkan ke dalam subfolder khusus <code>Tanpa_Koordinat_GPS/</code> sehingga arsip tetap tertib.</li>
                                </ul>
                            </li>
                            <li><strong>Monitor Kemajuan Real-Time Lengkap (Stopwatch, Counter Statistik &amp; Live Terminal Feed):</strong>
                                <ul>
                                    <li>Untuk menangani puluhan hingga ratusan foto lapangan berukuran besar, sistem memecah pengiriman menjadi <strong>10 foto per tahap</strong> (Chunked Execution) yang dioptimasi untuk transfer cepat tanpa re-encoding gambar.</li>
                                    <li><strong>Kecepatan Eksekusi Instan:</strong> Berkat integrasi <em>Spatial Engine Offline Riau</em>, proses klasifikasi koordinat ke dalam Kabupaten &amp; Kecamatan selesai dalam fraksi milidetik per foto tanpa antrean request internet eksternal.</li>
                                    <li><strong>Stopwatch Waktu Berjalan:</strong> Menghitung durasi pemrosesan detik demi detik secara transparan (<code>00:00</code>).</li>
                                    <li><strong>4 Kartu Metrik Statistik:</strong> Memantau secara dinamis jumlah <strong>Total Foto</strong>, foto yang <strong>Terproses</strong> (hijau), <strong>Sisa Antrean</strong> (oranye), serta <strong>Wilayah Terdeteksi</strong> (jumlah Kabupaten &amp; Kecamatan unik yang ditemukan).</li>
                                    <li><strong>Bilah Status Identifikasi Nama Wilayah (Live Geocoding):</strong> Menampilkan status langsung (live indicator) proses penguraian koordinat GPS ke dalam nama administratif Kabupaten dan Kecamatan secara bertahap per-foto.</li>
                                    <li><strong>Bilah Kemajuan (Progress Bar) Animasi:</strong> Dilengkapi persentase dan informasi tahapan batch yang sedang diproses.</li>
                                    <li><strong>Konsol Log Aktivitas Real-Time:</strong> Terminal gelap dengan autoscroll yang mencatat nama setiap berkas foto beserta koordinat GPS dan nama Kabupaten/Kecamatan yang berhasil diidentifikasi.</li>
                                </ul>
                            </li>
                            <li><strong>Peta Interaktif Sebaran Titik Lokasi (Leaflet Map):</strong>
                                <ul>
                                    <li>Setelah pemrosesan selesai, sistem menampilkan peta interaktif yang memetakan pin penanda di setiap titik cluster lokasi kegiatan yang terdeteksi.</li>
                                    <li>Setiap pin penanda dapat diklik untuk melihat rincian <strong>Kabupaten / Kota</strong>, <strong>Kecamatan</strong>, nama folder ZIP, dan jumlah foto yang diambil di lokasi tersebut.</li>
                                </ul>
                            </li>
                            <li><strong>Galeri Visual &amp; Unduh Arsip ZIP Terkelompok Sekali Klik:</strong>
                                <ul>
                                    <li>Seluruh foto hasil pengelompokan ditampilkan dalam galeri visual rapi per kelompok Kabupaten &gt; Kecamatan lengkap dengan thumbnail responsif.</li>
                                    <li>Tersedia fitur modal zoom foto beresolusi tinggi serta tombol unduh foto satuan asli.</li>
                                    <li>Tombol <strong>"Unduh ZIP (Terkelompok Kabupaten / Kecamatan)"</strong> mengemas seluruh hierarki subfolder wilayah ke dalam berkas <code>foto-terorganisir-gps-*.zip</code> yang siap disimpan atau diarsipkan.</li>
                                </ul>
                            </li>
                            <li><strong>Proteksi Otorisasi Hak Akses (menu_akses):</strong>
                                <ul>
                                    <li>Hak akses menu dikendalikan secara ketat melalui tabel <code>menu_akses</code> (Izin FiturAdd &amp; FiturEdit) sesuai standar keamanan aplikasi (Rule #4).</li>
                                </ul>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODUL DOKUMENTASI: PEMBERSIH WATERMARK FOTO (AI INPAINTING STUDIO) -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,editor,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-eraser mr-2"></i> Modul Dokumentasi: Studio Pembersih Watermark Foto (AI Inpainting Client-Side)
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary"><i class="fas fa-magic mr-1"></i> Alur Kerja &amp; Fitur Unggulan Pembersih Watermark</h6>
                        <p class="small text-muted mb-2"><code>/admin/dokumentasi/hapus-watermark</code></p>
                        <ol class="pl-3 small mb-0 text-secondary">
                            <li><strong>100% Client-Side di Browser (Nol Beban Server, Bebas Kuota &amp; Privasi Terjaga):</strong>
                                <ul>
                                    <li>Seluruh proses rekonstruksi citra (*inpainting*) dieksekusi secara lokal oleh peramban pengguna melalui komputasi HTML5 Canvas.</li>
                                    <li>Foto tidak dikirim ke server luar atau API pihak ketiga berbayar, menjaga kerahasiaan dokumen teknis instansi secara mutlak.</li>
                                </ul>
                            </li>
                            <li><strong>Mode Satuan (Interactive Canvas Studio):</strong>
                                <ul>
                                    <li><strong>Kuas Masker Interaktif (Brush &amp; Eraser):</strong> Memungkinkan pengguna menandai watermark secara bebas dengan kuas merah atau menghapus masker di luar target.</li>
                                    <li><strong>Preset Zona Instan:</strong> Opsi sekali klik untuk menandai area standar stempel TimeMark (<em>Sudut Kiri Bawah, Kanan Bawah, Tepi Bawah/Strip, Kiri Atas</em>) dilengkapi slider persentase lebar dan tinggi.</li>
                                    <li><strong>Pengaturan Kehalusan Tepi (Edge Feathering):</strong> Slider 2px hingga 15px untuk memastikan batas area yang direkonstruksi membaur alami dengan piksel sekitarnya tanpa garis potong tajam.</li>
                                    <li><strong>Perbandingan Visual Sebelum vs Sesudah:</strong> Tombol toggle dan split slider untuk meninjau kebersihan hasil sebelum diunduh.</li>
                                </ul>
                            </li>
                            <li><strong>Mode Massal / Batch (Khusus Rutinitas Puluhan Foto Lapangan):</strong>
                                <ul>
                                    <li><strong>Dukungan Unggah Cepat:</strong> Multi-berkas, satu folder langsung (<code>webkitdirectory</code>), atau arsip <code>.ZIP</code>.</li>
                                    <li><strong>Zona Watermark Seragam:</strong> Cukup tentukan posisi dan dimensi kotak watermark pada visualizer sampel, seluruh foto dalam antrean batch akan dibersihkan pada koordinat yang sama.</li>
                                    <li><strong>Pemrosesan Beruntun dengan Progress Bar:</strong> Sistem memproses foto satu per satu dengan indikator persentase, nama berkas aktif, dan estimasi waktu selesai.</li>
                                    <li><strong>Kompresi &amp; Unduh ZIP Otomatis (JSZip):</strong> Seluruh foto yang berhasil dibersihkan otomatis dikemas menjadi satu berkas <code>foto_bersih_batch_*.zip</code> siap unduh sekali klik.</li>
                                </ul>
                            </li>
                            <li><strong>Otorisasi Hak Akses (menu_akses):</strong>
                                <ul>
                                    <li>Akses menu dikendalikan melalui tabel <code>menu_akses</code> (Izin FiturAdd &amp; FiturEdit) sesuai standar keamanan aplikasi (Rule #4).</li>
                                </ul>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODUL SWAKELOLA (LHA NO. 9) -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,keuangan,editor,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-clipboard-check mr-2"></i> Modul Swakelola Multi-Paket (4 Paket Mandat LHA No. 9): 5 Tahapan, 28 Dokumen Checklist &amp; Realisasi Belanja
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary"><i class="fas fa-tasks mr-1"></i> Pengelolaan Terpadu 4 Paket Swakelola Tipe I Sesuai Perlem LKPP 3/2021, POK Revisi 16 &amp; LHA No. 9</h6>
                        <p class="small text-muted mb-2"><code>/admin/swakelola/paket</code> | <code>/admin/swakelola/dokumen</code> | <code>/admin/swakelola/realisasi</code> | <code>/admin/swakelola/laporan</code></p>
                        <p class="small text-dark mb-2">
                            Modul Swakelola dirancang untuk menampung dan memantau seluruh <strong>4 Paket Kegiatan Swakelola Tipe I</strong> sesuai arahan pimpinan atas tindak lanjut temuan LHA No. 9 di lingkungan Satuan Kerja Pelaksanaan Prasarana Strategis Riau TA 2025/2026. <strong>Seluruh 4 Paket kini telah mencapai progres kelengkapan dokumen 100% Selesai (112/112 Dokumen Ada)</strong> serta <strong>81 Transaksi Definitif SPM/SP2D/PTUP Terverifikasi</strong> senilai <strong>Rp 638.420.100,00</strong>:
                            <br><strong>(1) Paket Rapat Koordinasi Survey dan Perencanaan Teknis Madrasah PHTC Tahap 3</strong> (PIC: Amsal Anwari, S.T. — Pagu Rp 90.000.000,00, Realisasi Definitif Rp 87.955.000,00 [97,73%], 10 SPM Terverifikasi, Efisiensi Rp 2.045.000,00, 28/28 Dokumen Lengkap 100% Selesai),
                            <br><strong>(2) Administrasi Kegiatan Pembangunan Gedung SPPG Provinsi Riau</strong> (PIC: Agung Kesuma — Pagu Rp 413.000.000,00, Realisasi Definitif Rp 141.159.100,00 [34,18%], 16 SPM/SP2D/PTUP Terverifikasi, Efisiensi Rp 271.840.900,00, 28/28 Dokumen Lengkap 100% Selesai),
                            <br><strong>(3) Administrasi Kegiatan Rehabilitasi dan Renovasi Madrasah PHTC Provinsi Riau</strong> (PIC: Jefri / bg Jefri — Pagu Rp 569.100.000,00, Realisasi Definitif Rp 322.773.000,00 [56,72%], 43 Transaksi SPM/SP2D/PTUP Terverifikasi, Efisiensi Rp 246.327.000,00, 28/28 Dokumen Lengkap 100% Selesai), dan
                            <br><strong>(4) Administrasi Kegiatan Rehabilitasi dan Renovasi Madrasah PHTC Provinsi Riau 5</strong> (PIC: Muhammad Syahridwan, S.T. — Alokasi RAB Definitif Rp 109.828.000,00, Realisasi Definitif Rp 86.533.000,00 [78,79%], 12 Transaksi SPM/SP2D Terverifikasi, Efisiensi Rp 23.295.000,00, 28/28 Dokumen Lengkap 100% Selesai).
                        </p>
                        <ol class="pl-3 small mb-0" style="line-height: 1.8;">
                            <li><strong>Submenu Paket Kegiatan (<code>/admin/swakelola/paket</code>):</strong>
                                <ul>
                                    <li>Menampilkan seluruh 4 paket Swakelola mandat LHA No. 9 lengkap dengan Nomor Paket, Kode MAK (POK Revisi 16), Nama PIC Penanggung Jawab, Progres Kelengkapan Dokumen (<code>28 / 28 Dokumen (100%)</code>), Nilai Pagu POK Rev 16 / RAB, Realisasi SP2D Terbayar, Status Paket (<code>Selesai</code>), Nama PPK, dan Nama Kasatker.</li>
                                    <li>Tersedia tombol pintas (shortcut) pada setiap baris paket untuk langsung menuju halaman <strong>Dokumen Checklist</strong>, <strong>Realisasi SPM</strong>, atau <strong>Rekapitulasi RAB</strong> paket tersebut.</li>
                                </ul>
                            </li>
                            <li><strong>Submenu Checklist Dokumen (<code>/admin/swakelola/dokumen</code>):</strong>
                                <ul>
                                    <li>Dilengkapi <strong>Paket Switcher (Tab &amp; Dropdown Paket 1 s/d Paket 4)</strong> di bagian atas halaman untuk berpindah antar paket secara instan.</li>
                                    <li>Menyajikan pemantauan 28 dokumen wajib yang dikelompokkan secara rapi ke dalam 5 tahapan dengan indikator progres per tahap (<code>Item Lengkap</code> &amp; total <code>Berkas Digital</code>):
                                        <strong>Tahap A (Perencanaan)</strong>, <strong>Tahap B (Persiapan)</strong>, <strong>Tahap C (Pelaksanaan)</strong>, <strong>Tahap D (Pengawasan &amp; Pengendalian)</strong>, dan <strong>Tahap E (Serah Terima &amp; Pertanggungjawaban)</strong>.</li>
                                    <li>Seluruh 4 paket kini telah distandarisasi setara kedalaman audit <strong>Paket 2 (SPPG)</strong> berbasis multi-tabel, dasar hukum Perpres 16/2018 jo. Perpres 46/2025 &amp; PerLKPP 3/2021, format penandatanganan resmi <strong>Poin 8 &amp; 9</strong> (<code>Menetapkan,</code> oleh PPK sejajar horizontal dengan <code>Menyusun,</code> oleh <code>Ketua Tim Persiapan Swakelola</code>), <strong>Poin 10</strong> (judul 2 baris &amp; bagian tanda tangan dalam bentuk tabel berbingkai), album 8 foto kegiatan pada <code>C.6</code> untuk seluruh paket, serta <strong>Format Resmi Poin 24 (BAST) &amp; Poin 25 (BAPHP)</strong> Satker PPS Riau (identitas PIHAK PERTAMA/PPK &amp; PIHAK KEDUA/Pelaksana, tabel pemeriksaan <em>Sesuai / Tidak Sesuai</em> dengan centang, dan matriks 4 penandatangan PPK &amp; Tim Pengawas/Tim Teknis PPK).</li>
                                    <li>Mendukung multi-berkas pada setiap item checklist untuk seluruh 4 paket beserta badge tipe berkas (<code>PDF</code> / <code>DOCX</code>), pratinjau langsung (<strong>Preview</strong> PDF &amp; Word <code>.docx</code> lengkap dengan info ukuran berkas, uraian, KOP Satker resmi &amp; standarisasi blok tanda tangan multi-baris sinkron), <strong>Editor Penanda Tangan Dinamis per Poin maupun per Sub-Berkas <code>.docx</code> pada kolom Nama Berkas Digital (Tombol TTD)</strong>, serta tombol <strong>Ganti / Update Berkas Digital</strong> (khususnya untuk file <code>.pdf</code> maupun <code>.docx</code>/<code>.xlsx</code>: mengganti dengan berkas &amp; nama baru, menimpa isi berkas dengan mempertahankan nama file lama, atau menambah sebagai sub-berkas baru langsung melalui <code>sub_files_json</code>), dan <strong>Upload / Perbarui Berkas Dokumen</strong> sesuai hak akses <code>FiturAdd</code> / <code>FiturEdit</code> di <code>menu_akses</code>.</li>
                                </ul>
                            </li>
                            <li><strong>Submenu Realisasi Anggaran (<code>/admin/swakelola/realisasi</code>):</strong>
                                <ul>
                                    <li>Dilengkapi <strong>Paket Switcher</strong> serta ringkasan kartu KPI realisasi per mata anggaran sesuai struktur akun POK Revisi 16 / RAB masing-masing paket (<code>521211</code>, <code>521213</code>, <code>521811</code>, <code>522191</code>, <code>524111</code>, <code>524113</code>, <code>524114</code>).</li>
                                    <li>Sistem menyinkronkan otomatis <strong>81 bukti pembayaran definitif SPM, SP2D, dan PTUP KPPN Pekanbaru</strong>:
                                        Paket 1 PHTC 3 (10 SPM senilai Rp 87.955.000,00),
                                        Paket 2 SPPG (16 SPM/PTUP senilai Rp 141.159.100,00),
                                        Paket 3 Madrasah Riau (43 SPM/PTUP senilai Rp 322.773.000,00 across 5 akun POK Rev 16), dan
                                        Paket 4 Madrasah Riau 5 (12 SPM senilai Rp 86.533.000,00 across 3 akun RAB).</li>
                                    <li>Tersedia fitur <strong>Tambah, Edit, dan Hapus Realisasi SPM</strong> beserta unggah berkas PDF bukti pengeluaran (mengikuti hak akses <code>FiturAdd</code>, <code>FiturEdit</code>, dan <code>FiturDelete</code> pada tabel <code>menu_akses</code>) yang secara otomatis menghitung ulang total realisasi paket.</li>
                                </ul>
                            </li>
                            <li><strong>Submenu Rekapitulasi &amp; Laporan (<code>/admin/swakelola/laporan</code>):</strong>
                                <ul>
                                    <li>Menyajikan matriks perbandingan real-time per paket antara Pagu Anggaran pada <strong>POK Revisi 16 Tanggal 23 Desember 2025 / RAB</strong> terhadap Realisasi Aktual SP2D/PTUP beserta sisa pagu efisiensi kas negara.</li>
                                    <li>Tersedia tombol <strong>Download Checklist Lengkap (.xlsx)</strong> (mengikuti hak akses <code>FiturExport</code> pada tabel <code>menu_akses</code>) untuk mengunduh spreadsheet checklist 28 dokumen dari paket mana pun yang sedang dipilih dalam format OpenXML multi-sheet siap pakai (<code>Checklist_Lengkap_Swakelola_PHTC3.xlsx</code>, <code>Checklist_Lengkap_Swakelola_SPPG.xlsx</code>, <code>Checklist_Lengkap_Swakelola_Madrasah_Riau.xlsx</code>, dan <code>Checklist_Lengkap_Swakelola_Madrasah_Riau5.xlsx</code>).</li>
                                </ul>
                            </li>
                            <li><strong>Submenu Daftar Perjadin (<code>/admin/swakelola/perjadin</code>):</strong>
                                <ul>
                                    <li>Menampilkan daftar komprehensif seluruh personel yang ditugaskan dalam perjalanan dinas swakelola (Belanja Perjadin Biasa <code>524111</code>, Belanja Perjadin Dalam Kota <code>524113</code>, dan Paket Meeting Dalam Kota <code>524114</code>) dari seluruh 4 paket kegiatan swakelola (SPPG, Madrasah PHTC Riau, Madrasah Riau 5, dan PHTC 3).</li>
                                    <li><strong>Pencocokan Otomatis dengan Master Pegawai</strong>: Sistem secara cerdas dan otomatis mencocokkan identitas personel berdasarkan NIP terverifikasi maupun nama lengkap terhadap tabel <code>mst_pegawai</code>, menampilkan badge hijau <code>Master Pegawai</code> serta menyinkronkan data resmi NIP, Golongan, dan Jabatan fungsional.</li>
                                    <li><strong>Penanganan Personel Non-Master / Eksternal</strong>: Sesuai aturan operasional, seluruh personel non-master (tenaga pendukung lapangan, utusan Kemenag Kabupaten/Kota, Tim TP4D Kejaksaan, narasumber luar) <strong>tetap dicatat dan ditampilkan secara utuh</strong> dengan badge abu-abu <code>Non-Master / Eksternal</code> tanpa ada data yang dihilangkan.</li>
                                    <li>Dilengkapi <strong>5 Kartu Metrik KPI Eksekutif</strong>: Total Penugasan Perjalanan, Jumlah Personel Unik (individu berbeda), Jumlah Personel Cocok Master Pegawai, Jumlah Personel Non-Master/Eksternal, dan Total Realisasi Biaya Perjadin Definitif SP2D.</li>
                                    <li>Dilengkapi <strong>Filter &amp; Pencarian Multi-Kriteria</strong>: Filter dinamis berdasarkan Paket Swakelola, Nama Personel, Kota/Tujuan Penugasan, Status Master Pegawai, Akun MAK, dan Nomor SPM.</li>
                                    <li>Dilengkapi tombol <strong>Pratinjau Langsung Bukti PDF</strong> untuk membuka dokumen fisik asli (Surat Tugas SPT, Surat Perjalanan Dinas SPD, Kuitansi, dan Daftar Nominatif) secara 1-klik langsung dari folder repositori berkas.</li>
                                    <li>Fitur <strong>Sinkronisasi Master Pegawai</strong> (hak akses <code>FiturEdit</code> / <code>FiturAdd</code>) untuk memperbarui data pencocokan sewaktu-waktu saat master pegawai diperbarui.</li>
                                    <li>Fitur <strong>Export Excel (.xlsx)</strong> dan <strong>Cetak / PDF</strong> berformat resmi Satker PPS Riau yang secara transparan menyertakan <strong>Nama File Bukti / Sumber Berkas Dokumen Fisik</strong> dan <strong>Lokasi Folder Repositori Berkas</strong> di setiap baris penugasan untuk auditabilitas menyeluruh, serta dilengkapi lembar tanda tangan PPK dan Kasatker (mengikuti hak akses <code>FiturExport</code> pada tabel <code>menu_akses</code>).</li>
                                </ul>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODUL ATK & SUPPLIES -->
        <div class="card menu-tutorial-card mb-3 role-section" data-roles="admin,super_administrator,keuangan,ppk_kasatker,staf_pelaksana,all">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 font-weight-bold text-primary">
                    <i class="fas fa-boxes mr-2"></i> Modul ATK &amp; Supplies: Pengadaan Rutin, 6 Dokumen SPJ &amp; Arsip Tanda Tangan Basah
                </h5>
            </div>
            <div class="card-body bg-light">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="font-weight-bold text-primary"><i class="fas fa-file-invoice mr-1"></i> Pengelolaan Pengadaan Alat Tulis Kantor &amp; Supplies Komputer (MAK 521211)</h6>
                        <p class="small text-muted mb-2"><code>/admin/atk/pengadaan</code> | <code>/admin/atk/katalog</code> | <code>/admin/atk/penyedia</code> | <code>/admin/atk/laporan</code></p>
                        <ol class="pl-3 small mb-0" style="line-height: 1.8;">
                            <li><strong>Submenu Katalog Barang &amp; Harga (<code>/admin/atk/katalog</code>):</strong> Menyimpan daftar harga referensi barang ATK dan Supplies Komputer per penyedia dan tahun anggaran (termasuk fitur Import/Export Excel sesuai hak akses <code>FiturImport</code> / <code>FiturExport</code> di <code>menu_akses</code>).</li>
                            <li><strong>Submenu Penyedia / Vendor (<code>/admin/atk/penyedia</code>):</strong> Mengelola data perusahaan rekanan beserta alamat, kontak, dan nama pimpinan penandatangan faktur/BAST.</li>
                            <li><strong>Submenu Pengadaan &amp; SPJ (<code>/admin/atk/pengadaan</code>):</strong>
                                <ul>
                                    <li>Membuat transaksi pengadaan per bulan dengan kategori terpisah (<strong>ATK</strong> atau <strong>Supplies Komputer</strong>), memilih barang dari katalog, dan sistem otomatis menghitung total serta teks <em>Terbilang</em>.</li>
                                    <li>Mencetak seluruh <strong>6 Dokumen SPJ</strong> dalam format <strong>PDF</strong> (satuan maupun bundel gabungan) dan <strong>Excel 6-Sheet</strong> (<code>USULAN PPK</code>, <code>SURAT PESANAN BARANG (PISAH)</code>, <code>BAST</code>, <code>Faktur PISAH</code>, <code>Kwi LS</code>, dan <code>Lamp. BASTP</code>).</li>
                                    <li><strong>Alur Tanda Tangan Basah &amp; Approval:</strong> Dokumen yang telah dicetak dan ditandatangani secara basah diunggah hasil pindainya (PDF/JPG/PNG) pada halaman detail pengadaan. Pengunggahan dapat langsung menandai status sebagai <strong>Disetujui (TTD Basah)</strong>, namun pejabat berwenang (<code>FiturApproval</code>) tetap dapat melakukan peninjauan dan memilih <strong>Tolak / Revisi</strong> dengan alasan jika berkas belum sesuai.</li>
                                </ul>
                            </li>
                            <li><strong>Submenu Rekapitulasi &amp; Laporan (<code>/admin/atk/laporan</code>):</strong> Menampilkan rekapitulasi belanja ATK vs Supplies Komputer per bulan dalam satu tahun anggaran lengkap dengan fitur ekspor Excel dan cetak PDF.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- CDN Mermaid.js for Rendering Diagrams -->
<script src="https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (typeof mermaid !== 'undefined') {
        mermaid.initialize({
            startOnLoad: true,
            theme: 'default',
            flowchart: {
                useMaxWidth: true,
                htmlLabels: true,
                curve: 'basis'
            }
        });
    }

    // Role Filter Handler (For Superadmin)
    const roleButtons = document.querySelectorAll('.role-filter-btn');
    const roleSections = document.querySelectorAll('.role-section');

    if (roleButtons.length > 0) {
        roleButtons.forEach(button => {
            button.addEventListener('click', function () {
                roleButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const selectedRole = this.getAttribute('data-role');

                roleSections.forEach(section => {
                    const sectionRoles = section.getAttribute('data-roles').split(',');
                    if (selectedRole === 'all' || sectionRoles.includes(selectedRole)) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
            });
        });
    }

    // Quick Search Filter
    const searchInput = document.getElementById('tutorialSearchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const query = this.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.menu-tutorial-card, .flowchart-card');

            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (query === '' || text.includes(query)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});
</script>
<?= $this->endSection(); ?>
