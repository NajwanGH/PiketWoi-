
@extends('layouts.admin')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal')

@section('content')
<div class="max-w-2xl">

    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Jadwal Piket</h2>
        <p class="mt-1 text-sm text-slate-500">
            Ubah anggota dan penempatan piket untuk hari {{ $hari }}.
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6">

        <form action="{{ route('admin.jadwal.update', $hari) }}" method="POST">
            @csrf
            @method('PUT')

            <label class="mb-2 block text-sm font-semibold">Hari</label>
            <input type="text" value="{{ $hari }}" disabled
                class="mb-6 w-full rounded-xl border border-slate-200 bg-slate-100 p-3 text-slate-500">

            <div class="mb-6">
                <label class="mb-2 block text-sm font-semibold">Anggota pertama</label>

                <select name="anggota_id[]" required
                    class="mb-3 w-full rounded-xl border border-slate-300 p-3">
                    <option value="">Pilih anggota</option>
                    @foreach ($anggota as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('anggota_id.0', $jadwal[0] ?? '') == $item->id)>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>

                <label class="mb-2 block text-sm font-semibold">Penempatan anggota pertama</label>
                <select name="penempatan[]" required
                    class="w-full rounded-xl border border-slate-300 p-3">
                    <option value="Luar"
                        @selected(old('penempatan.0', $penempatan[0] ?? 'Luar') == 'Luar')>
                        Luar
                    </option>
                    <option value="Dalam"
                        @selected(old('penempatan.0', $penempatan[0] ?? 'Luar') == 'Dalam')>
                        Dalam
                    </option>
                </select>
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-semibold">Anggota kedua</label>

                <select name="anggota_id[]" required
                    class="mb-3 w-full rounded-xl border border-slate-300 p-3">
                    <option value="">Pilih anggota</option>
                    @foreach ($anggota as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('anggota_id.1', $jadwal[1] ?? '') == $item->id)>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>

                <label class="mb-2 block text-sm font-semibold">Penempatan anggota kedua</label>
                <select name="penempatan[]" required
                    class="w-full rounded-xl border border-slate-300 p-3">
                    <option value="Luar"
                        @selected(old('penempatan.1', $penempatan[1] ?? 'Dalam') == 'Luar')>
                        Luar
                    </option>
                    <option value="Dalam"
                        @selected(old('penempatan.1', $penempatan[1] ?? 'Dalam') == 'Dalam')>
                        Dalam
                    </option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.jadwal.index') }}"
                    class="rounded-xl bg-slate-100 px-5 py-3 font-semibold text-slate-600">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>
@endsection
