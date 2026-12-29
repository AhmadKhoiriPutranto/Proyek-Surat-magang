@extends('layouts.admin')

@section('title', 'Input Penilaian — '.$application->nama_lengkap)
@section('header', 'Input Penilaian Kinerja Internship')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <a href="{{ route('admin.penilaian.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">&larr; Kembali ke daftar penilaian</a>
        <div class="mt-2 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $application->nama_lengkap }}</h2>
                <p class="text-xs text-slate-500">{{ $application->nomor_pengajuan }} &middot; {{ $application->asal_instansi }} &middot; {{ $application->tempat_magang }}</p>
            </div>
            <div class="flex items-center gap-3 rounded-2xl bg-teal-50 px-4 py-2.5 ring-1 ring-teal-200">
                <div class="text-right">
                    <div class="text-[11px] font-semibold text-teal-700">Rata-rata Live</div>
                    <div id="live-avg" class="text-2xl font-extrabold text-slate-900">0.00</div>
                </div>
                <div id="live-grade" class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-600 text-lg font-extrabold text-white">A</div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.penilaian.store', $application) }}" method="POST" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Periode Penilaian *</label>
                <input type="text" name="periode_penilaian" value="{{ old('periode_penilaian', $evaluation->periode_penilaian ?: 'Akhir Magang') }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Status Kelulusan Magang *</label>
                <select name="status_kelulusan" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                    <option value="sangat_baik" @selected($evaluation->status_kelulusan === 'sangat_baik')>Lulus - Sangat Memuaskan</option>
                    <option value="lulus" @selected($evaluation->status_kelulusan === 'lulus')>Lulus Magang</option>
                    <option value="proses" @selected($evaluation->status_kelulusan === 'proses')>Dalam Proses</option>
                    <option value="perlu_bimbingan" @selected($evaluation->status_kelulusan === 'perlu_bimbingan')>Perlu Bimbingan</option>
                    <option value="tidak_lulus" @selected($evaluation->status_kelulusan === 'tidak_lulus')>Tidak Lulus</option>
                </select>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($aspekLabels as $field => $label)
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex items-center justify-between">
                        <label class="text-sm font-semibold text-slate-800">{{ $label }}</label>
                        <input type="number" name="{{ $field }}" min="0" max="100" required
                               value="{{ old($field, $evaluation->{$field} ?? 80) }}"
                               oninput="recalcGrade()"
                               class="score-input w-20 rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-center text-sm font-bold text-slate-900">
                    </div>
                </div>
            @endforeach
        </div>

        <div class="space-y-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Kelebihan / Kekuatan Mahasiswa</label>
                <textarea name="kelebihan" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('kelebihan', $evaluation->kelebihan) }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Area Pengembangan / Saran</label>
                <textarea name="area_pengembangan" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('area_pengembangan', $evaluation->area_pengembangan) }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Catatan Mentor / Pembimbing</label>
                <textarea name="catatan_mentor" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('catatan_mentor', $evaluation->catatan_mentor) }}</textarea>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6 border-t border-slate-100 pt-4 text-sm">
            <label class="flex items-center gap-2 text-slate-700">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $evaluation->exists ? $evaluation->is_published : true)) class="h-4 w-4 rounded border-slate-300 text-teal-600">
                Tampilkan langsung di Dashboard Mahasiswa
            </label>
            <label class="flex items-center gap-2 text-slate-700">
                <input type="checkbox" name="mark_completed" value="1" class="h-4 w-4 rounded border-slate-300 text-teal-600">
                Tandai status magang menjadi <strong>Selesai</strong>
            </label>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.penilaian.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-xl bg-teal-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-teal-700">Simpan Penilaian</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function recalcGrade() {
        const inputs = document.querySelectorAll('.score-input');
        let sum = 0;
        inputs.forEach(i => sum += Math.min(100, Math.max(0, Number(i.value) || 0)));
        const avg = sum / inputs.length;
        document.getElementById('live-avg').textContent = avg.toFixed(2);
        let grade = 'E';
        if (avg >= 85) grade = 'A';
        else if (avg >= 75) grade = 'B';
        else if (avg >= 65) grade = 'C';
        else if (avg >= 55) grade = 'D';
        document.getElementById('live-grade').textContent = grade;
    }
    recalcGrade();
</script>
@endpush
@endsection
