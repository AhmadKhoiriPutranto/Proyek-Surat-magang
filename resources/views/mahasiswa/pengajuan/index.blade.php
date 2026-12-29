@extends('layouts.mahasiswa')

@section('title', 'Pengajuan Magang')
@section('header', 'Pengajuan Surat Magang')

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-white">Riwayat Pengajuan Magang</h1>
            <p class="mt-0.5 text-xs text-slate-400">Pantau status persetujuan berkas, jadwal interview, dan info kelulusan Anda.</p>
        </div>
        <a href="{{ route('pengajuan.create') }}" class="neo-btn-primary">+ Buat Pengajuan Baru</a>
    </div>

    <div class="neo-card overflow-hidden">
        @if ($applications->isEmpty())
            <div class="px-6 py-16 text-center">
                <p class="text-sm font-semibold text-white">Belum ada pengajuan surat magang</p>
                <p class="mt-1 text-xs text-slate-400">Klik tombol "Buat Pengajuan Baru" untuk memulai dan mengunggah dokumen persyaratan.</p>
                <a href="{{ route('pengajuan.create') }}" class="neo-btn-primary mt-4">+ Ajukan Magang</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#2a2d42] text-left text-sm">
                    <thead class="bg-[#191b28] text-xs font-semibold text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Divisi / Tempat Magang</th>
                            <th class="px-5 py-3">Periode</th>
                            <th class="px-5 py-3">Berkas</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#2a2d42]">
                        @foreach ($applications as $app)
                            <tr class="hover:bg-[#272a3e]/60">
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-slate-200">{{ $app->nomor_pengajuan }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-white">{{ $app->tempat_magang }}</div>
                                    <div class="text-xs text-slate-400">{{ $app->posisi_magang ?: $app->asal_instansi }}</div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-300">
                                    {{ $app->tanggal_mulai->translatedFormat('d M Y') }} – {{ $app->tanggal_selesai->translatedFormat('d M Y') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs">
                                    <span class="font-semibold text-slate-200">{{ $app->documents->count() }} file</span>
                                    <span class="ml-1 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $app->berkasBadgeClasses() }}">
                                        {{ $app->berkasStatusLabel() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $app->statusBadgeClasses() }}">
                                        {{ $app->statusLabel() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <a href="{{ route('pengajuan.show', $app) }}" class="neo-btn-ghost px-3 py-1.5 text-xs">Detail &rarr;</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($applications->hasPages())
                <div class="border-t border-[#2e3248] px-5 py-3">{{ $applications->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
