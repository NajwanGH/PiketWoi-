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
           ->orderByRaw("
            CASE hari
            WHEN 'Senin' THEN 1
            WHEN 'Selasa' THEN 2
            WHEN 'Rabu' THEN 3
            WHEN 'Kamis' THEN 4
            WHEN 'Jumat' THEN 5
            WHEN 'Sabtu' THEN 6
            ELSE 7
            END
                ")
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
