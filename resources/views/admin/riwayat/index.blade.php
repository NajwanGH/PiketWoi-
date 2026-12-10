
@extends('layouts.admin')

@section('title', 'Riwayat Jadwal')
@section('page-title', 'Riwayat Jadwal')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">
                    Arsip Jadwal
                </p>
            </div>

            <h2 class="text-2xl font-black tracking-tight text-slate-900">
                Riwayat Jadwal Piket
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Lihat dan kelola arsip pembagian jadwal piket sebelumnya.
            </p>
        </div>

        @if ($riwayats->isNotEmpty())
            <form action="{{ route('admin.riwayat.destroy-all') }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus semua riwayat jadwal?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-bold text-red-600 transition hover:border-red-300 hover:bg-red-100">

                    <span>🗑️</span>
                    Hapus Semua Riwayat
                </button>
            </form>
        @endif
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                ✓
            </span>

            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-blue-700">
                    Total Riwayat
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-lg">
                    📚
                </span>
            </div>

            <p class="mt-3 text-3xl font-black text-slate-900">
                {{ $riwayats->count() }}
                <span class="text-base font-semibold text-slate-500">Arsip</span>
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Jadwal yang pernah disimpan
            </p>
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-emerald-700">
                    Hari Operasional
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                    📅
                </span>
            </div>

            <p class="mt-3 text-3xl font-black text-slate-900">
                6 <span class="text-base font-semibold text-slate-500">Hari</span>
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Senin sampai Sabtu
            </p>
        </div>

        <div class="rounded-2xl border border-amber-100 bg-amber-50/70 p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-amber-700">
                    Petugas Per Hari
                </p>

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-lg">
                    👥
                </span>
            </div>

            <p class="mt-3 text-3xl font-black text-slate-900">
                2 <span class="text-base font-semibold text-slate-500">Orang</span>
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Pembagian petugas harian
            </p>
        </div>

    </div>

    {{-- DAFTAR RIWAYAT --}}
    <div class="space-y-5">

        <div>
            <h3 class="text-base font-black text-slate-900">
                Arsip Pembagian Jadwal
            </h3>
        </div>

        @forelse ($riwayats as $riwayat)

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-blue-200 hover:shadow-md">

                {{-- HEADER KARTU --}}
                <div class="flex flex-col gap-4 border-b border-slate-100 bg-slate-50/60 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-center gap-3">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-xl">
                            📋
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="text-base font-black text-slate-900">
                                    Jadwal Rotasi {{ $riwayat->minggu_ke }}
                                </h4>

                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-700">
                                    Tersimpan
                                </span>
                            </div>

                            <p class="mt-1 text-xs text-slate-500">
                                Dibuat pada
                                {{ $riwayat->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                    </div>

                    <form action="{{ route('admin.riwayat.destroy', $riwayat->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus riwayat ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-50">

                            <span>🗑️</span>
                            Hapus Riwayat
                        </button>
                    </form>

                </div>

                {{-- ISI JADWAL --}}
                <div class="p-5">

                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <h5 class="text-sm font-bold text-slate-800">
                                Pembagian Petugas
                            </h5>
                        </div>

                        <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">
                            6 Hari
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                        @foreach ([
                            'Senin',
                            'Selasa',
                            'Rabu',
                            'Kamis',
                            'Jumat',
                            'Sabtu'
                        ] as $hari)

                            @php
                                $daftarPetugas = $riwayat->data_jadwal[$hari] ?? [];
                            @endphp

                            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-blue-200">

                                {{-- HEADER HARI --}}
                                <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-4 py-3">

                                    <h6 class="text-sm font-bold text-slate-800">
                                        {{ $hari }}
                                    </h6>

                                    <span class="rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-bold text-blue-700">
                                        {{ count($daftarPetugas) }} Petugas
                                    </span>

                                </div>

                                {{-- DAFTAR PETUGAS --}}
                                <div class="space-y-2 p-3">

                                    @forelse ($daftarPetugas as $petugas)

                                        <div class="flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-3">

                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-xs font-black text-blue-700">
                                                {{ $petugas['urutan'] }}
                                            </div>

                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-sm font-semibold text-slate-800">
                                                    {{ $petugas['nama'] }}
                                                </p>

                                                <p class="mt-0.5 text-[10px] text-slate-400">
                                                    Petugas {{ $petugas['urutan'] }}
                                                </p>
                                            </div>

                                        </div>

                                    @empty

                                        <div class="rounded-lg border border-dashed border-slate-200 px-3 py-5 text-center">
                                            <p class="text-xs text-slate-400">
                                                Belum ada petugas.
                                            </p>
                                        </div>

                                    @endforelse

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        @empty

            {{-- EMPTY STATE --}}
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-3xl">
                    📅
                </div>

                <h3 class="mt-5 text-lg font-black text-slate-800">
                    Belum Ada Riwayat
                </h3>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">
                    Riwayat jadwal akan muncul setelah jadwal otomatis dibuat ulang.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection
