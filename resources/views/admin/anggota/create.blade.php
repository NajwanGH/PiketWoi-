
@extends('layouts.admin')

@section('title', 'Tambah Anggota')
@section('page-title', 'Tambah Anggota')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Tambah Anggota</h2>
        <p class="mt-1 text-sm text-slate-500">Masukkan nama anggota baru.</p>
    </div>

    <form action="{{ route('admin.anggota.store') }}" method="POST"
          class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6">
        @csrf

        <div>
            <label for="nama" class="mb-2 block text-sm font-semibold">Nama Anggota</label>
            <input
                type="text"
                name="nama"
                id="nama"
                value="{{ old('nama') }}"
                placeholder="Masukkan nama anggota"
                required
                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >
        </div>

        <div class="flex flex-wrap justify-end gap-3 pt-3">
            <a href="{{ route('admin.anggota.index') }}"
               class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                Simpan Anggota
            </button>
        </div>
    </form>
</div>
@endsection
