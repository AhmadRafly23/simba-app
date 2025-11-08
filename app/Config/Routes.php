<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//Auth Routes
$routes->get('login', 'Auth\LoginController::index', ['filter' => 'auth']);
$routes->post('login/authenticate', 'Auth\LoginController::authenticate');
$routes->get('register', 'Auth\RegisterController::index', ['filter' => 'auth']);
$routes->post('register/simpan', 'Auth\RegisterController::simpan');
$routes->post('logout', 'Auth\LoginController::logout');

// Error Routes
$routes->get('/unauthorized', 'ErrorController::unauthorized');

// Error Routes
$routes->get('/unauthorized', 'ErrorController::unauthorized');

//All Routes
$routes->group('', ['filter' => 'role:1,2,3'], function ($routes) {
    //Dashboard Routes
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('/', function () {
        return redirect()->to('/dashboard');
    });

    //Media Routes
    $routes->get('uploads/(:any)', 'MediaController::view/$1');

    // Profile Routes
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/ubah-password', 'ProfileController::updatePassword');
    $routes->post('profile/ubah-avatar', 'ProfileController::updateAvatar');
});

//Manajar & Admin Routes
$routes->group('', ['filter' => 'role:1,2'], function ($routes) {
    //Master Data Barang Routes
    $routes->get('master-data/barang', 'Master\BarangController::index');
    $routes->post('master-data/barang/list', 'Master\BarangController::list');
    $routes->get('master-data/barang/export', 'Master\BarangController::export');

});

//Admin & Karyawan Routes
$routes->group('', ['filter' => 'role:2,3'], function ($routes) {
    //Master Data Barang Routes
    $routes->get('master-data/barang/search', 'Master\BarangController::search');

    //History Permohonan Routes
    $routes->get('history-permohonan/detail/(:any)', 'HistoryPermohonan::detail/$1');
});

//Manajer Routes
$routes->group('', ['filter' => 'role:1'], function ($routes) {
    //Master Data Barang Routes
    $routes->get('master-data/barang/detail', 'Master\BarangController::detail');

    //Laporan Permohonan Routes
    $routes->get('laporan-permohonan', 'LaporanPermohonanController::index');
    $routes->get('laporan-permohonan/list', 'LaporanPermohonanController::permintaan');
    $routes->get('laporan-permohonan/export', 'LaporanPermohonanController::exportExcel');
});

//Admin Routes
$routes->group('', ['filter' => 'role:2'], function ($routes) {
    //Master Data Barang Routes
    $routes->get('master-data/barang/tambah', 'Master\BarangController::tambah');
    $routes->post('master-data/barang/simpan', 'Master\BarangController::simpan');
    $routes->get('master-data/barang/edit', 'Master\BarangController::edit');
    $routes->post('master-data/barang/update/(:segment)', 'Master\BarangController::update/$1');
    $routes->post('master-data/barang/delete/(:segment)', 'Master\BarangController::delete/$1');

    //Master Data User Routes
    $routes->get('master-data/user', 'Master\UserController::index');
    $routes->post('master-data/user/list', 'Master\UserController::list');
    $routes->get('master-data/user/tambah', 'Master\UserController::tambah');
    $routes->post('master-data/user/simpan', 'Master\UserController::simpan');
    $routes->get('master-data/user/edit', 'Master\UserController::edit');
    $routes->post('master-data/user/update/(:segment)', 'Master\UserController::update/$1');
    $routes->post('master-data/user/delete/(:segment)', 'Master\UserController::delete/$1');
    $routes->get('master-data/user/export', 'Master\UserController::export');

    //Roles Routes
    $routes->get('role/search', 'RoleController::search');

    //Barang Masuk Routes
    $routes->get('barang-masuk', 'BarangMasukController::index');
    $routes->post('barang-masuk/list', 'BarangMasukController::list');
    $routes->get('barang-masuk/tambah', 'BarangMasukController::tambah');
    $routes->post('barang-masuk/simpan', 'BarangMasukController::simpan');

    //Permohonan User Routes
    $routes->get('permohonan-user', 'PermohonanUserController::index');
    $routes->post('permohonan-user/list', 'PermohonanUserController::list');
    $routes->post('permohonan-user/approve', 'PermohonanUserController::approve');

    //History Permohonan User Routes
    // History Permohonan Routes
    $routes->get('history-permohonan-user', 'HistoryPermohonanUserController::index');
    $routes->post('history-permohonan-user/list', 'HistoryPermohonanUserController::list');
    $routes->get('history-permohonan-user/detail/(:any)', 'HistoryPermohonanUserController::detail/$1');
});

//Karyawan Routes
$routes->group('', ['filter' => 'role:3'], function ($routes) {
    // Pengajuan Permohonan Routes
    $routes->get('pengajuan-permohonan', 'PengajuanPermohonanController::index');
    $routes->post('pengajuan-permohonan/simpan', 'PengajuanPermohonanController::simpan');

    // History Permohonan Routes
    $routes->get('history-permohonan', 'HistoryPermohonan::index');
    $routes->post('history-permohonan/list', 'HistoryPermohonan::list');

    //Master Data Barang Routes
    $routes->get('master-data/barang/stok/(:any)', 'Master\BarangController::getStok/$1');
});



