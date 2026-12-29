@extends('layouts.admin')

@section('title', 'Kelola Akun Admin & Staf')
@section('header', 'Manajemen Akun Admin & Administrasi')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Tambah Akun Internal</h2>
            <form action="{{ route('admin.pengguna.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Nama Lengkap *</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Email *</label>
                    <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Peran (Role) *</label>
                    <select name="role" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                        <option value="administrasi">Staf Bagian Administrasi</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">No. HP</label>
                    <input type="text" name="no_hp" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Kata Sandi *</label>
                    <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Tambah Akun</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-8">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Nama &amp; Email</th>
                        <th class="px-6 py-3">Peran</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($staff as $person)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $person->name }}</div>
                                <div class="text-xs text-slate-500">{{ $person->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $person->isAdmin() ? 'bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-600/20' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $person->roleLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($person->id !== auth()->id())
                                    <form action="{{ route('admin.pengguna.destroy', $person) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Sedang aktif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
