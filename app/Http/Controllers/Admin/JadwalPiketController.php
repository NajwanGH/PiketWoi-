<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\JadwalPiket;
use App\Models\RiwayatJadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JadwalPiketController extends Controller
{
    private array $hari = [
        'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu',
    ];

    private array $penempatanList = ['Luar', 'Dalam'];

    public function index(Request $request)
    {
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

        $riwayats = RiwayatJadwal::latest()->get();

        $activeTab = $request->query('tab') === 'riwayat'
            ? 'riwayat'
            : 'jadwal';

        return view('admin.jadwal.index', [
            'jadwals' => $jadwals,
            'hariList' => $this->hari,
            'riwayats' => $riwayats,
            'activeTab' => $activeTab,
        ]);
    }

    public function create(Request $request)
    {
        $hariDipilih = $request->query('hari');

        if ($hariDipilih !== null) {
            abort_unless(in_array($hariDipilih, $this->hari, true), 404);
        }

        $dataJadwal = $hariDipilih
            ? JadwalPiket::where('hari', $hariDipilih)
                ->orderBy('urutan')
                ->get()
            : collect();

        $anggota = Anggota::orderBy('nama')->get();

        return view('admin.jadwal.create', [
            'anggota' => $anggota,
            'hariList' => $this->hari,
            'penempatanList' => $this->penempatanList,
            'hariDipilih' => $hariDipilih,
            'jadwal' => $dataJadwal->pluck('anggota_id')->toArray(),
            'penempatan' => $dataJadwal->pluck('penempatan')->toArray(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hari' => ['required', Rule::in($this->hari)],
            'anggota_id' => ['required', 'array', 'min:1', 'max:4'],
            'anggota_id.*' => ['required', 'distinct', 'exists:anggotas,id'],
            'penempatan' => ['required', 'array', 'min:1', 'max:4'],
            'penempatan.*' => ['required', Rule::in($this->penempatanList)],
        ]);

        if (count($validated['anggota_id']) !== count($validated['penempatan'])) {
            return back()
                ->withErrors([
                    'penempatan' => 'Jumlah anggota dan penempatan harus sama.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated) {
            JadwalPiket::where('hari', $validated['hari'])->delete();

            foreach ($validated['anggota_id'] as $index => $anggotaId) {
                JadwalPiket::create([
                    'anggota_id' => $anggotaId,
                    'hari' => $validated['hari'],
                    'urutan' => $index + 1,
                    'penempatan' => $validated['penempatan'][$index],
                ]);
            }
        });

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

        $anggota = Anggota::where('aktif', true)
            ->orWhereIn('id', $dataJadwal->pluck('anggota_id'))
            ->orderBy('nama')
            ->get();

        return view('admin.jadwal.edit', [
            'hari' => $hari,
            'jadwal' => $dataJadwal->pluck('anggota_id')->toArray(),
            'penempatan' => $dataJadwal->pluck('penempatan')->toArray(),
            'anggota' => $anggota,
            'penempatanList' => $this->penempatanList,
        ]);
    }

    public function update(Request $request, string $hari)
    {
        abort_unless(in_array($hari, $this->hari, true), 404);

        $validated = $request->validate([
            'anggota_id' => ['required', 'array', 'min:1', 'max:4'],
            'anggota_id.*' => ['required', 'distinct', 'exists:anggotas,id'],
            'penempatan' => ['required', 'array', 'min:1', 'max:4'],
            'penempatan.*' => ['required', Rule::in($this->penempatanList)],
        ]);

        if (count($validated['anggota_id']) !== count($validated['penempatan'])) {
            return back()
                ->withErrors([
                    'penempatan' => 'Jumlah anggota dan penempatan harus sama.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $hari) {
            JadwalPiket::where('hari', $hari)->delete();

            foreach ($validated['anggota_id'] as $index => $anggotaId) {
                JadwalPiket::create([
                    'anggota_id' => $anggotaId,
                    'hari' => $hari,
                    'urutan' => $index + 1,
                    'penempatan' => $validated['penempatan'][$index],
                ]);
            }
        });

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
