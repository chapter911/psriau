<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('favicon.ico', 'Favicon::index');
$routes->get('tentang-kami', 'About::index');

$routes->get('acara', 'Events::index');
$routes->get('acara/(:segment)', 'Events::show/$1');

$routes->get('instagram', 'Articles::index');
$routes->get('instagram/(:segment)', 'Articles::show/$1');
$routes->addRedirect('berita', 'instagram', 301);
$routes->addRedirect('berita/(.*)', 'instagram/$1', 301);

$routes->get('kegiatan-lapangan/share/(:segment)', 'Admin\\Dokumentasi::sharedGallery/$1');
$routes->get('kegiatan-lapangan/share/(:segment)/download-zip', 'Admin\\Dokumentasi::sharedDownloadZip/$1');
$routes->get('kegiatan-lapangan/share/(:segment)/download-photo/(:num)', 'Admin\\Dokumentasi::sharedDownloadPhoto/$1/$2');
$routes->get('kegiatan/share/(:segment)', 'Admin\\Dokumentasi::sharedGallery/$1');
$routes->get('kegiatan/share/(:segment)/download-zip', 'Admin\\Dokumentasi::sharedDownloadZip/$1');
$routes->get('kegiatan/share/(:segment)/download-photo/(:num)', 'Admin\\Dokumentasi::sharedDownloadPhoto/$1/$2');
$routes->get('simak/share/(:segment)', 'Admin\\Kontrak::sharedSimak/$1');
$routes->post('simak/share/(:segment)/otp/request', 'Admin\\Kontrak::sharedRequestOtp/$1');
$routes->post('simak/share/(:segment)/otp/verify', 'Admin\\Kontrak::sharedVerifyOtp/$1');
$routes->get('simak/share/(:segment)/otp/touch', 'Admin\\Kontrak::sharedTouchOtp/$1');
$routes->post('simak/share/(:segment)/upload', 'Admin\\Kontrak::sharedUploadSimakDokumen/$1');
$routes->get('simak/share/(:segment)/download-dokumen/(:num)', 'Admin\\Kontrak::sharedDownloadDokumen/$1/$2');

$routes->get('privacy-policy', 'Legal::privacy');
$routes->get('terms-of-service', 'Legal::terms');

// Gateball Tournament Routes
$routes->get('gateball', 'Gateball::index');
$routes->get('gateball/match/(:num)', 'Gateball::match/$1');
$routes->get('gateball/api/data', 'Gateball::apiData');
$routes->post('gateball/api/verify-auth', 'Gateball::apiVerifyAuth');
$routes->get('gateball/api/match/(:num)', 'Gateball::apiMatchData/$1');
$routes->post('gateball/api/match/(:num)/update', 'Gateball::apiUpdateMatchLive/$1');
$routes->match(['get', 'post'], 'gateball/api/match/(:num)/swap-teams', 'Gateball::apiSwapMatchTeams/$1');
$routes->post('gateball/api/update-score', 'Gateball::apiUpdateScore');
$routes->post('gateball/api/batch-update', 'Gateball::apiBatchUpdate');
$routes->post('gateball/api/reorder-matches', 'Gateball::apiReorderMatches');
$routes->post('gateball/api/reset', 'Gateball::apiReset');

// Tenis Meja Tournament Routes (Public - No Login Required)
$routes->get('tenismeja', 'TenisMeja::index');
$routes->addRedirect('tenis-meja', 'tenismeja', 301);
$routes->get('tenismeja/api/data', 'TenisMeja::apiData');
$routes->post('tenismeja/api/setup', 'TenisMeja::apiSetup');
$routes->post('tenismeja/api/acak-posisi', 'TenisMeja::apiAcakPosisi');
$routes->post('tenismeja/api/update-match', 'TenisMeja::apiUpdateMatch');
$routes->post('tenismeja/api/reset', 'TenisMeja::apiReset');
$routes->get('tenismeja/pdf', 'TenisMeja::exportPdf');

// OAuth routes for Google Drive
$routes->get('oauth/connect', 'Oauth::connect');
$routes->get('oauth/callback', 'Oauth::callback');
$routes->get('oauth/success', 'Oauth::success');
$routes->get('oauth/status', 'Oauth::status');
$routes->get('oauth/disconnect', 'Oauth::disconnect');
// Media streaming fallback removed — serve assets directly from /public

$routes->get('masuk', 'Auth::loginForm');
$routes->post('masuk', 'Auth::login');
$routes->get('keluar', 'Auth::logout');
$routes->get('forbidden', 'Home::forbidden');

// Public Approval Routes for Disposisi Perjalanan Dinas (Token Secured - No Login Required)
$routes->match(['get', 'post'], 'admin/surat/perjalanan-dinas/disposisi/(:num)/setujui', 'Admin\DisposisiPerjalananDinas::setujui/$1');
$routes->match(['get', 'post'], 'admin/surat/perjalanan-dinas/disposisi/(:num)/tolak', 'Admin\DisposisiPerjalananDinas::tolak/$1');

$routes->group('admin', ['filter' => 'auth:admin,editor'], static function ($routes): void {
	$routes->get('/', 'Admin\\Dashboard::index');
	$routes->get('tutorial', 'Admin\\Tutorial::index');
	$routes->get('map', 'Admin\\Dashboard::map');
	$routes->get('map/perjalanan', 'Admin\\Dashboard::mapPerjalanan');
	$routes->get('dashboard/map', 'Admin\\Dashboard::map');
	$routes->get('dashboard/map-perjalanan', 'Admin\\Dashboard::mapPerjalanan');
	$routes->get('dashboard/map-perjalanan-data', 'Admin\\Dashboard::mapPerjalananData');
	$routes->get('dashboard/map-perjalanan-export-excel', 'Admin\\Dashboard::mapPerjalananExportExcel');
	$routes->get('dashboard/map-perjalanan-export-pdf', 'Admin\\Dashboard::mapPerjalananExportPdf');
	$routes->post('dashboard/map-perjalanan-rab-save', 'Admin\\Dashboard::mapPerjalananRabSave');
	$routes->post('dashboard/map-perjalanan-rab-reset', 'Admin\\Dashboard::mapPerjalananRabReset');
	$routes->get('dashboard/map-data', 'Admin\\Dashboard::mapData');
	$routes->get('dashboard/map-kecamatan-options', 'Admin\\Dashboard::mapKecamatanOptions');
	$routes->get('dashboard/map-detail', 'Admin\\Dashboard::mapDetail');
	$routes->get('dashboard/map-contour-data', 'Admin\\Dashboard::mapContourData');
	$routes->get('dashboard/calendar-events', 'Admin\\Dashboard::calendarEvents');

	// Update password user
	$routes->get('password', 'Admin\\Password::index');
	$routes->post('password/update', 'Admin\\Password::update');

	// Profil saya (self-service user)
	$routes->get('profil', 'Admin\\Profile::index');
	$routes->post('profil/update', 'Admin\\Profile::update');

	$routes->match(['get', 'post'], 'pengaturan-home', 'Admin\\HomeSetting::index');
	$routes->match(['get', 'post'], 'pengaturan/application', 'Admin\\Setting::application');
	$routes->post('pengaturan/application/reset-sidebar', 'Admin\\Setting::resetSidebarDefaults');
	$routes->post('pengaturan/application/clear-cache', 'Admin\\Setting::clearCache');
	$routes->post('pengaturan/application/clean-old-logs', 'Admin\\Setting::cleanOldLogs');
	$routes->get('pengaturan/application/backup/download/(:segment)', 'Admin\\Setting::downloadBackup/$1');
	$routes->post('pengaturan/application/backup/delete/(:segment)', 'Admin\\Setting::deleteBackup/$1');
	$routes->post('pengaturan/application/test-email', 'Admin\\Setting::testEmail');
	$routes->post('pengaturan/application/git-pull', 'Admin\\Setting::gitPull');
	$routes->post('pengaturan/application/merge-database', 'Admin\\Setting::mergeDatabase');
	$routes->post('pengaturan/application/extract-database', 'Admin\Setting::extractDatabase');
	$routes->get('pengaturan/application/database-tables', 'Admin\Setting::databaseTables');
	$routes->get('pengaturan/application/prod-db-tables', 'Admin\Setting::prodDbTables');
	$routes->get('pengaturan/application/prod-db-dump', 'Admin\Setting::prodDbDump');
	$routes->post('dev/sync-prod-db/tables', 'Admin\DevDbSync::fetchTables');
	$routes->post('dev/sync-prod-db/pull-batch', 'Admin\DevDbSync::pullBatch');
	$routes->post('dev/sync-prod-db/disconnect', 'Admin\DevDbSync::disconnect');
	$routes->get('pengaturan/application/error-log-dates', 'Admin\\Setting::errorLogDates');
	$routes->get('pengaturan/application/error-logs', 'Admin\\Setting::errorLogsByDate');
	$routes->get('pengaturan/menus', 'Admin\\Setting::menus');
	$routes->post('pengaturan/menus/save', 'Admin\\Setting::menusSave');
	$routes->post('pengaturan/menus/tambah', 'Admin\\Setting::createMenu');
	$routes->post('pengaturan/menus/(:segment)/ubah', 'Admin\\Setting::updateMenu/$1');
	$routes->post('pengaturan/menus/(:segment)/icon', 'Admin\\Setting::updateMenuIcon/$1');
	$routes->post('pengaturan/menus/(:segment)/hapus', 'Admin\\Setting::deleteMenu/$1');
	$routes->get('pengaturan/api', 'ApiDocs::index');
	$routes->get('utility/user', 'Admin\\Utility::user');
	$routes->get('utility/user/list', 'Admin\\Utility::userList');
	$routes->post('utility/user/tambah', 'Admin\\Utility::userCreate');
	$routes->post('utility/user/(:num)/ubah', 'Admin\\Utility::userUpdate/$1');
	$routes->post('utility/user/(:num)/reset-password', 'Admin\\Utility::userResetPassword/$1');
	$routes->post('utility/user/(:num)/hapus', 'Admin\\Utility::userDelete/$1');
	$routes->get('utility/role', 'Admin\\Utility::userRole');
	$routes->post('utility/role/tambah', 'Admin\\Utility::roleCreate');
	$routes->get('utility/role/access/(:num)', 'Admin\\Utility::userRoleAccess/$1');
	$routes->post('utility/role/access/save', 'Admin\\Utility::userRoleAccessSave');
	$routes->get('utility/user-group', 'Admin\\Utility::userGroup');
	$routes->get('utility/user-group/access/(:num)', 'Admin\\Utility::userGroupAccess/$1');
	$routes->post('utility/user-group/access/save', 'Admin\\Utility::userGroupAccessSave');
	$routes->get('history', 'Admin\\History::index');
	$routes->get('history/activity', 'Admin\\History::index');
	$routes->get('history/login', 'Admin\\History::login');
	$routes->post('history/login/ip-block', 'Admin\\History::ipBlock');
	$routes->post('history/login/ip-whitelist', 'Admin\\History::ipWhitelist');
	$routes->post('history/login/ip-remove', 'Admin\\History::ipRuleRemove');
	$routes->get('history/edit', 'Admin\\History::edit');
	$routes->get('history/delete', 'Admin\\History::delete');
	$routes->get('kontrak/paket', 'Admin\\Kontrak::paket');
	$routes->post('kontrak/paket/tambah', 'Admin\\Kontrak::createPaket');
	$routes->post('kontrak/paket/(:num)/kop-surat', 'Admin\\Kontrak::updatePaketKopSurat/$1');
	$routes->post('kontrak/paket/syarat-umum', 'Admin\\Kontrak::updateSyaratUmum');
	$routes->get('kontrak/syarat-umum/jabatan', 'Admin\\Kontrak::getJabaranSyaratUmum');
	$routes->post('kontrak/syarat-umum/get', 'Admin\\Kontrak::getSyaratUmumByPaketId');
	$routes->post('kontrak/syarat-umum/save', 'Admin\\Kontrak::saveSyaratUmumByJabatan');
	$routes->get('kontrak/simak/konstruksi', 'Admin\\Kontrak::simakKonstruksi');
	$routes->get('kontrak/simak/konstruksi/export/html', 'Admin\\Kontrak::exportSimakKonstruksiHtml');
	$routes->get('kontrak/simak/konstruksi/export/excel', 'Admin\\Kontrak::exportSimakKonstruksiExcel');
	$routes->get('kontrak/simak/konsultasi', 'Admin\\Kontrak::simakKonsultasi');
	$routes->get('kontrak/simak/konsultasi/export/html', 'Admin\\Kontrak::exportSimakKonsultasiHtml');
	$routes->get('kontrak/simak/konsultasi/export/excel', 'Admin\\Kontrak::exportSimakKonsultasiExcel');
	$routes->post('kontrak/simak/konstruksi/import', 'Admin\\Kontrak::importSimak');
	$routes->get('kontrak/simak/konstruksi/template', 'Admin\\Kontrak::exportSimakTemplate');
	$routes->post('kontrak/simak/konstruksi/tambah', 'Admin\\Kontrak::createSimak');
	$routes->post('kontrak/simak/konstruksi/(:num)/ubah', 'Admin\\Kontrak::updateSimak/$1');
	$routes->post('kontrak/simak/konstruksi/(:num)/verifikasi', 'Admin\\Kontrak::saveSimakVerifikasi/$1');
	$routes->post('kontrak/simak/konstruksi/(:num)/verifikasi/upload', 'Admin\\Kontrak::uploadSimakVerifikasiDokumen/$1');
	$routes->post('kontrak/simak/konstruksi/(:num)/admin-upload-dokumen', 'Admin\\Kontrak::adminUploadSimakDokumen/$1');
	$routes->post('kontrak/simak/konstruksi/(:num)/share', 'Admin\\Kontrak::createSimakShare/$1');
	$routes->post('kontrak/simak/konstruksi/(:num)/share/deactivate', 'Admin\\Kontrak::deactivateSimakShare/$1');
	$routes->post('kontrak/simak/konstruksi/(:num)/hapus', 'Admin\\Kontrak::deleteSimak/$1');
	$routes->get('kontrak/simak/konstruksi/verifikasi-dokumen/(:num)', 'Admin\\Kontrak::viewSimakVerifikasiDokumen/$1');
	$routes->post('kontrak/simak/konstruksi/salin-dokumen-gdrive/(:num)', 'Admin\\Kontrak::salinDokumenGoogleDrive/$1');
	$routes->post('kontrak/simak/konstruksi/simpan-link-gdrive/(:num)', 'Admin\\Kontrak::simpanLinkBaruGoogleDrive/$1');
	$routes->get('kontrak/simak/konstruksi/(:num)', 'Admin\\Kontrak::detailSimak/$1');
	$routes->get('kontrak/simak/konstruksi/(:num)/export/excel', 'Admin\\Kontrak::exportSimakKonstruksiDetailExcel/$1');
	$routes->get('kontrak/simak/konstruksi/(:num)/export/html', 'Admin\\Kontrak::exportSimakKonstruksiDetailHtml/$1');
	$routes->get('kontrak/simak/konstruksi/(:num)/export/zip', 'Admin\\Kontrak::downloadSimakKonstruksiZip/$1');

	// SIMAK Jasa Konsultansi Routes
	$routes->post('kontrak/simak/konsultasi/import', 'Admin\\Kontrak::importSimakKonsultasi');
	$routes->get('kontrak/simak/konsultasi/template', 'Admin\\Kontrak::exportSimakKonsultasiTemplate');
	$routes->post('kontrak/simak/konsultasi/tambah', 'Admin\\Kontrak::createSimakKonsultasi');
	$routes->post('kontrak/simak/konsultasi/(:num)/ubah', 'Admin\\Kontrak::updateSimakKonsultasi/$1');
	$routes->post('kontrak/simak/konsultasi/(:num)/verifikasi', 'Admin\\Kontrak::saveSimakKonsultasiVerifikasi/$1');
	$routes->post('kontrak/simak/konsultasi/(:num)/verifikasi/upload', 'Admin\\Kontrak::uploadSimakKonsultasiVerifikasiDokumen/$1');
	$routes->post('kontrak/simak/konsultasi/(:num)/admin-upload-dokumen', 'Admin\\Kontrak::adminUploadSimakKonsultasiDokumen/$1');
	$routes->post('kontrak/simak/konsultasi/(:num)/share', 'Admin\\Kontrak::createSimakKonsultasiShare/$1');
	$routes->post('kontrak/simak/konsultasi/(:num)/share/deactivate', 'Admin\\Kontrak::deactivateSimakKonsultasiShare/$1');
	$routes->post('kontrak/simak/konsultasi/(:num)/hapus', 'Admin\\Kontrak::deleteSimakKonsultasi/$1');
	$routes->get('kontrak/simak/konsultasi/verifikasi-dokumen/(:num)', 'Admin\\Kontrak::viewSimakKonsultasiVerifikasiDokumen/$1');
	$routes->post('kontrak/simak/konsultasi/salin-dokumen-gdrive/(:num)', 'Admin\\Kontrak::salinDokumenGoogleDrive/$1');
	$routes->post('kontrak/simak/konsultasi/simpan-link-gdrive/(:num)', 'Admin\\Kontrak::simpanLinkBaruGoogleDrive/$1');
	$routes->get('kontrak/simak/konsultasi/(:num)', 'Admin\\Kontrak::detailSimakKonsultasi/$1');
	$routes->get('kontrak/simak/konsultasi/(:num)/export/excel', 'Admin\\Kontrak::exportSimakKonsultasiDetailExcel/$1');
	$routes->get('kontrak/simak/konsultasi/(:num)/export/html', 'Admin\\Kontrak::exportSimakKonsultasiDetailHtml/$1');
	$routes->get('kontrak/simak/konsultasi/(:num)/export/zip', 'Admin\\Kontrak::downloadSimakKonsultasiZip/$1');

	// SURKET KINERJA TA Routes
	$routes->get('kontrak/surket-kinerja-ta', 'Admin\\SurketKinerjaTa::index');
	$routes->get('kontrak/surket-kinerja-ta/data', 'Admin\\SurketKinerjaTa::data');
	$routes->get('kontrak/surket-kinerja-ta/export-pdf', 'Admin\\SurketKinerjaTa::exportPdf');
	$routes->post('kontrak/surket-kinerja-ta/simpan', 'Admin\\SurketKinerjaTa::simpan');
	$routes->get('kontrak/surket-kinerja-ta/(:num)/detail', 'Admin\\SurketKinerjaTa::detail/$1');
	$routes->post('kontrak/surket-kinerja-ta/(:num)/ubah', 'Admin\\SurketKinerjaTa::ubah/$1');
	$routes->post('kontrak/surket-kinerja-ta/(:num)/hapus', 'Admin\\SurketKinerjaTa::hapus/$1');
	$routes->get('kontrak/surket-kinerja-ta/(:num)/unduh-docx', 'Admin\\SurketKinerjaTa::unduhDocx/$1');
	$routes->get('kontrak/surket-kinerja-ta/(:num)/cetak-pdf', 'Admin\\SurketKinerjaTa::cetakPdf/$1');
	
	// BAST Routes
	$routes->get('kontrak/bast', 'Admin\\Bast::index');
	$routes->get('kontrak/bast/data', 'Admin\\Bast::data');
	$routes->get('kontrak/bast/export-pdf', 'Admin\\Bast::exportPdf');
	$routes->post('kontrak/bast/simpan', 'Admin\\Bast::simpan');
	$routes->get('kontrak/bast/(:num)/detail', 'Admin\\Bast::detail/$1');
	$routes->post('kontrak/bast/(:num)/ubah', 'Admin\\Bast::ubah/$1');
	$routes->post('kontrak/bast/(:num)/hapus', 'Admin\\Bast::hapus/$1');
	$routes->get('kontrak/bast/(:num)/unduh-docx', 'Admin\\Bast::unduhDocx/$1');
	$routes->get('kontrak/bast/(:num)/cetak-pdf', 'Admin\\Bast::cetakPdf/$1');
	$routes->get('kontrak/bast/get-paket-info/(:num)', 'Admin\\Bast::getPaketInfo/$1');

	$routes->get('master/kop-surat', 'Admin\\KopSurat::index');
	$routes->get('master/kop-surat/unduh-word', 'Admin\\KopSurat::downloadWord');
	$routes->get('master/kop-surat/(:num)/unduh-word', 'Admin\\KopSurat::downloadWord/$1');
	$routes->match(['get', 'post'], 'master/kop-surat/tambah', 'Admin\\KopSurat::create');
	$routes->match(['get', 'post'], 'master/kop-surat/(:num)/ubah', 'Admin\\KopSurat::edit/$1');
	$routes->post('master/kop-surat/(:num)/status', 'Admin\\KopSurat::updateStatus/$1');
	$routes->post('master/kop-surat/(:num)/hapus', 'Admin\\KopSurat::delete/$1');

	// Master Dasar SPT
	$routes->get('master/dasar-spt', 'Admin\DasarSpt::index');
	$routes->post('master/dasar-spt/tambah', 'Admin\DasarSpt::create');
	$routes->post('master/dasar-spt/(:num)/ubah', 'Admin\DasarSpt::edit/$1');
	$routes->post('master/dasar-spt/(:num)/hapus', 'Admin\DasarSpt::delete/$1');

	// Master Mata Anggaran Routes
	$routes->get('master/mata-anggaran', 'Admin\MataAnggaran::index');
	$routes->post('master/mata-anggaran/tambah', 'Admin\MataAnggaran::create');
	$routes->post('master/mata-anggaran/(:num)/ubah', 'Admin\MataAnggaran::edit/$1');
	$routes->post('master/mata-anggaran/(:num)/status', 'Admin\MataAnggaran::updateStatus/$1');
	$routes->post('master/mata-anggaran/(:num)/hapus', 'Admin\MataAnggaran::delete/$1');

	// Master Tanggal Merah / Hari Libur Routes
	$routes->get('master/tanggal-merah', 'Admin\MasterTanggalMerah::index');
	$routes->post('master/tanggal-merah/fetch-api', 'Admin\MasterTanggalMerah::fetchApi');
	$routes->post('master/tanggal-merah/simpan-batch', 'Admin\MasterTanggalMerah::simpanBatch');
	$routes->post('master/tanggal-merah/tambah', 'Admin\MasterTanggalMerah::create');
	$routes->post('master/tanggal-merah/(:num)/ubah', 'Admin\MasterTanggalMerah::edit/$1');
	$routes->post('master/tanggal-merah/(:num)/hapus', 'Admin\MasterTanggalMerah::delete/$1');
	$routes->post('master/tanggal-merah/hapus-tahun/(:num)', 'Admin\MasterTanggalMerah::deleteYear/$1');
	$routes->get('master/tanggal-merah/export', 'Admin\MasterTanggalMerah::export');
	$routes->get('master/tanggal-merah/rekomendasi-cuti', 'Admin\MasterTanggalMerah::rekomendasiCuti');

	// Master Transportasi Routes
	$routes->get('master/transportasi', 'Admin\Transportasi::index');
	$routes->post('master/transportasi/tambah', 'Admin\Transportasi::create');
	$routes->post('master/transportasi/(:num)/ubah', 'Admin\Transportasi::edit/$1');
	$routes->post('master/transportasi/(:num)/hapus', 'Admin\Transportasi::delete/$1');

	// Master Biaya Routes (Transportasi, Penginapan, Harian Personel)
	$routes->get('master/biaya/transportasi', 'Admin\\MasterBiaya::transportasiIndex');
	$routes->post('master/biaya/transportasi/tambah', 'Admin\\MasterBiaya::transportasiCreate');
	$routes->post('master/biaya/transportasi/(:num)/ubah', 'Admin\\MasterBiaya::transportasiEdit/$1');
	$routes->post('master/biaya/transportasi/(:num)/hapus', 'Admin\\MasterBiaya::transportasiDelete/$1');
	$routes->get('master/biaya/penginapan', 'Admin\\MasterBiaya::penginapanIndex');
	$routes->post('master/biaya/penginapan/tambah', 'Admin\\MasterBiaya::penginapanCreate');
	$routes->post('master/biaya/penginapan/(:num)/ubah', 'Admin\\MasterBiaya::penginapanEdit/$1');
	$routes->post('master/biaya/penginapan/(:num)/hapus', 'Admin\\MasterBiaya::penginapanDelete/$1');
	$routes->get('master/biaya/harian', 'Admin\\MasterBiaya::harianIndex');
	$routes->post('master/biaya/harian/tambah', 'Admin\\MasterBiaya::harianCreate');
	$routes->post('master/biaya/harian/(:num)/ubah', 'Admin\\MasterBiaya::harianEdit/$1');
	$routes->post('master/biaya/harian/(:num)/hapus', 'Admin\\MasterBiaya::harianDelete/$1');

	$routes->get('master/sekolah', 'Admin\\MasterSekolah::index');
	$routes->get('master/sekolah/export', 'Admin\\MasterSekolah::export');
	$routes->post('master/sekolah/tambah', 'Admin\\MasterSekolah::create');
	$routes->post('master/sekolah/(:segment)/ubah', 'Admin\\MasterSekolah::edit/$1');
	$routes->get('master/pegawai', 'Admin\\Pegawai::index');
	$routes->get('master/pegawai/template', 'Admin\\Pegawai::downloadTemplate');
	$routes->get('master/pegawai/export', 'Admin\Pegawai::export');
	$routes->get('master/pegawai/export-pdf', 'Admin\Pegawai::exportPdf');
	$routes->post('master/pegawai/tambah', 'Admin\\Pegawai::create');
	$routes->post('master/pegawai/import', 'Admin\\Pegawai::import');
	$routes->post('master/pegawai/(:num)/ubah', 'Admin\\Pegawai::edit/$1');
	$routes->post('master/pegawai/(:num)/status', 'Admin\\Pegawai::updateStatus/$1');
	$routes->get('master/jabatan', 'Admin\Jabatan::index');
	$routes->get('master/jabatan/template', 'Admin\Jabatan::downloadTemplate');
	$routes->post('master/jabatan/tambah', 'Admin\Jabatan::create');
	$routes->post('master/jabatan/import', 'Admin\Jabatan::import');
	$routes->post('master/jabatan/(:num)/ubah', 'Admin\Jabatan::edit/$1');
	$routes->post('master/jabatan/(:num)/status', 'Admin\Jabatan::updateStatus/$1');
	// Master Struktur Organisasi Routes
	$routes->get('master/struktur-organisasi', 'Admin\StrukturOrganisasi::index');
	$routes->get('master/struktur-organisasi/cetak-pdf', 'Admin\StrukturOrganisasi::cetakPdf');
	$routes->get('master/struktur-organisasi/get-chart-data', 'Admin\StrukturOrganisasi::getChartData');
	$routes->post('master/struktur-organisasi/simpan', 'Admin\StrukturOrganisasi::saveNode');
	$routes->post('master/struktur-organisasi/simpan-batch', 'Admin\StrukturOrganisasi::saveBatchNodes');
	$routes->post('master/struktur-organisasi/update-judul-kelompok', 'Admin\StrukturOrganisasi::updateGroupTitle');
	$routes->post('master/struktur-organisasi/(:num)/hapus', 'Admin\StrukturOrganisasi::deleteNode/$1');
	$routes->post('master/struktur-organisasi/hapus', 'Admin\StrukturOrganisasi::deleteNode');
	$routes->get('master/paket', 'Admin\\Paket::index');
	$routes->post('master/paket/tambah', 'Admin\\Paket::create');
	$routes->post('master/paket/(:num)/ubah', 'Admin\\Paket::edit/$1');
	$routes->get('master/wilayah', 'Admin\\MasterWilayah::wilayah');
	$routes->get('master/provinsi', 'Admin\\MasterWilayah::provinsi');
	$routes->post('master/provinsi/tambah', 'Admin\\MasterWilayah::provinsiCreate');
	$routes->post('master/provinsi/(:segment)/ubah', 'Admin\\MasterWilayah::provinsiEdit/$1');
	$routes->get('master/kabupaten', 'Admin\\MasterWilayah::kabupaten');
	$routes->post('master/kabupaten/tambah', 'Admin\\MasterWilayah::kabupatenCreate');
	$routes->post('master/kabupaten/(:segment)/(:segment)/ubah', 'Admin\\MasterWilayah::kabupatenEdit/$1/$2');
	$routes->get('master/kecamatan', 'Admin\\MasterWilayah::kecamatan');
	$routes->post('master/kecamatan/tambah', 'Admin\\MasterWilayah::kecamatanCreate');
	$routes->post('master/kecamatan/(:segment)/(:segment)/(:segment)/ubah', 'Admin\\MasterWilayah::kecamatanEdit/$1/$2/$3');
	$routes->get('master/kelurahan', 'Admin\\MasterWilayah::kelurahan');
	$routes->post('master/kelurahan/tambah', 'Admin\\MasterWilayah::kelurahanCreate');
	$routes->post('master/kelurahan/(:segment)/(:segment)/(:segment)/(:segment)/ubah', 'Admin\\MasterWilayah::kelurahanEdit/$1/$2/$3/$4');
	$routes->get('master/simak/konstruksi', 'Admin\\MasterSimak::konstruksi');
	$routes->get('master/simak/konstruksi/export', 'Admin\\MasterSimak::konstruksiExport');
	$routes->post('master/simak/konstruksi/import', 'Admin\\MasterSimak::konstruksiImport');
	$routes->post('master/simak/konstruksi/import/apply', 'Admin\\MasterSimak::konstruksiImportApply');
	$routes->get('master/simak/konsultasi', 'Admin\\MasterSimak::konsultasi');
	$routes->post('master/simak/konstruksi/tambah', 'Admin\\MasterSimak::konstruksiCreate');
	$routes->post('master/simak/konstruksi/(:num)/ubah', 'Admin\\MasterSimak::konstruksiUpdate/$1');
	$routes->post('master/simak/konstruksi/(:num)/status', 'Admin\\MasterSimak::konstruksiUpdateStatus/$1');
	$routes->post('master/simak/konstruksi/simpan-hirarki', 'Admin\\MasterSimak::konstruksiSaveHierarchy');
	$routes->post('master/simak/konstruksi/(:num)/hapus', 'Admin\\MasterSimak::konstruksiDelete/$1');
	$routes->post('master/simak/konsultasi/tambah', 'Admin\\MasterSimak::konsultasiCreate');
	$routes->post('master/simak/konstruksi/(:num)/share-visibility', 'Admin\MasterSimak::konstruksiUpdateShareVisibility/$1');
	$routes->post('master/simak/konsultasi/(:num)/ubah', 'Admin\\MasterSimak::konsultasiUpdate/$1');
	$routes->post('master/simak/konsultasi/(:num)/status', 'Admin\\MasterSimak::konsultasiUpdateStatus/$1');
	$routes->post('master/simak/konsultasi/simpan-hirarki', 'Admin\\MasterSimak::konsultasiSaveHierarchy');
	$routes->post('master/simak/konsultasi/(:num)/share-visibility', 'Admin\MasterSimak::konsultasiUpdateShareVisibility/$1');
	$routes->post('master/simak/konsultasi/(:num)/hapus', 'Admin\\MasterSimak::konsultasiDelete/$1');
	$routes->get('kontrak/ki/(:num)', 'Admin\\Kontrak::ki/$1');
	$routes->post('kontrak/ki/(:num)/tambah', 'Admin\\Kontrak::createKi/$1');
	$routes->post('kontrak/ki/(:num)/(:num)/ubah', 'Admin\\Kontrak::updateKi/$1/$2');
	$routes->post('kontrak/ki/(:num)/import', 'Admin\\Kontrak::importKi/$1');
	$routes->get('kontrak/ki/(:num)/export', 'Admin\\Kontrak::exportKi/$1');
	$routes->post('kontrak/ki/(:num)/export-batch', 'Admin\\Kontrak::exportBatchKi/$1');

	// Konsultan Individual Routes
	$routes->get('konsultan-individual/kontrak', 'Admin\\KonsultanIndividual::kontrak');
	$routes->get('konsultan-individual/kontrak/data', 'Admin\\KonsultanIndividual::kontrakData');
	$routes->post('konsultan-individual/kontrak/tambah', 'Admin\\KonsultanIndividual::kontrakUpload');
	$routes->post('konsultan-individual/kontrak/(:num)/hapus', 'Admin\\KonsultanIndividual::kontrakDelete/$1');
	$routes->get('konsultan-individual/kontrak/(:num)/preview', 'Admin\\KonsultanIndividual::kontrakPreview/$1');
	$routes->get('konsultan-individual/kontrak/(:num)/download', 'Admin\\KonsultanIndividual::kontrakDownload/$1');

	$routes->get('konsultan-individual/laporan-bulanan', 'Admin\\KonsultanIndividual::laporanBulanan');
	$routes->get('konsultan-individual/laporan-bulanan/data', 'Admin\\KonsultanIndividual::laporanBulananData');
	$routes->post('konsultan-individual/laporan-bulanan/tambah', 'Admin\\KonsultanIndividual::laporanBulananUpload');
	$routes->post('konsultan-individual/laporan-bulanan/(:num)/hapus', 'Admin\\KonsultanIndividual::laporanBulananDelete/$1');
	$routes->get('konsultan-individual/laporan-bulanan/(:num)/preview', 'Admin\\KonsultanIndividual::laporanBulananPreview/$1');
	$routes->get('konsultan-individual/laporan-bulanan/(:num)/download', 'Admin\\KonsultanIndividual::laporanBulananDownload/$1');

	$routes->get('laporan', 'Admin\\Laporan::index');
	$routes->get('laporan/harian', 'Admin\\Laporan::harian');
	$routes->get('laporan/harian/(:num)', 'Admin\\Laporan::harianDetail/$1');
	$routes->post('laporan/harian/sekolah/tambah', 'Admin\\Laporan::createHarianTitle');
	$routes->post('laporan/harian/sekolah/(:num)/hapus', 'Admin\\Laporan::deleteHarianTitle/$1');
	$routes->post('laporan/harian/tambah', 'Admin\\Laporan::createHarian');
	$routes->post('laporan/harian/(:num)/hapus', 'Admin\\Laporan::deleteHarian/$1');
	$routes->get('laporan/mingguan', 'Admin\\Laporan::mingguan');
	$routes->post('laporan/mingguan/tambah', 'Admin\\Laporan::createMingguan');
	$routes->get('laporan/perjalanan-dinas', 'Admin\\Laporan::perjalananDinas');
	$routes->match(['get', 'post'], 'laporan/perjalanan-dinas/buat', 'Admin\\Laporan::perjalananDinasBuat');
	$routes->get('laporan/perjalanan-dinas/(:num)/dokumen', 'Admin\\Laporan::perjalananDinasDokumen/$1');
	$routes->post('laporan/perjalanan-dinas/(:num)/upload-verified', 'Admin\\Laporan::perjalananDinasUploadVerified/$1');
	$routes->get('laporan/perjalanan-dinas/(:num)/hapus', 'Admin\\Laporan::perjalananDinasHapus/$1');

	// RAB Per Gedung Routes
	$routes->get('laporan/rab-gedung', 'Admin\RabGedung::index');
	$routes->get('laporan/rab-gedung/detail-semua', 'Admin\RabGedung::detailSemua');
	$routes->get('laporan/rab-gedung/export-excel', 'Admin\RabGedung::exportExcel');
	$routes->get('laporan/rab-gedung/detail/(:num)', 'Admin\RabGedung::detail/$1');
	$routes->get('laporan/rab-gedung/data', 'Admin\RabGedung::data');
	$routes->post('laporan/rab-gedung/tambah', 'Admin\RabGedung::create');
	$routes->post('laporan/rab-gedung/(:num)/ubah', 'Admin\RabGedung::edit/$1');
	$routes->post('laporan/rab-gedung/(:num)/hapus', 'Admin\RabGedung::delete/$1');
	$routes->post('laporan/rab-gedung/import', 'Admin\RabGedung::import');
	$routes->post('laporan/rab-gedung/sekolah/(:num)/ubah-paket', 'Admin\RabGedung::updateSekolahPaket/$1');

	// Rekapitulasi Mingguan Routes
	$routes->get('laporan/rekap-mingguan', 'Admin\RekapMingguan::index');
	$routes->get('laporan/rekap-mingguan/show/(:num)', 'Admin\RekapMingguan::show/$1');
	$routes->get('laporan/rekap-mingguan/export/(:num)', 'Admin\RekapMingguan::export/$1');
	$routes->get('laporan/rekap-mingguan/detail/(:num)', 'Admin\RekapMingguan::detail/$1');
	$routes->get('laporan/rekap-mingguan/data-detail/(:num)', 'Admin\RekapMingguan::dataDetail/$1');
	$routes->post('laporan/rekap-mingguan/tambah', 'Admin\RekapMingguan::create');
	$routes->post('laporan/rekap-mingguan/(:num)/ubah', 'Admin\RekapMingguan::edit/$1');
	$routes->post('laporan/rekap-mingguan/(:num)/hapus', 'Admin\RekapMingguan::delete/$1');
	$routes->post('laporan/rekap-mingguan/import', 'Admin\RekapMingguan::import');

	// Laporan Lapangan (Mobile API submissions)
	$routes->get('laporan/lapangan', 'Admin\LaporanLapangan::index');
	$routes->get('laporan/lapangan/detail/(:segment)/(:num)', 'Admin\LaporanLapangan::detail/$1/$2');
	$routes->get('laporan/lapangan/(:num)', 'Admin\LaporanLapangan::detailLegacy/$1');

	// Surat Routes - Perjalanan Dinas (alias dari Laporan)
	$routes->get('surat/perjalanan-dinas', 'Admin\\Laporan::perjalananDinas');
	$routes->get('surat/perjalanan-dinas/surat-tugas', 'Admin\\Laporan::suratTugas');
	$routes->get('surat/perjalanan-dinas/cetak-periode', 'Admin\\Laporan::perjalananDinasCetakPeriode');
	$routes->match(['get', 'post'], 'surat/perjalanan-dinas/buat', 'Admin\\Laporan::perjalananDinasBuat');
	$routes->get('surat/perjalanan-dinas/(:num)/dokumen', 'Admin\\Laporan::perjalananDinasDokumen/$1');
	$routes->post('surat/perjalanan-dinas/(:num)/upload-verified', 'Admin\\Laporan::perjalananDinasUploadVerified/$1');
	$routes->match(['get', 'post'], 'surat/perjalanan-dinas/(:num)/ubah', 'Admin\\Laporan::perjalananDinasEdit/$1');
	$routes->get('surat/perjalanan-dinas/(:num)/hapus', 'Admin\\Laporan::perjalananDinasHapus/$1');
	$routes->post('surat/perjalanan-dinas/(:num)/verify', 'Admin\Laporan::perjalananDinasVerify/$1');
	$routes->get('surat/perjalanan-dinas/(:num)/cetak-spt', 'Admin\Laporan::perjalananDinasCetakSpt/$1');
	$routes->get('surat/perjalanan-dinas/(:num)/cetak-daftar-nominatif', 'Admin\Laporan::perjalananDinasCetakDaftarNominatif/$1');
	$routes->get('surat/perjalanan-dinas/(:num)/cetak-sppd', 'Admin\Laporan::perjalananDinasCetakSppd/$1');
	$routes->get('surat/perjalanan-dinas/(:num)/cetak-kwitansi', 'Admin\Laporan::perjalananDinasCetakKwitansi/$1');
	$routes->post('surat/perjalanan-dinas/set-last-number', 'Admin\Laporan::setLastKodeNomor');

	// Surat Routes - Lupa Absen
	$routes->get('surat/lupa-absen', 'Admin\LupaAbsen::index');
	$routes->match(['get', 'post'], 'surat/lupa-absen/buat', 'Admin\LupaAbsen::buat');
	$routes->match(['get', 'post'], 'surat/lupa-absen/(:num)/ubah', 'Admin\LupaAbsen::ubah/$1');
	$routes->get('surat/lupa-absen/(:num)/pdf', 'Admin\LupaAbsen::pdf/$1');
	$routes->get('surat/lupa-absen/(:num)/hapus', 'Admin\LupaAbsen::hapus/$1');
	$routes->get('surat/lupa-absen/(:num)/approve', 'Admin\LupaAbsen::approve/$1');
	$routes->get('surat/lupa-absen/(:num)/reject', 'Admin\LupaAbsen::reject/$1');

	// Surat Routes - Cuti
	$routes->get('surat/cuti', 'Admin\SuratCuti::index');
	$routes->match(['get', 'post'], 'surat/cuti/hitung-hari', 'Admin\SuratCuti::hitungHari');
	$routes->match(['get', 'post'], 'surat/cuti/buat', 'Admin\SuratCuti::buat');
	$routes->get('surat/cuti/(:num)/detail', 'Admin\SuratCuti::detail/$1');
	$routes->match(['get', 'post'], 'surat/cuti/(:num)/ubah', 'Admin\SuratCuti::ubah/$1');
	$routes->match(['get', 'post'], 'surat/cuti/(:num)/hapus', 'Admin\SuratCuti::hapus/$1');
	$routes->match(['get', 'post'], 'surat/cuti/(:num)/setujui', 'Admin\SuratCuti::setujui/$1');
	$routes->match(['get', 'post'], 'surat/cuti/(:num)/tolak', 'Admin\SuratCuti::tolak/$1');
	$routes->get('surat/cuti/(:num)/export-pdf', 'Admin\SuratCuti::exportPdf/$1');
	$routes->get('surat/cuti/(:num)/export-word', 'Admin\SuratCuti::exportWord/$1');
	$routes->get('surat/cuti/export-word-kosong', 'Admin\SuratCuti::exportWordKosong');
	$routes->match(['get', 'post'], 'surat/cuti/export-excel', 'Admin\SuratCuti::exportExcel');
	$routes->match(['get', 'post'], 'surat/cuti/preview-rekap', 'Admin\SuratCuti::previewRekap');

	// Surat Routes - Disposisi Perjalanan Dinas
	$routes->get('surat/perjalanan-dinas/disposisi', 'Admin\DisposisiPerjalananDinas::index');
	$routes->match(['get', 'post'], 'surat/perjalanan-dinas/disposisi/buat', 'Admin\DisposisiPerjalananDinas::buat');
	$routes->match(['get', 'post'], 'surat/perjalanan-dinas/disposisi/(:num)/ubah', 'Admin\DisposisiPerjalananDinas::ubah/$1');
	$routes->get('surat/perjalanan-dinas/disposisi/(:num)/pdf', 'Admin\DisposisiPerjalananDinas::pdf/$1');
	$routes->get('surat/perjalanan-dinas/disposisi/(:num)/hapus', 'Admin\DisposisiPerjalananDinas::hapus/$1');
	$routes->match(['get', 'post'], 'surat/perjalanan-dinas/disposisi/(:num)/setujui', 'Admin\DisposisiPerjalananDinas::setujui/$1');
	$routes->match(['get', 'post'], 'surat/perjalanan-dinas/disposisi/(:num)/tolak', 'Admin\DisposisiPerjalananDinas::tolak/$1');
	$routes->get('surat/perjalanan-dinas/disposisi/(:num)/kirim-email', 'Admin\DisposisiPerjalananDinas::kirimEmail/$1');

	// Surat Routes - Nota Dinas Perjalanan Dinas
	$routes->get('surat/perjalanan-dinas/nota-dinas', 'Admin\NotaDinasPerjalananDinas::index');
	$routes->match(['get', 'post'], 'surat/perjalanan-dinas/nota-dinas/buat', 'Admin\NotaDinasPerjalananDinas::buat');
	$routes->match(['get', 'post'], 'surat/perjalanan-dinas/nota-dinas/(:num)/ubah', 'Admin\NotaDinasPerjalananDinas::ubah/$1');
	$routes->get('surat/perjalanan-dinas/nota-dinas/(:num)/pdf', 'Admin\NotaDinasPerjalananDinas::pdf/$1');
	$routes->get('surat/perjalanan-dinas/nota-dinas/(:num)/hapus', 'Admin\NotaDinasPerjalananDinas::hapus/$1');

	$routes->get('kontrak/export/word/(:segment)/(:num)', 'Admin\\Kontrak::exportDocumentWord/$1/$2');
	$routes->get('kontrak/export/(:any)/(:num)', 'Admin\\Kontrak::exportDocument/$1/$2');
	$routes->post('slide/tambah', 'Admin\\HomeSetting::createSlide');
	$routes->post('slide/(:num)/ubah', 'Admin\\HomeSetting::updateSlide/$1');
	$routes->post('slide/(:num)/hapus', 'Admin\\HomeSetting::deleteSlide/$1');

	$routes->get('dokumentasi/kegiatan-lapangan', 'Admin\\Dokumentasi::index');
	$routes->get('dokumentasi/kegiatan-lapangan/data', 'Admin\\Dokumentasi::dataTable');
	$routes->get('dokumentasi/kegiatan-lapangan/(:num)/download-zip', 'Admin\\Dokumentasi::downloadZip/$1');
	$routes->post('dokumentasi/kegiatan-lapangan/(:num)/share', 'Admin\\Dokumentasi::createShare/$1');
	$routes->post('dokumentasi/kegiatan-lapangan/(:num)/share/deactivate', 'Admin\\Dokumentasi::deactivateShare/$1');
	$routes->match(['get', 'post'], 'dokumentasi/kegiatan-lapangan/tambah', 'Admin\\Dokumentasi::create');
	$routes->match(['get', 'post'], 'dokumentasi/kegiatan-lapangan/(:num)/ubah', 'Admin\\Dokumentasi::edit/$1');
	$routes->post('dokumentasi/kegiatan-lapangan/(:num)/hapus', 'Admin\\Dokumentasi::delete/$1');
	$routes->post('dokumentasi/kegiatan-lapangan/photo/(:num)/hapus', 'Admin\\Dokumentasi::deletePhoto/$1');

	// Alias rute Kegiatan (Dokumentasi Kegiatan)
	$routes->get('dokumentasi/kegiatan', 'Admin\\Dokumentasi::index');
	$routes->get('dokumentasi/kegiatan/data', 'Admin\\Dokumentasi::dataTable');
	$routes->get('dokumentasi/kegiatan/(:num)/download-zip', 'Admin\\Dokumentasi::downloadZip/$1');
	$routes->post('dokumentasi/kegiatan/(:num)/share', 'Admin\\Dokumentasi::createShare/$1');
	$routes->post('dokumentasi/kegiatan/(:num)/share/deactivate', 'Admin\\Dokumentasi::deactivateShare/$1');
	$routes->match(['get', 'post'], 'dokumentasi/kegiatan/tambah', 'Admin\\Dokumentasi::create');
	$routes->match(['get', 'post'], 'dokumentasi/kegiatan/(:num)/ubah', 'Admin\\Dokumentasi::edit/$1');
	$routes->post('dokumentasi/kegiatan/(:num)/hapus', 'Admin\\Dokumentasi::delete/$1');
	$routes->post('dokumentasi/kegiatan/photo/(:num)/hapus', 'Admin\\Dokumentasi::deletePhoto/$1');

	// Watermark Foto
	$routes->get('dokumentasi/watermark-foto', 'Admin\\Dokumentasi::watermarkFoto');
	$routes->post('dokumentasi/watermark-foto/proses', 'Admin\\Dokumentasi::prosesWatermark');
	$routes->post('dokumentasi/watermark-foto/proses-chunk', 'Admin\\Dokumentasi::prosesWatermarkChunk');
	$routes->post('dokumentasi/watermark-foto/extract-meta', 'Admin\\Dokumentasi::extractMeta');
	$routes->get('dokumentasi/watermark-foto/download-batch-zip/(:segment)', 'Admin\\Dokumentasi::downloadBatchZip/$1');
	$routes->post('dokumentasi/watermark-foto/prepare-selected-zip/(:segment)', 'Admin\\Dokumentasi::prepareSelectedZip/$1');
	$routes->post('dokumentasi/watermark-foto/reprocess-selected/(:segment)', 'Admin\\Dokumentasi::reprocessSelected/$1');
	$routes->get('dokumentasi/watermark-foto/download-batch-item/(:segment)', 'Admin\\Dokumentasi::downloadBatchItem/$1');
	$routes->get('dokumentasi/watermark-foto/download-batch-item/(:segment)/(:any)', 'Admin\\Dokumentasi::downloadBatchItem/$1/$2');

	// Organisir & Pengelompokan Foto GPS (Tanpa Watermark)
	$routes->get('dokumentasi/organisir-foto-gps', 'Admin\\Dokumentasi::organisirFotoGps');
	$routes->post('dokumentasi/organisir-foto-gps/proses', 'Admin\\Dokumentasi::prosesOrganisirGps');
	$routes->post('dokumentasi/organisir-foto-gps/proses-chunk', 'Admin\\Dokumentasi::prosesOrganisirGpsChunk');
	$routes->get('dokumentasi/organisir-foto-gps/download-batch-zip/(:segment)', 'Admin\\Dokumentasi::downloadOrganisirZip/$1');
	$routes->get('dokumentasi/organisir-foto-gps/download-batch-item/(:segment)', 'Admin\\Dokumentasi::downloadOrganisirItem/$1');
	$routes->get('dokumentasi/organisir-foto-gps/download-batch-item/(:segment)/(:any)', 'Admin\\Dokumentasi::downloadOrganisirItem/$1/$2');

	// Pembersih Watermark (Inpainting Studio)
	$routes->get('dokumentasi/hapus-watermark', 'Admin\\Dokumentasi::hapusWatermark');

	$routes->get('acara', 'Admin\\Event::index');
	$routes->match(['get', 'post'], 'acara/tambah', 'Admin\\Event::create');
	$routes->match(['get', 'post'], 'acara/(:num)/ubah', 'Admin\\Event::edit/$1');
	$routes->post('acara/(:num)/hapus', 'Admin\\Event::delete/$1');

	$routes->get('berita', 'Admin\\Article::index');
	$routes->match(['get', 'post'], 'berita/tambah', 'Admin\\Article::create');
	$routes->match(['get', 'post'], 'berita/(:num)/ubah', 'Admin\\Article::edit/$1');
	$routes->post('berita/(:num)/hapus', 'Admin\\Article::delete/$1');

	// Modul Inventarisasi - Daftar Barang (General: Kantor vs Mobiler)
	$routes->get('inventaris/barang', 'Admin\\InventarisSatker::index');
	$routes->post('inventaris/barang/tambah', 'Admin\\InventarisSatker::create');
	$routes->post('inventaris/barang/(:num)/ubah', 'Admin\\InventarisSatker::edit/$1');
	$routes->post('inventaris/barang/(:num)/hapus', 'Admin\\InventarisSatker::delete/$1');
	$routes->get('inventaris/barang/export', 'Admin\\InventarisSatker::export');
	$routes->post('inventaris/barang/import-siman', 'Admin\\InventarisSatker::importSiman');
	$routes->post('inventaris/barang/update-peruntukan-massal', 'Admin\\InventarisSatker::updatePeruntukanMassal');
	$routes->get('inventaris/barang/nup-range-by-kode', 'Admin\\InventarisSatker::getNupRangeByKode');
	$routes->match(['get', 'post'], 'inventaris/barang/cetak-sticker', 'Admin\\InventarisSatker::cetakSticker');

	// Alias routes lama untuk backward compatibility
	$routes->get('inventaris/satker', 'Admin\\InventarisSatker::index');
	$routes->post('inventaris/satker/tambah', 'Admin\\InventarisSatker::create');
	$routes->post('inventaris/satker/(:num)/ubah', 'Admin\\InventarisSatker::edit/$1');
	$routes->post('inventaris/satker/(:num)/hapus', 'Admin\\InventarisSatker::delete/$1');
	$routes->get('inventaris/satker/export', 'Admin\\InventarisSatker::export');
	$routes->post('inventaris/satker/import-siman', 'Admin\\InventarisSatker::importSiman');
	$routes->post('inventaris/satker/update-peruntukan-massal', 'Admin\\InventarisSatker::updatePeruntukanMassal');
	$routes->get('inventaris/satker/nup-range-by-kode', 'Admin\\InventarisSatker::getNupRangeByKode');
	$routes->match(['get', 'post'], 'inventaris/satker/cetak-sticker', 'Admin\\InventarisSatker::cetakSticker');

	// Modul DBR (Daftar Barang Ruangan)
	$routes->get('inventaris/dbr', 'Admin\InventarisDbr::index');
	$routes->get('inventaris/dbr/export-excel', 'Admin\InventarisDbr::exportExcelAll');
	$routes->get('inventaris/dbr/cetak-pdf', 'Admin\InventarisDbr::cetakPdfAll');
	$routes->post('inventaris/dbr/ruangan/tambah', 'Admin\\InventarisDbr::createRuangan');
	$routes->post('inventaris/dbr/ruangan/(:num)/ubah', 'Admin\\InventarisDbr::editRuangan/$1');
	$routes->post('inventaris/dbr/ruangan/(:num)/hapus', 'Admin\\InventarisDbr::deleteRuangan/$1');
	$routes->get('inventaris/dbr/(:num)', 'Admin\\InventarisDbr::detail/$1');
	$routes->post('inventaris/dbr/(:num)/alokasi-barang', 'Admin\\InventarisDbr::alokasiBarang/$1');
	$routes->post('inventaris/dbr/(:num)/keluarkan-barang', 'Admin\\InventarisDbr::keluarkanBarang/$1');
	$routes->post('inventaris/dbr/(:num)/scan-lookup', 'Admin\\InventarisDbr::scanLookup/$1');
	$routes->post('inventaris/dbr/(:num)/scan-alokasi', 'Admin\\InventarisDbr::scanAlokasi/$1');
	$routes->post('inventaris/dbr/(:num)/scan-process', 'Admin\\InventarisDbr::scanProcess/$1');
	$routes->get('inventaris/dbr/(:num)/cetak-pdf', 'Admin\\InventarisDbr::cetakPdf/$1');
	$routes->get('inventaris/dbr/(:num)/export-excel', 'Admin\\InventarisDbr::exportExcel/$1');

	// Modul Inventarisasi - Pinjam Pakai Aset (Personal Assets / BAPP)
	$routes->get('inventaris/pinjam-pakai', 'Admin\InventarisPinjamPakai::index');
	$routes->post('inventaris/pinjam-pakai/create', 'Admin\InventarisPinjamPakai::createPinjam');
	$routes->post('inventaris/pinjam-pakai/tambah', 'Admin\InventarisPinjamPakai::createPinjam');
	$routes->get('inventaris/pinjam-pakai/create', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->get('inventaris/pinjam-pakai/tambah', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->post('inventaris/pinjam-pakai/(:num)/edit', 'Admin\InventarisPinjamPakai::editPinjam/$1');
	$routes->post('inventaris/pinjam-pakai/(:num)/ubah', 'Admin\InventarisPinjamPakai::editPinjam/$1');
	$routes->get('inventaris/pinjam-pakai/(:num)/edit', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->get('inventaris/pinjam-pakai/(:num)/ubah', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->post('inventaris/pinjam-pakai/(:num)/kembalikan', 'Admin\InventarisPinjamPakai::kembalikanAset/$1');
	$routes->get('inventaris/pinjam-pakai/(:num)/kembalikan', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->post('inventaris/pinjam-pakai/(:num)/delete', 'Admin\InventarisPinjamPakai::deletePinjam/$1');
	$routes->post('inventaris/pinjam-pakai/(:num)/hapus', 'Admin\InventarisPinjamPakai::deletePinjam/$1');
	$routes->get('inventaris/pinjam-pakai/(:num)/delete', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->get('inventaris/pinjam-pakai/(:num)/hapus', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->get('inventaris/pinjam-pakai/(:num)/cetak-pdf', 'Admin\InventarisPinjamPakai::cetakSuratPdf/$1');
	$routes->post('inventaris/pinjam-pakai/(:num)/perbaharui', 'Admin\InventarisPinjamPakai::perbaharuiPinjam/$1');
	$routes->get('inventaris/pinjam-pakai/(:num)/perbaharui', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->post('inventaris/pinjam-pakai/(:num)/upload-berkas', 'Admin\InventarisPinjamPakai::uploadBerkas/$1');
	$routes->get('inventaris/pinjam-pakai/(:num)/upload-berkas', static fn() => redirect()->to('/admin/inventaris/pinjam-pakai'));
	$routes->get('inventaris/pinjam-pakai/export-excel', 'Admin\InventarisPinjamPakai::exportExcel');
	$routes->get('inventaris/pinjam-pakai/get-next-no-surat', 'Admin\InventarisPinjamPakai::getNextNoSurat');

	$routes->get('inventaris/sekolah', 'Admin\InventarisSekolah::index');
	$routes->get('inventaris/sekolah/export-excel', 'Admin\InventarisSekolah::exportExcel');
	$routes->get('inventaris/sekolah/cetak-pdf', 'Admin\InventarisSekolah::cetakPdf');
	$routes->post('inventaris/sekolah/paket/simpan', 'Admin\InventarisSekolah::simpanPaket');
	$routes->post('inventaris/sekolah/paket/(:num)/hapus', 'Admin\InventarisSekolah::hapusPaket/$1');
	$routes->post('inventaris/sekolah/madrasah/simpan', 'Admin\InventarisSekolah::simpanSekolah');
	$routes->post('inventaris/sekolah/madrasah/(:num)/hapus', 'Admin\InventarisSekolah::hapusSekolah/$1');
	$routes->post('inventaris/sekolah/asp/simpan', 'Admin\InventarisSekolah::simpanAsp');
	$routes->post('inventaris/sekolah/asp/(:num)/hapus', 'Admin\InventarisSekolah::hapusAsp/$1');

	// Modul Inventarisasi - Aset Tidak Terdata (Non-BMN / Operasional Kantor)
	$routes->get('inventaris/tidak-terdata', 'Admin\InventarisTidakTerdata::index');
	$routes->post('inventaris/tidak-terdata/create', 'Admin\InventarisTidakTerdata::store');
	$routes->post('inventaris/tidak-terdata/tambah', 'Admin\InventarisTidakTerdata::store');
	$routes->get('inventaris/tidak-terdata/create', static fn() => redirect()->to('/admin/inventaris/tidak-terdata'));
	$routes->get('inventaris/tidak-terdata/tambah', static fn() => redirect()->to('/admin/inventaris/tidak-terdata'));
	$routes->post('inventaris/tidak-terdata/(:num)/edit', 'Admin\InventarisTidakTerdata::update/$1');
	$routes->post('inventaris/tidak-terdata/(:num)/ubah', 'Admin\InventarisTidakTerdata::update/$1');
	$routes->get('inventaris/tidak-terdata/(:num)/edit', static fn() => redirect()->to('/admin/inventaris/tidak-terdata'));
	$routes->get('inventaris/tidak-terdata/(:num)/ubah', static fn() => redirect()->to('/admin/inventaris/tidak-terdata'));
	$routes->post('inventaris/tidak-terdata/(:num)/delete', 'Admin\InventarisTidakTerdata::delete/$1');
	$routes->post('inventaris/tidak-terdata/(:num)/hapus', 'Admin\InventarisTidakTerdata::delete/$1');
	$routes->get('inventaris/tidak-terdata/(:num)/delete', static fn() => redirect()->to('/admin/inventaris/tidak-terdata'));
	$routes->get('inventaris/tidak-terdata/(:num)/hapus', static fn() => redirect()->to('/admin/inventaris/tidak-terdata'));
	$routes->get('inventaris/tidak-terdata/cetak-pdf', 'Admin\InventarisTidakTerdata::cetakPdf');
	$routes->get('inventaris/tidak-terdata/export-pdf', 'Admin\InventarisTidakTerdata::exportPdf');
	$routes->get('inventaris/tidak-terdata/export-excel', 'Admin\InventarisTidakTerdata::exportExcel');

	// Modul Inventarisasi - Audit & Stock Opname Aset
	$routes->get('inventaris/audit', 'Admin\InventarisAudit::index');
	$routes->post('inventaris/audit/create', 'Admin\InventarisAudit::create');
	$routes->post('inventaris/audit/tambah', 'Admin\InventarisAudit::create');
	$routes->get('inventaris/audit/mulai-ruangan/(:num)', 'Admin\InventarisAudit::mulaiRuangan/$1');
	$routes->get('inventaris/audit/(:num)', 'Admin\InventarisAudit::detail/$1');
	$routes->post('inventaris/audit/(:num)/update-item', 'Admin\InventarisAudit::updateItemAjax/$1');
	$routes->post('inventaris/audit/(:num)/mark-all-sesuai', 'Admin\InventarisAudit::markRemainingSesuai/$1');
	$routes->post('inventaris/audit/(:num)/mark-ruangan-sesuai/(:any)', 'Admin\InventarisAudit::markRuanganRemainingSesuai/$1/$2');
	$routes->post('inventaris/audit/(:num)/selesai', 'Admin\InventarisAudit::selesai/$1');
	$routes->post('inventaris/audit/(:num)/buka-kembali', 'Admin\InventarisAudit::bukaKembali/$1');
	$routes->match(['get', 'post'], 'inventaris/audit/(:num)/delete', 'Admin\InventarisAudit::delete/$1');
	$routes->match(['get', 'post'], 'inventaris/audit/(:num)/hapus', 'Admin\InventarisAudit::delete/$1');
	$routes->get('inventaris/audit/(:num)/cetak-pdf', 'Admin\InventarisAudit::cetakPdf/$1');
	$routes->get('inventaris/audit/(:num)/export-excel', 'Admin\InventarisAudit::exportExcel/$1');

	// Modul Inventarisasi - Pengaturan Dokumen & Pejabat BMN
	$routes->get('inventaris/pengaturan', 'Admin\InventarisPengaturan::index');
	$routes->post('inventaris/pengaturan/kop/save', 'Admin\InventarisPengaturan::saveKopSurat');
	$routes->match(['get', 'post'], 'inventaris/pengaturan/kop/(:num)/delete', 'Admin\InventarisPengaturan::deleteKopSurat/$1');
	$routes->post('inventaris/pengaturan/kasatker/save', 'Admin\InventarisPengaturan::saveKasatker');
	$routes->match(['get', 'post'], 'inventaris/pengaturan/kasatker/(:num)/delete', 'Admin\InventarisPengaturan::deleteKasatker/$1');
	$routes->post('inventaris/pengaturan/delegasi/save', 'Admin\InventarisPengaturan::saveDelegasi');
	$routes->get('inventaris/pengaturan/check-conflict', 'Admin\InventarisPengaturan::ajaxCheckConflict');

	// Modul Inventarisasi - Surat Keterangan Pemeliharaan Peralatan & Mesin
	$routes->get('inventaris/pemeliharaan', 'Admin\InventarisPemeliharaan::index');
	$routes->get('inventaris/pemeliharaan/tambah', 'Admin\InventarisPemeliharaan::create');
	$routes->post('inventaris/pemeliharaan/tambah', 'Admin\InventarisPemeliharaan::store');
	$routes->get('inventaris/pemeliharaan/(:num)/ubah', 'Admin\InventarisPemeliharaan::edit/$1');
	$routes->post('inventaris/pemeliharaan/(:num)/ubah', 'Admin\InventarisPemeliharaan::update/$1');
	$routes->post('inventaris/pemeliharaan/(:num)/hapus', 'Admin\InventarisPemeliharaan::delete/$1');
	$routes->get('inventaris/pemeliharaan/(:num)/cetak-pdf', 'Admin\InventarisPemeliharaan::cetakPdf/$1');
	$routes->get('inventaris/pemeliharaan/(:num)/foto', 'Admin\InventarisPemeliharaan::foto/$1');
	$routes->post('inventaris/pemeliharaan/(:num)/foto', 'Admin\InventarisPemeliharaan::updateFoto/$1');
	$routes->post('inventaris/pemeliharaan/(:num)/foto/ajax-save-single', 'Admin\InventarisPemeliharaan::ajaxSaveSingleFoto/$1');
	$routes->post('inventaris/pemeliharaan/(:num)/foto/ajax-delete-single', 'Admin\InventarisPemeliharaan::ajaxDeleteSingleFoto/$1');
	$routes->get('inventaris/pemeliharaan/ajax-search-barang', 'Admin\InventarisPemeliharaan::ajaxSearchBarang');
	$routes->post('inventaris/pemeliharaan/apply-watermark', 'Admin\InventarisPemeliharaan::applyWatermark');

	// Modul Inventarisasi - Penempatan Aset BMN
	$routes->get('inventaris/penempatan', 'Admin\InventarisPenempatan::index');
	$routes->post('inventaris/penempatan/simpan', 'Admin\InventarisPenempatan::simpan');
	$routes->get('inventaris/penempatan/detail/(:num)', 'Admin\InventarisPenempatan::detail/$1');
	$routes->post('inventaris/penempatan/gedung/tambah', 'Admin\InventarisPenempatan::createGedung');
	$routes->post('inventaris/penempatan/ruangan/tambah', 'Admin\InventarisPenempatan::createRuangan');
	$routes->get('inventaris/penempatan/ajax-gedung/(:segment)', 'Admin\InventarisPenempatan::ajaxGedung/$1');
	$routes->get('inventaris/penempatan/ajax-ruangan/(:segment)', 'Admin\InventarisPenempatan::ajaxRuangan/$1');
	$routes->post('inventaris/penempatan/pindah-lokasi', 'Admin\InventarisPenempatan::pindahLokasi');
	$routes->post('inventaris/penempatan/hapus-lokasi/(:num)', 'Admin\InventarisPenempatan::hapusLokasi/$1');
	$routes->get('inventaris/penempatan/ajax-kpi', 'Admin\InventarisPenempatan::ajaxKpi');

	// Modul Inventarisasi - BMN Sekolah Rakyat (Level 3 submenus)
	$routes->get('inventaris/sekolah-rakyat', static fn() => redirect()->to('/admin/inventaris/sekolah-rakyat/barang'));
	$routes->get('inventaris/sekolah-rakyat/barang', 'Admin\InventarisSekolahRakyat::barang');
	$routes->post('inventaris/sekolah-rakyat/barang/tambah', 'Admin\InventarisSekolahRakyat::tambahBarang');
	$routes->post('inventaris/sekolah-rakyat/barang/(:num)/ubah', 'Admin\InventarisSekolahRakyat::ubahBarang/$1');
	$routes->post('inventaris/sekolah-rakyat/barang/(:num)/hapus', 'Admin\InventarisSekolahRakyat::hapusBarang/$1');
	$routes->get('inventaris/sekolah-rakyat/barang/export-excel', 'Admin\InventarisSekolahRakyat::exportExcel');
	$routes->post('inventaris/sekolah-rakyat/barang/import-excel', 'Admin\InventarisSekolahRakyat::importExcel');
	$routes->get('inventaris/sekolah-rakyat/barang/(:num)/detail', 'Admin\InventarisSekolahRakyat::detailBarangAjax/$1');

	$routes->get('inventaris/sekolah-rakyat/foto', 'Admin\InventarisSekolahRakyat::foto');
	$routes->post('inventaris/sekolah-rakyat/foto/(:num)/upload', 'Admin\InventarisSekolahRakyat::uploadFotoAjax/$1');
	$routes->post('inventaris/sekolah-rakyat/foto/(:num)/hapus', 'Admin\InventarisSekolahRakyat::hapusFotoAjax/$1');
	$routes->post('inventaris/sekolah-rakyat/foto/apply-watermark', 'Admin\InventarisSekolahRakyat::applyWatermark');

	$routes->get('inventaris/sekolah-rakyat/rekapitulasi', 'Admin\InventarisSekolahRakyat::rekapitulasi');
	$routes->get('inventaris/sekolah-rakyat/rekapitulasi/cetak-pdf', 'Admin\InventarisSekolahRakyat::cetakPdf');

	// Modul KOMPU (Komunikasi Publik)
	$routes->get('kompu', static fn() => redirect()->to('/admin/kompu/sosmed'));
	$routes->get('kompu/sosmed', 'Admin\Kompu::sosmedIndex');
	$routes->post('kompu/sosmed/simpan', 'Admin\Kompu::saveSosmed');
	$routes->post('kompu/sosmed/(:num)/hapus', 'Admin\Kompu::deleteSosmed/$1');
	$routes->post('kompu/sosmed/kirim-password', 'Admin\Kompu::sendPassword');
	$routes->get('kompu/sosmed/export', 'Admin\Kompu::exportSosmed');

	$routes->get('kompu/log-kredensial', 'Admin\Kompu::logIndex');
	$routes->get('kompu/log-kredensial/export', 'Admin\Kompu::exportLog');

	$routes->get('kompu/pengaturan', 'Admin\Kompu::pengaturanIndex');
	$routes->post('kompu/pengaturan/user-access', 'Admin\Kompu::saveUserAccess');
	$routes->post('kompu/pengaturan/role-permissions', 'Admin\Kompu::saveRolePermissions');
	$routes->post('kompu/pengaturan/test-email', 'Admin\Kompu::testEmail');

	// Modul Swakelola (LHA No. 9)
	$routes->get('swakelola', static fn() => redirect()->to('/admin/swakelola/paket'));
	$routes->get('swakelola/paket', 'Admin\Swakelola::paketIndex');
	$routes->get('swakelola/dokumen', 'Admin\Swakelola::dokumenIndex');
	$routes->get('swakelola/dokumen/preview/(:num)', 'Admin\Swakelola::ajaxGetDokumenInfo/$1');
	$routes->get('swakelola/dokumen/signers/(:num)', 'Admin\Swakelola::ajaxGetSigners/$1');
	$routes->post('swakelola/dokumen/(:num)/signers', 'Admin\Swakelola::saveSigners/$1');
	$routes->get('swakelola/dokumen/view/(:num)', 'Admin\Swakelola::viewInlineDokumen/$1');
	$routes->get('swakelola/dokumen/download/(:num)', 'Admin\Swakelola::downloadDokumen/$1');
	$routes->post('swakelola/dokumen/(:num)/upload', 'Admin\Swakelola::uploadDokumen/$1');
	$routes->post('swakelola/dokumen/(:num)/replace-subfile', 'Admin\Swakelola::replaceSubfile/$1');
	$routes->get('swakelola/realisasi', 'Admin\Swakelola::realisasiIndex');
	$routes->post('swakelola/realisasi/simpan', 'Admin\Swakelola::saveRealisasi');
	$routes->post('swakelola/realisasi/(:num)/hapus', 'Admin\Swakelola::deleteRealisasi/$1');
	$routes->get('swakelola/laporan', 'Admin\Swakelola::laporanIndex');
	$routes->get('swakelola/laporan/export-excel', 'Admin\Swakelola::exportChecklistExcel');
	$routes->get('swakelola/perjadin', 'Admin\Swakelola::perjadinIndex');
	$routes->get('swakelola/perjadin/export-excel', 'Admin\Swakelola::exportPerjadinExcel');
	$routes->get('swakelola/perjadin/export-pdf', 'Admin\Swakelola::exportPerjadinPdf');
	$routes->post('swakelola/perjadin/sync-master', 'Admin\Swakelola::syncPerjadinMasterPegawai');

	// Modul ATK & Supplies
	$routes->get('atk', static fn() => redirect()->to('/admin/atk/pengadaan'));
	$routes->get('atk/pengadaan', 'Admin\AtkSupplies::pengadaanIndex');
	$routes->post('atk/pengadaan/tambah', 'Admin\AtkSupplies::pengadaanStore');
	$routes->get('atk/pengadaan/export-excel', 'Admin\AtkSupplies::exportExcelBatch');
	$routes->get('atk/pengadaan/(:num)', 'Admin\AtkSupplies::pengadaanDetail/$1');
	$routes->post('atk/pengadaan/(:num)/ubah', 'Admin\AtkSupplies::pengadaanUpdate/$1');
	$routes->post('atk/pengadaan/(:num)/hapus', 'Admin\AtkSupplies::pengadaanDelete/$1');
	$routes->post('atk/pengadaan/(:num)/upload-ttd', 'Admin\AtkSupplies::uploadDokumenTtd/$1');
	$routes->post('atk/pengadaan/(:num)/setujui', 'Admin\AtkSupplies::setujui/$1');
	$routes->post('atk/pengadaan/(:num)/tolak', 'Admin\AtkSupplies::tolak/$1');
	$routes->get('atk/pengadaan/(:num)/cetak-pdf/(:segment)', 'Admin\AtkSupplies::cetakPdf/$1/$2');
	$routes->get('atk/pengadaan/(:num)/cetak-pdf', 'Admin\AtkSupplies::cetakPdf/$1');
	$routes->get('atk/pengadaan/(:num)/export-excel', 'Admin\AtkSupplies::exportExcel/$1');
	$routes->get('atk/pengadaan/dokumen/(:num)/view', 'Admin\AtkSupplies::viewDokumenTtd/$1');
	$routes->post('atk/pengadaan/dokumen/(:num)/hapus', 'Admin\AtkSupplies::deleteDokumenTtd/$1');

	$routes->get('atk/katalog', 'Admin\AtkSupplies::katalogIndex');
	$routes->post('atk/katalog/tambah', 'Admin\AtkSupplies::katalogStore');
	$routes->post('atk/katalog/(:num)/ubah', 'Admin\AtkSupplies::katalogUpdate/$1');
	$routes->post('atk/katalog/(:num)/hapus', 'Admin\AtkSupplies::katalogDelete/$1');
	$routes->post('atk/katalog/import', 'Admin\AtkSupplies::katalogImport');
	$routes->get('atk/katalog/template', 'Admin\AtkSupplies::katalogTemplate');
	$routes->get('atk/katalog/export', 'Admin\AtkSupplies::katalogExportExcel');

	$routes->get('atk/penyedia', 'Admin\AtkSupplies::penyediaIndex');
	$routes->post('atk/penyedia/tambah', 'Admin\AtkSupplies::penyediaStore');
	$routes->post('atk/penyedia/(:num)/ubah', 'Admin\AtkSupplies::penyediaUpdate/$1');
	$routes->post('atk/penyedia/(:num)/hapus', 'Admin\AtkSupplies::penyediaDelete/$1');

	$routes->get('atk/laporan', 'Admin\AtkSupplies::laporanIndex');
	$routes->get('atk/laporan/export-excel', 'Admin\AtkSupplies::laporanExportExcel');
	$routes->get('atk/laporan/export-pdf', 'Admin\AtkSupplies::laporanExportPdf');

	// Modul Asisten AI (Gemini)
	$routes->get('ai', static fn() => redirect()->to('/admin/ai/chat'));
	$routes->get('ai/chat', 'Admin\AiAssistant::chat');
	$routes->get('ai/chat/history', 'Admin\AiAssistant::chatHistory');
	$routes->get('ai/chat/session/(:segment)', 'Admin\AiAssistant::chatSessionDetail/$1');
	$routes->post('ai/chat/session/(:segment)/hapus', 'Admin\AiAssistant::chatSessionDelete/$1');
	$routes->post('ai/chat/send', 'Admin\AiAssistant::chatSend');
	$routes->post('ai/chat/reset', 'Admin\AiAssistant::chatReset');
	$routes->post('ai/transcribe', 'Admin\AiAssistant::transcribeAudio');
	$routes->post('ai/action/execute', 'Admin\AiAssistant::executeAction');
	$routes->get('ai/draf', 'Admin\AiAssistant::draf');
	$routes->post('ai/draf/generate', 'Admin\AiAssistant::drafGenerate');
	$routes->get('ai/dokumen', 'Admin\AiAssistant::dokumen');
	$routes->post('ai/dokumen/analyze', 'Admin\AiAssistant::dokumenAnalyze');
	$routes->post('ai/settings/save', 'Admin\AiAssistant::saveSettings');
	$routes->post('ai/settings/test', 'Admin\AiAssistant::testConnection');
});


$routes->group('api', static function ($routes): void {
    // API Documentation (Swagger UI)
    $routes->get('docs', 'ApiDocs::index');

    // Public API Routes
    $routes->post('auth/login', 'Api\Auth::login');

    // Protected API Routes (requires API Auth Filter)
    $routes->group('', ['filter' => 'api-auth'], static function ($routes): void {
        $routes->get('auth/profile', 'Api\Auth::profile');
        $routes->post('auth/logout', 'Api\Auth::logout');

        // RAB Gedung API
        $routes->group('rab-gedung', static function ($routes): void {
            $routes->get('all', 'Api\RabGedung::all');
            $routes->get('paket', 'Api\RabGedung::paket');
            $routes->get('sekolah', 'Api\RabGedung::sekolah');
            $routes->get('pekerjaan', 'Api\RabGedung::pekerjaan');
            $routes->get('kategori', 'Api\RabGedung::kategori');
            $routes->get('subkategori', 'Api\RabGedung::subkategori');
            $routes->get('uraian', 'Api\RabGedung::uraian');
        });

        // Laporan Harian (Mobile) API
        $routes->post('laporan-harian/proyek', 'Api\LaporanHarian::proyek');
        $routes->post('laporan-harian/pekerjaan', 'Api\LaporanHarian::pekerjaan');

        // Inventarisasi (Mobile) API
        $routes->group('inventaris', static function ($routes): void {
            $routes->get('paket', 'Api\Inventaris::paket');
            $routes->get('sekolah', 'Api\Inventaris::sekolah');
        });

        // BMN (Mobile) API
        $routes->group('bmn', static function ($routes): void {
            $routes->get('aset', 'Api\Bmn::aset');
            $routes->get('gedung', 'Api\Bmn::gedung');
            $routes->post('gedung', 'Api\Bmn::createGedung');
            $routes->get('ruangan', 'Api\Bmn::ruangan');
            $routes->post('ruangan', 'Api\Bmn::createRuangan');
            $routes->post('penempatan', 'Api\Bmn::penempatan');
        });

        // BMN Sekolah Rakyat (Mobile) API
        $routes->group('bmn-sekolah-rakyat', static function ($routes): void {
            $routes->get('permissions', 'Api\BmnSekolahRakyat::permissions');
            $routes->get('sync-status', 'Api\BmnSekolahRakyat::syncStatus');
            $routes->get('barang', 'Api\BmnSekolahRakyat::barang');
            $routes->get('barang/(:num)', 'Api\BmnSekolahRakyat::detailBarang/$1');
            $routes->post('barang', 'Api\BmnSekolahRakyat::tambahBarang');
            $routes->post('barang/(:num)/update', 'Api\BmnSekolahRakyat::ubahBarang/$1');
            $routes->post('barang/(:num)/delete', 'Api\BmnSekolahRakyat::hapusBarang/$1');
            $routes->get('foto', 'Api\BmnSekolahRakyat::foto');
            $routes->post('foto/(:num)/upload', 'Api\BmnSekolahRakyat::uploadFoto/$1');
            $routes->post('foto/(:num)/delete', 'Api\BmnSekolahRakyat::hapusFoto/$1');
            $routes->get('rekapitulasi', 'Api\BmnSekolahRakyat::rekapitulasi');
        });

        // Dokumentasi (Mobile) API
        $routes->group('dokumentasi', static function ($routes): void {
            $routes->get('kegiatan', 'Api\Dokumentasi::kegiatan');
        });
    });
});

// Endpoint read-only khusus export database production via Token (diverifikasi di Setting::canAccessProdDbExport)
$routes->get('dev-sync-api/prod-db-tables', 'Admin\Setting::prodDbTables');
$routes->get('dev-sync-api/prod-db-dump', 'Admin\Setting::prodDbDump');

