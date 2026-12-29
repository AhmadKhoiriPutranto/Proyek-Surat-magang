@extends('layouts.mahasiswa')

@section('title', 'Penilaian Kinerja Magang')
@section('header', 'Penilaian Kinerja')

@section('content')
<div class="space-y-5">
    @php $found = false; @endphp
    @foreach ($applications as $app)
        @if ($app->evaluation && $app->evaluation->is_published)
            @php
                $found = true;
                $eval = $app->evaluation;
            @endphp
            <div class="neo-card overflow-hidden">
                <div class="neo-banner flex flex-wrap items-center justify-between gap-4 px-6 py-5">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-blue-100">{{ $eval->periode_penilaian }}</div>
                        <h1 class="mt-1 text-xl font-bold text-white">{{ $app->tempat_magang }}</h1>
                        <div class="mt-1 text-xs text-blue-100/90">
                            {{ $app->nomor_pengajuan }}
                            @if ($eval->evaluator) &middot; Penilai: {{ $eval->evaluator->name }} @endif
                            @if ($eval->evaluated_at) &middot; {{ $eval->evaluated_at->translatedFormat('d F Y') }} @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <div class="text-3xl font-extrabold text-white">{{ number_format($eval->nilai_akhir, 2) }}</div>
                            <span class="inline-flex rounded-full bg-white/20 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                {{ $eval->statusKelulusanLabel() }}
                            </span>
                        </div>
                        <div class="flex h-16 w-16 flex-col items-center justify-center rounded-xl bg-white text-[#1e3a8a] shadow-md">
                            <span class="text-2xl font-black leading-none">{{ $eval->predikat }}</span>
                            <span class="mt-0.5 text-[9px] font-bold">{{ $eval->predikatDescription() }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid gap-3.5 sm:grid-cols-2">
                        @foreach (\App\Models\InternshipEvaluation::aspekLabels() as $field => $label)
                            @php $score = (int) $eval->{$field}; @endphp
                            <div class="neo-tile p-4">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-200">{{ $label }}</span>
                                    <span class="text-base font-extrabold text-white">{{ $score }}</span>
                                </div>
                                <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#131520]">
                                    <div class="h-full rounded-full {{ $score >= 85 ? 'bg-emerald-400' : ($score >= 70 ? 'bg-[#4f7cff]' : 'bg-amber-400') }}" style="width: {{ min(100, max(0, $score)) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 grid gap-4 md:grid-cols-3">
                        @if ($eval->kelebihan)
                            <div class="rounded-xl border border-emerald-500/25 bg-emerald-500/10 p-4 text-xs leading-relaxed text-emerald-100">
                                <div class="mb-1 font-bold text-emerald-300">Kelebihan / Kekuatan</div>
                                {{ $eval->kelebihan }}
                            </div>
                        @endif
                        @if ($eval->area_pengembangan)
                            <div class="rounded-xl border border-amber-500/25 bg-amber-500/10 p-4 text-xs leading-relaxed text-amber-100">
                                <div class="mb-1 font-bold text-amber-300">Area Pengembangan</div>
                                {{ $eval->area_pengembangan }}
                            </div>
                        @endif
                        @if ($eval->catatan_mentor)
                            <div class="neo-tile p-4 text-xs leading-relaxed text-slate-300">
                                <div class="mb-1 font-bold text-white">Catatan Mentor</div>
                                {{ $eval->catatan_mentor }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    @unless ($found)
        <div class="neo-card border-dashed p-14 text-center">
            <h2 class="text-base font-bold text-white">Belum Ada Penilaian Kinerja</h2>
            <p class="mt-1 text-xs text-slate-400">Hasil penilaian kinerja magang Anda akan muncul di halaman ini dan di Dasbor setelah diinput oleh Admin.</p>
        </div>
    @endunless
</div>
@endsection
