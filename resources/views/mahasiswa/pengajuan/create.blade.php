@extends('layouts.mahasiswa')

@section('title', 'Buat Pengajuan Magang')
@section('header', 'Ajukan Surat Baru')

@section('content')
<div class="mx-auto max-w-4xl">
    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <!-- Step 1: Data Pemohon -->
        <div class="neo-card overflow-hidden">
            <div class="flex items-center gap-3 border-b border-[#2e3248] px-6 py-4">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#2753c7] text-xs font-bold text-white">01</span>
                <div>
                    <h1 class="text-base font-bold text-white">Data Mahasiswa &amp; Rencana Magang</h1>
                    <p class="text-xs text-slate-400">Pastikan seluruh data sesuai dengan identitas dan surat pengantar resmi.</p>
                </div>
            </div>

            <div class="grid gap-4 p-6 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-300">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->name) }}" required class="neo-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-300">NIM / NIS</label>
                    <input type="text" name="nim" value="{{ old('nim', $user->nim) }}" class="neo-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-300">Asal Sekolah / Universitas *</label>
                    <input type="text" name="asal_instansi" value="{{ old('asal_instansi', $user->asal_instansi) }}" required class="neo-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-300">Jurusan / Program Studi</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan', $user->jurusan) }}" class="neo-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-300">No. WhatsApp / HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="neo-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-300">Divisi / Tempat Magang Tujuan *</label>
                    <input type="text" name="tempat_magang" value="{{ old('tempat_magang') }}" required placeholder="Contoh: Divisi Teknologi Informasi" class="neo-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-300">Posisi yang Diminati</label>
                    <input type="text" name="posisi_magang" value="{{ old('posisi_magang') }}" placeholder="Contoh: Web Developer Intern" class="neo-input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">Tanggal Mulai *</label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required class="neo-input">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">Tanggal Selesai *</label>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required class="neo-input">
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold text-slate-300">Keperluan / Catatan Tambahan</label>
                    <textarea name="keperluan_surat" rows="3" placeholder="Tuliskan keperluan surat magang, tujuan akademik, atau catatan khusus lainnya..." class="neo-input">{{ old('keperluan_surat') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Step 2: Professional Multi-Document Uploader -->
        <div class="neo-card overflow-hidden">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#2e3248] px-6 py-4">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#7c3aed] text-xs font-bold text-white">02</span>
                    <div>
                        <h2 class="text-base font-bold text-white">Dokumen Persyaratan Magang</h2>
                        <p class="mt-1 max-w-2xl text-xs leading-relaxed text-slate-300">
                            Anda bisa tambahkan Surat pengantar Dari kampus/SMK/SMA, Surat persetujuan magang, MoA Dari instansi anda dengan file maksimal 5 Mb Dan dalam tipe PDF, Docx, PNG, SVG.
                        </p>
                        <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-[10px] font-bold uppercase tracking-wide">
                            <span class="rounded-md border border-rose-500/30 bg-rose-500/15 px-2 py-0.5 text-rose-300">PDF</span>
                            <span class="rounded-md border border-blue-500/30 bg-blue-500/15 px-2 py-0.5 text-blue-300">DOCX</span>
                            <span class="rounded-md border border-emerald-500/30 bg-emerald-500/15 px-2 py-0.5 text-emerald-300">PNG</span>
                            <span class="rounded-md border border-violet-500/30 bg-violet-500/15 px-2 py-0.5 text-violet-300">SVG</span>
                            <span class="rounded-md border border-[#3a3f5c] bg-[#191b28] px-2 py-0.5 text-slate-300">Maks. 5 MB / File</span>
                        </div>
                    </div>
                </div>

                <button type="button" onclick="addDocRow()" class="neo-btn-purple shrink-0 py-2 text-xs">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Dokumen
                </button>
            </div>

            <div class="p-6">
                <div id="doc-rows" class="space-y-3.5">
                    @php
                        $defaultDocs = [
                            ['surat_pengantar', 'Surat Pengantar dari Kampus/SMK/SMA'],
                            ['surat_persetujuan_magang', 'Surat Persetujuan Magang'],
                            ['moa', 'MoA dari Instansi'],
                        ];
                    @endphp

                    @foreach ($defaultDocs as $idx => $default)
                        <div class="doc-row rounded-xl border border-[#323650] bg-[#191b28] p-4 transition hover:border-[#464d73]">
                            <div class="mb-3 flex items-center justify-between gap-2 border-b border-[#2a2d42] pb-2.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="doc-num inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#2753c7]/25 font-mono text-[11px] font-bold text-[#93b4ff]">
                                        {{ sprintf('%02d', $idx + 1) }}
                                    </span>
                                    <span class="text-xs font-semibold text-white">Lampiran Dokumen</span>
                                </div>
                                <button type="button" onclick="removeDocRow(this)"
                                        class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-[11px] font-medium text-slate-400 transition hover:bg-rose-500/15 hover:text-rose-300"
                                        title="Hapus dokumen">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                    Hapus
                                </button>
                            </div>

                            <div class="grid gap-3.5 md:grid-cols-12">
                                <div class="md:col-span-4">
                                    <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Jenis Dokumen *</label>
                                    <select name="documents[{{ $idx }}][jenis_dokumen]" required class="neo-input py-2 text-xs">
                                        @foreach ($jenisOptions as $val => $label)
                                            <option value="{{ $val }}" @selected($val === $default[0])>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="md:col-span-4">
                                    <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Judul / Nama Dokumen *</label>
                                    <input type="text" name="documents[{{ $idx }}][nama_dokumen]" value="{{ $default[1] }}" required class="neo-input py-2 text-xs">
                                </div>

                                <div class="md:col-span-4">
                                    <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Berkas File *</label>
                                    <label class="doc-dropzone flex cursor-pointer items-center gap-2.5 rounded-lg border border-dashed border-[#464d73] bg-[#212334] px-3 py-2 text-xs transition hover:border-[#4f7cff]">
                                        <span class="doc-dz-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-[#2753c7]/20 text-[#93b4ff]">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="doc-dz-name block truncate font-semibold text-slate-200">Pilih file...</span>
                                            <span class="doc-dz-meta block truncate text-[10px] text-slate-400">PDF, DOCX, PNG, SVG (maks. 5 MB)</span>
                                        </span>
                                        <input type="file" name="documents[{{ $idx }}][file]" accept=".pdf,.docx,.png,.svg,.doc,.jpg,.jpeg" required
                                               class="sr-only" onchange="handleDocFileChange(this)">
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Summary Footer -->
                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#2e3248] bg-[#191b28] px-4 py-3 text-xs">
                    <div class="text-slate-300">
                        Total lampiran siap diunggah: <span id="doc-count" class="font-bold text-white">3</span> dokumen.
                        <span class="hidden text-slate-400 sm:inline">Anda tetap dapat menambah dokumen susulan setelah pengajuan dikirim.</span>
                    </div>
                    <button type="button" onclick="addDocRow()" class="font-semibold text-[#7da2ff] hover:underline">
                        + Tambah baris lainnya
                    </button>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('pengajuan.index') }}" class="neo-btn-ghost">Batal</a>
            <button type="submit" class="neo-btn-primary px-6 py-2.5 text-sm">Kirim Pengajuan Magang</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let docIndex = 3;
    const jenisOptionsHtml = `@foreach ($jenisOptions as $val => $label)<option value="{{ $val }}">{{ $label }}</option>@endforeach`;

    function formatBytes(bytes) {
        if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
        if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return bytes + ' B';
    }

    function handleDocFileChange(input) {
        const zone = input.closest('.doc-dropzone');
        const nameEl = zone.querySelector('.doc-dz-name');
        const metaEl = zone.querySelector('.doc-dz-meta');
        const iconEl = zone.querySelector('.doc-dz-icon');

        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file "' + file.name + '" melebihi batas maksimal 5 MB.');
                input.value = '';
                nameEl.textContent = 'Pilih file...';
                metaEl.textContent = 'PDF, DOCX, PNG, SVG (maks. 5 MB)';
                zone.classList.remove('border-emerald-500/60', 'bg-emerald-500/10');
                return;
            }
            nameEl.textContent = file.name;
            metaEl.textContent = formatBytes(file.size) + ' · Siap diunggah';
            zone.classList.add('border-emerald-500/60', 'bg-emerald-500/10');
            iconEl.classList.remove('bg-[#2753c7]/20', 'text-[#93b4ff]');
            iconEl.classList.add('bg-emerald-500/20', 'text-emerald-300');
        } else {
            nameEl.textContent = 'Pilih file...';
            metaEl.textContent = 'PDF, DOCX, PNG, SVG (maks. 5 MB)';
            zone.classList.remove('border-emerald-500/60', 'bg-emerald-500/10');
            iconEl.classList.add('bg-[#2753c7]/20', 'text-[#93b4ff]');
            iconEl.classList.remove('bg-emerald-500/20', 'text-emerald-300');
        }
    }

    function renumberDocs() {
        const rows = document.querySelectorAll('.doc-row');
        rows.forEach((row, i) => {
            const numEl = row.querySelector('.doc-num');
            if (numEl) numEl.textContent = String(i + 1).padStart(2, '0');
        });
        document.getElementById('doc-count').textContent = rows.length;
    }

    function addDocRow() {
        const container = document.getElementById('doc-rows');
        const idx = docIndex++;
        const row = document.createElement('div');
        row.className = 'doc-row rounded-xl border border-[#323650] bg-[#191b28] p-4 transition hover:border-[#464d73]';
        row.innerHTML = `
            <div class="mb-3 flex items-center justify-between gap-2 border-b border-[#2a2d42] pb-2.5">
                <div class="flex items-center gap-2.5">
                    <span class="doc-num inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#2753c7]/25 font-mono text-[11px] font-bold text-[#93b4ff]">00</span>
                    <span class="text-xs font-semibold text-white">Lampiran Dokumen</span>
                </div>
                <button type="button" onclick="removeDocRow(this)"
                        class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-[11px] font-medium text-slate-400 transition hover:bg-rose-500/15 hover:text-rose-300"
                        title="Hapus dokumen">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    Hapus
                </button>
            </div>
            <div class="grid gap-3.5 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Jenis Dokumen *</label>
                    <select name="documents[${idx}][jenis_dokumen]" required class="neo-input py-2 text-xs">
                        ${jenisOptionsHtml}
                    </select>
                </div>
                <div class="md:col-span-4">
                    <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Judul / Nama Dokumen *</label>
                    <input type="text" name="documents[${idx}][nama_dokumen]" required placeholder="Contoh: Proposal / MoA / Transkrip" class="neo-input py-2 text-xs">
                </div>
                <div class="md:col-span-4">
                    <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Berkas File *</label>
                    <label class="doc-dropzone flex cursor-pointer items-center gap-2.5 rounded-lg border border-dashed border-[#464d73] bg-[#212334] px-3 py-2 text-xs transition hover:border-[#4f7cff]">
                        <span class="doc-dz-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-[#2753c7]/20 text-[#93b4ff]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="doc-dz-name block truncate font-semibold text-slate-200">Pilih file...</span>
                            <span class="doc-dz-meta block truncate text-[10px] text-slate-400">PDF, DOCX, PNG, SVG (maks. 5 MB)</span>
                        </span>
                        <input type="file" name="documents[${idx}][file]" accept=".pdf,.docx,.png,.svg,.doc,.jpg,.jpeg" required
                               class="sr-only" onchange="handleDocFileChange(this)">
                    </label>
                </div>
            </div>
        `;
        container.appendChild(row);
        renumberDocs();
    }

    function removeDocRow(btn) {
        if (document.querySelectorAll('.doc-row').length <= 1) {
            alert('Minimal harus terdapat 1 dokumen persyaratan.');
            return;
        }
        btn.closest('.doc-row').remove();
        renumberDocs();
    }
</script>
@endpush
@endsection
