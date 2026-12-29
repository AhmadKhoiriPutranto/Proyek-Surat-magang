@extends('layouts.admin')

@section('title', 'Data Mahasiswa')
@section('header', 'Data Mahasiswa Terdaftar')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.mahasiswa.index') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
        <div class="min-w-[240px] flex-1">
            <label class="mb-1 block text-xs font-semibold text-slate-600">Cari Mahasiswa</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama, email, NIM, atau asal instansi..."
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">Cari</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Nama &amp; Email</th>
                        <th class="px-6 py-3">Instansi &amp; Jurusan</th>
                        <th class="px-6 py-3">Akun Google</th>
                        <th class="px-6 py-3">Pengajuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $mhs)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $mhs->name }}</div>
                                <div class="text-xs text-slate-500">{{ $mhs->email }} {{ $mhs->nim ? '· '.$mhs->nim : '' }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <div class="font-semibold text-slate-800">{{ $mhs->asal_instansi ?: '-' }}</div>
                                <div class="text-slate-500">{{ $mhs->jurusan ?: '-' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs">
                                @if ($mhs->hasGoogleConnected())
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Terhubung</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-500">Email Lokal</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs font-semibold text-slate-700">
                                {{ $mhs->applications_count }} pengajuan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada mahasiswa terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-3">{{ $students->links() }}</div>
    </div>
</div>
@endsection
