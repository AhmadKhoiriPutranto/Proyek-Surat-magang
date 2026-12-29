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

            <!-- Horizontal Tabs (with purple 'Hari ini' badge like screenshot!) -->
            <div class="mt-4 flex flex-wrap gap-1 text-sm font-medium">
                <button type="button" data-dash-tab="pengajuan"
                        class="dash-tab border-b-2 border-[#7c3aed] px-3 pb-3 text-white transition">
                    Pengajuan
                    <span class="ml-1.5 rounded bg-[#7c3aed]/25 px-1.5 py-0.5 text-[10px] font-bold text-violet-300">Hari ini</span>
                </button>
                <button type="button" data-dash-tab="interview"
                        class="dash-tab border-b-2 border-transparent px-3 pb-3 text-slate-400 transition hover:text-slate-100">
                    Jadwal Interview
                </button>
                <button type="button" data-dash-tab="penilaian"
                        class="dash-tab border-b-2 border-transparent px-3 pb-3 text-slate-400 transition hover:text-slate-100">
                    Penilaian Kinerja
                </button>
                <button type="button" data-dash-tab="kalender"
                        class="dash-tab border-b-2 border-transparent px-3 pb-3 text-slate-400 transition hover:text-slate-100">
                    Kalender Magang
                </button>
            </div>
        </div>

        <div class="p-5">
            <!-- Panel 1: Pengajuan -->
            <div data-dash-panel="pengajuan">
                @if ($applications->isEmpty())
                    <div class="rounded-xl border border-dashed border-[#3a3f5c] bg-[#191b28] px-5 py-10 text-center">
                        <p class="text-sm font-semibold text-white">Belum ada pengajuan surat magang</p>
                        <p class="mt-1 text-xs text-slate-400">Mulai buat pengajuan dan unggah surat pengantar, proposal, CV, atau dokumen lainnya.</p>
                        <a href="{{ route('pengajuan.create') }}" class="neo-btn-primary mt-4">+ Buat Pengajuan Baru</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#2c3047] text-left text-sm">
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
                                    <tr class="hover:bg-[#272a3e]/60">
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
                                            <a href="{{ route('pengajuan.show', $app) }}" class="text-xs font-semibold text-[#7da2ff] hover:underline">Detail &rarr;</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Panel 2: Jadwal Interview -->
            <div data-dash-panel="interview" class="hidden">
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
            <div data-dash-panel="penilaian" class="hidden">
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
            <div data-dash-panel="kalender" class="hidden">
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
    document.querySelectorAll('.dash-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-dash-tab');
            document.querySelectorAll('.dash-tab').forEach(b => {
                b.classList.remove('border-[#7c3aed]', 'text-white');
                b.classList.add('border-transparent', 'text-slate-400');
            });
            btn.classList.add('border-[#7c3aed]', 'text-white');
            btn.classList.remove('border-transparent', 'text-slate-400');

            document.querySelectorAll('[data-dash-panel]').forEach(panel => {
                panel.classList.toggle('hidden', panel.getAttribute('data-dash-panel') !== target);
            });
        });
    });
</script>
@endpush
@endsection
