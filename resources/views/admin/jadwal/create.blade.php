
@extends('layouts.admin')

@section('title', 'Tambah Jadwal')
@section('page-title', 'Tambah Jadwal Piket')

@section('content')

@php
    $oldAnggota = old('anggota_id', $jadwal ?? []);
    $oldPenempatan = old('penempatan', $penempatan ?? []);

    if (empty($oldAnggota)) {
        $oldAnggota = [''];
    }

    if (empty($oldPenempatan)) {
        $oldPenempatan = ['Luar'];
    }
@endphp

<div class="mx-auto max-w-2xl space-y-6">

    <div>
        <h2 class="text-xl font-black text-slate-900">
            Tambah Jadwal Piket
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Pilih anggota dan penempatan untuk hari yang ditentukan.
        </p>
    </div>

    <form action="{{ route('admin.jadwal.store') }}" method="POST"
        class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6">

        @csrf

        <div>
            <label class="mb-2 block text-sm font-bold">
                Hari Piket
            </label>

            <select name="hari" required
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">

                <option value="">Pilih hari</option>

                @foreach ($hariList as $hari)
                    <option value="{{ $hari }}"
                        {{ old('hari', $hariDipilih ?? '') === $hari ? 'selected' : '' }}>
                        {{ $hari }}
                    </option>
                @endforeach

            </select>

            @error('hari')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-3 flex items-center justify-between">
                <label class="text-sm font-bold">
                    Anggota Piket
                </label>

                <span class="text-xs font-semibold text-slate-400"
                    id="jumlahAnggota">
                    {{ count($oldAnggota) }}/4 Anggota
                </span>
            </div>

            <div id="daftarAnggota" class="space-y-3">

                @foreach ($oldAnggota as $index => $id)
                    <div class="member-row rounded-xl border border-slate-200 p-4">

                        <div class="member-header mb-3 flex items-center justify-between">
                            <p class="member-title text-xs font-bold text-slate-500">
                                Anggota {{ $index + 1 }}
                            </p>

                            @if ($index > 0)
                                <button type="button"
                                    class="remove-member text-xs font-bold text-red-600 hover:text-red-700">
                                    Hapus
                                </button>
                            @endif
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-slate-500">
                                    Nama Anggota
                                </label>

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
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-slate-500">
                                    Penempatan
                                </label>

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
                    </div>
                @endforeach

            </div>

            @error('anggota_id')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror

            @error('anggota_id.*')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror

            @error('penempatan')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror

            @error('penempatan.*')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror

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
                Simpan Jadwal
            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('daftarAnggota');
    const addButton = document.getElementById('tambahAnggota');
    const counter = document.getElementById('jumlahAnggota');

    function updateRows() {
        const rows = container.querySelectorAll('.member-row');

        rows.forEach((row, index) => {
            const title = row.querySelector('.member-title');

            if (title) {
                title.textContent = 'Anggota ' + (index + 1);
            }

            const header = row.querySelector('.member-header');
            let removeButton = header.querySelector('.remove-member');

            if (index === 0) {
                if (removeButton) {
                    removeButton.remove();
                }
            } else if (!removeButton) {
                removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'remove-member text-xs font-bold text-red-600 hover:text-red-700';
                removeButton.textContent = 'Hapus';

                header.appendChild(removeButton);
            }
        });

        counter.textContent = rows.length + '/4 Anggota';

        addButton.disabled = rows.length >= 4;
        addButton.classList.toggle('opacity-50', rows.length >= 4);
        addButton.classList.toggle('cursor-not-allowed', rows.length >= 4);
    }

    addButton.addEventListener('click', function () {
        const rows = container.querySelectorAll('.member-row');

        if (rows.length >= 4 || rows.length === 0) {
            return;
        }

        const newRow = rows[0].cloneNode(true);

        newRow.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });

        container.appendChild(newRow);

        updateRows();
    });

    container.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-member')) {
            const rows = container.querySelectorAll('.member-row');

            if (rows.length <= 1) {
                return;
            }

            event.target.closest('.member-row').remove();

            updateRows();
        }
    });

    updateRows();
});
</script>

@endsection
