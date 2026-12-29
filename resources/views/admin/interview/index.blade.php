@extends('layouts.admin')

@section('title', 'Penjadwalan Interview')
@section('header', 'Manajemen Penjadwalan Interview')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <!-- Quick Schedule Form -->
    <div class="lg:col-span-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Buat Jadwal Interview Baru</h2>
            <p class="mt-0.5 text-xs text-slate-500">Jadwal langsung muncul di dashboard mahasiswa.</p>

            <form action="{{ route('admin.interview.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Pilih Pengajuan Mahasiswa *</label>
                    <select name="application_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach ($schedulableApplications as $app)
                            <option value="{{ $app->id }}">{{ $app->nama_lengkap }} ({{ $app->nomor_pengajuan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Tanggal *</label>
                        <input type="date" name="tanggal_interview" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Metode *</label>
                        <select name="metode" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                            <option value="offline">Offline</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Mulai *</label>
                        <input type="time" name="waktu_mulai" value="09:00" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Selesai</label>
                        <input type="time" name="waktu_selesai" value="10:00" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Lokasi / Link Meeting *</label>
                    <input type="text" name="lokasi_atau_link" required placeholder="Ruang Rapat atau link Meet/Zoom"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Pewawancara</label>
                    <input type="text" name="pewawancara" placeholder="Nama HR / Mentor" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Catatan</label>
                    <textarea name="catatan" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">
                    Jadwalkan Interview
                </button>
            </form>
        </div>
    </div>

    <!-- Schedule List -->
    <div class="lg:col-span-8">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4">
                <h2 class="text-base font-bold text-slate-900">Daftar Jadwal Interview</h2>
                <div class="flex gap-1.5 text-xs">
                    <a href="{{ route('admin.interview.index') }}" class="rounded-lg px-2.5 py-1 {{ !request('status') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' }}">Semua</a>
                    <a href="{{ route('admin.interview.index', ['status' => 'terjadwal']) }}" class="rounded-lg px-2.5 py-1 {{ request('status') === 'terjadwal' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600' }}">Terjadwal</a>
                    <a href="{{ route('admin.interview.index', ['status' => 'selesai']) }}" class="rounded-lg px-2.5 py-1 {{ request('status') === 'selesai' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600' }}">Selesai</a>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($interviews as $iv)
                    <div class="flex flex-col justify-between gap-3 px-6 py-4 sm:flex-row sm:items-center">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $iv->application->nama_lengkap }}</span>
                                <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-bold uppercase text-indigo-700">{{ $iv->metode }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $iv->hasilBadgeClasses() }}">{{ $iv->hasilLabel() }}</span>
                            </div>
                            <div class="mt-1 text-xs font-semibold text-teal-700">
                                {{ $iv->tanggal_interview->translatedFormat('l, d F Y') }} &middot; {{ substr((string) $iv->waktu_mulai, 0, 5) }} WIB
                            </div>
                            <div class="mt-0.5 truncate text-xs text-slate-500">{{ $iv->lokasi_atau_link }} {{ $iv->pewawancara ? '· '.$iv->pewawancara : '' }}</div>
                        </div>
                        <a href="{{ route('admin.pengajuan.show', $iv->application_id) }}" class="shrink-0 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">
                            Atur / Input Hasil
                        </a>
                    </div>
                @empty
                    <div class="px-6 py-12 text-center text-sm text-slate-500">Belum ada jadwal interview.</div>
                @endforelse
            </div>
            <div class="border-t border-slate-100 px-6 py-3">{{ $interviews->links() }}</div>
        </div>
    </div>
</div>
@endsection
