<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\JadwalPiketController;
use App\Http\Controllers\JadwalPublikController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalOtomatisController;
use App\Http\Controllers\Admin\RiwayatJadwalController;

Route::get('/', [JadwalPublikController::class, 'index'])
    ->name('jadwal-publik');

Route::get('/akses-pengelola-7fK29mQx', [LoginController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/akses-pengelola-7fK29mQx', [LoginController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.process');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::patch('/anggota/{anggota}/status', [AnggotaController::class, 'toggleStatus'])
            ->name('anggota.toggle-status');

        Route::resource('anggota', AnggotaController::class)
            ->parameters(['anggota' => 'anggota'])
            ->except(['show']);

        Route::post('/jadwal/otomatis', [JadwalOtomatisController::class, 'generate'])
            ->name('jadwal.otomatis');

        Route::resource('jadwal', JadwalPiketController::class)
            ->parameters(['jadwal' => 'hari'])
            ->except(['show']);

        Route::post('/riwayat/{riwayat}/gunakan', [RiwayatJadwalController::class, 'restore'])
            ->name('riwayat.restore');

        Route::delete('/riwayat/{riwayat}', [RiwayatJadwalController::class, 'destroy'])
            ->name('riwayat.destroy');

        Route::delete('/riwayat', [RiwayatJadwalController::class, 'destroyAll'])
            ->name('riwayat.destroy-all');

        // Redirect agar URL riwayat lama tetap bisa digunakan.
        Route::get('/riwayat', function () {
            return redirect()->route('admin.jadwal.index', ['tab' => 'riwayat']);
        })->name('riwayat.index');

        Route::post('/logout', [LoginController::class, 'logout'])
            ->name('logout');
    });
