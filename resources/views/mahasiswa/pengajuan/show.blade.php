@extends('layouts.mahasiswa')

@section('title', 'Detail Pengajuan '.$application->nomor_pengajuan)
@section('header', 'Detail Pengajuan')

@section('content')
<div class="space-y-5">
    <!-- Top Summary Banner -->
    <div class="neo-card overflow-hidden">
        <div class="neo-banner px-6 py-5">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <a href="{{ route('pengajuan.index') }}" class="text-xs font-medium text-blue-100 hover:text-white">&larr; Kembali ke daftar pengajuan</a>
                    <h1 class="mt-1.5 text-xl font-bold text-white">{{ $application->tempat_magang }}</h1>
                    <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-blue-100">
                        <span class="font-mono font-bold text-white">{{ $application->nomor_pengajuan }}</span>
                        <span>&middot;</span>
                        <span>{{ $application->asal_instansi }}</span>
                        <span>&middot;</span>
                        <span>{{ $application->tanggal_mulai->translatedFormat('d M Y') }} – {{ $application->tanggal_selesai->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
                <div class="flex flex-col items-end gap-1.5">
                    <span class="inline-flex rounded-full bg-white/20 px-3 py-1 text-xs font-bold text-white backdrop-blur-xs">
                        {{ $application->statusLabel() }}
                    </span>
                    <span class="text-[11px] text-blue-100">Berkas: <strong class="text-white">{{ $application->berkasStatusLabel() }}</strong></span>
                </div>
            </div>
        </div>
        @if ($application->keperluan_surat)
            <div class="px-6 py-3.5 text-xs text-slate-300">
                <strong class="text-white">Keperluan:</strong> {{ $application->keperluan_surat }}
            </div>
        @endif
    </div>

    <!-- Follow-up / Graduation Banner -->
    @if ($application->hasil_interview === 'lulus')
        <div class="neo-card border-emerald-500/40 bg-emerald-950/30 p-5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-300">Lulus Tahap Interview</div>
            <h2 class="mt-1 text-lg font-bold text-white">{{ $application->info_tindak_lanjut_judul ?: 'Informasi Tindak Lanjut Magang' }}</h2>
            @if ($application->info_tindak_lanjut)
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-emerald-100/90">{{ $application->info_tindak_lanjut }}</p>
            @endif
            <div class="mt-4 grid gap-3 text-xs sm:grid-cols-3">
                @if ($application->tanggal_tindak_lanjut)
                    <div class="rounded-lg border border-emerald-500/25 bg-[#191b28]/80 p-3">
                        <div class="text-emerald-300/80">Tanggal / Jam</div>
                        <div class="mt-0.5 font-semibold text-white">{{ $application->tanggal_tindak_lanjut->translatedFormat('d F Y, H:i') }} WIB</div>
                    </div>
                @endif
                @if ($application->lokasi_tindak_lanjut)
                    <div class="rounded-lg border border-emerald-500/25 bg-[#191b28]/80 p-3">
                        <div class="text-emerald-300/80">Lokasi</div>
                        <div class="mt-0.5 font-semibold text-white">{{ $application->lokasi_tindak_lanjut }}</div>
                    </div>
                @endif
                @if ($application->pic_tindak_lanjut)
                    <div class="rounded-lg border border-emerald-500/25 bg-[#191b28]/80 p-3">
                        <div class="text-emerald-300/80">PIC / Kontak</div>
                        <div class="mt-0.5 font-semibold text-white">{{ $application->pic_tindak_lanjut }}</div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Documents Section -->
    <div class="neo-card p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-white">Dokumen &amp; Status Persetujuan ({{ $application->documents->count() }} file)</h2>
                @if ($application->catatan_berkas)
                    <p class="mt-0.5 text-xs text-slate-400"><strong class="text-slate-200">Catatan Admin:</strong> {{ $application->catatan_berkas }}</p>
                @endif
            </div>
            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $application->berkasBadgeClasses() }}">
                Struktur Berkas: {{ $application->berkasStatusLabel() }}
            </span>
        </div>

        <div class="space-y-3">
            @forelse ($application->documents as $doc)
                <div class="neo-tile flex flex-col justify-between gap-3 p-4 sm:flex-row sm:items-center">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-semibold text-white">{{ $doc->nama_dokumen }}</span>
                            <span class="rounded bg-[#191b28] px-2 py-0.5 text-[11px] font-medium text-slate-300">{{ $doc->jenisLabel() }}</span>
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $doc->statusBadgeClasses() }}">
                                {{ $doc->statusLabel() }}
                            </span>
                        </div>
                        <div class="mt-1 text-xs text-slate-400">
                            {{ $doc->original_name }} &middot; {{ $doc->formattedSize() }}
                            @if ($doc->reviewer) &middot; Direview oleh {{ $doc->reviewer->name }} @endif
                        </div>
                        @if ($doc->catatan_admin)
                            <div class="mt-2 rounded-lg border border-amber-500/25 bg-amber-500/10 px-3 py-1.5 text-xs text-amber-200">
                                <strong>Catatan Reviewer:</strong> {{ $doc->catatan_admin }}
                            </div>
                        @endif
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ route('dokumen.download', $doc) }}" class="neo-btn-ghost px-3 py-1.5 text-xs">Unduh</a>
                        @if ($doc->status !== 'disetujui')
                            <form action="{{ route('dokumen.destroy', $doc) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-500/30 bg-rose-500/15 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/25">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-400">Belum ada dokumen diunggah.</p>
            @endforelse
        </div>

        <!-- Upload Additional Documents -->
        <div class="mt-6 border-t border-[#2e3248] pt-5">
            <h3 class="text-sm font-bold text-white">Tambah Dokumen Tambahan / Revisi</h3>
            <p class="mb-3 mt-0.5 text-xs leading-relaxed text-slate-300">
                Anda bisa tambahkan Surat pengantar Dari kampus/SMK/SMA, Surat persetujuan magang, MoA Dari instansi anda dengan file maksimal 5 Mb Dan dalam tipe PDF, Docx, PNG, SVG.
            </p>

            <form action="{{ route('pengajuan.dokumen.store', $application) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="grid items-end gap-3.5 rounded-xl border border-dashed border-[#3b4060] bg-[#191b28] p-4 sm:grid-cols-12">
                    <div class="sm:col-span-4">
                        <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Jenis Dokumen</label>
                        <select name="documents[0][jenis_dokumen]" required class="neo-input py-2 text-xs">
                            @foreach ($jenisOptions as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-4">
                        <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Nama Dokumen</label>
                        <input type="text" name="documents[0][nama_dokumen]" required placeholder="Contoh: MoA dari Instansi" class="neo-input py-2 text-xs">
                    </div>
                    <div class="sm:col-span-4">
                        <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">File (maks. 5 MB)</label>
                        <input type="file" name="documents[0][file]" accept=".pdf,.docx,.png,.svg,.doc,.jpg,.jpeg" required
                               class="w-full text-xs text-slate-400 file:mr-2 file:rounded-lg file:border-0 file:bg-[#2753c7] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#3468e8]">
                    </div>
                </div>
                <button type="submit" class="neo-btn-primary text-xs">Unggah Dokumen Tambahan</button>
            </form>
        </div>
    </div>

    <!-- Interviews & Timeline -->
    <div class="grid gap-5 lg:grid-cols-2">
        <div class="neo-card p-6">
            <h2 class="mb-4 text-base font-bold text-white">Jadwal &amp; Hasil Interview</h2>
            @forelse ($application->interviews as $iv)
                <div class="neo-tile mb-3 p-4 last:mb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-full bg-[#2753c7]/30 px-2.5 py-0.5 text-[10px] font-bold uppercase text-[#93b4ff]">{{ $iv->metode }}</span>
                        <div class="flex gap-1.5">
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $iv->statusBadgeClasses() }}">{{ $iv->statusLabel() }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $iv->hasilBadgeClasses() }}">{{ $iv->hasilLabel() }}</span>
                        </div>
                    </div>
                    <div class="mt-2 font-bold text-white">{{ $iv->tanggal_interview->translatedFormat('l, d F Y') }}</div>
                    <div class="text-xs font-semibold text-[#7da2ff]">{{ substr((string) $iv->waktu_mulai, 0, 5) }} @if ($iv->waktu_selesai) – {{ substr((string) $iv->waktu_selesai, 0, 5) }} @endif WIB</div>
                    <div class="mt-2 text-xs text-slate-300">
                        <strong class="text-white">Lokasi/Link:</strong>
                        @if ($iv->isUrl())
                            <a href="{{ $iv->lokasi_atau_link }}" target="_blank" rel="noopener" class="text-[#7da2ff] underline">{{ $iv->lokasi_atau_link }}</a>
                        @else
                            {{ $iv->lokasi_atau_link }}
                        @endif
                    </div>
                    @if ($iv->pewawancara)
                        <div class="mt-1 text-xs text-slate-300"><strong class="text-white">Pewawancara:</strong> {{ $iv->pewawancara }}</div>
                    @endif
                    @if ($iv->catatan_hasil)
                        <div class="mt-2 rounded-lg bg-[#191b28] p-2.5 text-xs text-slate-200"><strong>Catatan Hasil:</strong> {{ $iv->catatan_hasil }}</div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-400">Belum ada jadwal interview yang ditetapkan.</p>
            @endforelse
        </div>

        <div class="neo-card p-6">
            <h2 class="mb-4 text-base font-bold text-white">Riwayat Proses &amp; Persetujuan</h2>
            <ol class="relative space-y-4 border-l border-[#343852] pl-5">
                @forelse ($application->logs as $log)
                    <li class="relative">
                        <span class="absolute -left-[25px] top-1 h-2.5 w-2.5 rounded-full bg-[#7c3aed] ring-4 ring-[#212334]"></span>
                        <div class="text-xs font-bold text-white">{{ $log->judul }}</div>
                        @if ($log->keterangan)
                            <div class="mt-0.5 text-xs text-slate-300">{{ $log->keterangan }}</div>
                        @endif
                        <div class="mt-1 text-[11px] text-slate-500">
                            {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                            @if ($log->user) &middot; {{ $log->user->name }} @endif
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-slate-400">Belum ada riwayat aktivitas.</li>
                @endforelse
            </ol>
        </div>
    </div>
</div>
@endsection
