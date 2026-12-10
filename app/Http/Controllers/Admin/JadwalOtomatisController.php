<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\JadwalPiket;
use App\Models\RiwayatJadwal;
use Illuminate\Support\Facades\DB;

class JadwalOtomatisController extends Controller
{
    public function generate()
    {
        $anggota = Anggota::where('aktif', true)
            ->orderBy('id')
            ->get();

        if ($anggota->count() !== 3) {
            return back()->withErrors([
                'anggota' => 'Jadwal otomatis membutuhkan tepat 3 anggota aktif.',
            ]);
        }

        $hariList = [
            'Senin', 'Selasa', 'Rabu',
            'Kamis', 'Jumat', 'Sabtu',
        ];

        $pola = [
            [
                [0, 1], [0, 1],
                [1, 2], [1, 2],
                [2, 0], [2, 0],
            ],
            [
                [1, 2], [1, 2],
                [2, 0], [2, 0],
                [0, 1], [0, 1],
            ],
            [
                [2, 0], [2, 0],
                [0, 1], [0, 1],
                [1, 2], [1, 2],
            ],
        ];

        $jadwalLama = JadwalPiket::orderBy('urutan')
            ->get()
            ->groupBy('hari');

        $faseSaatIni = -1;

        foreach ($pola as $fase => $susunan) {
            $cocok = true;

            foreach ($hariList as $index => $hari) {
                $idsLama = $jadwalLama
                    ->get($hari, collect())
                    ->sortBy('urutan')
                    ->pluck('anggota_id')
                    ->map(fn ($id) => (int) $id)
                    ->values()
                    ->all();

                $idsPola = collect($susunan[$index])
                    ->map(fn ($nomor) => (int) $anggota[$nomor]->id)
                    ->all();

                if ($idsLama !== $idsPola) {
                    $cocok = false;
                    break;
                }
            }

            if ($cocok) {
                $faseSaatIni = $fase;
                break;
            }
        }

        $faseBaru = ($faseSaatIni + 1) % 3;
        $susunanBaru = $pola[$faseBaru];

        $jadwalBaru = [];

        foreach ($hariList as $index => $hari) {
            foreach ($susunanBaru[$index] as $urutan => $nomorAnggota) {

                $penempatan = $index % 2 === 0
                    ? ($urutan === 0 ? 'Luar' : 'Dalam')
                    : ($urutan === 0 ? 'Dalam' : 'Luar');

                $jadwalBaru[] = [
                    'anggota_id' => $anggota[$nomorAnggota]->id,
                    'hari' => $hari,
                    'urutan' => $urutan + 1,
                    'penempatan' => $penempatan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::transaction(function () use ($jadwalBaru) {

            $jadwalLama = JadwalPiket::with('anggota')
                ->orderBy('urutan')
                ->get()
                ->groupBy('hari');

            if ($jadwalLama->isNotEmpty()) {
                $dataJadwal = [];

                foreach ($jadwalLama as $hari => $items) {
                    $dataJadwal[$hari] = $items->map(function ($item) {
                        return [
                            'anggota_id' => $item->anggota_id,
                            'nama' => $item->anggota->nama,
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

            JadwalPiket::query()->delete();
            JadwalPiket::insert($jadwalBaru);
        });

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal otomatis berhasil diperbarui.');
    }
}
