@extends('layouts.mahasiswa')

@section('title', 'Dokumen & Surat')
@section('header', 'Dokumen & Surat')

@section('content')
<div class="space-y-5">
    @forelse ($applications as $app)
        <div class="neo-card p-6">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-white">{{ $app->nomor_pengajuan }} — {{ $app->tempat_magang }}</h2>
                    <p class="text-xs text-slate-400">{{ $app->documents->count() }} dokumen terlampir</p>
                </div>
                <a href="{{ route('pengajuan.show', $app) }}" class="text-xs font-semibold text-[#7da2ff] hover:underline">Kelola / Tambah Dokumen &rarr;</a>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($app->documents as $doc)
                    <div class="neo-tile flex flex-col justify-between p-4">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="rounded bg-[#191b28] px-2 py-0.5 text-[10px] font-medium text-slate-300">{{ $doc->jenisLabel() }}</span>
                                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $doc->statusBadgeClasses() }}">{{ $doc->statusLabel() }}</span>
                            </div>
                            <div class="mt-2 font-semibold text-white">{{ $doc->nama_dokumen }}</div>
                            <div class="mt-0.5 truncate text-xs text-slate-400">{{ $doc->original_name }} ({{ $doc->formattedSize() }})</div>
                            @if ($doc->catatan_admin)
                                <div class="mt-2 rounded-lg border border-amber-500/25 bg-amber-500/10 p-2 text-[11px] text-amber-200">{{ $doc->catatan_admin }}</div>
                            @endif
                        </div>
                        <div class="mt-3 flex items-center gap-2 border-t border-[#323650] pt-3">
                            <a href="{{ route('dokumen.download', $doc) }}" class="neo-btn-ghost flex-1 py-1.5 text-center text-xs">Unduh</a>
                            @if ($doc->status !== 'disetujui')
                                <form action="{{ route('dokumen.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-500/30 bg-rose-500/15 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/25">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="neo-card p-12 text-center">
            <p class="text-sm font-medium text-slate-200">Belum ada dokumen. Buat pengajuan magang terlebih dahulu untuk mengunggah dokumen.</p>
            <a href="{{ route('pengajuan.create') }}" class="neo-btn-primary mt-4">Buat Pengajuan</a>
        </div>
    @endforelse
</div>
@endsection
