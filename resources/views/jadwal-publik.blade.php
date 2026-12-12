
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1447E6">
    <title>PiketWoi!</title>

    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">

    @vite([
        'resources/css/app.css',
        'resources/css/piketwoi.css',
        'resources/js/app.js',
        'resources/js/piketwoi.js'
    ])
</head>

<body>

    <div class="page-background"></div>

    <!-- SPLASH SCREEN -->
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

    <!-- NAVBAR -->
    <nav class="public-navbar relative z-20 border-b border-white/20 bg-blue-700/95 shadow-md backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">

            <a href="/" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/Logo.png') }}"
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

        <!-- HERO + JADWAL HARI INI -->
        <section class="mt-7">

            <div class="relative overflow-hidden rounded-[28px] bg-[#1447E6] shadow-xl">

                <!-- SVG PEMISAH DESKTOP -->
                <svg
                    class="pointer-events-none absolute inset-0 hidden h-full w-full md:block"
                    viewBox="0 0 1000 500"
                    preserveAspectRatio="none"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    
<!-- Area kuning untuk jadwal -->
<path
    fill="#FBBF24"
    d="
        M350 0
        H1000
        V500
        H350
        C360 315 425 295 480 275
        C535 255 535 175 480 165
        C425 155 330 125 350 0
        Z
    "
/>

<!-- Garis putih pemisah -->
<path
    d="
        M350 0
        C330 125 425 155 480 165
        C535 175 535 255 480 275
        C425 295 360 315 350 500
    "
    fill="none"
    stroke="#FFFFFF"
    stroke-width="10"
    stroke-linecap="round"
    stroke-linejoin="round"
/>

                </svg>

                <!-- KONTEN HERO -->
                <div class="relative z-10 grid md:min-h-[500px] md:grid-cols-2">

                    <!-- BAGIAN KIRI: BIRU -->
                    <div class="flex flex-col justify-center p-7 text-white sm:p-9 lg:p-12">

                        <span class="w-fit rounded-full bg-amber-400 px-3 py-1.5 text-xs font-black text-blue-950">
                            SISTEM JADWAL PIKET
                        </span>

                        <h2 class="mt-6 max-w-lg text-[clamp(2rem,4vw,3.5rem)] font-black leading-tight">
                            Siapa yang bertugas hari ini?
                        </h2>

                        <p class="mt-5 max-w-md text-sm leading-relaxed text-blue-100 md:text-base">
                            Pantau jadwal piket mingguan dengan mudah.
                            Semua petugas tercatat dalam satu tempat.
                        </p>

                        <!-- TANGGAL DAN JAM -->
                        <div class="mt-8 flex flex-wrap gap-3">

                            <div class="rounded-xl border border-white/15 bg-white/15 px-4 py-3 backdrop-blur-md">
                                <p class="text-[10px] font-bold tracking-widest text-blue-200">
                                    TANGGAL
                                </p>

                                <p id="tanggal" class="mt-1 text-sm font-bold text-white">
                                    Memuat...
                                </p>
                            </div>

                            <div class="rounded-xl border border-white/15 bg-white/15 px-4 py-3 backdrop-blur-md">
                                <p class="text-[10px] font-bold tracking-widest text-blue-200">
                                    WAKTU
                                </p>

                                <p id="jam" class="mt-1 text-sm font-bold text-white">
                                    Memuat...
                                </p>
                            </div>

                        </div>

                        <p class="mt-8 text-xs font-bold tracking-[.18em] text-blue-200">
                            JADWAL PIKET MINGGUAN
                        </p>

                    </div>

                    <!-- BAGIAN KANAN: KUNING -->
                    <div class="relative flex flex-col justify-center bg-[#FBBF24] p-7 text-blue-950 sm:p-9 md:bg-transparent lg:p-12">

                        <!-- Dekorasi -->
                        <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full border border-blue-950/10"></div>

                        <div class="pointer-events-none absolute -bottom-20 right-10 h-48 w-48 rounded-full bg-white/10"></div>

                        <div class="relative z-10">

                            <!-- HEADER JADWAL -->
                            <div class="mb-7 flex items-center justify-between gap-3">

                                <div>
                                    <p class="mb-2 text-[10px] font-black tracking-[.2em] text-blue-900/70">
                                        PETUGAS HARI INI
                                    </p>

                                    <h3 class="text-3xl font-black text-blue-950">
                                        {{ $hariAktif ?? 'Hari Libur' }}
                                    </h3>

                                    <p class="mt-1 text-sm font-semibold text-blue-900/70">
                                        {{ $petugasHariIni->count() }} petugas bertugas
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full bg-blue-950 px-3 py-2 text-[10px] font-black text-amber-300 shadow-md">
                                    HARI INI
                                </span>

                            </div>

                            <!-- DAFTAR PETUGAS -->
                            <div class="space-y-3">

                                @forelse ($petugasHariIni as $urutan => $jadwal)

                                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-white/70 bg-white/90 p-3.5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">

                                        <div class="flex min-w-0 items-center gap-3">

                                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-sm font-black text-white">
                                                {{ $urutan + 1 }}
                                            </span>

                                            <span class="truncate text-sm font-bold text-blue-950">
                                                {{ $jadwal->anggota?->nama ?? 'Anggota tidak tersedia' }}
                                            </span>

                                        </div>

                                        @if ($jadwal->penempatan === 'Luar')

                                            <span class="shrink-0 rounded-full bg-blue-100 px-3 py-2 text-[11px] font-black text-blue-700">
                                                Luar
                                            </span>

                                        @else

                                            <span class="shrink-0 rounded-full bg-amber-100 px-3 py-2 text-[11px] font-black text-amber-800">
                                                Dalam
                                            </span>

                                        @endif

                                    </div>

                                @empty

                                    <div class="rounded-2xl border-2 border-dashed border-blue-950/20 bg-white/40 p-7 text-center">

                                        <p class="text-3xl">📋</p>

                                        <p class="mt-3 text-sm font-bold text-blue-950">
                                            Belum ada petugas hari ini.
                                        </p>

                                    </div>

                                @endforelse

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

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
                    Maksimal 4 Petugas / Hari
                </div>

            </div>

            <!-- KETERANGAN -->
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

            <!-- GRID JADWAL MINGGUAN -->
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

                        <!-- HEADER JADWAL -->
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

                        <!-- DAFTAR ANGGOTA -->
                        <div class="relative z-10 space-y-3">

                            @forelse ($petugas as $urutan => $jadwal)

                                <div class="member-row">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-sm font-black text-blue-700">
                                            {{ $urutan + 1 }}
                                        </span>

                                        <span class="truncate text-sm font-bold text-main">
                                            {{ $jadwal->anggota?->nama ?? 'Anggota tidak tersedia' }}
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
                        src="{{ asset('images/Logo.png') }}"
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
