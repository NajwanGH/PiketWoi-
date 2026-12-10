<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\JadwalPiket;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::count();

        $anggotaAktif = Anggota::where('aktif', true)->count();

        $totalHari = JadwalPiket::distinct('hari')->count('hari');

        $jadwals = JadwalPiket::with('anggota')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('urutan')
            ->get()
            ->groupBy('hari');

        return view('admin.dashboard', compact(
            'totalAnggota',
            'anggotaAktif',
            'totalHari',
            'jadwals'
        ));
    }
}
