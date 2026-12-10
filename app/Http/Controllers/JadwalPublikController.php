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
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('urutan')
            ->get()
            ->groupBy('hari');

        return view('jadwal-publik', compact('hariList', 'jadwals'));
    }
}