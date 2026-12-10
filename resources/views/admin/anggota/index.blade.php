@extends('layouts.admin')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                Data Anggota
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola anggota dan status keaktifan petugas piket.
            </p>
        </div>

        <a href="{{ route('admin.anggota.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 active:scale-[0.98]">
            <span class="text-lg leading-none">+</span>
            Tambah Anggota
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                ✓
            </span>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-700">
                        Total Anggota
                    </p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $anggotas->count() }}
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

        <div class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-emerald-700">
                        Anggota Aktif
                    </p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $anggotas->where('aktif', true)->count() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Anggota yang dapat dijadwalkan
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-xl">
                    ✓
                </div>
            </div>
        </div>

    </div>

    {{-- Daftar Anggota --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:px-6">
            <h3 class="font-bold text-slate-800">
                Daftar Anggota
            </h3>
            <p class="text-xs text-slate-500">
                Informasi anggota dan pengaturan status keaktifan.
            </p>
        </div>

        {{-- Tabel Desktop --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[700px] border-collapse text-left text-sm">

                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/80 text-xs uppercase tracking-wider text-slate-500">
                        <th class="w-20 px-6 py-4 font-semibold">
                            No.
                        </th>
                        <th class="px-6 py-4 font-semibold">
                            Nama Anggota
                        </th>
                        <th class="w-40 px-6 py-4 font-semibold">
                            Status
                        </th>
                        <th class="w-[320px] px-6 py-4 text-right font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($anggotas as $index => $anggota)

                        <tr class="transition hover:bg-blue-50/40">

                            <td class="px-6 py-4 text-slate-400">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 font-bold text-blue-700">
                                        {{ strtoupper(substr($anggota->nama, 0, 1)) }}
                                    </div>

                                    <span class="font-semibold text-slate-800">
                                        {{ $anggota->nama }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                @if ($anggota->aktif)
                                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap justify-end gap-2">

                                    <a href="{{ route('admin.anggota.edit', $anggota->id) }}"
                                       class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.anggota.toggle-status', $anggota->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="rounded-lg px-3 py-2 text-xs font-semibold transition
                                            {{ $anggota->aktif
                                                ? 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                                : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $anggota->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.anggota.destroy', $anggota->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl">
                                    👥
                                </div>

                                <p class="mt-4 font-semibold text-slate-700">
                                    Belum Ada Anggota
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Tambahkan anggota untuk mulai mengatur jadwal piket.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Tampilan Mobile --}}
        <div class="divide-y divide-slate-100 md:hidden">

            @forelse ($anggotas as $index => $anggota)

                <div class="space-y-4 p-4">

                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 font-bold text-blue-700">
                            {{ strtoupper(substr($anggota->nama, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-slate-800">
                                {{ $anggota->nama }}
                            </p>

                            <p class="text-xs text-slate-400">
                                Anggota #{{ $index + 1 }}
                            </p>
                        </div>

                        @if ($anggota->aktif)
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                Aktif
                            </span>
                        @else
                            <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                Tidak Aktif
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-3 gap-2">

                        <a href="{{ route('admin.anggota.edit', $anggota->id) }}"
                           class="rounded-lg bg-amber-50 px-2 py-2.5 text-center text-xs font-semibold text-amber-700 transition hover:bg-amber-100">
                            Edit
                        </a>

                        <form action="{{ route('admin.anggota.toggle-status', $anggota->id) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="w-full rounded-lg px-2 py-2.5 text-xs font-semibold transition
                                {{ $anggota->aktif
                                    ? 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                    : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                {{ $anggota->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.anggota.destroy', $anggota->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="w-full rounded-lg bg-red-50 px-2 py-2.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="px-5 py-14 text-center">
                    <div class="text-3xl">👥</div>
                    <p class="mt-3 font-semibold text-slate-700">
                        Belum Ada Anggota
                    </p>
                    <p class="mt-1 text-sm text-slate-400">
                        Tambahkan anggota terlebih dahulu.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- Footer Tabel --}}
        @if ($anggotas->isNotEmpty())
            <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-3">
                <p class="text-xs text-slate-500">
                    Menampilkan
                    <span class="font-semibold text-slate-700">{{ $anggotas->count() }}</span>
                    anggota.
                </p>
            </div>
        @endif

    </div>

</div>

@endsection