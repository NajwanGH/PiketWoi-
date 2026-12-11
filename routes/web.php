
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\JadwalPiketController;
use App\Http\Controllers\JadwalPublikController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalOtomatisController;
use App\Http\Controllers\Admin\RiwayatJadwalController;

// Halaman utama
Route::get('/', [JadwalPublikController::class, 'index'])
    ->name('jadwal-publik');

// Login admin dengan URL khusus
Route::get('/akses-pengelola-7fK29mQx', [LoginController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/akses-pengelola-7fK29mQx', [LoginController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.process');

// Halaman admin
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Anggota
        Route::patch('/anggota/{anggota}/status', [AnggotaController::class, 'toggleStatus'])
            ->name('anggota.toggle-status');

        Route::resource('anggota', AnggotaController::class)
            ->parameters(['anggota' => 'anggota'])
            ->except(['show']);

        // Jadwal otomatis
        Route::post('/jadwal/otomatis', [JadwalOtomatisController::class, 'generate'])
            ->name('jadwal.otomatis');

        // Jadwal manual
        Route::resource('jadwal', JadwalPiketController::class)
            ->parameters(['jadwal' => 'hari'])
            ->except(['show']);

        // Riwayat jadwal
        Route::get('/riwayat', [RiwayatJadwalController::class, 'index'])
            ->name('riwayat.index');

        Route::delete('/riwayat/{riwayat}', [RiwayatJadwalController::class, 'destroy'])
            ->name('riwayat.destroy');

        Route::delete('/riwayat', [RiwayatJadwalController::class, 'destroyAll'])
            ->name('riwayat.destroy-all');

        // Logout
        Route::post('/logout', [LoginController::class, 'logout'])
            ->name('logout');
    });
