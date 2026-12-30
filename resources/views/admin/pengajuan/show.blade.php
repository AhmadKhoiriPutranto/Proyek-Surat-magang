@extends('layouts.admin')

@section('title', 'Kelola Pengajuan '.$application->nomor_pengajuan)
@section('header', 'Struktur Persetujuan & Keputusan Mahasiswa')

@section('content')
<div class="space-y-6">
    <!-- Header Info -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('admin.pengajuan.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">&larr; Kembali ke daftar pengajuan</a>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $application->nama_lengkap }}</h2>
                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600">
                    <span class="font-mono font-bold text-slate-800">{{ $application->nomor_pengajuan }}</span>
                    <span>&middot;</span>
                    <span>{{ $application->asal_instansi }} {{ $application->jurusan ? '('.$application->jurusan.')' : '' }}</span>
                    <span>&middot;</span>
                    <span>NIM/NIS: {{ $application->nim ?: '-' }}</span>
                    <span>&middot;</span>
                    <span>HP: {{ $application->no_hp ?: '-' }}</span>
                </div>
                <div class="mt-2 flex flex-wrap gap-2 text-xs">
                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-medium text-slate-700">Divisi: <strong>{{ $application->tempat_magang }}</strong></span>
                    @if ($application->posisi_magang)
                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-medium text-slate-700">Posisi: <strong>{{ $application->posisi_magang }}</strong></span>
                    @endif
                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-medium text-slate-700">Periode: <strong>{{ $application->tanggal_mulai->translatedFormat('d M Y') }} – {{ $application->tanggal_selesai->translatedFormat('d M Y') }}</strong></span>
                </div>
            </div>

            <div class="flex flex-col items-end gap-2">
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $application->statusBadgeClasses() }}">
                    {{ $application->statusLabel() }}
                </span>
                <form action="{{ route('admin.pengajuan.status', $application) }}" method="POST" class="flex items-center gap-1.5">
                    @csrf
                    <select name="status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs">
                        @foreach ($statusOptions as $key => $label)
                            <option value="{{ $key }}" @selected($application->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-slate-800 px-2.5 py-1 text-xs font-semibold text-white hover:bg-slate-700">Ubah</button>
                </form>
                <a href="{{ route('admin.penilaian.edit', $application) }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    {{ $application->evaluation ? 'Edit Penilaian Kinerja ('.$application->evaluation->predikat.')' : '+ Input Penilaian Kinerja' }} &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Step 1: Struktur Persetujuan File Mahasiswa -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 1 — Backend Administrasi</div>
                <h3 class="text-lg font-bold text-slate-900">Struktur Persetujuan File Mahasiswa ({{ $application->documents->count() }} dokumen)</h3>
                <p class="text-xs text-slate-500">Periksa dan setujui/minta revisi per dokumen, lalu tetapkan keputusan akhir struktur berkas mahasiswa.</p>
            </div>
            <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $application->berkasBadgeClasses() }}">
                Berkas Keseluruhan: {{ $application->berkasStatusLabel() }}
            </span>
        </div>

        <div class="space-y-4">
            @forelse ($application->documents as $doc)
                <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $doc->nama_dokumen }}</span>
                                <span class="rounded-md bg-white px-2 py-0.5 text-[11px] font-medium text-slate-600 ring-1 ring-slate-200">{{ $doc->jenisLabel() }}</span>
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $doc->statusBadgeClasses() }}">
                                    {{ $doc->statusLabel() }}
                                </span>
                            </div>
                            <div class="mt-1 text-xs text-slate-500">
                                {{ $doc->original_name }} &middot; {{ $doc->formattedSize() }}
                                @if ($doc->reviewer)
                                    &middot; Direview oleh <strong>{{ $doc->reviewer->name }}</strong> ({{ $doc->reviewed_at?->translatedFormat('d M Y H:i') }})
                                @endif
                            </div>
                        </div>
                        <button type="button"
                                onclick="window.openDocPreview(this)"
                                data-title="{{ $doc->nama_dokumen }}"
                                data-filename="{{ $doc->original_name }}"
                                data-size="{{ $doc->formattedSize() }}"
                                data-preview-url="{{ route('dokumen.preview', $doc) }}"
                                data-download-url="{{ route('dokumen.download', $doc) }}"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-[#206bc4] bg-[#206bc4] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#1a569d]">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            Lihat Dokumen
                        </button>
                    </div>

                    <form action="{{ route('admin.dokumen.review', $doc) }}" method="POST" class="mt-3 grid items-center gap-2 sm:grid-cols-12">
                        @csrf
                        <div class="sm:col-span-3">
                            <select name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium">
                                <option value="menunggu" @selected($doc->status === 'menunggu')>Menunggu Review</option>
                                <option value="disetujui" @selected($doc->status === 'disetujui')>Disetujui</option>
                                <option value="revisi" @selected($doc->status === 'revisi')>Perlu Revisi</option>
                                <option value="ditolak" @selected($doc->status === 'ditolak')>Ditolak</option>
                            </select>
                        </div>
                        <div class="sm:col-span-7">
                            <input type="text" name="catatan_admin" value="{{ $doc->catatan_admin }}" placeholder="Catatan reviewer untuk mahasiswa (opsional)"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="w-full rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">
                                Simpan Review
                            </button>
                        </div>
                    </form>
                </div>
            @empty
                <p class="text-sm text-slate-500">Mahasiswa belum mengunggah dokumen.</p>
            @endforelse
        </div>

        <!-- Overall File Structure Approval -->
        <form action="{{ route('admin.pengajuan.persetujuan', $application) }}" method="POST" class="mt-6 rounded-xl border border-teal-200 bg-teal-50/60 p-5">
            @csrf
            <h4 class="text-sm font-bold text-teal-950">Keputusan Persetujuan Struktur Berkas Keseluruhan</h4>
            <div class="mt-3 grid gap-3 sm:grid-cols-12">
                <div class="sm:col-span-4">
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Status Berkas</label>
                    <select name="status_persetujuan_berkas" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium">
                        <option value="menunggu" @selected($application->status_persetujuan_berkas === 'menunggu')>Menunggu Review</option>
                        <option value="disetujui" @selected($application->status_persetujuan_berkas === 'disetujui')>Disetujui (Siap Interview)</option>
                        <option value="revisi" @selected($application->status_persetujuan_berkas === 'revisi')>Perlu Revisi Berkas</option>
                        <option value="ditolak" @selected($application->status_persetujuan_berkas === 'ditolak')>Ditolak</option>
                    </select>
                </div>
                <div class="sm:col-span-8">
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Catatan Persetujuan Berkas</label>
                    <input type="text" name="catatan_berkas" value="{{ $application->catatan_berkas }}" placeholder="Contoh: Semua dokumen lengkap dan valid, dilanjutkan tahap interview."
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                </div>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                <label class="flex items-center gap-2 text-xs font-medium text-teal-900">
                    <input type="checkbox" name="approve_all_documents" value="1" class="h-4 w-4 rounded border-teal-400 text-teal-600">
                    Sekaligus tandai semua dokumen di atas sebagai <strong>Disetujui</strong>
                </label>
                <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2 text-xs font-bold text-white shadow-xs hover:bg-teal-700">
                    Simpan Persetujuan Berkas
                </button>
            </div>
        </form>
    </div>

    <!-- Step 2 & 3 Grid: Penjadwalan Interview & Keputusan Lulus + Info Tindak Lanjut -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Penjadwalan Interview -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="mb-4 border-b border-slate-100 pb-3">
                <div class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Tahap 2 — Penjadwalan</div>
                <h3 class="text-lg font-bold text-slate-900">Penjadwalan Interview Mahasiswa</h3>
                <p class="text-xs text-slate-500">Atur atau perbarui jadwal interview online / offline sebelum magang.</p>
            </div>

            <form action="{{ route('admin.pengajuan.interview', $application) }}" method="POST" class="space-y-3.5">
                @csrf
                @if ($latestInterview)
                    <input type="hidden" name="interview_id" value="{{ $latestInterview->id }}">
                @endif
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Tanggal Interview *</label>
                        <input type="date" name="tanggal_interview" value="{{ old('tanggal_interview', $latestInterview?->tanggal_interview?->format('Y-m-d')) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Metode *</label>
                        <select name="metode" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="offline" @selected(($latestInterview?->metode ?? 'offline') === 'offline')>Offline (Tatap Muka)</option>
                            <option value="online" @selected($latestInterview?->metode === 'online')>Online (Video Call)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Waktu Mulai *</label>
                        <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', $latestInterview ? substr((string) $latestInterview->waktu_mulai, 0, 5) : '09:00') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Waktu Selesai</label>
                        <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', $latestInterview?->waktu_selesai ? substr((string) $latestInterview->waktu_selesai, 0, 5) : '10:00') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Lokasi Ruang / Link Meeting *</label>
                    <input type="text" name="lokasi_atau_link" value="{{ old('lokasi_atau_link', $latestInterview?->lokasi_atau_link) }}" required
                           placeholder="Ruang Rapat Lt. 3 atau https://meet.google.com/..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Pewawancara</label>
                        <input type="text" name="pewawancara" value="{{ old('pewawancara', $latestInterview?->pewawancara) }}" placeholder="Nama HR / Kepala Divisi"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Status Jadwal</label>
                        <select name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="terjadwal" @selected(($latestInterview?->status ?? 'terjadwal') === 'terjadwal')>Terjadwal</option>
                            <option value="dijadwalkan_ulang" @selected($latestInterview?->status === 'dijadwalkan_ulang')>Dijadwalkan Ulang</option>
                            <option value="selesai" @selected($latestInterview?->status === 'selesai')>Selesai</option>
                            <option value="dibatalkan" @selected($latestInterview?->status === 'dibatalkan')>Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Catatan / Persiapan Interview</label>
                    <textarea name="catatan" rows="2" placeholder="Contoh: Harap hadir 15 menit lebih awal membawa KTM asli."
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('catatan', $latestInterview?->catatan) }}</textarea>
                </div>
                <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                    {{ $latestInterview ? 'Perbarui Jadwal Interview' : 'Simpan & Kirim Jadwal Interview' }}
                </button>
            </form>
        </div>

        <!-- Keputusan Lulus Interview & Info Tindak Lanjut -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Tahap 3 — Keputusan Akhir</div>
                    <h3 class="text-lg font-bold text-slate-900">Status Lulus &amp; Info Selanjutnya</h3>
                    <p class="text-xs text-slate-500">Pengumuman ini langsung tampil di dashboard mahasiswa.</p>
                </div>
                <button type="button" onclick="applyCardTemplate()"
                        class="rounded-lg bg-emerald-50 px-2.5 py-1.5 text-[11px] font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/20 hover:bg-emerald-100">
                    Isi Template: Kartu Nama
                </button>
            </div>

            <form action="{{ route('admin.pengajuan.keputusan', $application) }}" method="POST" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Hasil Interview *</label>
                        <select id="hasil_interview" name="hasil_interview" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold">
                            <option value="menunggu" @selected($application->hasil_interview === 'menunggu')>Menunggu Hasil</option>
                            <option value="lulus" @selected($application->hasil_interview === 'lulus')>LULUS Interview</option>
                            <option value="tidak_lulus" @selected($application->hasil_interview === 'tidak_lulus')>Tidak Lulus</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Status Pengajuan</label>
                        <select id="status_aplikasi" name="status_aplikasi" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="interview_terjadwal" @selected($application->status === 'interview_terjadwal')>Interview Terjadwal</option>
                            <option value="lulus_interview" @selected($application->status === 'lulus_interview')>Lulus Interview</option>
                            <option value="magang_aktif" @selected($application->status === 'magang_aktif')>Magang Aktif</option>
                            <option value="selesai" @selected($application->status === 'selesai')>Magang Selesai</option>
                            <option value="tidak_lulus" @selected($application->status === 'tidak_lulus')>Tidak Lulus</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Catatan Evaluasi Interview</label>
                    <input type="text" name="catatan_hasil_interview" value="{{ old('catatan_hasil_interview', $application->catatan_hasil_interview) }}"
                           placeholder="Ringkasan penilaian interview..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Judul Info Tindak Lanjut</label>
                    <input id="info_tindak_lanjut_judul" type="text" name="info_tindak_lanjut_judul"
                           value="{{ old('info_tindak_lanjut_judul', $application->info_tindak_lanjut_judul) }}"
                           placeholder="Misal: Pengambilan Kartu Nama / ID Card Magang"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Isi Informasi Selanjutnya (Ditampilkan ke Mahasiswa)</label>
                    <textarea id="info_tindak_lanjut" name="info_tindak_lanjut" rows="3"
                              placeholder="Tuliskan instruksi lengkap untuk mahasiswa yang lulus (misal: jadwal pengambilan kartu nama, berkas yang dibawa, dsb.)"
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('info_tindak_lanjut', $application->info_tindak_lanjut) }}</textarea>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Tanggal &amp; Jam Tindak Lanjut</label>
                        <input type="datetime-local" name="tanggal_tindak_lanjut"
                               value="{{ old('tanggal_tindak_lanjut', $application->tanggal_tindak_lanjut?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">PIC / Kontak</label>
                        <input id="pic_tindak_lanjut" type="text" name="pic_tindak_lanjut"
                               value="{{ old('pic_tindak_lanjut', $application->pic_tindak_lanjut) }}"
                               placeholder="Nama & No. HP Admin"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Lokasi Pengambilan / Onboarding</label>
                    <input id="lokasi_tindak_lanjut" type="text" name="lokasi_tindak_lanjut"
                           value="{{ old('lokasi_tindak_lanjut', $application->lokasi_tindak_lanjut) }}"
                           placeholder="Gedung Utama Lantai 2 — Bagian Administrasi"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">
                    Simpan Keputusan &amp; Umumkan ke Mahasiswa
                </button>
            </form>
        </div>
    </div>

    <!-- Audit Log -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h3 class="mb-4 text-base font-bold text-slate-900">Riwayat Log Persetujuan &amp; Aktivitas</h3>
        <ol class="relative space-y-3.5 border-l border-slate-200 pl-5">
            @forelse ($application->logs as $log)
                <li class="relative">
                    <span class="absolute -left-[25px] top-1 h-2.5 w-2.5 rounded-full bg-teal-500 ring-4 ring-white"></span>
                    <div class="text-xs font-bold text-slate-900">{{ $log->judul }}</div>
                    @if ($log->keterangan)
                        <div class="mt-0.5 text-xs text-slate-600">{{ $log->keterangan }}</div>
                    @endif
                    <div class="mt-0.5 text-[11px] text-slate-400">
                        {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                        @if ($log->user) &middot; {{ $log->user->name }} ({{ $log->user->roleLabel() }}) @endif
                    </div>
                </li>
            @empty
                <li class="text-sm text-slate-500">Belum ada aktivitas.</li>
            @endforelse
        </ol>
    </div>
</div>

@include('partials.document-preview-modal')

@push('scripts')
<script>
    function applyCardTemplate() {
        document.getElementById('hasil_interview').value = 'lulus';
        document.getElementById('status_aplikasi').value = 'lulus_interview';
        document.getElementById('info_tindak_lanjut_judul').value = 'Pengambilan Kartu Nama / ID Card Magang';
        document.getElementById('info_tindak_lanjut').value = "Selamat! Anda dinyatakan LULUS tahap interview.\n\nTahap selanjutnya adalah pengambilan Kartu Nama / ID Card Magang serta pengarahan awal (onboarding). Harap membawa KTM/Kartu Pelajar asli dan pas foto ukuran 3x4 (1 lembar, latar biru).";
        if (!document.getElementById('lokasi_tindak_lanjut').value) {
            document.getElementById('lokasi_tindak_lanjut').value = 'Gedung Utama Lantai 2 — Bagian Administrasi & SDM';
        }
        if (!document.getElementById('pic_tindak_lanjut').value) {
            document.getElementById('pic_tindak_lanjut').value = 'Bagian Administrasi';
        }
    }
</script>
@endpush
@endsection
