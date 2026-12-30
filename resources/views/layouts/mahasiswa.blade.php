<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Mahasiswa') — Surma</title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('surma-theme');
                document.documentElement.setAttribute('data-theme', t === 'light' ? 'light' : 'dark');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="neo-body min-h-screen">
    <div class="flex min-h-screen flex-col">
        <!-- NEOSIAK-style Top Navbar -->
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-[#2b2e43] bg-[#1b1d2b] px-3 sm:px-5">
            <div class="flex items-center gap-3 sm:gap-6">
                <!-- Brand Logo (stylized bold yellow/white italic like NEO SIAK) -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#facc15]/80 bg-[#131520] text-sm font-black text-[#facc15] shadow-sm">
                        S
                    </span>
                    <div class="leading-none">
                        <div class="text-lg font-black italic tracking-tight">
                            <span class="text-[#facc15]">SUR</span><span class="text-white">MA</span>
                        </div>
                        <div class="mt-0.5 text-[9px] font-semibold uppercase tracking-[0.18em] text-slate-300">
                            Portal Surat Magang
                        </div>
                    </div>
                </a>

                <!-- Sidebar Toggle Button -->
                <button type="button" onclick="toggleMhsSidebar()"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#343852] bg-[#232639] text-slate-300 transition hover:bg-[#2c3048] hover:text-white"
                        aria-label="Toggle Menu">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <span class="hidden text-xs font-medium text-slate-400 md:inline">
                    @yield('header', 'Dashboard Mahasiswa')
                </span>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-2.5">
                @if (auth()->user()->hasGoogleConnected())
                    <span class="hidden items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/15 px-2.5 py-1 text-[11px] font-medium text-emerald-300 sm:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Google Terhubung
                    </span>
                @endif

                @include('partials.theme-toggle', ['variant' => 'neo', 'compact' => false])

                <a href="{{ route('jadwal.magang') }}" title="Jadwal & Kalender Magang Publik"
                   class="flex h-9 w-9 items-center justify-center rounded-full border border-[#323650] bg-[#232639] text-slate-300 transition hover:bg-[#2d314a] hover:text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </a>

                <a href="{{ route('profil') }}" title="Profil {{ auth()->user()->name }}"
                   class="flex items-center gap-2 rounded-full border border-[#323650] p-0.5 transition hover:border-[#4f7cff]">
                    @if (auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="h-8 w-8 rounded-full object-cover">
                    @else
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#2753c7] to-[#7c3aed] text-xs font-bold text-white">
                            {{ auth()->user()->initials() }}
                        </div>
                    @endif
                </a>
            </div>
        </header>

        <div class="flex min-w-0 flex-1">
            <!-- Mobile Backdrop -->
            <div id="mhs-backdrop" class="fixed inset-0 z-30 hidden bg-black/60 backdrop-blur-xs lg:hidden" onclick="toggleMhsSidebar()"></div>

            <!-- Narrow Left Quick-Icon Rail (like social bar in NEOSIAK screenshot) -->
            <aside class="hidden w-14 shrink-0 flex-col items-center gap-3 border-r border-[#272a3e] bg-[#161826] py-5 lg:flex">
                <a href="{{ route('home') }}" title="Beranda Surma"
                   class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#2555cc] text-white transition hover:brightness-110">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10" />
                    </svg>
                </a>
                <a href="{{ route('pengajuan.create') }}" title="Buat Pengajuan Baru"
                   class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-pink-500 to-rose-500 text-white transition hover:brightness-110">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </a>
                <a href="{{ route('dokumen.index') }}" title="Dokumen & Surat"
                   class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#26293d] text-slate-200 transition hover:bg-[#323650]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </a>
                <a href="{{ route('interview.index') }}" title="Jadwal Interview"
                   class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-600/90 text-white transition hover:brightness-110">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </a>
                <a href="{{ route('penilaian.index') }}" title="Penilaian Kinerja"
                   class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-600 text-white transition hover:brightness-110">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                </a>
                <a href="{{ route('profil') }}" title="Profil & Google"
                   class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#26293d] text-slate-200 transition hover:bg-[#323650]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </a>
            </aside>

            <!-- Main Dark Sidebar Navigation -->
            <aside id="mhs-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-60 -translate-x-full flex-col border-r border-[#2a2d42] bg-[#1b1d2b] pt-16 transition-transform duration-200 lg:static lg:w-56 lg:translate-x-0 lg:pt-0">
                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-[13.5px] font-medium">
                    @php
                        $navItems = [
                            ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Dasbor', 'icon' => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10'],
                            ['route' => 'pengajuan.index', 'match' => 'pengajuan.index', 'label' => 'Pengajuan Magang', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                            ['route' => 'pengajuan.create', 'match' => 'pengajuan.create', 'label' => 'Ajukan Surat Baru', 'icon' => 'M12 4.5v15m7.5-7.5h-15'],
                            ['route' => 'dokumen.index', 'match' => 'dokumen.*', 'label' => 'Dokumen & Surat', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
                            ['route' => 'interview.index', 'match' => 'interview.*', 'label' => 'Jadwal Interview', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            ['route' => 'penilaian.index', 'match' => 'penilaian.*', 'label' => 'Penilaian Kinerja', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                            ['route' => 'jadwal.magang', 'match' => 'jadwal.magang', 'label' => 'Kalender Magang', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['route' => 'profil', 'match' => 'profil*', 'label' => 'Profil & Google', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                        ];
                    @endphp

                    @foreach ($navItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 transition {{ $active ? 'bg-[#26293d] text-white' : 'text-slate-400 hover:bg-[#232639] hover:text-slate-100' }}">
                            <svg class="h-[18px] w-[18px] shrink-0 {{ $active ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-[#2a2d42] p-3.5">
                    <div class="mb-2.5 truncate text-xs text-slate-400">
                        {{ auth()->user()->email }}
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-[#363a56] bg-[#24273b] px-3 py-2 text-xs font-semibold text-slate-200 transition hover:border-rose-500/40 hover:bg-rose-500/15 hover:text-rose-200">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Keluar Akun
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="min-w-0 flex-1 px-4 py-5 pb-20 sm:px-6 lg:px-7">
                <div class="mx-auto w-full max-w-6xl">
                    @include('partials.alerts')
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Floating Purple Help Button (exact NEOSIAK touch) -->
    <a href="{{ route('profil') }}"
       class="fixed bottom-5 right-5 z-30 inline-flex items-center gap-2 rounded-full bg-[#7c3aed] px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-950/50 transition hover:bg-[#6d28d9]">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        Bantuan
    </a>

    <script>
        function toggleMhsSidebar() {
            const sidebar = document.getElementById('mhs-sidebar');
            const backdrop = document.getElementById('mhs-backdrop');
            if (window.innerWidth >= 1024) {
                sidebar.classList.toggle('lg:hidden');
            } else {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
