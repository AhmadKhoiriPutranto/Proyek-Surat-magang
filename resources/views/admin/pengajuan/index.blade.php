@extends('layouts.admin')

@section('title', 'Pengajuan & Persetujuan Mahasiswa')
@section('header', 'Pengajuan & Persetujuan Mahasiswa')

@section('content')
<div class="space-y-5">
    <!-- Filter Bar -->
    <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="min-w-[220px] flex-1">
            <label class="mb-1 block text-xs font-semibold text-slate-600">Cari Mahasiswa / Nomor / Instansi</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nama, NIM, SRM-2026-..."
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm outline-none focus:border-teal-500">
        </div>
        <div class="w-56">
            <label class="mb-1 block text-xs font-semibold text-slate-600">Filter Status</label>
            <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-500">
                <option value="">Semua Status</option>
                @foreach ($statusOptions as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">Filter</button>
        @if (request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.pengajuan.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
        @endif
    </form>

    <!-- Table -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Pengajuan</th>
                        <th class="px-6 py-3">Asal &amp; Divisi</th>
                        <th class="px-6 py-3">Berkas</th>
                        <th class="px-6 py-3">Interview</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($applications as $app)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $app->nama_lengkap }}</div>
                                <div class="font-mono text-[11px] text-slate-400">{{ $app->nomor_pengajuan }} @if ($app->nim) &middot; {{ $app->nim }} @endif</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs font-semibold text-slate-800">{{ $app->asal_instansi }}</div>
                                <div class="text-xs text-slate-500">{{ $app->tempat_magang }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-xs font-semibold text-slate-800">{{ $app->documents->count() }} file</div>
                                <span class="mt-0.5 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $app->berkasBadgeClasses() }}">
                                    {{ $app->berkasStatusLabel() }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs">
                                @if ($app->latestInterview)
                                    <div class="font-semibold text-slate-800">{{ $app->latestInterview->tanggal_interview->format('d/m/Y') }}</div>
                                    <span class="text-[11px] text-slate-500">{{ $app->latestInterview->hasilLabel() }}</span>
                                @else
                                    <span class="text-slate-400">Belum dijadwalkan</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $app->statusBadgeClasses() }}">
                                    {{ $app->statusLabel() }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <a href="{{ route('admin.pengajuan.show', $app) }}" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-teal-700">
                                    Kelola &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">Tidak ada data pengajuan ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-3">{{ $applications->links() }}</div>
    </div>
</div>
@endsection
