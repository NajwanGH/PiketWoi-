<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatJadwal;

class RiwayatJadwalController extends Controller
{
    public function index()
    {
        $riwayats = RiwayatJadwal::latest()->get();

        return view('admin.riwayat.index', compact('riwayats'));
    }

    public function destroy(RiwayatJadwal $riwayat)
    {
        $riwayat->delete();

        return redirect()
            ->route('admin.riwayat.index')
            ->with('success', 'Riwayat jadwal berhasil dihapus.');
    }

    public function destroyAll()
{
    RiwayatJadwal::query()->delete();

    return redirect()
        ->route('admin.riwayat.index')
        ->with('success', 'Semua riwayat jadwal berhasil dihapus.');
}
}
