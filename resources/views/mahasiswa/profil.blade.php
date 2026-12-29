@extends('layouts.mahasiswa')

@section('title', 'Profil & Akun Google')
@section('header', 'Profil & Koneksi Google')

@section('content')
<div class="grid gap-5 lg:grid-cols-12">
    <!-- Google Account Connection -->
    <div class="lg:col-span-5">
        <div class="neo-card p-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#191b28] border border-[#323650]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-bold text-white">Koneksi Akun Google</h2>
                    <p class="text-xs text-slate-400">Login sekali klik menggunakan akun Google</p>
                </div>
            </div>

            @if ($user->hasGoogleConnected())
                <div class="mt-4 rounded-xl border border-emerald-500/30 bg-emerald-500/15 p-4">
                    <div class="flex items-center gap-2 text-sm font-bold text-emerald-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Terhubung dengan Google
                    </div>
                    <p class="mt-1 text-xs text-emerald-200/80">Akun {{ $user->email }} sudah terhubung langsung dengan Google OAuth.</p>
                </div>

                @if (! empty($user->password))
                    <form action="{{ route('auth.google.disconnect') }}" method="POST" class="mt-4" onsubmit="return confirm('Putuskan koneksi akun Google?')">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-2 text-xs font-semibold text-rose-300 hover:bg-rose-500/25">
                            Putuskan Koneksi Google
                        </button>
                    </form>
                @else
                    <p class="mt-3 text-xs text-slate-400">Atur kata sandi lokal di formulir samping jika suatu saat ingin memutus koneksi Google.</p>
                @endif
            @else
                <div class="neo-tile mt-4 p-4 text-xs text-slate-300">
                    Akun Anda belum terhubung dengan Google. Hubungkan sekarang agar dapat masuk lebih cepat dengan satu klik.
                </div>
                <a href="{{ route('auth.google') }}" class="neo-btn-primary mt-4 w-full py-2.5 text-sm">
                    Hubungkan Akun Google Sekarang
                </a>
                @unless ($googleConfigured)
                    <p class="mt-2 rounded-lg border border-amber-500/25 bg-amber-500/10 p-2.5 text-[11px] text-amber-200">
                        Admin server perlu mengisi <code>GOOGLE_CLIENT_ID</code> dan <code>GOOGLE_CLIENT_SECRET</code> pada file <code>.env</code>.
                    </p>
                @endunless
            @endif
        </div>
    </div>

    <!-- Profile Form -->
    <div class="lg:col-span-7">
        <div class="neo-card p-6">
            <h2 class="text-base font-bold text-white">Data Profil Mahasiswa</h2>
            <form action="{{ route('profil.update') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="neo-input">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled class="neo-input cursor-not-allowed opacity-60">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">NIM / NIS</label>
                        <input type="text" name="nim" value="{{ old('nim', $user->nim) }}" class="neo-input">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">Asal Sekolah / Universitas</label>
                        <input type="text" name="asal_instansi" value="{{ old('asal_instansi', $user->asal_instansi) }}" class="neo-input">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">Jurusan / Prodi</label>
                        <input type="text" name="jurusan" value="{{ old('jurusan', $user->jurusan) }}" class="neo-input">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="neo-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-300">Alamat</label>
                        <textarea name="alamat" rows="2" class="neo-input">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                    <div class="border-t border-[#2e3248] pt-3 sm:col-span-2">
                        <div class="mb-2 text-xs font-semibold text-slate-300">Ubah / Atur Kata Sandi Lokal (Opsional)</div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <input type="password" name="password" placeholder="Kata sandi baru" class="neo-input">
                            <input type="password" name="password_confirmation" placeholder="Konfirmasi kata sandi" class="neo-input">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="neo-btn-primary px-5 py-2.5 text-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
