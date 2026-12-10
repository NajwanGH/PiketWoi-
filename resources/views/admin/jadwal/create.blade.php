
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal | PIKETWOI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-5">

<div class="bg-white w-full max-w-lg rounded-2xl shadow-lg p-8">

    <h1 class="text-2xl font-bold text-blue-600">Tambah Jadwal</h1>
    <p class="text-slate-500 mb-6">Pilih hari, anggota, dan penempatan piket.</p>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.store') }}" method="POST">
        @csrf

        <label class="block font-medium mb-2">Hari</label>
        <select name="hari" required class="w-full border rounded-lg p-3 mb-5">
            <option value="">Pilih hari</option>
            @foreach ($hariList as $hari)
                <option value="{{ $hari }}" @selected(old('hari') == $hari)>
                    {{ $hari }}
                </option>
            @endforeach
        </select>

        <div class="mb-5">
            <label class="block font-medium mb-2">Anggota pertama</label>
            <select name="anggota_id[]" required class="w-full border rounded-lg p-3 mb-3">
                <option value="">Pilih anggota</option>
                @foreach ($anggota as $item)
                    <option value="{{ $item->id }}" @selected(old('anggota_id.0') == $item->id)>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>

            <label class="block text-sm font-medium mb-2">Penempatan anggota pertama</label>
            <select name="penempatan[]" required class="w-full border rounded-lg p-3">
                <option value="Luar" @selected(old('penempatan.0', 'Luar') == 'Luar')>Luar</option>
                <option value="Dalam" @selected(old('penempatan.0') == 'Dalam')>Dalam</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="block font-medium mb-2">Anggota kedua</label>
            <select name="anggota_id[]" required class="w-full border rounded-lg p-3 mb-3">
                <option value="">Pilih anggota</option>
                @foreach ($anggota as $item)
                    <option value="{{ $item->id }}" @selected(old('anggota_id.1') == $item->id)>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>

            <label class="block text-sm font-medium mb-2">Penempatan anggota kedua</label>
            <select name="penempatan[]" required class="w-full border rounded-lg p-3">
                <option value="Luar" @selected(old('penempatan.1', 'Dalam') == 'Luar')>Luar</option>
                <option value="Dalam" @selected(old('penempatan.1', 'Dalam') == 'Dalam')>Dalam</option>
            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700">
                Simpan Jadwal
            </button>

            <a href="{{ route('admin.jadwal.index') }}"
               class="bg-slate-200 px-5 py-3 rounded-lg">
                Kembali
            </a>
        </div>
    </form>

</div>

</body>
</html>
