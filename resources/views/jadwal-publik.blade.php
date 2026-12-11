
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1447E6">
    <title>PiketWoi!</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/piketwoi-logo.svg') }}">

    @vite([
        'resources/css/app.css',
        'resources/css/piketwoi.css',
        'resources/js/app.js',
        'resources/js/piketwoi.js'
    ])
</head>

<body>

    <div class="page-background"></div>

    <!-- Splash Screen -->
    <div id="splash-screen">
        <div class="splash-decoration one"></div>
        <div class="splash-decoration two"></div>

        <div class="splash-content">
            <div class="splash-logo-wrap">
                <h1 class="splash-title">
                    <span>P</span><span>i</span><span>k</span>
                    <span>e</span><span>t</span><span>W</span>
                    <span>o</span><span>i</span><span class="splash-mark">!</span>
                </h1>

                <div class="flying-broom">🧹</div>
            </div>

            <p class="splash-subtitle">SISTEM JADWAL PIKET</p>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="public-navbar relative z-20 border-b border-white/20 bg-blue-700/95 shadow-md backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">

            <a href="/" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/piketwoi-logo.svg') }}"
                    alt="Logo PiketWoi!"
                    class="h-11 w-11 object-contain"
                >

                <div>
                    <h1 class="text-2xl font-black text-white">
                        PiketWoi<span class="text-amber-400">!</span>
                    </h1>

                    <p class="text-xs text-blue-200">
                        Sistem Jadwal Piket
                    </p>
                </div>
            </a>

        </div>
    </nav>

    @php
        $hariSekarang = now()->locale('id')->translatedFormat('l');

        $hariAktif = collect($hariList)->first(function ($hari) use ($hariSekarang) {
            return strtolower($hari) === strtolower($hariSekarang);
        });

        $petugasHariIni = $hariAktif
            ? $jadwals->get($hariAktif, collect())
            : collect();
    @endphp

    <main class="mx-auto max-w-6xl px-5 pb-12">

        <!-- HERO -->
        <section class="mt-7">
            <div class="hero-panel relative overflow-hidden rounded-[28px] p-7 text-white md:p-12">

                <div class="hero-orb -right-12 -top-20 h-72 w-72"></div>
                <div class="hero-orb -bottom-28 right-1/4 h-60 w-60"></div>
                <div class="hero-orb -left-16 top-10 h-40 w-40"></div>

                <div class="relative z-10 max-w-xl">

                    <span class="inline-block rounded-full bg-amber-400 px-3 py-1 text-xs font-black text-blue-950">
                        SISTEM JADWAL PIKET
                    </span>

                    <h2 class="mt-5 text-[clamp(2rem,4vw,3.4rem)] font-black leading-tight">
                        Siapa yang bertugas hari ini?
                    </h2>

                    <p class="mt-4 max-w-md text-sm leading-relaxed text-blue-100 md:text-base">
                        Pantau jadwal piket mingguan dengan mudah.
                        Semua petugas tercatat dalam satu tempat.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">

                        <div class="rounded-xl border border-white/10 bg-white/15 px-4 py-3 backdrop-blur-md">
                            <p class="text-xs text-blue-200">TANGGAL</p>
                            <p id="tanggal" class="mt-1 font-bold"></p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/15 px-4 py-3 backdrop-blur-md">
                            <p class="text-xs text-blue-200">WAKTU</p>
                            <p id="jam" class="mt-1 font-bold"></p>
                        </div>

                    </div>

                    <p class="mt-8 text-xs font-semibold tracking-wide text-blue-200">
                        SCROLL UNTUK MELIHAT JADWAL ↓
                    </p>

                </div>
            </div>
        </section>

        <!-- JADWAL HARI INI -->
        @if ($hariAktif)
            <section class="mt-10">

                <div class="mb-4">
                    <p class="text-sm font-bold tracking-widest text-blue-600">
                        JADWAL TERJADWAL
                    </p>

                    <h3 class="mt-1 text-2xl font-black text-main">
                        Petugas Hari Ini
                    </h3>
                </div>

                <div class="grid grid-cols-1">
                    <div class="schedule-card today-card">

                        <div class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full border border-white/10 bg-white/5"></div>

                        <div class="pointer-events-none absolute -bottom-20 -left-12 h-40 w-40 rounded-full bg-white/5"></div>

                        <!-- Header -->
                        <div class="relative z-10 mb-6 flex items-center justify-between">

                            <div>
                                <p class="mb-2 text-[10px] font-black tracking-[.2em] text-amber-300">
                                    PETUGAS HARI INI
                                </p>

                                <h4 class="text-2xl font-black text-white">
                                    {{ $hariAktif }}
                                </h4>

                                <p class="mt-1 text-xs text-blue-100">
                                    {{ $petugasHariIni->count() }} petugas bertugas
                                </p>
                            </div>

                            <span class="rounded-full bg-amber-400 px-3 py-2 text-[10px] font-black text-blue-950 shadow-lg">
                                HARI INI
                            </span>

                        </div>

                        <!-- Anggota -->
                        <div class="relative z-10 space-y-3">

                            @forelse ($petugasHariIni as $urutan => $jadwal)

                                <div class="member-row">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-sm font-black text-blue-950">
                                            {{ $urutan + 1 }}
                                        </span>

                                        <span class="truncate text-sm font-bold text-white">
                                            {{ $jadwal->anggota->nama }}
                                        </span>

                                    </div>

                                    @if ($jadwal->penempatan === 'Luar')
                                        <span class="shrink-0 rounded-full bg-blue-500 px-3 py-2 text-[11px] font-black text-white">
                                            Luar
                                        </span>
                                    @else
                                        <span class="shrink-0 rounded-full bg-amber-400 px-3 py-2 text-[11px] font-black text-blue-950">
                                            Dalam
                                        </span>
                                    @endif

                                </div>

                            @empty

                                <div class="rounded-xl border border-dashed border-slate-300 p-5 text-center">
                                    <p class="text-2xl">📋</p>
                                    <p class="mt-2 text-sm font-semibold text-muted">
                                        Belum ada petugas hari ini.
                                    </p>
                                </div>

                            @endforelse

                        </div>

                    </div>
                </div>

            </section>
        @endif

        <!-- JADWAL MINGGUAN -->
        <section class="mt-12">

            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">

                <div>
                    <p class="text-sm font-bold tracking-widest text-blue-600">
                        JADWAL MINGGUAN
                    </p>

                    <h3 class="mt-1 text-3xl font-black text-main">
                        Daftar Petugas
                    </h3>

                    <p class="mt-2 text-sm text-muted">
                        Pantau pembagian tugas setiap hari.
                    </p>
                </div>

                <div class="rounded-xl border border-amber-200 bg-amber-100/80 px-4 py-2 text-sm font-bold text-amber-800">
                    2 Petugas / Hari
                </div>

            </div>

            <!-- Keterangan -->
            <div class="mb-6 flex flex-wrap gap-3">

                <div class="legend-box flex items-center gap-2 rounded-xl px-4 py-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>
                    <span class="text-xs font-semibold text-blue-700">Luar</span>
                </div>

                <div class="legend-box flex items-center gap-2 rounded-xl px-4 py-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    <span class="text-xs font-semibold text-amber-700">Dalam</span>
                </div>

            </div>

            <!-- Grid Jadwal Mingguan -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($hariList as $index => $hari)

                    @continue(strtolower($hari) === strtolower($hariSekarang))

                    @php
                        $petugas = $jadwals->get($hari, collect());
                    @endphp

                    <div
                        class="schedule-card"
                        style="--delay: {{ $index * 110 }}ms"
                    >

                        <!-- Header Jadwal -->
                        <div class="relative z-10 mb-6 flex items-center justify-between">

                            <div>
                                <h4 class="text-2xl font-black text-main">
                                    {{ $hari }}
                                </h4>

                                <p class="mt-1 text-xs text-muted">
                                    {{ $petugas->count() }} petugas bertugas
                                </p>
                            </div>

                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-lg">
                                📅
                            </span>

                        </div>

                        <!-- Daftar Anggota -->
                        <div class="relative z-10 space-y-3">

                            @forelse ($petugas as $urutan => $jadwal)

                                <div class="member-row">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-sm font-black text-blue-700">
                                            {{ $urutan + 1 }}
                                        </span>

                                        <span class="truncate text-sm font-bold text-main">
                                            {{ $jadwal->anggota->nama }}
                                        </span>

                                    </div>

                                    @if ($jadwal->penempatan === 'Luar')
                                        <span class="shrink-0 rounded-full bg-blue-100 px-3 py-2 text-[11px] font-black text-blue-700">
                                            Luar
                                        </span>
                                    @else
                                        <span class="shrink-0 rounded-full bg-amber-100 px-3 py-2 text-[11px] font-black text-amber-700">
                                            Dalam
                                        </span>
                                    @endif

                                </div>

                            @empty

                                <div class="rounded-xl border border-dashed border-slate-300 p-5 text-center">
                                    <p class="text-2xl">📋</p>
                                    <p class="mt-2 text-sm font-semibold text-muted">
                                        Belum ada petugas.
                                    </p>
                                </div>

                            @endforelse

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="mt-14 border-t border-slate-300/40 py-7">

            <div class="flex flex-col items-center justify-center">

                <a href="/" class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/piketwoi-logo.svg') }}"
                        alt="Logo PiketWoi!"
                        class="h-10 w-10 object-contain"
                    >

                    <p class="text-lg font-black text-blue-700">
                        PiketWoi<span class="text-amber-400">!</span>
                    </p>
                </a>

                <p class="mt-3 text-xs text-muted">
                    © {{ date('Y') }} Sistem Jadwal Piket
                </p>

            </div>

        </footer>

    </main>

</body>
</html>
