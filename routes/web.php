<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\POSController;

Route::get('/', function () {
    $filePath = base_path('restaurant_pos_documentation.md');
    if (!File::exists($filePath)) {
        abort(404, 'Documentation file not found.');
    }
    $markdown = File::get($filePath);
    return view('welcome', compact('markdown'));
});

// Auth Routes
Route::get('/login', [POSController::class, 'loginPage']);
Route::post('/login', [POSController::class, 'loginProcess']);
Route::get('/logout', [POSController::class, 'logout']);

// Customer QR order routes
Route::get('/menu/{token}', [POSController::class, 'customerMenu']);
Route::post('/menu/{token}', [POSController::class, 'submitOrder']);

// Role dashboards routes
Route::get('/{role}/dashboard', [POSController::class, 'dashboard'])->where('role', 'kasir|chef|manager|admin|superadmin');
Route::get('/{role}/antrian', [POSController::class, 'antrian'])->where('role', 'kasir|chef|admin|superadmin');

// Kitchen state route
Route::get('/chef/update-status/{idDetail}/{status}', [POSController::class, 'updateKokiStatus']);

// Kasir shifts
Route::post('/kasir/shift/start', [POSController::class, 'startShift']);
Route::post('/kasir/shift/end', [POSController::class, 'endShift']);

// Kasir Transaction Processing
Route::get('/kasir/transaksi', [POSController::class, 'transaksi']);
Route::post('/kasir/transaksi/bayar/{id}', [POSController::class, 'bayarTransaksi']);
Route::get('/kasir/struk/{id}', [POSController::class, 'cetakStruk']);

// Reports
Route::get('/{role}/laporan/harian', [POSController::class, 'laporanHarian'])->where('role', 'kasir|manager|admin|superadmin');
Route::get('/{role}/laporan/mingguan', [POSController::class, 'laporanMingguan'])->where('role', 'manager|admin|superadmin');
Route::get('/{role}/laporan/bulanan', [POSController::class, 'laporanBulanan'])->where('role', 'manager|admin|superadmin');
Route::get('/{role}/laporan/transaksi', [POSController::class, 'laporanTransaksi'])->where('role', 'manager|admin|superadmin');

// Admin CRUDs
Route::get('/admin/kategori', [POSController::class, 'manageKategori']);
Route::post('/admin/kategori/add', [POSController::class, 'addKategori']);

Route::get('/admin/menu', [POSController::class, 'manageMenu']);
Route::post('/admin/menu/add', [POSController::class, 'addMenu']);
Route::post('/admin/menu/edit/{id}', [POSController::class, 'editMenu']);
Route::get('/admin/menu/delete/{id}', [POSController::class, 'deleteMenu']);
Route::get('/admin/menu/restore/{id}', [POSController::class, 'restoreMenu']);
Route::get('/admin/menu/force-delete/{id}', [POSController::class, 'forceDeleteMenu']);

Route::get('/admin/meja', [POSController::class, 'manageMeja']);
Route::post('/admin/meja/add', [POSController::class, 'addMeja']);
Route::get('/admin/meja/regenerate-qr/{id}', [POSController::class, 'regenerateQr']);
Route::get('/admin/meja/delete/{id}', [POSController::class, 'deleteMeja']);
Route::get('/admin/meja/restore/{id}', [POSController::class, 'restoreMeja']);
Route::get('/admin/meja/force-delete/{id}', [POSController::class, 'forceDeleteMeja']);

Route::get('/admin/shift', [POSController::class, 'manageShift']);

Route::get('/admin/users', [POSController::class, 'manageUsers']);
Route::post('/admin/users/add', [POSController::class, 'addUser']);
Route::get('/admin/users/delete/{id}', [POSController::class, 'deleteUser']);

Route::get('/admin/pesanan', [POSController::class, 'managePesanan']);

// Superadmin actions
Route::get('/superadmin/roles', [POSController::class, 'manageRoles']);
Route::post('/superadmin/roles/toggle', [POSController::class, 'toggleAkses']);
Route::get('/superadmin/activity-log', [POSController::class, 'activityLog']);
Route::get('/superadmin/settings', [POSController::class, 'webSettings']);
Route::post('/superadmin/settings/backup', [POSController::class, 'databaseBackup']);


