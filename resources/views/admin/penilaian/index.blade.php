@extends('layouts.admin')

@section('title', 'Penilaian Kinerja Magang')
@section('header', 'Penilaian Kinerja Internship')

@section('content')
<div class="space-y-5">
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500">Mahasiswa Siap / Sedang Magang</div>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $applications->total() }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500">Sudah Dinilai</div>
            <div class="mt-1 text-2xl font-extrabold text-teal-600">{{ $allCount }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="text-xs font-medium text-slate-500">Rata-rata Nilai Akhir</div>
            <div class="mt-1 text-2xl font-extrabold text-indigo-600">{{ $avgScore ? number_format($avgScore, 2) : '—' }}</div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Mahasiswa</th>
                        <th class="px-6 py-3">Divisi</th>
                        <th class="px-6 py-3">Nilai Akhir</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($applications as $app)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $app->nama_lengkap }}</div>
                                <div class="text-xs text-slate-500">{{ $app->asal_instansi }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-700">{{ $app->tempat_magang }}</td>
                            <td class="px-6 py-4">
                                @if ($app->evaluation)
                                    <span class="text-base font-extrabold text-slate-900">{{ number_format($app->evaluation->nilai_akhir, 2) }}</span>
                                    <span class="ml-1 rounded-md bg-teal-50 px-2 py-0.5 text-xs font-bold text-teal-700">{{ $app->evaluation->predikat }}</span>
                                @else
                                    <span class="text-xs text-slate-400">Belum dinilai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($app->evaluation)
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $app->evaluation->statusBadgeClasses() }}">
                                        {{ $app->evaluation->statusKelulusanLabel() }}
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $app->statusBadgeClasses() }}">
                                        {{ $app->statusLabel() }}
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <a href="{{ route('admin.penilaian.edit', $app) }}" class="rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">
                                    {{ $app->evaluation ? 'Edit Nilai' : 'Input Nilai' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">Belum ada mahasiswa pada tahap lulus interview / magang aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-3">{{ $applications->links() }}</div>
    </div>
</div>
@endsection
