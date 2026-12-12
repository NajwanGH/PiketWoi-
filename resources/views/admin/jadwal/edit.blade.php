
@extends('layouts.admin')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal Piket')

@section('content')

<div class="mx-auto max-w-2xl space-y-6">

    <div>
        <h2 class="text-xl font-black text-slate-900">
            Edit Jadwal {{ $hari }}
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Ubah anggota atau penempatan piket.
        </p>
    </div>

    <form action="{{ route('admin.jadwal.update', $hari) }}" method="POST"
        class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6">

        @csrf
        @method('PUT')

        <div>
            <label class="mb-2 block text-sm font-bold">Hari Piket</label>

            <input type="text" value="{{ $hari }}" disabled
                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-500">
        </div>

        <div>
            <div class="mb-3 flex items-center justify-between">
                <label class="text-sm font-bold">Anggota Piket</label>

                <span class="text-xs font-semibold text-slate-400" id="jumlahAnggota">
                    {{ count(old('anggota_id', $jadwal)) }}/4 Anggota
                </span>
            </div>

            <div id="daftarAnggota" class="space-y-3">

                @php
                    $oldAnggota = old('anggota_id', $jadwal);
                    $oldPenempatan = old('penempatan', $penempatan);
                @endphp

                @foreach ($oldAnggota as $index => $id)
                    <div class="member-row rounded-xl border border-slate-200 p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="member-title text-xs font-bold text-slate-500">
                                Anggota {{ $index + 1 }}
                            </p>

                            @if ($index > 0)
                                <button type="button"
                                    class="remove-member text-xs font-bold text-red-600">
                                    Hapus
                                </button>
                            @endif
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <select name="anggota_id[]" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-3 text-sm">

                                <option value="">Pilih anggota</option>

                                @foreach ($anggota as $item)
                                    <option value="{{ $item->id }}"
                                        {{ (string) $id === (string) $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="penempatan[]" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-3 text-sm">

                                @foreach ($penempatanList as $tempat)
                                    <option value="{{ $tempat }}"
                                        {{ ($oldPenempatan[$index] ?? 'Luar') === $tempat ? 'selected' : '' }}>
                                        {{ $tempat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @endforeach

            </div>

            <button type="button" id="tambahAnggota"
                class="mt-3 w-full rounded-xl border border-dashed border-blue-300 bg-blue-50 px-4 py-3 text-sm font-bold text-blue-700 hover:bg-blue-100">
                + Tambah Anggota
            </button>

            <p class="mt-2 text-xs text-slate-400">
                Minimal 1 anggota dan maksimal 4 anggota per hari.
            </p>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row">
            <a href="{{ route('admin.jadwal.index') }}"
                class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-bold text-slate-600 hover:bg-slate-50">
                Kembali
            </a>

            <button type="submit"
                class="flex-1 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<template id="memberTemplate">
    <div class="member-row rounded-xl border border-slate-200 p-4">
        <div class="mb-3 flex items-center justify-between">
            <p class="member-title text-xs font-bold text-slate-500"></p>

            <button type="button" class="remove-member text-xs font-bold text-red-600">
                Hapus
            </button>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <select name="anggota_id[]" required
                class="w-full rounded-lg border border-slate-300 px-3 py-3 text-sm">
                <option value="">Pilih anggota</option>

                @foreach ($anggota as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                @endforeach
            </select>

            <select name="penempatan[]" required
                class="w-full rounded-lg border border-slate-300 px-3 py-3 text-sm">
                @foreach ($penempatanList as $tempat)
                    <option value="{{ $tempat }}">{{ $tempat }}</option>
                @endforeach
            </select>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('daftarAnggota');
    const addButton = document.getElementById('tambahAnggota');
    const template = document.getElementById('memberTemplate');
    const counter = document.getElementById('jumlahAnggota');

    function updateRows() {
        const rows = container.querySelectorAll('.member-row');

        rows.forEach((row, index) => {
            row.querySelector('.member-title').textContent = 'Anggota ' + (index + 1);
        });

        counter.textContent = rows.length + '/4 Anggota';
        addButton.disabled = rows.length >= 4;
        addButton.classList.toggle('opacity-50', rows.length >= 4);
    }

    addButton.addEventListener('click', function () {
        if (container.querySelectorAll('.member-row').length >= 4) return;

        container.appendChild(template.content.cloneNode(true));
        updateRows();
    });

    container.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-member')) {
            event.target.closest('.member-row').remove();
            updateRows();
        }
    });

    updateRows();
});
</script>

@endsection
