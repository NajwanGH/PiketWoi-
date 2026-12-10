
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

@php
    $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $totalPenugasan = $jadwals->flatten()->count();
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-2">
        <div>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">
                Dashboard Admin
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Pantau anggota dan pembagian jadwal piket mingguan.
            </p>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Total Anggota --}}
        <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-700">
                        Total Anggota
                    </p>
                    <p class="mt-3 text-3xl font-bold text-slate-800">
                        {{ $totalAnggota }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Seluruh anggota terdaftar
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-xl">
                    👥
                </div>
            </div>
        </div>

        {{-- Anggota Aktif --}}
        <div class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-emerald-700">
                        Anggota Aktif
                    </p>
                    <p class="mt-3 text-3xl font-bold text-slate-800">
                        {{ $anggotaAktif }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Anggota yang dapat bertugas
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-xl">
                    ✓
                </div>
            </div>
        </div>

        {{-- Hari Terjadwal --}}
        <div class="relative overflow-hidden rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5 sm:col-span-2 xl:col-span-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-amber-700">
                        Hari Terjadwal
                    </p>
                    <p class="mt-3 text-3xl font-bold text-slate-800">
                        {{ $totalHari }} <span class="text-lg font-semibold text-slate-400">/ 6</span>
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Hari dengan jadwal piket
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-xl">
                    📅
                </div>
            </div>
        </div>

    </div>

    {{-- Ringkasan Jadwal --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">

            <div>
                <h3 class="font-bold text-slate-800">
                    Ringkasan Jadwal Piket
                </h3>
            </div>

            <div class="flex items-center gap-2 self-start rounded-full bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 sm:self-auto">
                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                {{ $totalPenugasan }} Total Penugasan
            </div>

        </div>

        {{-- Grid Jadwal --}}
        <div class="grid grid-cols-1 gap-4 bg-slate-50/60 p-4 sm:grid-cols-2 xl:grid-cols-3 sm:p-5">

            @foreach ($daftarHari as $index => $hari)

                @php
                    $petugas = $jadwals->get($hari, collect());
                @endphp

                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">

                    {{-- Header Hari --}}
                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">

                        <div>
                            <h4 class="font-bold text-slate-800">
                                {{ $hari }}
                            </h4>
                            <p class="mt-0.5 text-xs text-slate-400">
                                {{ $petugas->count() }} petugas bertugas
                            </p>
                        </div>

                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-lg">
                            📅
                        </span>

                    </div>

                    {{-- Daftar Petugas --}}
                    <div class="space-y-2 p-4">

                        @forelse ($petugas as $urutan => $jadwal)

                            <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3 py-3">

                                <div class="flex min-w-0 items-center gap-3">

                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-xs font-bold text-blue-700">
                                        {{ $urutan + 1 }}
                                    </span>

                                    <span class="truncate text-sm font-semibold text-slate-700">
                                        {{ $jadwal->anggota->nama }}
                                    </span>

                                </div>

                                @if ($jadwal->penempatan === 'Luar')
                                    <span class="shrink-0 rounded-full bg-blue-100 px-2.5 py-1 text-[11px] font-semibold text-blue-700">
                                        Luar
                                    </span>
                                @else
                                    <span class="shrink-0 rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold text-amber-700">
                                        Dalam
                                    </span>
                                @endif

                            </div>

                        @empty

                            <div class="rounded-xl border border-dashed border-slate-200 px-3 py-6 text-center">
                                <p class="text-xl">📋</p>
                                <p class="mt-2 text-xs font-medium text-slate-400">
                                    Belum ada jadwal.
                                </p>
                            </div>

                        @endforelse

                    </div>

                    {{-- Aksi --}}
                    <div class="border-t border-slate-100 px-4 py-3">

                        <a href="{{ $petugas->isNotEmpty()
                            ? route('admin.jadwal.edit', $hari)
                            : route('admin.jadwal.create') }}"
                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-50 px-3 py-2.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-600 hover:text-white">

                            {{ $petugas->isNotEmpty() ? 'Kelola Jadwal' : 'Buat Jadwal' }}

                            <span>→</span>
                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    </div>
</div>

@endsection
