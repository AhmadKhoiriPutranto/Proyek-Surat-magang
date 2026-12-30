@extends('layouts.admin')

@section('title', 'Antrian Dokumen File')
@section('header', 'Antrian Persetujuan Dokumen File')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.dokumen.index') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="w-48">
            <label class="mb-1 block text-xs font-semibold text-slate-600">Status</label>
            <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu Review</option>
                <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                <option value="revisi" @selected(request('status') === 'revisi')>Perlu Revisi</option>
                <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
            </select>
        </div>
        <div class="w-64">
            <label class="mb-1 block text-xs font-semibold text-slate-600">Jenis Dokumen</label>
            <select name="jenis" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Semua Jenis</option>
                @foreach ($jenisOptions as $key => $label)
                    <option value="{{ $key }}" @selected(request('jenis') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">Filter</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Dokumen</th>
                        <th class="px-6 py-3">Mahasiswa</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($documents as $doc)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $doc->nama_dokumen }}</div>
                                <div class="text-xs text-slate-500">{{ $doc->jenisLabel() }} &middot; {{ $doc->formattedSize() }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs font-semibold text-slate-900">{{ $doc->application->nama_lengkap }}</div>
                                <div class="font-mono text-[11px] text-slate-400">{{ $doc->application->nomor_pengajuan }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $doc->statusBadgeClasses() }}">
                                    {{ $doc->statusLabel() }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            onclick="window.openDocPreview(this)"
                                            data-title="{{ $doc->nama_dokumen }}"
                                            data-filename="{{ $doc->original_name }}"
                                            data-size="{{ $doc->formattedSize() }}"
                                            data-preview-url="{{ route('dokumen.preview', $doc) }}"
                                            data-download-url="{{ route('dokumen.download', $doc) }}"
                                            class="inline-flex items-center gap-1 rounded-lg bg-[#206bc4] px-2.5 py-1 text-xs font-semibold text-white transition hover:bg-[#1a569d]">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        Lihat
                                    </button>
                                    <a href="{{ route('admin.pengajuan.show', $doc->application_id) }}" class="rounded-lg bg-slate-900 px-2.5 py-1 text-xs font-semibold text-white hover:bg-teal-700">Review</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">Tidak ada dokumen ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-3">{{ $documents->links() }}</div>
    </div>
</div>

@include('partials.document-preview-modal')
@endsection
