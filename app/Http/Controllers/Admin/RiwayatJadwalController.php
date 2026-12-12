<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\JadwalPiket;
use App\Models\RiwayatJadwal;
use Illuminate\Support\Facades\DB;

class RiwayatJadwalController extends Controller
{
    private function simpanJadwalAktif(): void
    {
        $jadwals = JadwalPiket::with('anggota')
            ->orderBy('urutan')
            ->get()
            ->groupBy('hari');

        if ($jadwals->isEmpty()) {
            return;
        }

        $dataJadwal = [];

        foreach ($jadwals as $hari => $items) {
            $dataJadwal[$hari] = $items->map(function ($item) {
                return [
                    'anggota_id' => $item->anggota_id,
                    'nama' => $item->anggota?->nama ?? 'Anggota dihapus',
                    'urutan' => $item->urutan,
                    'penempatan' => $item->penempatan,
                ];
            })->values()->all();
        }

        RiwayatJadwal::create([
            'minggu_ke' => (RiwayatJadwal::max('minggu_ke') ?? 0) + 1,
            'tanggal_mulai' => now()->startOfWeek(),
            'data_jadwal' => $dataJadwal,
        ]);
    }

    public function restore(RiwayatJadwal $riwayat)
    {
        $dataJadwal = $riwayat->data_jadwal ?? [];

        if (empty($dataJadwal)) {
            return back()->withErrors([
                'riwayat' => 'Data jadwal pada arsip ini kosong.',
            ]);
        }

        $semuaId = [];

        foreach ($dataJadwal as $hari => $petugas) {
            if (!in_array($hari, [
                'Senin', 'Selasa', 'Rabu',
                'Kamis', 'Jumat', 'Sabtu',
            ], true)) {
                continue;
            }

            if (count($petugas) > 4) {
                return back()->withErrors([
                    'riwayat' => "Arsip hari {$hari} melebihi batas 4 anggota.",
                ]);
            }

            foreach ($petugas as $item) {
                if (empty($item['anggota_id'])) {
                    return back()->withErrors([
                        'riwayat' => 'Ada anggota tanpa ID pada arsip ini.',
                    ]);
                }

                $semuaId[] = $item['anggota_id'];
            }
        }

        $semuaId = array_unique($semuaId);

        $jumlahAnggotaValid = Anggota::whereIn('id', $semuaId)->count();

        if ($jumlahAnggotaValid !== count($semuaId)) {
            return back()->withErrors([
                'riwayat' => 'Ada anggota pada arsip yang sudah tidak tersedia. Aktifkan atau buat kembali data anggota tersebut sebelum memulihkan jadwal.',
            ]);
        }

        DB::transaction(function () use ($dataJadwal, $riwayat) {
            $this->simpanJadwalAktif();
            $riwayat->delete();

            JadwalPiket::query()->delete();

            foreach ($dataJadwal as $hari => $petugas) {
                if (!in_array($hari, [
                    'Senin', 'Selasa', 'Rabu',
                    'Kamis', 'Jumat', 'Sabtu',
                ], true)) {
                    continue;
                }

                foreach ($petugas as $index => $item) {
                    JadwalPiket::create([
                        'anggota_id' => $item['anggota_id'],
                        'hari' => $hari,
                        'urutan' => $index + 1,
                        'penempatan' => $item['penempatan'] ?? 'Luar',
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal dari riwayat berhasil digunakan kembali.');
    }

    public function destroy(RiwayatJadwal $riwayat)
    {
        $riwayat->delete();

        return redirect()
            ->route('admin.jadwal.index', ['tab' => 'riwayat'])
            ->with('success', 'Riwayat jadwal berhasil dihapus.');
    }

    public function destroyAll()
    {
        RiwayatJadwal::query()->delete();

        return redirect()
            ->route('admin.jadwal.index', ['tab' => 'riwayat'])
            ->with('success', 'Semua riwayat jadwal berhasil dihapus.');
    }
}
