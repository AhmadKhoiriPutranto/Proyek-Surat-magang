@extends('layouts.mahasiswa')

@section('title', 'Jadwal Interview')
@section('header', 'Jadwal Interview')

@section('content')
<div class="space-y-5">
    @php $hasAny = false; @endphp
    @foreach ($applications as $app)
        @foreach ($app->interviews as $iv)
            @php $hasAny = true; @endphp
            <div class="neo-card p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="text-xs font-semibold text-slate-400">{{ $app->nomor_pengajuan }} &middot; {{ $app->tempat_magang }}</div>
                        <h2 class="mt-1 text-xl font-bold text-white">{{ $iv->tanggal_interview->translatedFormat('l, d F Y') }}</h2>
                        <div class="text-sm font-semibold text-[#7da2ff]">
                            Pukul {{ substr((string) $iv->waktu_mulai, 0, 5) }}
                            @if ($iv->waktu_selesai) – {{ substr((string) $iv->waktu_selesai, 0, 5) }} @endif WIB
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="rounded-full bg-[#3468e8] px-3 py-1 text-xs font-bold uppercase text-white">{{ $iv->metode }}</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $iv->statusBadgeClasses() }}">{{ $iv->statusLabel() }}</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $iv->hasilBadgeClasses() }}">{{ $iv->hasilLabel() }}</span>
                    </div>
                </div>

                <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div class="neo-tile p-3.5">
                        <div class="text-xs font-medium text-slate-400">{{ $iv->metode === 'online' ? 'Tautan Meeting' : 'Lokasi Ruang Interview' }}</div>
                        <div class="mt-1 font-semibold text-white">
                            @if ($iv->isUrl())
                                <a href="{{ $iv->lokasi_atau_link }}" target="_blank" rel="noopener" class="text-[#7da2ff] underline">{{ $iv->lokasi_atau_link }}</a>
                            @else
                                {{ $iv->lokasi_atau_link }}
                            @endif
                        </div>
                    </div>
                    <div class="neo-tile p-3.5">
                        <div class="text-xs font-medium text-slate-400">Pewawancara</div>
                        <div class="mt-1 font-semibold text-white">{{ $iv->pewawancara ?: 'Akan diinformasikan' }}</div>
                    </div>
                </div>

                @if ($iv->catatan)
                    <div class="mt-3 rounded-xl border border-amber-500/25 bg-amber-500/10 p-3.5 text-xs text-amber-200"><strong>Catatan:</strong> {{ $iv->catatan }}</div>
                @endif
                @if ($iv->catatan_hasil)
                    <div class="mt-3 rounded-xl border border-emerald-500/25 bg-emerald-500/10 p-3.5 text-xs text-emerald-200"><strong>Catatan Hasil Interview:</strong> {{ $iv->catatan_hasil }}</div>
                @endif
            </div>
        @endforeach
    @endforeach

    @unless ($hasAny)
        <div class="neo-card border-dashed p-14 text-center">
            <h2 class="text-base font-bold text-white">Belum Ada Jadwal Interview</h2>
            <p class="mt-1 text-xs text-slate-400">Setelah berkas Anda disetujui, Admin atau Bagian Administrasi akan menjadwalkan interview di sini.</p>
        </div>
    @endunless
</div>
@endsection
