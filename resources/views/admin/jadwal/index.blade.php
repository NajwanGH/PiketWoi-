
@extends('layouts.admin')

@section('title', 'Jadwal Piket')
@section('page-title', 'Manajemen Jadwal')

@section('content')

@php
    $hariSekarang = now()->locale('id')->translatedFormat('l');
    $totalPenugasan = $jadwals->flatten()->count();
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <div class="mb-2 flex items-center gap-2">
            <span class="h-2 w-2 rounded-full bg-blue-600"></span>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">
                Manajemen Piket
            </p>
        </div>

        <h2 class="text-2xl font-black text-slate-900">
            Jadwal Piket
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Kelola jadwal aktif dan arsip pembagian piket.
        </p>
    </div>

    {{-- TAB --}}
    <div class="flex gap-2 border-b border-slate-200">
        <a href="{{ route('admin.jadwal.index', ['tab' => 'jadwal']) }}"
            class="border-b-2 px-5 py-3 text-sm font-bold transition
            {{ $activeTab === 'jadwal' ? 'border-blue-600 text-blue-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            📅 Jadwal
        </a>

        <a href="{{ route('admin.jadwal.index', ['tab' => 'riwayat']) }}"
            class="border-b-2 px-5 py-3 text-sm font-bold transition
            {{ $activeTab === 'riwayat' ? 'border-blue-600 text-blue-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            📚 Riwayat
            <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs">
                {{ $riwayats->count() }}
            </span>
        </a>
    </div>

    {{-- TAB JADWAL --}}
    @if ($activeTab === 'jadwal')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-black text-slate-900">
                    Jadwal Aktif
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Atur anggota piket untuk setiap hari.
                </p>
            </div>

            <form action="{{ route('admin.jadwal.otomatis') }}"
                method="POST"
                onsubmit="return confirm('Jadwal lama akan disimpan ke riwayat dan diganti. Lanjutkan?')">

                @csrf

                <button type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700">
                    ↻ Buat Jadwal Otomatis
                </button>
            </form>
        </div>

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-5">
                <p class="text-sm font-semibold text-blue-700">Hari Operasional</p>
                <p class="mt-3 text-3xl font-black text-slate-900">
                    6 <span class="text-base font-semibold text-slate-500">Hari</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">Senin sampai Sabtu</p>
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-5">
                <p class="text-sm font-semibold text-emerald-700">Petugas Per Hari</p>
                <p class="mt-3 text-3xl font-black text-slate-900">
                    4 <span class="text-base font-semibold text-slate-500">Orang</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">Maksimal anggota per hari</p>
            </div>

            <div class="rounded-2xl border border-amber-100 bg-amber-50/70 p-5">
                <p class="text-sm font-semibold text-amber-700">Total Penugasan</p>
                <p class="mt-3 text-3xl font-black text-slate-900">
                    {{ $totalPenugasan }}
                    <span class="text-base font-semibold text-slate-500">Tugas</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">Seluruh jadwal aktif</p>
            </div>

        </div>

        {{-- DAFTAR JADWAL --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-5">
                <h3 class="font-black text-slate-900">
                    Daftar Pembagian Piket
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $totalPenugasan }} penugasan tercatat
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 bg-slate-50 px-5 py-3">
                <span class="text-xs font-semibold text-slate-500">Penempatan:</span>
                <span class="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-700">Luar</span>
                <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">Dalam</span>
            </div>

            <div class="divide-y divide-slate-100">

                @foreach ($hariList as $hari)

                    @php
                        $petugas = $jadwals->get($hari, collect());
                        $aktif = strtolower($hariSekarang) === strtolower($hari);
                    @endphp

                    <div class="px-5 py-5 transition hover:bg-slate-50/70">
                        <div class="flex flex-col gap-4 xl:flex-row xl:items-center">

                            <div class="flex items-center gap-3 xl:w-40 xl:shrink-0">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                    {{ $aktif ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500' }}">
                                    <span class="text-sm font-black">
                                        {{ strtoupper(substr($hari, 0, 2)) }}
                                    </span>
                                </div>

                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="font-bold text-slate-900">{{ $hari }}</h4>

                                        @if ($aktif)
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-black text-amber-700">
                                                Hari ini
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $petugas->count() }} petugas
                                    </p>
                                </div>
                            </div>

                            <div class="flex min-w-0 flex-1 flex-wrap gap-3">

                                @forelse ($petugas as $jadwal)

                                    <div class="flex min-w-[145px] items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-3 shadow-sm">

                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-black text-blue-700">
                                            {{ $loop->iteration }}
                                        </div>

                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-slate-800">
                                                {{ $jadwal->anggota?->nama ?? 'Anggota tidak tersedia' }}
                                            </p>

                                            @if ($jadwal->penempatan === 'Luar')
                                                <span class="mt-1 inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-bold text-blue-700">
                                                    Luar
                                                </span>
                                            @else
                                                <span class="mt-1 inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-700">
                                                    Dalam
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                @empty

                                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-400">
                                        Belum ada jadwal.
                                    </div>

                                @endforelse

                            </div>

                            <div class="flex shrink-0 items-center gap-2 xl:justify-end">

                                @if ($petugas->isNotEmpty())
                                    <a href="{{ route('admin.jadwal.edit', $hari) }}"
                                        class="rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2 text-xs font-bold text-amber-700 hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.jadwal.destroy', $hari) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus jadwal hari {{ $hari }}?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg border border-red-100 bg-red-50 px-3.5 py-2 text-xs font-bold text-red-600 hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.jadwal.create', ['hari' => $hari]) }}"
                                    class="rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-bold text-white hover:bg-blue-700">
                                    + Tambah
                                </a>

                            </div>
                        </div>
                    </div>

                @endforeach

            </div>
        </div>

    {{-- TAB RIWAYAT --}}
    @else

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-black text-slate-900">
                    Arsip Pembagian Jadwal
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Jadwal sebelumnya tersimpan di sini.
                </p>
            </div>

            @if ($riwayats->isNotEmpty())
                <form action="{{ route('admin.riwayat.destroy-all') }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus semua riwayat jadwal?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-bold text-red-600 hover:bg-red-100">
                        🗑️ Hapus Semua Riwayat
                    </button>
                </form>
            @endif
        </div>

        <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-5">
            <p class="text-sm font-semibold text-blue-700">Total Riwayat</p>
            <p class="mt-2 text-3xl font-black text-slate-900">
                {{ $riwayats->count() }}
                <span class="text-base font-semibold text-slate-500">Arsip</span>
            </p>
        </div>

        @forelse ($riwayats as $riwayat)

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-4 border-b border-slate-100 bg-slate-50/60 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <h4 class="font-black text-slate-900">
                            Jadwal Rotasi {{ $riwayat->minggu_ke }}
                        </h4>

                        <p class="mt-1 text-xs text-slate-500">
                            Disimpan pada
                            {{ $riwayat->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">

                        <form action="{{ route('admin.riwayat.restore', $riwayat->id) }}"
                            method="POST"
                            onsubmit="return confirm('Gunakan kembali jadwal ini? Jadwal aktif sekarang akan disimpan ke riwayat.')">

                            @csrf

                            <button type="submit"
                                class="rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-700">
                                ↻ Gunakan Lagi
                            </button>
                        </form>

                        <form action="{{ route('admin.riwayat.destroy', $riwayat->id) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus riwayat ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="rounded-lg border border-red-200 bg-white px-4 py-2.5 text-xs font-bold text-red-600 hover:bg-red-50">
                                🗑️ Hapus
                            </button>
                        </form>

                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach ($hariList as $hari)

                        @php
                            $daftarPetugas = $riwayat->data_jadwal[$hari] ?? [];
                        @endphp

                        <div class="overflow-hidden rounded-xl border border-slate-200">

                            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-4 py-3">
                                <h5 class="text-sm font-bold text-slate-800">
                                    {{ $hari }}
                                </h5>

                                <span class="rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-bold text-blue-700">
                                    {{ count($daftarPetugas) }} Petugas
                                </span>
                            </div>

                            <div class="space-y-2 p-3">

                                @forelse ($daftarPetugas as $petugas)

                                    <div class="flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-3">

                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-xs font-black text-blue-700">
                                            {{ $petugas['urutan'] ?? $loop->iteration }}
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-semibold text-slate-800">
                                                {{ $petugas['nama'] ?? 'Anggota' }}
                                            </p>

                                            <p class="mt-0.5 text-[10px] text-slate-400">
                                                {{ $petugas['penempatan'] ?? 'Penempatan belum tercatat' }}
                                            </p>
                                        </div>

                                    </div>

                                @empty

                                    <p class="rounded-lg border border-dashed border-slate-200 px-3 py-5 text-center text-xs text-slate-400">
                                        Belum ada petugas.
                                    </p>

                                @endforelse

                            </div>
                        </div>

                    @endforeach

                </div>
            </div>

        @empty

            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <div class="text-3xl">📚</div>

                <h3 class="mt-4 text-lg font-black text-slate-800">
                    Belum Ada Riwayat
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Arsip akan muncul saat jadwal otomatis diganti atau jadwal dipulihkan.
                </p>
            </div>

        @endforelse

    @endif

</div>

@endsection
