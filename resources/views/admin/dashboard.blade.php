@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Backend & Administrasi')

@section('content')
<div class="space-y-5">
    <!-- KPI Row -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="tb-card border-t-2 border-t-slate-600 px-4 py-3.5">
            <div class="text-xs font-medium text-slate-500">Total Pengajuan</div>
            <div class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total_pengajuan'] }}</div>
            <div class="mt-0.5 text-[11px] text-slate-400">{{ $stats['total_mahasiswa'] }} mahasiswa terdaftar</div>
        </div>
        <div class="tb-card border-t-2 border-t-[#f59f00] px-4 py-3.5">
            <div class="text-xs font-medium text-slate-500">Menunggu Verifikasi Berkas</div>
            <div class="mt-1 text-2xl font-bold text-[#f59f00]">{{ $stats['menunggu_verifikasi'] }}</div>
            <div class="mt-0.5 text-[11px] text-slate-400">{{ $stats['dokumen_pending'] }} file belum direview</div>
        </div>
        <div class="tb-card border-t-2 border-t-[#206bc4] px-4 py-3.5">
            <div class="text-xs font-medium text-slate-500">Interview Terjadwal</div>
            <div class="mt-1 text-2xl font-bold text-[#206bc4]">{{ $stats['interview_terjadwal'] }}</div>
            <div class="mt-0.5 text-[11px] text-slate-400">Menunggu hasil wawancara</div>
        </div>
        <div class="tb-card border-t-2 border-t-[#2fb344] px-4 py-3.5">
            <div class="text-xs font-medium text-slate-500">Lulus Interview / Aktif</div>
            <div class="mt-1 text-2xl font-bold text-[#2fb344]">{{ $stats['lulus_interview'] }}</div>
            <div class="mt-0.5 text-[11px] text-slate-400">{{ $stats['total_dinilai'] }} sudah dinilai</div>
        </div>
    </div>

    <div class="grid gap-5 lg:grid-cols-12">
        <!-- Pending Approvals Queue -->
        <div class="tb-card overflow-hidden lg:col-span-7">
            <div class="tb-card-header">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Antrian Persetujuan Berkas Mahasiswa</h2>
                    <p class="text-xs text-slate-500">Periksa kelengkapan file sebelum menjadwalkan interview</p>
                </div>
                <a href="{{ route('admin.pengajuan.index') }}" class="text-xs font-medium text-[#206bc4] hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-[#e6ebf1]">
                @forelse ($pendingApplications as $app)
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900">{{ $app->nama_lengkap }}</span>
                                <span class="font-mono text-[11px] text-slate-400">{{ $app->nomor_pengajuan }}</span>
                            </div>
                            <div class="mt-0.5 text-xs text-slate-500">
                                {{ $app->asal_instansi }} &middot; {{ $app->tempat_magang }} &middot; <strong>{{ $app->documents->count() }} file</strong>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="rounded px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $app->statusBadgeClasses() }}">
                                {{ $app->statusLabel() }}
                            </span>
                            <a href="{{ route('admin.pengajuan.show', $app) }}" class="tb-btn-dark px-2.5 py-1 text-xs">
                                Kelola
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-xs text-slate-500">Semua pengajuan berkas telah diproses.</div>
                @endforelse
            </div>
        </div>

        <!-- Upcoming Interviews -->
        <div class="tb-card overflow-hidden lg:col-span-5">
            <div class="tb-card-header">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Jadwal Interview Terdekat</h2>
                    <p class="text-xs text-slate-500">Klik nama untuk input hasil lulus</p>
                </div>
                <a href="{{ route('admin.interview.index') }}" class="text-xs font-medium text-[#206bc4] hover:underline">Kelola &rarr;</a>
            </div>
            <div class="divide-y divide-[#e6ebf1]">
                @forelse ($upcomingInterviews as $iv)
                    <a href="{{ route('admin.pengajuan.show', $iv->application_id) }}" class="block px-5 py-3.5 transition hover:bg-slate-50">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-slate-900">{{ $iv->application->nama_lengkap }}</span>
                            <span class="rounded border border-[#cfe2f3] bg-[#eef5fc] px-1.5 py-0.5 text-[10px] font-semibold uppercase text-[#1a569d]">{{ $iv->metode }}</span>
                        </div>
                        <div class="mt-0.5 text-xs font-medium text-[#206bc4]">
                            {{ $iv->tanggal_interview->translatedFormat('d M Y') }} &middot; {{ substr((string) $iv->waktu_mulai, 0, 5) }} WIB
                        </div>
                        <div class="mt-0.5 truncate text-xs text-slate-500">{{ $iv->lokasi_atau_link }}</div>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center text-xs text-slate-500">Tidak ada jadwal interview mendatang.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Lulus Interview -->
    <div class="tb-card overflow-hidden">
        <div class="tb-card-header">
            <h2 class="text-sm font-semibold text-slate-900">Mahasiswa Lulus Interview &amp; Info Tindak Lanjut</h2>
            <a href="{{ route('admin.penilaian.index') }}" class="text-xs font-medium text-[#206bc4] hover:underline">Input Penilaian Kinerja &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e6ebf1] text-left text-[13px]">
                <thead class="bg-[#f8fafc] text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-2.5">Mahasiswa</th>
                        <th class="px-5 py-2.5">Divisi / Tempat</th>
                        <th class="px-5 py-2.5">Info Tindak Lanjut</th>
                        <th class="px-5 py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e6ebf1]">
                    @forelse ($recentLulus as $lulus)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <div class="font-medium text-slate-900">{{ $lulus->nama_lengkap }}</div>
                                <div class="text-xs text-slate-500">{{ $lulus->asal_instansi }}</div>
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-700">{{ $lulus->tempat_magang }}</td>
                            <td class="px-5 py-3 text-xs">
                                @if ($lulus->info_tindak_lanjut_judul)
                                    <span class="rounded border border-emerald-200 bg-emerald-50 px-2 py-0.5 font-medium text-emerald-700">
                                        {{ $lulus->info_tindak_lanjut_judul }}
                                    </span>
                                @else
                                    <span class="text-slate-400">Belum diisi</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-xs">
                                <a href="{{ route('admin.pengajuan.show', $lulus) }}" class="font-medium text-[#206bc4] hover:underline">Detail</a>
                                <span class="mx-1.5 text-slate-300">|</span>
                                <a href="{{ route('admin.penilaian.edit', $lulus) }}" class="font-medium text-slate-700 hover:underline">Nilai</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-xs text-slate-500">Belum ada mahasiswa yang dinyatakan lulus interview.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
