@extends('layouts.guest')

@section('title', 'Jadwal Mahasiswa Magang — Surma')

@section('content')
<div class="flex min-h-screen flex-col">
    <header class="border-b border-[#2b2e43] bg-[#1b1d2b]">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#facc15]/80 bg-[#131520] text-sm font-black text-[#facc15]">S</span>
                <div class="leading-none">
                    <div class="text-lg font-black italic tracking-tight">
                        <span class="text-[#facc15]">SUR</span><span class="text-white">MA</span>
                    </div>
                    <div class="mt-0.5 text-[9px] font-semibold uppercase tracking-[0.18em] text-slate-300">Jadwal Magang</div>
                </div>
            </a>

            <div class="flex items-center gap-2">
                @include('partials.theme-toggle', ['variant' => 'neo', 'compact' => false])
                <a href="{{ route('home') }}" class="neo-btn-ghost">&larr; Beranda</a>
                <a href="{{ route('login') }}" class="neo-btn-primary">Login Mahasiswa</a>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 space-y-5 px-4 py-6 sm:px-6">
        <!-- Kalender Interaktif di Bagian Paling Atas -->
        @include('partials.kalender-magang', ['id' => 'full-cal', 'compact' => false, 'calendarData' => $calendarData])

        <!-- Pencarian & Filter -->
        <div class="neo-card p-5">
            <form method="GET" action="{{ route('jadwal.magang') }}" class="flex flex-wrap items-end gap-3">
                <div class="min-w-[220px] flex-1">
                    <label class="mb-1 block text-xs font-semibold text-slate-300">Cari Nama / Instansi / Divisi</label>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Contoh: Budi, UI, Teknologi Informasi..." class="neo-input">
                </div>
                <div class="w-48">
                    <label class="mb-1 block text-xs font-semibold text-slate-300">Filter Status Magang</label>
                    <select name="status" class="neo-input">
                        <option value="">Semua Status</option>
                        <option value="lulus_interview" @selected($statusFilter === 'lulus_interview')>Lulus Interview</option>
                        <option value="magang_aktif" @selected($statusFilter === 'magang_aktif')>Magang Aktif</option>
                        <option value="selesai" @selected($statusFilter === 'selesai')>Magang Selesai</option>
                    </select>
                </div>
                <button type="submit" class="neo-btn-primary py-2.5">Filter</button>
                @if ($search !== '' || $statusFilter !== '')
                    <a href="{{ route('jadwal.magang') }}" class="neo-btn-ghost py-2.5">Reset</a>
                @endif
            </form>
        </div>

        <!-- Tabel Daftar Mahasiswa Magang -->
        <section class="neo-card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#2e3248] px-5 py-4">
                <h2 class="text-sm font-bold text-white">Daftar Mahasiswa Magang ({{ $jadwalMagang->total() }})</h2>
                <span class="text-xs text-slate-400">Data kontak pribadi dilindungi</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#2a2d42] text-left text-sm">
                    <thead class="bg-[#191b28] text-xs font-semibold text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Mahasiswa</th>
                            <th class="px-5 py-3">Asal Sekolah / Universitas</th>
                            <th class="px-5 py-3">Divisi / Posisi</th>
                            <th class="px-5 py-3">Periode Magang</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#2a2d42]">
                        @forelse ($jadwalMagang as $item)
                            <tr class="hover:bg-[#272a3e]/60">
                                <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-white">{{ $item->nama_lengkap }}</td>
                                <td class="px-5 py-3.5 text-slate-300">{{ $item->asal_instansi }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-medium text-slate-200">{{ $item->tempat_magang }}</div>
                                    @if ($item->posisi_magang)
                                        <div class="text-xs text-slate-400">{{ $item->posisi_magang }}</div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-slate-300">
                                    {{ $item->tanggal_mulai->translatedFormat('d M Y') }} – {{ $item->tanggal_selesai->translatedFormat('d M Y') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $item->statusBadgeClasses() }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada jadwal mahasiswa magang yang cocok dengan pencarian Anda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($jadwalMagang->hasPages())
                <div class="border-t border-[#2e3248] px-5 py-3">{{ $jadwalMagang->links() }}</div>
            @endif
        </section>

        <!-- Tabel Jadwal Interview -->
        <section class="neo-card overflow-hidden">
            <div class="border-b border-[#2e3248] px-5 py-4">
                <h2 class="text-sm font-bold text-white">Jadwal Interview Mendatang ({{ $jadwalInterview->count() }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#2a2d42] text-left text-sm">
                    <thead class="bg-[#191b28] text-xs font-semibold text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Mahasiswa</th>
                            <th class="px-5 py-3">Asal &amp; Divisi</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-5 py-3">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#2a2d42]">
                        @forelse ($jadwalInterview as $iv)
                            <tr class="hover:bg-[#272a3e]/60">
                                <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-white">{{ $iv->application?->nama_lengkap ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    <div class="font-medium text-slate-200">{{ $iv->application?->asal_instansi ?? '-' }}</div>
                                    <div class="text-slate-400">{{ $iv->application?->tempat_magang ?? '-' }}</div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-[#7da2ff]">
                                    {{ $iv->tanggal_interview->translatedFormat('l, d F Y') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-300">
                                    {{ substr((string) $iv->waktu_mulai, 0, 5) }}
                                    @if ($iv->waktu_selesai) – {{ substr((string) $iv->waktu_selesai, 0, 5) }} @endif WIB
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <span class="inline-flex rounded-full bg-[#2753c7]/25 px-2.5 py-0.5 text-[11px] font-bold uppercase text-[#93b4ff] ring-1 ring-inset ring-[#4f7cff]/30">
                                        {{ $iv->metode === 'online' ? 'Online' : 'Offline' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada jadwal interview mendatang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
@endsection
