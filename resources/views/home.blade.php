@extends('layouts.guest')

@section('title', 'Surma — Sistem Surat & Administrasi Magang')

@section('content')
<div class="flex min-h-screen flex-col">
    <!-- Top Navbar matching NEOSIAK -->
    <header class="sticky top-0 z-30 border-b border-[#2b2e43] bg-[#1b1d2b]/95 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#facc15]/80 bg-[#131520] text-sm font-black text-[#facc15]">
                    S
                </span>
                <div class="leading-none">
                    <div class="text-lg font-black italic tracking-tight">
                        <span class="text-[#facc15]">SUR</span><span class="text-white">MA</span>
                    </div>
                    <div class="mt-0.5 text-[9px] font-semibold uppercase tracking-[0.18em] text-slate-300">
                        Sistem Surat Magang
                    </div>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-2.5">
                <a href="{{ route('jadwal.magang') }}" class="hidden rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 transition hover:bg-[#272a3e] hover:text-white sm:inline-flex">
                    Jadwal Magang
                </a>
                @include('partials.theme-toggle', ['variant' => 'neo', 'compact' => false])
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="neo-btn-purple">Panel Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="neo-btn-primary">Dasbor Saya</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="neo-btn-primary">Login Mahasiswa</a>
                    <a href="{{ route('admin.login') }}" class="neo-btn-ghost">Login Admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 space-y-5 px-4 py-6 pb-20 sm:px-6">
        <!-- Hero Banner (NEOSIAK royal blue gradient card + 4 stat tiles) -->
        <div class="neo-card overflow-hidden">
            <div class="neo-banner px-6 py-7 sm:px-8">
                <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-blue-100">
                            Portal Administrasi Magang Terpadu
                        </span>
                        <h1 class="mt-3 text-2xl font-bold leading-tight text-white sm:text-3xl">
                            Sistem Pengajuan Surat Magang, Interview &amp; Penilaian Kinerja
                        </h1>
                        <p class="mt-2 text-sm text-blue-100/90">
                            Portal Website Untuk <strong class="text-white">Mahasiswa Dan Siswa SMK/SMA</strong> (login email / Google[Sedang dalam Perbaikan]) dan <strong class="text-white">Admin &amp; Bagian Administrasi</strong>. Unggah Surat-Surat yang mendukung dalam magang Anda &amp; serta mengecek dan mengambil kartu nama, serta nilai kinerja magang.
                        </p>
                    </div>
                    <div class="flex shrink-0 flex-col gap-2.5 sm:w-52">
                        <a href="{{ route('login') }}" class="flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-[#1e3a8a] shadow-sm transition hover:bg-blue-50">
                            Portal Mahasiswa &rarr;
                        </a>
                        <a href="{{ route('admin.login') }}" class="flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                            Portal Admin &amp; Staf
                        </a>
                    </div>
                </div>
            </div>

            <!-- 4 KPI tiles inside hero card -->
            <div class="grid grid-cols-2 gap-3 p-4 sm:grid-cols-4 sm:p-5">
                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Mahasiswa Terdaftar</div>
                    <div class="mt-1 text-2xl font-bold text-white">{{ $stats['mahasiswa'] }}</div>
                </div>
                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Total Pengajuan</div>
                    <div class="mt-1 text-2xl font-bold text-[#7da2ff]">{{ $stats['pengajuan'] }}</div>
                </div>
                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Interview Terjadwal</div>
                    <div class="mt-1 text-2xl font-bold text-amber-400">{{ $stats['interview'] }}</div>
                </div>
                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Lulus &amp; Aktif Magang</div>
                    <div class="mt-1 text-2xl font-bold text-emerald-400">{{ $stats['lulus'] }}</div>
                </div>
            </div>
        </div>

        <!-- 2 Column Layout: Left = Kalender & Jadwal Mahasiswa Magang, Right = Portal Login & Alur -->
        <div class="grid items-start gap-5 lg:grid-cols-12">
            <!-- Left Column (8 cols) -->
            <div class="neo-card overflow-hidden lg:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#2e3248] px-5 py-4">
                    <div>
                        <h2 class="text-base font-bold text-white">Jadwal Mahasiswa Magang</h2>
                        <p class="text-xs text-slate-400">Kalender aktif dan daftar mahasiswa magang / jadwal interview mendatang</p>
                    </div>
                    <a href="{{ route('jadwal.magang') }}" class="text-xs font-semibold text-[#7da2ff] hover:underline">
                        Lihat Semua Jadwal &rarr;
                    </a>
                </div>

                <div class="p-5">
                    @include('partials.kalender-magang', ['id' => 'home-cal', 'compact' => true, 'calendarData' => $calendarData])

                    <!-- Tabs -->
                    <div class="mt-5 flex border-b border-[#2e3248] text-xs font-semibold">
                        <button type="button" id="tab-btn-magang" onclick="switchScheduleTab('magang')"
                                class="-mb-px border-b-2 border-[#7c3aed] px-3.5 py-2.5 text-white">
                            Mahasiswa Magang ({{ $jadwalMagang->count() }})
                            <span class="ml-1 rounded bg-[#7c3aed]/25 px-1.5 py-0.5 text-[10px] text-violet-300">Hari ini</span>
                        </button>
                        <button type="button" id="tab-btn-interview" onclick="switchScheduleTab('interview')"
                                class="-mb-px border-b-2 border-transparent px-3.5 py-2.5 text-slate-400 hover:text-slate-100">
                            Jadwal Interview ({{ $jadwalInterview->count() }})
                        </button>
                    </div>

                    <div id="tab-panel-magang" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#2a2d42] text-left text-xs">
                            <thead class="text-slate-400">
                                <tr>
                                    <th class="px-3 py-3 font-semibold">Nama</th>
                                    <th class="px-3 py-3 font-semibold">Instansi &amp; Divisi</th>
                                    <th class="px-3 py-3 font-semibold">Periode</th>
                                    <th class="px-3 py-3 font-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#2a2d42]">
                                @forelse ($jadwalMagang as $item)
                                    <tr class="hover:bg-[#272a3e]/60">
                                        <td class="whitespace-nowrap px-3 py-3 font-semibold text-white">{{ $item->nama_lengkap }}</td>
                                        <td class="px-3 py-3 text-slate-300">
                                            <div class="font-medium text-slate-200">{{ $item->asal_instansi }}</div>
                                            <div class="text-slate-400">{{ $item->tempat_magang }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-slate-300">
                                            {{ $item->tanggal_mulai->translatedFormat('d M Y') }} – {{ $item->tanggal_selesai->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3">
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $item->statusBadgeClasses() }}">
                                                {{ $item->statusLabel() }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-3 py-6 text-center text-slate-400">Belum ada jadwal mahasiswa magang aktif.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div id="tab-panel-interview" class="hidden overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#2a2d42] text-left text-xs">
                            <thead class="text-slate-400">
                                <tr>
                                    <th class="px-3 py-3 font-semibold">Nama</th>
                                    <th class="px-3 py-3 font-semibold">Instansi &amp; Divisi</th>
                                    <th class="px-3 py-3 font-semibold">Tanggal &amp; Jam</th>
                                    <th class="px-3 py-3 font-semibold">Metode</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#2a2d42]">
                                @forelse ($jadwalInterview as $iv)
                                    <tr class="hover:bg-[#272a3e]/60">
                                        <td class="whitespace-nowrap px-3 py-3 font-semibold text-white">{{ $iv->application?->nama_lengkap ?? '-' }}</td>
                                        <td class="px-3 py-3 text-slate-300">
                                            <div class="font-medium text-slate-200">{{ $iv->application?->asal_instansi ?? '-' }}</div>
                                            <div class="text-slate-400">{{ $iv->application?->tempat_magang ?? '-' }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 font-medium text-[#7da2ff]">
                                            {{ $iv->tanggal_interview->translatedFormat('d M Y') }} &middot; {{ substr((string) $iv->waktu_mulai, 0, 5) }} WIB
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3">
                                            <span class="inline-flex rounded-full bg-[#2753c7]/25 px-2 py-0.5 text-[10px] font-bold uppercase text-[#93b4ff] ring-1 ring-inset ring-[#4f7cff]/30">
                                                {{ $iv->metode === 'online' ? 'Online' : 'Offline' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-3 py-6 text-center text-slate-400">Belum ada jadwal interview mendatang.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column (4 cols) -->
            <div class="space-y-5 lg:col-span-4">
                <div class="neo-card p-5">
                    <h2 class="text-sm font-bold text-white">Portal Mahasiswa</h2>
                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Login dengan email atau akun Google untuk mengajukan surat magang, mengunggah lebih dari 2 dokumen[Dengan Ketentuan PDF], mengecek jadwal interview dan juga mengecek penilaian kinerja.
                    </p>
                    <div class="mt-4 flex flex-col gap-2">
                        <a href="{{ route('login') }}" class="neo-btn-primary w-full">Login Mahasiswa</a>
                        <a href="{{ route('register') }}" class="neo-btn-ghost w-full">Daftar Akun Baru</a>
                    </div>
                </div>

                <div class="neo-card overflow-hidden">
                    <div class="border-b border-[#2e3248] px-5 py-3.5">
                        <h2 class="text-sm font-bold text-white">Alur Pengajuan Magang</h2>
                    </div>
                    <ol class="divide-y divide-[#2a2d42] text-xs">
                        <li class="flex gap-3 px-5 py-3">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-[#2753c7]/30 font-bold text-[#93b4ff]">1</span>
                            <div class="text-slate-300"><strong class="text-white">Daftar / Login Google</strong> &amp; unggah multi-dokumen persyaratan.</div>
                        </li>
                        <li class="flex gap-3 px-5 py-3">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-[#2753c7]/30 font-bold text-[#93b4ff]">2</span>
                            <div class="text-slate-300"><strong class="text-white">Verifikasi Berkas</strong> oleh Bagian Administrasi &amp; Admin.</div>
                        </li>
                        <li class="flex gap-3 px-5 py-3">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-[#2753c7]/30 font-bold text-[#93b4ff]">3</span>
                            <div class="text-slate-300"><strong class="text-white">Jadwal Interview</strong> online atau offline sebelum magang.</div>
                        </li>
                        <li class="flex gap-3 px-5 py-3">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-emerald-500/20 font-bold text-emerald-300">4</span>
                            <div class="text-slate-300"><strong class="text-white">Keputusan Lulus</strong> &amp; info pengambilan kartu nama.</div>
                        </li>
                        <li class="flex gap-3 px-5 py-3">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-[#7c3aed]/25 font-bold text-violet-300">5</span>
                            <div class="text-slate-300"><strong class="text-white">Penilaian Kinerja</strong> tampil langsung di dasbor mahasiswa.</div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-[#2a2d42] bg-[#1b1d2b] py-4 text-xs text-slate-400">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 sm:px-6">
            <span>&copy; {{ date('Y') }} Surma — Sistem Surat &amp; Administrasi Magang</span>
            <span>Terpisah untuk Mahasiswa &amp; Bagian Administrasi</span>
        </div>
    </footer>
</div>

<script>
    function switchScheduleTab(tab) {
        const magangBtn = document.getElementById('tab-btn-magang');
        const interviewBtn = document.getElementById('tab-btn-interview');
        const magangPanel = document.getElementById('tab-panel-magang');
        const interviewPanel = document.getElementById('tab-panel-interview');

        if (tab === 'magang') {
            magangPanel.classList.remove('hidden');
            interviewPanel.classList.add('hidden');
            magangBtn.className = '-mb-px border-b-2 border-[#7c3aed] px-3.5 py-2.5 text-white';
            interviewBtn.className = '-mb-px border-b-2 border-transparent px-3.5 py-2.5 text-slate-400 hover:text-slate-100';
        } else {
            interviewPanel.classList.remove('hidden');
            magangPanel.classList.add('hidden');
            interviewBtn.className = '-mb-px border-b-2 border-[#7c3aed] px-3.5 py-2.5 text-white';
            magangBtn.className = '-mb-px border-b-2 border-transparent px-3.5 py-2.5 text-slate-400 hover:text-slate-100';
        }
    }
</script>
@endsection
