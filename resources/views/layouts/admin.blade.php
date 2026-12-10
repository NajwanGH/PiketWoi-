
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | PiketWoi!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

    <div class="min-h-screen md:flex">

        <!-- Sidebar -->
        <aside class="w-full bg-white border-r border-slate-200 md:w-64">
            <div class="p-6 border-b border-slate-100">
                <h1 class="text-2xl font-black text-blue-600">
                    PiketWoi<span class="text-amber-500">!</span>
                </h1>
            </div>

            <nav class="p-4 space-y-2">
                <p class="px-3 py-2 text-xs font-bold text-slate-400 uppercase">
                    Menu Utama
                </p>

                <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>📊</span> Dashboard
                </a>

                <a href="{{ route('admin.anggota.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('admin.anggota.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>👥</span> Data Anggota
                </a>

                <a href="{{ route('admin.jadwal.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('admin.jadwal.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>📅</span> Jadwal Piket
                </a>

                <a href="{{ route('admin.riwayat.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.riwayat.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>📚</span> Riwayat Jadwal
                </a>

                <div class="border-t border-slate-100 my-4"></div>

                <a href="{{ route('jadwal-publik') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    <span>🌐</span> Lihat Website
                </a>

                <form action="{{ route('admin.logout') }}" method="POST">
    @csrf

    <button type="submit"
        class="w-full rounded-xl bg-red-600 px-4 py-2 font-bold text-white hover:bg-red-700">
        Logout
    </button>
</form>
            </nav>
        </aside>

        <!-- Konten -->
        <main class="min-w-0 flex-1">
            <header class="flex items-center justify-between border-b border-slate-200 bg-white px-6 py-5">
                <div>
                    <h2 class="font-bold">@yield('page-title', 'Admin')</h2>
                </div>

                <span class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
                    Administrator
                </span>
            </header>

            <div class="p-5 md:p-8">
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

    </div>

</body>
</html>
