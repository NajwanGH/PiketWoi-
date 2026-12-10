
@extends('layouts.admin')

@section('title', 'Jadwal Piket')
@section('page-title', 'Jadwal Piket')

@section('content')

@php
    $hariSekarang = now()->locale('id')->translatedFormat('l');
    $totalPenugasan = $jadwals->flatten()->count();
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">
                    Manajemen Jadwal
                </p>
            </div>

            <h2 class="text-2xl font-black tracking-tight text-slate-900">
                Jadwal Piket
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Kelola pembagian petugas dan penempatan piket harian.
            </p>
        </div>

        <form action="{{ route('admin.jadwal.otomatis') }}"
            method="POST"
            onsubmit="return confirm('Jadwal lama akan diganti. Lanjutkan membuat jadwal otomatis?')">

            @csrf

            <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-blue-600/30">

                <span class="text-lg leading-none">↻</span>
                Buat Jadwal Otomatis
            </button>
        </form>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-blue-50/70 p-5">
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-blue-700">
                        Hari Operasional
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-lg">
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
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-emerald-50/70 p-5">
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-emerald-700">
                        Petugas Per Hari
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                        👥
                    </span>
                </div>

                <p class="mt-3 text-3xl font-black text-slate-900">
                    2 <span class="text-base font-semibold text-slate-500">Orang</span>
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Pembagian tugas harian
                </p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl border border-amber-100 bg-amber-50/70 p-5">
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-amber-700">
                        Total Penugasan
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-lg">
                        📋
                    </span>
                </div>

                <p class="mt-3 text-3xl font-black text-slate-900">
                    {{ $totalPenugasan }}
                    <span class="text-base font-semibold text-slate-500">Tugas</span>
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Seluruh jadwal tersimpan
                </p>
            </div>
        </div>

    </div>

    {{-- DAFTAR JADWAL --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- HEADER DAFTAR --}}
        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-black text-slate-900">
                    Daftar Pembagian Piket
                </h3>
            </div>

            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                <span class="text-xs font-semibold text-slate-500">
                    {{ $totalPenugasan }} penugasan tercatat
                </span>
            </div>
        </div>

        {{-- LEGENDA --}}
        <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-3">
            <span class="text-xs font-semibold text-slate-500">
                Penempatan:
            </span>

            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-700">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                Luar
            </span>

            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                Dalam
            </span>
        </div>

        {{-- LIST HARI --}}
        <div class="divide-y divide-slate-100">

            @foreach ($hariList as $hari)
                @php
                    $petugas = $jadwals->get($hari, collect());
                    $aktif = strtolower($hariSekarang) === strtolower($hari);
                @endphp

                <div class="group px-5 py-5 transition hover:bg-slate-50/70">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center">

                        {{-- NAMA HARI --}}
                        <div class="flex items-center gap-3 xl:w-40 xl:shrink-0">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                {{ $aktif ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'bg-slate-100 text-slate-500' }}">

                                <span class="text-sm font-black">
                                    {{ strtoupper(substr($hari, 0, 2)) }}
                                </span>
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-bold text-slate-900">
                                        {{ $hari }}
                                    </h4>

                                    @if ($aktif)
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-black uppercase tracking-wide text-amber-700">
                                            Hari ini
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $petugas->count() }} petugas bertugas
                                </p>
                            </div>

                        </div>

                        {{-- DAFTAR PETUGAS --}}
                        <div class="flex min-w-0 flex-1 flex-wrap gap-3">

                            @forelse ($petugas as $jadwal)
                                <div class="flex min-w-[145px] items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-3 shadow-sm transition hover:border-blue-200 hover:shadow-md">

                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-black text-blue-700">
                                        {{ $loop->iteration }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-800">
                                            {{ $jadwal->anggota->nama }}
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
                                <div class="flex items-center gap-2 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3">
                                    <span class="text-slate-400">📋</span>
                                    <span class="text-sm text-slate-400">
                                        Belum ada jadwal.
                                    </span>
                                </div>
                            @endforelse

                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="flex shrink-0 items-center gap-2 xl:justify-end">

                            @if ($petugas->isNotEmpty())
                                <a href="{{ route('admin.jadwal.edit', $hari) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2 text-xs font-bold text-amber-700 transition hover:border-amber-300 hover:bg-amber-100">
                                    Edit
                                </a>

                                <form action="{{ route('admin.jadwal.destroy', $hari) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus jadwal hari {{ $hari }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-lg border border-red-100 bg-red-50 px-3.5 py-2 text-xs font-bold text-red-600 transition hover:border-red-200 hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.jadwal.create') }}"
                                class="inline-flex items-center justify-center gap-1 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700">
                                <span class="text-base leading-none">+</span>
                                Tambah
                            </a>

                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
