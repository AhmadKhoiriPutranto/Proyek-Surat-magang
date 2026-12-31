<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — Surma</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('surma-theme');
                document.documentElement.setAttribute('data-theme', t === 'dark' ? 'dark' : 'light');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="tb-body min-h-screen bg-[#f4f6f9] text-slate-800">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[#206bc4] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">Lewati ke konten utama</a>
    <div class="flex min-h-screen">
        <!-- Mobile Backdrop -->
        <div id="admin-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/50 lg:hidden" onclick="toggleAdminSidebar()"></div>

        <!-- Classic Dark Enterprise Sidebar (Tabler Dark Navbar style) -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-60 -translate-x-full flex-col bg-[#182433] text-slate-300 transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex h-14 items-center gap-2.5 border-b border-white/10 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    @include('partials.brand-logo', ['size' => 'h-8 w-8'])
                    <div class="leading-tight">
                        <div class="text-sm font-bold text-white">SURMA</div>
                        <div class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Backend &amp; Admin</div>
                    </div>
                </a>
            </div>

            <nav class="flex-1 space-y-0.5 overflow-y-auto px-2.5 py-3 text-[13px] font-medium">
                @php
                    $adminNav = [
                        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10'],
                        ['route' => 'admin.pengajuan.index', 'match' => 'admin.pengajuan.*', 'label' => 'Pengajuan & Persetujuan', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                        ['route' => 'admin.dokumen.index', 'match' => 'admin.dokumen.*', 'label' => 'Antrian Dokumen File', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
                        ['route' => 'admin.interview.index', 'match' => 'admin.interview.*', 'label' => 'Penjadwalan Interview', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['route' => 'admin.penilaian.index', 'match' => 'admin.penilaian.*', 'label' => 'Penilaian Kinerja', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['route' => 'admin.mahasiswa.index', 'match' => 'admin.mahasiswa.*', 'label' => 'Data Mahasiswa', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ];
                @endphp

                <div class="px-2.5 pb-1 pt-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Administrasi</div>

                @foreach ($adminNav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-2.5 rounded-md border-l-2 px-2.5 py-2 transition {{ $active ? 'border-[#4ea1ff] bg-white/10 font-semibold text-white' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 {{ $active ? 'text-[#4ea1ff]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                @if (auth()->user()->isAdmin())
                    <div class="px-2.5 pb-1 pt-4 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Pengaturan</div>
                    @php $activeUsers = request()->routeIs('admin.pengguna.*'); @endphp
                    <a href="{{ route('admin.pengguna.index') }}"
                       class="flex items-center gap-2.5 rounded-md border-l-2 px-2.5 py-2 transition {{ $activeUsers ? 'border-[#4ea1ff] bg-white/10 font-semibold text-white' : 'border-transparent text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 {{ $activeUsers ? 'text-[#4ea1ff]' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Akun Admin &amp; Staf</span>
                    </a>
                @endif
            </nav>

            <div class="border-t border-white/10 p-3">
                <div class="mb-2.5 flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#206bc4] text-xs font-bold text-white">
                        {{ auth()->user()->initials() }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-xs font-semibold text-white">{{ auth()->user()->name }}</div>
                        <div class="truncate text-[11px] text-slate-400">{{ auth()->user()->roleLabel() }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" data-confirm="Keluar dari panel admin? Anda perlu login kembali sebagai admin/staf.">
                    @csrf
                    <button type="submit" class="w-full rounded-md border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-slate-200 transition hover:bg-rose-600/20 hover:border-rose-400/40 hover:text-rose-200">
                        Keluar Panel
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-14 items-center justify-between border-b border-[#dce1e7] bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleAdminSidebar()" class="rounded p-1.5 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-sm font-semibold text-slate-900 sm:text-base">@yield('header', 'Dashboard Admin')</h1>
                </div>

                <div class="flex items-center gap-2.5 text-xs">
                    @include('partials.theme-toggle', ['variant' => 'admin', 'compact' => false])
                    <span class="hidden rounded border border-slate-200 bg-slate-50 px-2 py-0.5 font-medium text-slate-700 sm:inline-flex">
                        {{ auth()->user()->roleLabel() }}
                    </span>
                    <a href="{{ route('beranda') }}" class="font-medium text-slate-600 hover:text-[#206bc4]">Halaman Depan</a>
                </div>
            </header>

            <main id="konten-utama" tabindex="-1" class="mx-auto w-full max-w-7xl flex-1 px-4 py-5 outline-none sm:px-6">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleAdminSidebar() {
            document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');
            document.getElementById('admin-backdrop').classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
