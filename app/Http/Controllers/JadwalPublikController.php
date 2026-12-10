<?php

namespace App\Http\Controllers;

use App\Models\JadwalPiket;

class JadwalPublikController extends Controller
{
    public function index()
    {
        $hariList = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
        ];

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

        return view('jadwal-publik', compact('hariList', 'jadwals'));
    }
}