<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Root redirect
$routes->get('/', 'AuthController::index');

// Autentikasi
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->post('logout', 'AuthController::logout');
$routes->get('logout', 'AuthController::logout');

// =========================================================================
// ROUTE TERPROTEKSI (WAJIB LOGIN)
// =========================================================================
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    // Profil Saya (Role-Aware: Admin Full Edit + Password | Pegawai Read-Only + Foto)
    $routes->get('profil', 'ProfileController::index');
    $routes->post('profil/update', 'ProfileController::updateBiodata');
    $routes->post('profil/password', 'ProfileController::updatePassword');
    $routes->post('profil/foto', 'ProfileController::uploadPhoto');
    $routes->post('profil/foto/hapus', 'ProfileController::removePhoto');

    // AJAX JSON endpoints (Detail Surat & Cascading / Live Preview)
    $routes->get('api/surat-keluar/(:num)', 'ApiController::detailSuratKeluar/$1');
    $routes->get('api/surat-masuk/(:num)', 'ApiController::detailSuratMasuk/$1');
    $routes->get('api/cascading/jenis', 'ApiController::jenisByKelompok');
    $routes->get('api/cascading/nomor', 'ApiController::nomorByKode');
    $routes->get('api/cascading/subnomor', 'ApiController::subnomorByNomor');
    $routes->post('api/preview-nomor', 'ApiController::previewNomor');

    // =====================================================================
    // ADMIN TATA USAHA (role: admin)
    // =====================================================================
    $routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
        $routes->get('dashboard', 'Admin\DashboardController::index');

        // Notifikasi Admin
        $routes->get('notifikasi', 'Admin\NotifikasiController::index');
        $routes->post('notifikasi/read/(:num)', 'Admin\NotifikasiController::markRead/$1');
        $routes->post('notifikasi/read-all', 'Admin\NotifikasiController::markAllRead');
        $routes->post('notifikasi/delete/(:num)', 'Admin\NotifikasiController::delete/$1');

        // Register Masuk Terpadu (Histori + Modal 14 Kolom + Route Input Masuk)
        $routes->get('input-masuk', 'Admin\SuratMasukController::inputPage');
        $routes->get('histori-masuk', 'Admin\SuratMasukController::index');
        $routes->post('surat-masuk/store', 'Admin\SuratMasukController::store');
        $routes->post('surat-masuk/update/(:num)', 'Admin\SuratMasukController::update/$1');
        $routes->post('surat-masuk/delete/(:num)', 'Admin\SuratMasukController::delete/$1');

        // Histori Surat Keluar
        $routes->get('histori-keluar', 'Admin\SuratKeluarController::index');
        $routes->post('surat-keluar/delete/(:num)', 'Admin\SuratKeluarController::delete/$1');

        // Kelola User Pegawai (CRUD)
        $routes->get('kelola-user', 'Admin\UserController::index');
        $routes->post('kelola-user/store', 'Admin\UserController::store');
        $routes->post('kelola-user/update/(:num)', 'Admin\UserController::update/$1');
        $routes->post('kelola-user/delete/(:num)', 'Admin\UserController::delete/$1');

        // Cetak Buku Agenda PDF (Offline Print A4 Landscape)
        $routes->get('cetak-pdf', 'Admin\CetakPdfController::index');
    });

    // =====================================================================
    // PEGAWAI PELAKSANA (role: teknisi_pk, umum)
    // =====================================================================
    $routes->group('pegawai', ['filter' => 'role:teknisi_pk,umum'], static function (RouteCollection $routes) {
        $routes->get('dashboard', 'Pegawai\DashboardController::index');
        $routes->get('ambil-nomor', 'Pegawai\SuratKeluarController::create');
        $routes->post('ambil-nomor', 'Pegawai\SuratKeluarController::store');
        $routes->get('riwayat', 'Pegawai\SuratKeluarController::riwayat');
    });
});
