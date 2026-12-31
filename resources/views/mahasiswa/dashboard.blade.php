@extends('layouts.mahasiswa')

@section('title', 'Dasbor Mahasiswa')
@section('header', 'Dasbor')

@section('content')
<div class="space-y-5">
    <!-- NEOSIAK-style Profile Hero Card -->
    <div class="neo-card overflow-hidden">
        <!-- Royal Blue Gradient Banner -->
        <div class="neo-banner px-5 py-5 sm:px-6 sm:py-6">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div class="flex items-center gap-4 sm:gap-5">
                    <!-- Square Avatar with thin white border -->
                    @if ($user->avatar)
                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}"
                             class="h-20 w-20 shrink-0 rounded-xl border-2 border-white/80 object-cover shadow-md sm:h-24 sm:w-24">
                    @else
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl border-2 border-white/80 bg-white/15 text-2xl font-bold text-white shadow-md backdrop-blur-xs sm:h-24 sm:w-24">
                            {{ $user->initials() }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <div class="text-xs font-medium text-blue-100/90">
                            {{ $greeting }} &middot; {{ now()->translatedFormat('l, d F Y') }}
                        </div>

                        <div class="mt-1 flex flex-wrap items-center gap-2">
                            <h1 class="text-lg font-bold tracking-tight text-white sm:text-xl">
                                {{ $user->name }}
                            </h1>
                            <svg class="h-4 w-4 text-blue-200" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" title="Akun Mahasiswa">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                            </svg>
                            <span class="inline-flex items-center rounded-full bg-emerald-500/90 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                {{ $activeApplication && $activeApplication->hasil_interview === 'lulus' ? 'Lulus' : 'Aktif' }}
                            </span>
                        </div>

                        <div class="mt-0.5 text-xs text-blue-100 sm:text-sm">
                            {{ $user->jurusan ?: 'Program Studi belum diisi' }}
                            @if ($user->asal_instansi) &mdash; {{ $user->asal_instansi }} @endif
                        </div>

                        <!-- NIM & Email Pills -->
                        <div class="mt-2.5 flex flex-wrap gap-2 text-[11px] font-medium text-white">
                            @if ($user->nim)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 backdrop-blur-xs">
                                    <svg class="h-3.5 w-3.5 opacity-80" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0" />
                                    </svg>
                                    {{ $user->nim }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 backdrop-blur-xs">
                                <svg class="h-3.5 w-3.5 opacity-80" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                                {{ $user->email }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right translucent stat box + white solid button (like 7 SEMESTER + KTM Digital) -->
                <div class="flex shrink-0 flex-row gap-2.5 sm:w-36 sm:flex-col">
                    <div class="flex flex-1 flex-col items-center justify-center rounded-xl border border-white/15 bg-white/15 px-4 py-2.5 text-center backdrop-blur-xs">
                        <div class="text-2xl font-extrabold leading-none text-white">
                            {{ $activeApplication ? $activeApplication->progressStep().'/5' : '0/5' }}
                        </div>
                        <div class="mt-1 text-[10px] font-semibold uppercase tracking-widest text-blue-100">
                            Tahap Magang
                        </div>
                    </div>
                    <a href="{{ $activeApplication ? route('pengajuan.show', $activeApplication) : route('pengajuan.create') }}"
                       class="flex flex-1 items-center justify-center rounded-xl bg-white px-4 py-2.5 text-center text-xs font-bold text-[#1e3a8a] shadow-sm transition hover:bg-blue-50">
                        {{ $activeApplication ? 'Detail Pengajuan' : 'Ajukan Magang' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- 6 Dark Stat Tiles Row (exact NEOSIAK card grid) -->
        <div class="p-4 sm:p-5">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Nomor Pengajuan</div>
                    <div class="mt-1 truncate font-mono text-sm font-bold text-white">
                        {{ $activeApplication ? $activeApplication->nomor_pengajuan : 'Belum Ada' }}
                    </div>
                </div>

                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Berkas Diunggah</div>
                    <div class="mt-1 text-sm font-bold text-white">
                        {{ $stats['total_dokumen'] }} File
                    </div>
                </div>

                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Status Berkas</div>
                    <div class="mt-1 truncate text-sm font-bold text-white">
                        {{ $activeApplication ? $activeApplication->berkasStatusLabel() : '—' }}
                    </div>
                </div>

                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Hasil Interview</div>
                    <div class="mt-1 text-sm font-bold {{ $activeApplication && $activeApplication->hasil_interview === 'lulus' ? 'text-emerald-400' : 'text-white' }}">
                        @if ($activeApplication && $activeApplication->hasil_interview === 'lulus')
                            Lulus
                        @elseif ($activeApplication && $activeApplication->hasil_interview === 'tidak_lulus')
                            Tidak Lulus
                        @elseif ($upcomingInterview)
                            Terjadwal
                        @else
                            Menunggu
                        @endif
                    </div>
                </div>

                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Nilai Akhir</div>
                    <div class="mt-1 text-sm font-bold text-white">
                        @if ($evaluation)
                            {{ number_format($evaluation->nilai_akhir, 2) }} ({{ $evaluation->predikat }})
                        @else
                            Belum Dinilai
                        @endif
                    </div>
                </div>

                <div class="neo-tile p-3.5">
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Divisi / Tempat Magang</div>
                    <div class="mt-1 truncate text-sm font-bold text-white" title="{{ $activeApplication?->tempat_magang }}">
                        {{ $activeApplication ? $activeApplication->tempat_magang : '—' }}
                    </div>
                </div>
            </div>

            <!-- Bottom Wide Strip (like PEMINATAN in NEOSIAK screenshot) -->
            <div class="neo-tile mt-3 flex flex-col justify-between gap-2 p-3.5 sm:flex-row sm:items-center">
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        {{ $activeApplication && $activeApplication->hasil_interview === 'lulus' ? 'Info Tindak Lanjut Kelulusan' : 'Posisi & Pengajuan Magang' }}
                    </div>
                    <div class="mt-0.5 text-sm font-bold text-white">
                        @if ($activeApplication && $activeApplication->hasil_interview === 'lulus')
                            {{ $activeApplication->info_tindak_lanjut_judul ?: 'Pengambilan Kartu Nama / ID Card Magang' }}
                        @elseif ($activeApplication)
                            {{ $activeApplication->posisi_magang ?: $activeApplication->tempat_magang }}
                        @else
                            Belum ada pengajuan surat magang — klik "Ajukan Magang" untuk memulai.
                        @endif
                    </div>
                </div>

                @if ($activeApplication && $activeApplication->hasil_interview === 'lulus')
                    <span class="inline-flex shrink-0 items-center rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-semibold text-emerald-300 ring-1 ring-inset ring-emerald-500/30">
                        Lulus Interview
                    </span>
                @elseif (! $user->hasGoogleConnected())
                    <a href="{{ route('auth.google') }}" class="neo-btn-ghost shrink-0 py-1.5 text-xs">
                        Hubungkan Google
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Langkah Selanjutnya: satu aksi prioritas, bukan sekadar angka -->
    @php
        $currentStep = $activeApplication ? $activeApplication->progressStep() : 0;
        $stepLabels = ['Pengajuan', 'Verifikasi Berkas', 'Interview', 'Kelulusan', 'Magang Aktif'];
        $daysToInterview = $upcomingInterview ? (int) now()->startOfDay()->diffInDays($upcomingInterview->tanggal_interview->copy()->startOfDay(), false) : null;

        if (! $activeApplication) {
            $nextTitle = 'Buat pengajuan magang pertamamu';
            $nextDesc = 'Unggah surat pengantar, proposal, CV, dan dokumen pendukung. Pengajuanmu langsung masuk antrean verifikasi admin.';
            $nextCta = route('pengajuan.create'); $nextCtaLabel = 'Mulai Pengajuan';
        } elseif ($activeApplication->hasil_interview === 'tidak_lulus') {
            $nextTitle = 'Yuk, ajukan lagi di periode berikutnya';
            $nextDesc = $activeApplication->catatan_hasil_interview ?: 'Terima kasih sudah mengikuti interview. Periksa catatan pewawancara, lengkapi berkas, lalu ajukan kembali.';
            $nextCta = route('pengajuan.create'); $nextCtaLabel = 'Ajukan Baru';
        } elseif ($upcomingInterview) {
            $nextTitle = 'Siapkan interview-mu'.($daysToInterview === 0 ? ' — hari ini!' : ($daysToInterview === 1 ? ' — besok!' : ' — '.$daysToInterview.' hari lagi'));
            $nextDesc = $upcomingInterview->tanggal_interview->translatedFormat('l, d F Y').' pukul '.substr((string) $upcomingInterview->waktu_mulai, 0, 5).' WIB · '.($upcomingInterview->metode === 'online' ? 'Online: ' : 'Lokasi: ').$upcomingInterview->lokasi_atau_link;
            $nextCta = route('interview.index'); $nextCtaLabel = 'Lihat Jadwal Interview';
        } elseif ($activeApplication->status === 'revisi_berkas' || $activeApplication->status_persetujuan_berkas === 'revisi') {
            $nextTitle = 'Perbaiki berkas yang diminta revisi';
            $nextDesc = 'Admin meminta revisi berkas. Buka detail pengajuan, periksa catatan reviewer, lalu unggah ulang file yang diperbaiki.';
            $nextCta = route('pengajuan.show', $activeApplication); $nextCtaLabel = 'Perbaiki Berkas';
        } elseif ($activeApplication->hasil_interview === 'lulus') {
            $nextTitle = 'Selamat lulus! Cek info tindak lanjut';
            $nextDesc = $activeApplication->info_tindak_lanjut_judul ?: 'Lihat jadwal & lokasi pengambilan kartu nama / ID card magangmu pada pengumuman di bawah.';
            $nextCta = route('pengajuan.show', $activeApplication); $nextCtaLabel = 'Lihat Tindak Lanjut';
        } elseif ($evaluation) {
            $nextTitle = 'Penilaian kinerja sudah terbit';
            $nextDesc = 'Nilai akhir '.number_format($evaluation->nilai_akhir, 2).' (Predikat '.$evaluation->predikat.'). Lihat rincian 6 aspek & catatan mentor.';
            $nextCta = route('penilaian.index'); $nextCtaLabel = 'Lihat Penilaian';
        } else {
            $nextTitle = 'Berkasmu sedang diverifikasi admin';
            $nextDesc = 'Status terakhir: '.$activeApplication->statusLabel().'. Kamu akan mendapat jadwal interview setelah berkas disetujui. Pantau lewat tombol di bawah.';
            $nextCta = route('pengajuan.show', $activeApplication); $nextCtaLabel = 'Pantau Pengajuan';
        }
    @endphp

    <section aria-labelledby="langkah-selanjutnya" class="neo-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0 flex-1">
            <div class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#facc15]">Langkah selanjutnya</div>
            <h2 id="langkah-selanjutnya" class="mt-1 text-base font-bold text-white sm:text-lg">{{ $nextTitle }}</h2>
            <p class="mt-1 text-sm leading-relaxed text-slate-400">{{ $nextDesc }}</p>

            @if ($activeApplication)
                <ol class="mt-4 flex items-center gap-1 sm:gap-1.5" aria-label="Progres magang: tahap {{ $currentStep }} dari 5">
                    @foreach ($stepLabels as $i => $label)
                        @php $n = $i + 1; @endphp
                        <li class="flex flex-1 items-center gap-1 sm:gap-1.5 {{ $n < 5 ? '' : 'flex-none' }}" @if ($n === $currentStep) aria-current="step" @endif>
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[11px] font-bold ring-1 ring-inset {{ $n < $currentStep ? 'bg-emerald-500 text-white ring-emerald-400' : ($n === $currentStep ? 'bg-[#2555cc] text-white ring-[#7da2ff]' : 'bg-[#26293d] text-slate-400 ring-[#323650]') }}" title="{{ $label }}">
                                {{ $n < $currentStep ? '✓' : $n }}
                            </span>
                            <span class="hidden text-[11px] font-semibold md:inline {{ $n === $currentStep ? 'text-white' : 'text-slate-500' }}">{{ $label }}</span>
                            @if ($n < 5)<span class="h-px flex-1 {{ $n < $currentStep ? 'bg-emerald-500/70' : 'bg-[#323650]' }}"></span>@endif
                        </li>
                    @endforeach
                </ol>
                <p class="mt-1.5 text-[11px] text-slate-500">Tahap {{ $currentStep }}/5 · {{ $stepLabels[$currentStep - 1] ?? '' }}@if ($activeApplication->nomor_pengajuan) · {{ $activeApplication->nomor_pengajuan }}@endif</p>
            @endif
        </div>
        <a href="{{ $nextCta }}" class="neo-btn-primary shrink-0 justify-center px-5 py-3 text-sm">{{ $nextCtaLabel }} &rarr;</a>
    </section>

    @if (! $user->nim || ! $user->jurusan || ! $user->no_hp)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-500/30 bg-amber-500/10 px-4 py-3" role="status">
            <p class="text-xs leading-relaxed text-amber-200 sm:text-sm">
                <strong>Profil belum lengkap.</strong>
                @if (! $user->nim) NIM belum diisi. @endif
                @if (! $user->jurusan) Jurusan/program studi belum diisi. @endif
                @if (! $user->no_hp) Nomor HP/WhatsApp belum diisi. @endif
                Data ini dipakai admin saat verifikasi &amp; penjadwalan interview.
            </p>
            <a href="{{ route('profil') }}" class="shrink-0 rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-bold text-amber-950 transition hover:bg-amber-400">Lengkapi Profil</a>
        </div>
    @endif

    <!-- Aksi Cepat -->
    <nav aria-label="Aksi cepat" class="grid grid-cols-3 gap-2.5 sm:grid-cols-6">
        @php
            $quickActions = [
                ['route' => 'pengajuan.create', 'label' => 'Ajukan Surat', 'icon' => 'M12 4.5v15m7.5-7.5h-15', 'cls' => 'bg-pink-500/15 text-pink-400'],
                ['route' => 'pengajuan.index', 'label' => 'Pengajuan', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'cls' => 'bg-indigo-500/15 text-indigo-400'],
                ['route' => 'dokumen.index', 'label' => 'Dokumen', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z', 'cls' => 'bg-amber-500/15 text-amber-400'],
                ['route' => 'interview.index', 'label' => 'Interview', 'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z', 'cls' => 'bg-red-500/15 text-red-400'],
                ['route' => 'penilaian.index', 'label' => 'Penilaian', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z', 'cls' => 'bg-sky-500/15 text-sky-400'],
                ['route' => 'jadwal.magang', 'label' => 'Kalender', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'cls' => 'bg-teal-500/15 text-teal-400'],
            ];
        @endphp
        @foreach ($quickActions as $qa)
            <a href="{{ route($qa['route']) }}" class="neo-tile flex flex-col items-center gap-1.5 px-2 py-3 text-center transition hover:border-[#4f7cff] hover:bg-[#2c3048] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4f7cff]">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $qa['cls'] }}">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $qa['icon'] }}"/></svg>
                </span>
                <span class="text-[11px] font-semibold text-slate-200">{{ $qa['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <!-- Pengumuman Kelulusan Interview & Info Tindak Lanjut (mis. Pengambilan Kartu Nama) -->
    @if ($activeApplication && $activeApplication->hasil_interview === 'lulus')
        <div class="neo-card border-emerald-500/40 bg-emerald-950/30 p-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                <div class="flex-1">
                    <span class="inline-flex rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300 ring-1 ring-inset ring-emerald-400/30">
                        Pengumuman Kelulusan Interview
                    </span>
                    <h2 class="mt-2 text-base font-bold text-white">
                        Selamat! Anda Lulus Tahap Interview
                        @if ($activeApplication->info_tindak_lanjut_judul)
                            — {{ $activeApplication->info_tindak_lanjut_judul }}
                        @endif
                    </h2>
                    @if ($activeApplication->info_tindak_lanjut)
                        <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-emerald-100/90">{{ $activeApplication->info_tindak_lanjut }}</p>
                    @endif

                    <div class="mt-4 grid gap-3 text-xs sm:grid-cols-3">
                        @if ($activeApplication->tanggal_tindak_lanjut)
                            <div class="rounded-lg border border-emerald-500/25 bg-[#191b28]/70 px-3 py-2.5">
                                <div class="text-emerald-300/80">Waktu / Jadwal</div>
                                <div class="mt-0.5 font-semibold text-white">{{ $activeApplication->tanggal_tindak_lanjut->translatedFormat('d F Y, H:i') }} WIB</div>
                            </div>
                        @endif
                        @if ($activeApplication->lokasi_tindak_lanjut)
                            <div class="rounded-lg border border-emerald-500/25 bg-[#191b28]/70 px-3 py-2.5">
                                <div class="text-emerald-300/80">Lokasi Pengambilan</div>
                                <div class="mt-0.5 font-semibold text-white">{{ $activeApplication->lokasi_tindak_lanjut }}</div>
                            </div>
                        @endif
                        @if ($activeApplication->pic_tindak_lanjut)
                            <div class="rounded-lg border border-emerald-500/25 bg-[#191b28]/70 px-3 py-2.5">
                                <div class="text-emerald-300/80">Kontak PIC</div>
                                <div class="mt-0.5 font-semibold text-white">{{ $activeApplication->pic_tindak_lanjut }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @elseif ($activeApplication && $activeApplication->hasil_interview === 'tidak_lulus')
        <div class="neo-card border-rose-500/40 bg-rose-950/30 p-4">
            <h2 class="text-sm font-bold text-rose-200">Hasil Interview: Belum Lulus</h2>
            <p class="mt-1 text-xs text-rose-200/80">{{ $activeApplication->catatan_hasil_interview ?: 'Terima kasih telah mengikuti proses interview. Anda dapat mengajukan kembali pada periode berikutnya.' }}</p>
        </div>
    @endif

    <!-- NEOSIAK-style Tabbed Main Schedule & Internship Activity Card -->
    <div class="neo-card overflow-hidden">
        <div class="border-b border-[#2e3248] px-5 pt-5">
            <h2 class="text-lg font-bold text-white">Jadwal &amp; Aktivitas Magang</h2>
            <p class="mt-0.5 text-xs text-slate-400">Tahun Akademik {{ now()->format('Y') }}/{{ now()->addYear()->format('Y') }} &middot; Pantau pengajuan, interview, penilaian kinerja, dan kalender</p>

            <!-- Horizontal Tabs (tab terakhir tersimpan otomatis) -->
            <div class="mt-4 flex gap-1 overflow-x-auto text-sm font-medium" role="tablist" aria-label="Jadwal dan aktivitas magang">
                <button type="button" data-dash-tab="pengajuan" role="tab" id="tab-pengajuan" aria-controls="panel-pengajuan" aria-selected="true"
                        class="dash-tab shrink-0 whitespace-nowrap border-b-2 border-[#7c3aed] px-3 pb-3 text-white transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7c3aed]">
                    Pengajuan
                    @if ($applications->isNotEmpty())
                        <span class="ml-1.5 rounded bg-[#7c3aed]/25 px-1.5 py-0.5 text-[10px] font-bold text-violet-300">{{ $applications->count() }}</span>
                    @endif
                </button>
                <button type="button" data-dash-tab="interview" role="tab" id="tab-interview" aria-controls="panel-interview" aria-selected="false" tabindex="-1"
                        class="dash-tab shrink-0 whitespace-nowrap border-b-2 border-transparent px-3 pb-3 text-slate-400 transition hover:text-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7c3aed]">
                    Jadwal Interview
                    @if ($upcomingInterview)
                        <span class="ml-1.5 rounded bg-emerald-500/20 px-1.5 py-0.5 text-[10px] font-bold text-emerald-300">{{ ($daysToInterview ?? null) === 0 ? 'Hari ini' : (($daysToInterview ?? null) === 1 ? 'Besok' : ($daysToInterview.' hari lagi')) }}</span>
                    @endif
                </button>
                <button type="button" data-dash-tab="penilaian" role="tab" id="tab-penilaian" aria-controls="panel-penilaian" aria-selected="false" tabindex="-1"
                        class="dash-tab shrink-0 whitespace-nowrap border-b-2 border-transparent px-3 pb-3 text-slate-400 transition hover:text-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7c3aed]">
                    Penilaian Kinerja
                </button>
                <button type="button" data-dash-tab="kalender" role="tab" id="tab-kalender" aria-controls="panel-kalender" aria-selected="false" tabindex="-1"
                        class="dash-tab shrink-0 whitespace-nowrap border-b-2 border-transparent px-3 pb-3 text-slate-400 transition hover:text-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7c3aed]">
                    Kalender Magang
                </button>
            </div>
        </div>

        <div class="p-5">
            <!-- Panel 1: Pengajuan -->
            <div data-dash-panel="pengajuan" role="tabpanel" id="panel-pengajuan" aria-labelledby="tab-pengajuan">
                @if ($applications->count() > 1)
                    <div class="mb-3 flex flex-wrap items-center gap-2">
                        <label class="sr-only" for="filter-pengajuan">Cari pengajuan</label>
                        <input id="filter-pengajuan" type="search" data-filter-for="tabel-pengajuan" placeholder="Cari nomor, tempat magang, posisi…" class="neo-input sm:max-w-xs" autocomplete="off">
                        <label class="sr-only" for="filter-status-pengajuan">Filter status</label>
                        <select id="filter-status-pengajuan" data-filter-status-for="tabel-pengajuan" class="neo-input sm:w-48">
                            <option value="">Semua status</option>
                            @foreach ($applications->pluck('status')->unique() as $st)
                                <option value="{{ $st }}">{{ \App\Models\InternshipApplication::statusOptions()[$st] ?? $st }}</option>
                            @endforeach
                        </select>
                        <span data-filter-count-for="tabel-pengajuan" class="text-xs text-slate-500" aria-live="polite"></span>
                    </div>
                @endif
                @if ($applications->isEmpty())
                    <div class="rounded-xl border border-dashed border-[#3a3f5c] bg-[#191b28] px-5 py-10 text-center">
                        <p class="text-sm font-semibold text-white">Belum ada pengajuan surat magang</p>
                        <p class="mt-1 text-xs text-slate-400">Mulai buat pengajuan dan unggah surat pengantar, proposal, CV, atau dokumen lainnya.</p>
                        <a href="{{ route('pengajuan.create') }}" class="neo-btn-primary mt-4">+ Buat Pengajuan Baru</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table id="tabel-pengajuan" class="min-w-full divide-y divide-[#2c3047] text-left text-sm">
                            <caption class="sr-only">Daftar pengajuan magang Anda</caption>
                            <thead class="text-xs font-semibold text-slate-400">
                                <tr>
                                    <th class="px-3 py-3">Nomor</th>
                                    <th class="px-3 py-3">Divisi / Tempat Magang</th>
                                    <th class="px-3 py-3">Periode</th>
                                    <th class="px-3 py-3">Dokumen</th>
                                    <th class="px-3 py-3">Berkas</th>
                                    <th class="px-3 py-3">Status</th>
                                    <th class="px-3 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#2a2d42]">
                                @foreach ($applications as $app)
                                    <tr data-filter-row data-status="{{ $app->status }} {{ $app->status_persetujuan_berkas }}" class="hover:bg-[#272a3e]/60">
                                        <td class="whitespace-nowrap px-3 py-3.5 font-mono text-xs font-semibold text-slate-200">{{ $app->nomor_pengajuan }}</td>
                                        <td class="px-3 py-3.5">
                                            <div class="font-semibold text-white">{{ $app->tempat_magang }}</div>
                                            <div class="text-xs text-slate-400">{{ $app->posisi_magang ?: $app->asal_instansi }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3.5 text-xs text-slate-300">
                                            {{ $app->tanggal_mulai->translatedFormat('d M Y') }} – {{ $app->tanggal_selesai->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3.5 text-xs text-slate-300">{{ $app->documents->count() }} file</td>
                                        <td class="whitespace-nowrap px-3 py-3.5">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $app->berkasBadgeClasses() }}">
                                                {{ $app->berkasStatusLabel() }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3.5">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $app->statusBadgeClasses() }}">
                                                {{ $app->statusLabel() }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3.5 text-right">
                                            <a href="{{ route('pengajuan.show', $app) }}" class="inline-flex rounded-lg bg-[#2555cc]/20 px-2.5 py-1.5 text-xs font-semibold text-[#7da2ff] ring-1 ring-inset ring-[#2555cc]/40 transition hover:bg-[#2555cc]/35 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7da2ff]">Detail &rarr;</a>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr data-filter-empty class="hidden"><td colspan="7" class="px-3 py-8 text-center text-sm text-slate-400">Tidak ada pengajuan yang cocok. Coba kata kunci atau status lain.</td></tr>
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Panel 2: Jadwal Interview -->
            <div data-dash-panel="interview" role="tabpanel" id="panel-interview" aria-labelledby="tab-interview" class="hidden">
                @if ($upcomingInterview)
                    <div class="rounded-xl border border-[#3c56a8] bg-[#1d2952] p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full bg-[#3468e8] px-2.5 py-0.5 text-[11px] font-bold uppercase text-white">{{ $upcomingInterview->metode }}</span>
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $upcomingInterview->statusBadgeClasses() }}">
                                {{ $upcomingInterview->statusLabel() }}
                            </span>
                        </div>
                        <div class="mt-3 text-lg font-bold text-white">{{ $upcomingInterview->tanggal_interview->translatedFormat('l, d F Y') }}</div>
                        <div class="text-sm font-semibold text-blue-200">
                            {{ substr((string) $upcomingInterview->waktu_mulai, 0, 5) }}
                            @if ($upcomingInterview->waktu_selesai) – {{ substr((string) $upcomingInterview->waktu_selesai, 0, 5) }} @endif WIB
                        </div>
                        <div class="mt-3 space-y-1.5 text-xs text-slate-200">
                            <div>
                                <span class="font-semibold text-white">{{ $upcomingInterview->metode === 'online' ? 'Link Meeting:' : 'Lokasi:' }}</span>
                                @if ($upcomingInterview->isUrl())
                                    <a href="{{ $upcomingInterview->lokasi_atau_link }}" target="_blank" rel="noopener" class="text-blue-300 underline">{{ $upcomingInterview->lokasi_atau_link }}</a>
                                @else
                                    {{ $upcomingInterview->lokasi_atau_link }}
                                @endif
                            </div>
                            @if ($upcomingInterview->pewawancara)
                                <div><span class="font-semibold text-white">Pewawancara:</span> {{ $upcomingInterview->pewawancara }}</div>
                            @endif
                            @if ($upcomingInterview->catatan)
                                <div class="mt-2 rounded-lg bg-[#131520]/60 p-3 text-slate-300">{{ $upcomingInterview->catatan }}</div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-[#3a3f5c] bg-[#191b28] px-5 py-10 text-center">
                        <p class="text-sm font-semibold text-white">Belum ada jadwal interview aktif</p>
                        <p class="mt-1 text-xs text-slate-400">Jadwal interview akan muncul setelah berkas Anda diverifikasi Admin / Bagian Administrasi.</p>
                    </div>
                @endif
            </div>

            <!-- Panel 3: Penilaian Kinerja Internship -->
            <div data-dash-panel="penilaian" role="tabpanel" id="panel-penilaian" aria-labelledby="tab-penilaian" class="hidden">
                @if ($evaluation)
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[#323650] bg-[#191b28] p-4">
                        <div>
                            <div class="text-xs text-slate-400">{{ $evaluation->periode_penilaian }}</div>
                            <div class="mt-0.5 flex items-baseline gap-2">
                                <span class="text-3xl font-extrabold text-white">{{ number_format($evaluation->nilai_akhir, 2) }}</span>
                                <span class="text-xs text-slate-400">/ 100</span>
                            </div>
                            <div class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $evaluation->statusBadgeClasses() }}">
                                {{ $evaluation->statusKelulusanLabel() }}
                            </div>
                        </div>
                        <div class="flex h-16 w-16 flex-col items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow">
                            <span class="text-2xl font-black leading-none">{{ $evaluation->predikat }}</span>
                            <span class="mt-0.5 text-[9px] font-semibold">{{ $evaluation->predikatDescription() }}</span>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach (\App\Models\InternshipEvaluation::aspekLabels() as $field => $label)
                            @php $score = (int) $evaluation->{$field}; @endphp
                            <div class="neo-tile p-3.5">
                                <div class="mb-1.5 flex justify-between text-xs">
                                    <span class="font-medium text-slate-300">{{ $label }}</span>
                                    <span class="font-bold text-white">{{ $score }}</span>
                                </div>
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-[#131520]">
                                    <div class="h-full rounded-full {{ $score >= 85 ? 'bg-emerald-400' : ($score >= 70 ? 'bg-[#4f7cff]' : 'bg-amber-400') }}" style="width: {{ min(100, max(0, $score)) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($evaluation->catatan_mentor)
                        <div class="mt-4 rounded-xl border border-[#323650] bg-[#191b28] p-3.5 text-xs text-slate-300">
                            <strong class="text-white">Catatan Mentor:</strong> {{ $evaluation->catatan_mentor }}
                        </div>
                    @endif
                @else
                    <div class="rounded-xl border border-dashed border-[#3a3f5c] bg-[#191b28] px-5 py-10 text-center">
                        <p class="text-sm font-semibold text-white">Penilaian kinerja belum diterbitkan</p>
                        <p class="mt-1 text-xs text-slate-400">Nilai akan muncul di sini setelah Admin/Mentor menginput evaluasi kinerja magang Anda.</p>
                    </div>
                @endif
            </div>

            <!-- Panel 4: Kalender Magang -->
            <div data-dash-panel="kalender" role="tabpanel" id="panel-kalender" aria-labelledby="tab-kalender" class="hidden">
                @include('partials.kalender-magang', ['id' => 'mhs-dash-cal', 'compact' => true, 'calendarData' => $calendarData])
            </div>
        </div>
    </div>

    <!-- Always-visible compact Penilaian Kinerja Internship Snapshot (below tabs) -->
    @if ($evaluation)
        <div class="neo-card p-5">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-white">Penilaian Kinerja Internship</h3>
                    <p class="text-xs text-slate-400">{{ $evaluation->periode_penilaian }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-bold text-emerald-300 ring-1 ring-inset ring-emerald-500/30">
                        {{ number_format($evaluation->nilai_akhir, 2) }} &middot; Predikat {{ $evaluation->predikat }}
                    </span>
                    <a href="{{ route('penilaian.index') }}" class="text-xs font-semibold text-[#7da2ff] hover:underline">Detail &rarr;</a>
                </div>
            </div>
            <div class="grid gap-3 sm:grid-cols-3">
                @foreach (\App\Models\InternshipEvaluation::aspekLabels() as $field => $label)
                    @php $score = (int) $evaluation->{$field}; @endphp
                    <div class="neo-tile p-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="truncate text-slate-300">{{ $label }}</span>
                            <span class="font-bold text-white">{{ $score }}</span>
                        </div>
                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#131520]">
                            <div class="h-full rounded-full {{ $score >= 85 ? 'bg-emerald-400' : ($score >= 70 ? 'bg-[#4f7cff]' : 'bg-amber-400') }}" style="width: {{ min(100, max(0, $score)) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="neo-card flex flex-wrap items-center justify-between gap-3 px-5 py-4">
            <div>
                <h3 class="text-sm font-bold text-white">Penilaian Kinerja Internship</h3>
                <p class="text-xs text-slate-400">Belum ada penilaian kinerja yang diterbitkan oleh mentor/admin.</p>
            </div>
            <a href="{{ route('penilaian.index') }}" class="text-xs font-semibold text-[#7da2ff] hover:underline">Lihat Halaman Penilaian &rarr;</a>
        </div>
    @endif
</div>

@push('scripts')
<script>
    (function () {
        const tabs = [...document.querySelectorAll('.dash-tab')];
        const KEY = 'surma-dash-tab';
        const valid = tabs.map(t => t.dataset.dashTab);

        function activate(name, focus = false) {
            if (!valid.includes(name)) name = 'pengajuan';
            tabs.forEach(b => {
                const active = b.dataset.dashTab === name;
                b.classList.toggle('border-[#7c3aed]', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('border-transparent', !active);
                b.classList.toggle('text-slate-400', !active);
                b.setAttribute('aria-selected', String(active));
                b.tabIndex = active ? 0 : -1;
                if (active && focus) b.focus();
            });
            document.querySelectorAll('[data-dash-panel]').forEach(panel => {
                panel.classList.toggle('hidden', panel.getAttribute('data-dash-panel') !== name);
            });
            try { localStorage.setItem(KEY, name); } catch (e) {}
            history.replaceState(null, '', '#tab=' + name);
        }

        tabs.forEach((btn, idx) => {
            btn.addEventListener('click', () => activate(btn.dataset.dashTab));
            btn.addEventListener('keydown', (e) => {
                if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
                e.preventDefault();
                const next = tabs[(idx + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length];
                activate(next.dataset.dashTab, true);
            });
        });

        const fromHash = new URLSearchParams(location.hash.replace(/^#/, '')).get('tab');
        let saved = null;
        try { saved = localStorage.getItem(KEY); } catch (e) {}
        // Prioritas: hash di URL > tab tersimpan > default. Interview terdekat tidak memaksa pindah.
        activate(fromHash || saved || 'pengajuan');
    })();
</script>
@endpush
@endsection
