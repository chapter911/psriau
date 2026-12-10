<?= $this->extend('layouts/admin'); ?>

<?= $this->section('content'); ?>
<?php
    $reports = $reports ?? [];
    $canEdit = (bool) ($can_edit ?? false);
?>
<style>
    /* Table styling improvements */
    #tablePerjalananDinas thead th {
        vertical-align: middle !important;
        text-align: center;
        padding: 8px 10px !important;
        font-size: 13.5px;
        line-height: 1.3;
        font-weight: 600;
    }
    
    #tablePerjalananDinas tbody td {
        vertical-align: middle !important;
        padding: 8px 10px !important;
        font-size: 13.5px;
    }
    
    /* Make document action buttons larger and cleaner (icon only) */
    .doc-btn-group {
        display: inline-flex;
        flex-wrap: nowrap;
        gap: 6px;
        justify-content: center;
        align-items: center;
        white-space: nowrap;
    }
    
    .doc-btn-group .btn {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .doc-btn-group .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.15);
    }
    
    /* Align custom table sorting icons in AdminLTE/Bootstrap4 DataTables */
    table.dataTable thead .sorting::before, 
    table.dataTable thead .sorting_asc::before, 
    table.dataTable thead .sorting_desc::before, 
    table.dataTable thead .sorting_asc_disabled::before, 
    table.dataTable thead .sorting_desc_disabled::before,
    table.dataTable thead .sorting::after, 
    table.dataTable thead .sorting_asc::after, 
    table.dataTable thead .sorting_desc::after, 
    table.dataTable thead .sorting_asc_disabled::after, 
    table.dataTable thead .sorting_desc_disabled::after {
        bottom: 50% !important;
        transform: translateY(50%) !important;
    }
    
    .tooltip {
        pointer-events: none !important;
    }
    #tablePerjalananDinas th,
    #tablePerjalananDinas td,
    .table th,
    .table td {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }
    
    /* Text styling for Tujuan column */
    .text-tujuan {
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        max-width: 250px !important;
        display: inline-block !important;
        vertical-align: middle !important;
        cursor: pointer;
    }
</style>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap" style="gap: 8px;">
        <h3 class="card-title mb-0">Laporan Perjalanan Dinas</h3>
        <div class="card-tools ml-auto">
            <a href="<?= site_url('admin/surat/perjalanan-dinas/buat'); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Buat Laporan
            </a>
        </div>
    </div>
    <div class="card-body">

        <div class="card card-outline card-secondary mb-3">
            <div class="card-header py-2">
                <h3 class="card-title mb-0">Filter Laporan Perjalanan Dinas</h3>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="filter_start_date" class="font-weight-bold mb-1">Tanggal Mulai</label>
                        <input type="date" class="form-control form-control-sm" id="filter_start_date" value="<?= date('Y-01-01'); ?>">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="filter_end_date" class="font-weight-bold mb-1">Tanggal Selesai</label>
                        <input type="date" class="form-control form-control-sm" id="filter_end_date" value="<?= date('Y-m-t'); ?>">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="filter_status" class="font-weight-bold mb-1">Status Laporan</label>
                        <select class="form-control form-control-sm select2-filter" id="filter_status" data-placeholder="Semua Status">
                            <option value="">Semua Status</option>
                            <option value="selesai">Selesai (Final)</option>
                            <option value="belum">Belum Selesai (Draft)</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="filter_kota" class="font-weight-bold mb-1">Kota Tujuan</label>
                        <select class="form-control form-control-sm select2-filter" id="filter_kota" data-placeholder="Semua Kota/Kabupaten">
                            <option value=""></option>
                            <?php foreach ($kabupaten_options ?? [] as $kota): ?>
                                <option value="<?= esc($kota); ?>"><?= esc($kota); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="filter_pelaksana" class="font-weight-bold mb-1">Pelaksana</label>
                        <select class="form-control form-control-sm select2-filter" id="filter_pelaksana" data-placeholder="Semua Pelaksana">
                            <option value=""></option>
                            <?php foreach ($pegawai_options ?? [] as $peg): ?>
                                <option value="<?= (int) ($peg['id'] ?? 0); ?>"><?= esc($peg['nama'] ?? ''); ?><?= !empty($peg['nip']) ? ' - NIP ' . esc($peg['nip']) : ''; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <small class="text-muted">Data akan diperbarui secara otomatis saat filter diubah.</small>
                    <div class="d-flex align-items-center" style="gap:10px;">
                        <button type="button" class="btn btn-danger btn-sm" id="btn-cetak-periode"><i class="fas fa-file-pdf mr-1"></i> Cetak Surat Tugas (Periode)</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-reset-filter">Reset Filter</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="tablePerjalananDinas">
                <thead>
                    <tr>
                        <th style="width:60px;" class="text-center">No</th>
                        <th style="width:280px;">Tujuan</th>
                        <th style="width:220px;">Kota Tujuan</th>
                        <th style="width:220px;">Periode</th>
                        <th>Nama Pelaksana</th>
                        <th style="width:130px;" class="text-center">Dokumen SPT</th>
                        <th style="width:110px;" class="text-center">Lihat Dokumen</th>
                        <?php if ($can_upload_verified ?? false): ?>
                            <th style="width:130px;" class="text-center">Upload Verified</th>
                        <?php endif; ?>
                        <th style="width:90px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
</div>

<?php if ($can_upload_verified ?? false): ?>
<div class="modal fade" id="modal-upload-verified" tabindex="-1" role="dialog" aria-labelledby="modalUploadVerifiedTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUploadVerifiedTitle">Upload Verified Perjadin & SPT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-upload-verified" action="" method="post" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold mb-1">Nomor Surat Tugas</label>
                        <p id="upload_nomor_label" class="form-control-plaintext text-secondary font-weight-bold py-0">-</p>
                    </div>
                    <div class="form-group">
                        <label for="verified_spt_file" class="font-weight-bold mb-1">File Laporan & SPT Terverifikasi <span class="text-danger">*</span></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="verified_spt_file" name="verified_spt" accept=".pdf" required>
                            <label class="custom-file-label" for="verified_spt_file">Pilih file PDF...</label>
                        </div>
                        <small class="form-text text-muted mt-2">Maksimal ukuran file: 10MB. Mengupload file baru akan menimpa file terverifikasi sebelumnya jika ada.</small>
                    </div>
                    <div id="existing_verified_file_container" class="alert alert-info py-2 px-3 mt-3 d-none">
                        <i class="fas fa-info-circle mr-1"></i> File terverifikasi saat ini: 
                        <a href="" id="existing_verified_file_link" target="_blank" class="font-weight-bold text-white text-underline" style="text-decoration: underline;">Lihat File</a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Upload & Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data perjalanan dinas ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <a id="btnConfirmDelete" href="#" class="btn btn-danger btn-sm">Hapus</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Iframe -->
<div class="modal fade" id="modalEditLaporan" tabindex="-1" role="dialog" aria-labelledby="modalEditLaporanTitle" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditLaporanTitle">Ubah Laporan Perjalanan Dinas</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <iframe id="iframeEditLaporan" src="" style="width: 100%; height: 80vh; border: none;"></iframe>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('pageScripts'); ?>
<script>
    (function () {
        if (typeof $ === 'undefined' || ! $.fn.DataTable) {
            return;
        }

        const $table = $('#tablePerjalananDinas');
        if (! $table.length || $.fn.dataTable.isDataTable($table)) {
            return;
        }

        const canEdit = <?= json_encode($canEdit, JSON_UNESCAPED_UNICODE); ?>;
        const canUploadVerified = <?= json_encode($can_upload_verified ?? false, JSON_UNESCAPED_UNICODE); ?>;
        const canVerify = <?= json_encode($can_verify ?? false, JSON_UNESCAPED_UNICODE); ?>;
        const dataUrl = <?= json_encode(site_url('admin/surat/perjalanan-dinas'), JSON_UNESCAPED_UNICODE); ?>;

        const $filterStartDate = $('#filter_start_date');
        const $filterEndDate = $('#filter_end_date');
        const $filterStatus = $('#filter_status');
        const $filterKota = $('#filter_kota');
        const $filterPelaksana = $('#filter_pelaksana');

        $('#filter_status').select2({
            theme: 'bootstrap4',
            placeholder: 'Semua Status',
            allowClear: true
        });

        const columns = [
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { 
                data: 'tujuan',
                render: function (data, type, row) {
                    if (!data) return '-';
                    const escaped = $('<div/>').text(data).html();
                    const shortText = data.length > 30 ? data.substring(0, 30) + '...' : data;
                    const escapedShort = $('<div/>').text(shortText).html();
                    let html = '<div class="text-tujuan" data-toggle="tooltip" data-placement="top" title="' + escaped + '">' + escapedShort + '</div>';
                    if (row.is_final == 0) {
                        html += ' <span class="badge badge-warning ml-1"><i class="fas fa-clock mr-1"></i> Belum Selesai</span>';
                    }
                    return html;
                }
            },
            { 
                data: 'kota_tujuan',
                render: function (data) {
                    return data ? $('<div/>').text(data).html() : '-';
                }
            },
            { 
                data: 'periode',
                render: function (data) {
                    if (!data) return '-';
                    const escaped = $('<div/>').text(data).html();
                    return '<span style="white-space: nowrap !important; display: inline-block;">' + escaped + '</span>';
                }
            },
            { 
                data: 'pelaksana_names_label',
                render: function (data) {
                    return data ? $('<div/>').text(data).html() : '-';
                }
            },
            {
                data: 'dokumen_spt_html',
                orderable: false,
                searchable: false,
                className: 'text-center'
            },
            {
                data: 'dokumen_html',
                orderable: false,
                searchable: false,
                className: 'text-center'
            }
        ];

        if (canUploadVerified) {
            columns.push({
                data: 'upload_verified_html',
                orderable: false,
                searchable: false,
                className: 'text-center'
            });
        }

        columns.push({
            data: 'action_html',
            orderable: false,
            searchable: false,
            className: 'text-center'
        });

        const dt = $table.DataTable({
            processing: true,
            serverSide: true,
            responsive: false,
            autoWidth: false,
            scrollX: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50], [10, 25, 50]],
            order: [[0, 'desc']],
            ajax: {
                url: dataUrl,
                type: 'GET',
                data: function (d) {
                    d.filter_start_date = $filterStartDate.val();
                    d.filter_end_date = $filterEndDate.val();
                    d.filter_status = $filterStatus.val();
                    d.filter_kota = $filterKota.val();
                    d.filter_pelaksana = $filterPelaksana.val();
                }
            },
            columns: columns,
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            },
            drawCallback: function () {
                $('[data-toggle="tooltip"]').tooltip('dispose').tooltip({
                    container: 'body',
                    trigger: 'hover',
                    boundary: 'window'
                });
            }
        });

        // Trigger reload on filter changes
        $filterStartDate.on('change', function () { dt.ajax.reload(); });
        $filterEndDate.on('change', function () { dt.ajax.reload(); });
        $filterStatus.on('change', function () { dt.ajax.reload(); });
        $filterKota.on('change', function () { dt.ajax.reload(); });
        $filterPelaksana.on('change', function () { dt.ajax.reload(); });

        // Reset button
        $('#btn-reset-filter').on('click', function () {
            $filterStartDate.val('<?= date('Y-01-01'); ?>');
            $filterEndDate.val('<?= date('Y-m-t'); ?>');
            
            // Turn off listeners temporarily to avoid multiple updates
            $filterStatus.off('change');
            $filterKota.off('change');
            $filterPelaksana.off('change');
            
            $filterStatus.val('').trigger('change');
            $filterKota.val('').trigger('change');
            $filterPelaksana.val('').trigger('change');
            
            // Re-bind listeners
            $filterStatus.on('change', function () { dt.ajax.reload(); });
            $filterKota.on('change', function () { dt.ajax.reload(); });
            $filterPelaksana.on('change', function () { dt.ajax.reload(); });
            
            dt.ajax.reload();
        });

        if (canUploadVerified) {
            // Handle click on upload verified button (using delegation)
            $table.on('click', '.btn-upload-verified', function () {
                const $btn = $(this);
                const id = $btn.data('id');
                const nomor = $btn.data('nomor');
                const existing = $btn.data('existing');

                const $modal = $('#modal-upload-verified');
                const $form = $('#form-upload-verified');
                
                // Set action dynamically
                $form.attr('action', '<?= site_url("admin/surat/perjalanan-dinas"); ?>/' + id + '/upload-verified');
                
                // Set label nomor
                $('#upload_nomor_label').text(nomor);
                
                // Reset file input label
                $modal.find('.custom-file-input').val('');
                $modal.find('.custom-file-label').html('Pilih file PDF...');

                // Handle existing file preview
                const $container = $('#existing_verified_file_container');
                const $link = $('#existing_verified_file_link');
                if (existing && existing !== '') {
                    $link.attr('href', '<?= media_url(""); ?>' + '/' + existing);
                    $container.removeClass('d-none');
                } else {
                    $link.attr('href', '#');
                    $container.addClass('d-none');
                }

                $modal.modal('show');
            });

            // Update file label on file selection
            $(document).on('change', '.custom-file-input', function (e) {
                let fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file (PDF, JPG, JPEG, PNG)';
                $(this).next('.custom-file-label').html(fileName);
            });
        }

        // Delete button handler
        $table.on('click', '.btn-delete', function () {
            const id = $(this).data('id');
            $('#btnConfirmDelete').attr('href', '<?= site_url("admin/surat/perjalanan-dinas"); ?>/' + id + '/hapus');
            $('#deleteModal').modal('show');
        });

        // Cetak Berdasarkan Periode handler
        $('#btn-cetak-periode').on('click', function () {
            const start = $filterStartDate.val();
            const end = $filterEndDate.val();

            if (!start || !end) {
                alert('Silakan tentukan Tanggal Mulai dan Tanggal Selesai terlebih dahulu.');
                return;
            }

            const url = '<?= site_url("admin/surat/perjalanan-dinas/cetak-periode"); ?>?start_date=' + encodeURIComponent(start) + '&end_date=' + encodeURIComponent(end);
            window.open(url, '_blank');
        });
        window.openEditModal = function(url) {
            $('#iframeEditLaporan').attr('src', url);
            $('#modalEditLaporan').modal('show');
        };

        window.closeModalAndReload = function(msg) {
            $('#modalEditLaporan').modal('hide');
            $('#iframeEditLaporan').attr('src', '');
            if (typeof dt !== 'undefined' && dt && typeof dt.ajax.reload === 'function') {
                dt.ajax.reload(null, false);
            }
            if (msg && window.Swal && typeof window.Swal.fire === 'function') {
                window.Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: msg,
                    timer: 2500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            }
        };
        
        // Bersihkan iframe saat modal ditutup
        $('#modalEditLaporan').on('hidden.bs.modal', function () {
            $('#iframeEditLaporan').attr('src', '');
        });

    })();
</script>
<?= $this->endSection(); ?>
