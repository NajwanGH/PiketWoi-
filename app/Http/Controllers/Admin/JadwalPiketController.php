<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\JadwalPiket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalPiketController extends Controller
{
    private array $hari = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
    ];

    private array $penempatanList = [
        'Luar',
        'Dalam',
    ];

    public function index()
    {
        $jadwals = JadwalPiket::with('anggota')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('urutan')
            ->get()
            ->groupBy('hari');

        return view('admin.jadwal.index', [
            'jadwals' => $jadwals,
            'hariList' => $this->hari,
        ]);
    }

    public function create()
    {
        return view('admin.jadwal.create', [
            'anggota' => Anggota::where('aktif', true)
                ->orderBy('nama')
                ->get(),
            'hariList' => $this->hari,
            'penempatanList' => $this->penempatanList,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hari' => ['required', Rule::in($this->hari)],

            'anggota_id' => ['required', 'array', 'size:2'],
            'anggota_id.*' => [
                'required',
                'distinct',
                'exists:anggotas,id',
            ],

            'penempatan' => ['required', 'array', 'size:2'],
            'penempatan.*' => [
                'required',
                Rule::in($this->penempatanList),
            ],
        ]);

        JadwalPiket::where('hari', $validated['hari'])->delete();

        foreach ($validated['anggota_id'] as $index => $anggotaId) {
            JadwalPiket::create([
                'anggota_id' => $anggotaId,
                'hari' => $validated['hari'],
                'urutan' => $index + 1,
                'penempatan' => $validated['penempatan'][$index],
            ]);
        }

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal piket berhasil disimpan.');
    }

    public function edit(string $hari)
    {
        abort_unless(in_array($hari, $this->hari, true), 404);

        $dataJadwal = JadwalPiket::where('hari', $hari)
            ->orderBy('urutan')
            ->get();

        return view('admin.jadwal.edit', [
            'hari' => $hari,
            'jadwal' => $dataJadwal->pluck('anggota_id')->toArray(),
            'penempatan' => $dataJadwal->pluck('penempatan')->toArray(),
            'anggota' => Anggota::where('aktif', true)
                ->orderBy('nama')
                ->get(),
            'penempatanList' => $this->penempatanList,
        ]);
    }

    public function update(Request $request, string $hari)
    {
        abort_unless(in_array($hari, $this->hari, true), 404);

        $validated = $request->validate([
            'anggota_id' => ['required', 'array', 'size:2'],
            'anggota_id.*' => [
                'required',
                'distinct',
                'exists:anggotas,id',
            ],

            'penempatan' => ['required', 'array', 'size:2'],
            'penempatan.*' => [
                'required',
                Rule::in($this->penempatanList),
            ],
        ]);

        JadwalPiket::where('hari', $hari)->delete();

        foreach ($validated['anggota_id'] as $index => $anggotaId) {
            JadwalPiket::create([
                'anggota_id' => $anggotaId,
                'hari' => $hari,
                'urutan' => $index + 1,
                'penempatan' => $validated['penempatan'][$index],
            ]);
        }

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    public function destroy(string $hari)
    {
        abort_unless(in_array($hari, $this->hari, true), 404);

        JadwalPiket::where('hari', $hari)->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal piket berhasil dihapus.');
    }
}
