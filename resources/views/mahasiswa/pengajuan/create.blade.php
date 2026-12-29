@extends('layouts.mahasiswa')

@section('title', 'Buat Pengajuan Magang')
@section('header', 'Ajukan Surat Baru')

@section('content')
<div class="mx-auto max-w-4xl">
    <form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <!-- Data Pemohon -->
        <div class="neo-card p-6">
            <h1 class="text-base font-bold text-white">1. Data Mahasiswa &amp; Rencana Magang</h1>
            <p class="mt-0.5 text-xs text-slate-400">Pastikan seluruh data sesuai dengan identitas dan surat pengantar resmi.</p>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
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

        <!-- Dynamic Multi-Document Uploader (>2 documents supported!) -->
        <div class="neo-card p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-white">2. Unggah Dokumen Persyaratan (Bisa Lebih Dari 2 Dokumen)</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Tambahkan Surat Pengantar, Proposal, CV, Transkrip Nilai, KTP/KTM, Portofolio, atau dokumen lain. Format: PDF, DOC, DOCX, JPG, PNG (maks. 5 MB/file).</p>
                </div>
                <button type="button" onclick="addDocRow()" class="neo-btn-purple py-2 text-xs">
                    + Tambah Dokumen
                </button>
            </div>

            <div id="doc-rows" class="mt-5 space-y-3">
                @foreach ([['surat_pengantar', 'Surat Pengantar Magang'], ['proposal', 'Proposal Magang'], ['cv', 'Curriculum Vitae (CV)']] as $idx => $default)
                    <div class="doc-row grid items-end gap-3 rounded-xl border border-[#323650] bg-[#191b28] p-4 sm:grid-cols-12">
                        <div class="sm:col-span-4">
                            <label class="mb-1 block text-xs font-semibold text-slate-300">Jenis Dokumen *</label>
                            <select name="documents[{{ $idx }}][jenis_dokumen]" required class="neo-input py-2 text-xs">
                                @foreach ($jenisOptions as $val => $label)
                                    <option value="{{ $val }}" @selected($val === $default[0])>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-4">
                            <label class="mb-1 block text-xs font-semibold text-slate-300">Judul / Nama Dokumen *</label>
                            <input type="text" name="documents[{{ $idx }}][nama_dokumen]" value="{{ $default[1] }}" required class="neo-input py-2 text-xs">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="mb-1 block text-xs font-semibold text-slate-300">Pilih File *</label>
                            <input type="file" name="documents[{{ $idx }}][file]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required
                                   class="w-full text-xs text-slate-400 file:mr-2 file:rounded-lg file:border-0 file:bg-[#2753c7] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#3468e8]">
                        </div>
                        <div class="flex justify-end sm:col-span-1">
                            <button type="button" onclick="removeDocRow(this)" class="rounded-lg p-2 text-slate-500 hover:bg-rose-500/15 hover:text-rose-400" title="Hapus baris">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 text-xs text-slate-400">
                <span id="doc-count" class="font-bold text-white">3</span> dokumen siap diunggah. Anda juga tetap dapat menambah dokumen susulan setelah pengajuan dikirim.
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

    function updateDocCount() {
        document.getElementById('doc-count').textContent = document.querySelectorAll('.doc-row').length;
    }

    function addDocRow() {
        const container = document.getElementById('doc-rows');
        const idx = docIndex++;
        const row = document.createElement('div');
        row.className = 'doc-row grid items-end gap-3 rounded-xl border border-[#323650] bg-[#191b28] p-4 sm:grid-cols-12';
        row.innerHTML = `
            <div class="sm:col-span-4">
                <label class="mb-1 block text-xs font-semibold text-slate-300">Jenis Dokumen *</label>
                <select name="documents[${idx}][jenis_dokumen]" required class="neo-input py-2 text-xs">
                    ${jenisOptionsHtml}
                </select>
            </div>
            <div class="sm:col-span-4">
                <label class="mb-1 block text-xs font-semibold text-slate-300">Judul / Nama Dokumen *</label>
                <input type="text" name="documents[${idx}][nama_dokumen]" required placeholder="Contoh: Transkrip Nilai / KTP" class="neo-input py-2 text-xs">
            </div>
            <div class="sm:col-span-3">
                <label class="mb-1 block text-xs font-semibold text-slate-300">Pilih File *</label>
                <input type="file" name="documents[${idx}][file]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required
                       class="w-full text-xs text-slate-400 file:mr-2 file:rounded-lg file:border-0 file:bg-[#2753c7] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-[#3468e8]">
            </div>
            <div class="flex justify-end sm:col-span-1">
                <button type="button" onclick="removeDocRow(this)" class="rounded-lg p-2 text-slate-500 hover:bg-rose-500/15 hover:text-rose-400" title="Hapus baris">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                </button>
            </div>
        `;
        container.appendChild(row);
        updateDocCount();
    }

    function removeDocRow(btn) {
        if (document.querySelectorAll('.doc-row').length <= 1) {
            alert('Minimal harus terdapat 1 dokumen persyaratan.');
            return;
        }
        btn.closest('.doc-row').remove();
        updateDocCount();
    }
</script>
@endpush
@endsection
