<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::latest()->get();

        return view('admin.anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Anggota::create([
            'nama' => $request->nama,
            'aktif' => true,
        ]);

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $anggota->update([
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }


public function toggleStatus(Anggota $anggota)
{
    $anggota->update([
        'aktif' => !$anggota->aktif,
    ]);

    return redirect()
        ->route('admin.anggota.index')
        ->with('success', 'Status anggota berhasil diperbarui.');
}


    public function destroy(Anggota $anggota)
    {
        $anggota->delete();

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
