@extends('layouts.guest')

@section('title', 'Masuk Admin — Surma')
@section('body_class', 'surma-auth-body')

@section('content')
<div class="grid min-h-screen w-full lg:grid-cols-12">
    {{-- Kiri: panel biru flat berisi alur kerja admin (desktop saja) --}}
    <aside aria-label="Alur kerja admin di Surma" class="surma-login-blue hidden lg:col-span-5 lg:flex lg:flex-col">
        {{-- Logo di kiri atas --}}
        <a href="{{ route('beranda') }}" class="flex items-center gap-3 px-10 pt-8 xl:px-14" aria-label="Surma — halaman utama">
            @include('partials.brand-logo', ['size' => 'h-11 w-11'])
            <span class="leading-none">
                <span class="block text-[22px] font-black tracking-tight text-white">SURMA</span>
                <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.22em] text-blue-200">Sistem Surat Magang</span>
            </span>
        </a>
        <div class="flex flex-1 items-center">
        <div class="mx-auto w-full max-w-md px-12 py-10">
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-blue-200">Panel internal</p>
            <h2 class="mt-2 text-2xl font-extrabold leading-snug text-white">Alur kerja admin, dari berkas sampai penilaian</h2>

            <ol class="relative mt-8 space-y-6 before:absolute before:bottom-2 before:left-[15px] before:top-2 before:w-px before:bg-white/25">
                @php
                    $alurAdmin = [
                        ['Periksa berkas mahasiswa', 'Setujui berkas, atau minta revisi dengan catatan yang jelas.'],
                        ['Jadwalkan interview', 'Atur tanggal, metode online/offline, dan pewawancara.'],
                        ['Input keputusan', 'Tandai lulus/tidak lulus beserta info tindak lanjut seperti kartu nama.'],
                        ['Terbitkan penilaian', 'Nilai 6 aspek kinerja; predikat langsung tampil di dashboard mahasiswa.'],
                    ];
                @endphp
                @foreach ($alurAdmin as $i => $langkah)
                    <li class="relative flex gap-4">
                        <span class="z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-sm font-extrabold text-blue-800 shadow-sm">{{ $i + 1 }}</span>
                        <span>
                            <span class="block text-[15px] font-bold leading-tight text-white">{{ $langkah[0] }}</span>
                            <span class="mt-1 block text-[13px] leading-relaxed text-blue-100/90">{{ $langkah[1] }}</span>
                        </span>
                    </li>
                @endforeach
            </ol>

            <p class="mt-8 border-t border-white/20 pt-4 text-xs leading-relaxed text-blue-100/80">
                Antrean yang menunggu selalu muncul di dashboard admin begitu Anda masuk, lengkap dengan jumlah file yang belum direview.
            </p>
        </div>
        </div>
    </aside>

    {{-- Kanan: form login admin --}}
    <section class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6 lg:col-span-7">
    <div class="absolute right-4 top-4 sm:right-6 sm:top-6">
        @include('partials.theme-toggle', ['variant' => 'neo', 'compact' => false])
    </div>

    {{-- Brand (hanya mobile/tablet; desktop memakai logo di panel kiri) --}}
    <a href="{{ route('beranda') }}" class="mb-6 flex items-center gap-3 lg:hidden" aria-label="Surma — halaman utama">
        @include('partials.brand-logo', ['size' => 'h-11 w-11'])
        <span class="leading-none">
            <span class="surma-auth-brandname block text-[22px] font-black tracking-tight">SURMA</span>
            <span class="split-auth-sub mt-1 block text-[10px] font-semibold uppercase tracking-[0.22em]">Sistem Surat Magang</span>
        </span>
    </a>

    {{-- Kartu masuk admin --}}
    {{-- Kartu sedikit menimpa batas panel biru di desktop agar layoutnya tidak sekaku split 50/50 --}}
    <main class="surma-auth-card relative z-10 w-full max-w-[430px] overflow-hidden rounded-2xl lg:-translate-x-14 xl:-translate-x-20">
        <div class="surma-auth-accent h-1.5 w-full" aria-hidden="true"></div>
        <div class="px-6 py-7 sm:px-8 sm:py-8">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-500/30 bg-blue-500/10 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-blue-400">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                Akses terbatas
            </span>
            <h1 class="surma-auth-title mt-3 text-[26px] font-extrabold leading-tight">Portal admin &amp; administrasi</h1>
            <p class="split-auth-sub mt-1.5 text-sm leading-relaxed">
                Khusus administrator dan staf bagian administrasi untuk memverifikasi berkas, menjadwalkan interview, dan menilai kinerja.
            </p>

            <div class="mt-6">
                @include('partials.alerts')

                <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4" data-loading data-loading-text="Memproses masuk…">
                    @csrf
                    <div>
                        <label for="email" class="split-auth-label mb-1.5 block text-xs font-semibold">Email admin / staf</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" inputmode="email" aria-describedby="email-error" placeholder="admin@surma.id" class="split-auth-input rounded-xl @error('email') border-rose-500 ring-2 ring-rose-500/20 @enderror">
                        @error('email')
                            <p id="email-error" class="mt-1.5 text-xs font-medium text-rose-400" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="split-auth-label mb-1.5 block text-xs font-semibold">Kata sandi</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password" aria-describedby="password-error caps-hint" placeholder="Masukkan kata sandi" class="split-auth-input rounded-xl pr-11 @error('password') border-rose-500 ring-2 ring-rose-500/20 @enderror">
                            <button type="button" onclick="toggleAdminPw(this)"
                                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 transition hover:text-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 rounded-r-xl"
                                    aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false">
                                <svg class="pw-eye-open h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007 9.963 7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg class="pw-eye-closed hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        <p id="caps-hint" data-caps-hint="password" class="mt-1.5 hidden text-xs font-medium text-amber-400" role="status">Caps Lock aktif — periksa kembali kata sandi Anda.</p>
                        @error('password')
                            <p id="password-error" class="mt-1.5 text-xs font-medium text-rose-400" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="split-auth-sub flex cursor-pointer items-center gap-2 text-xs">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-slate-300 accent-blue-600">
                        Ingat sesi saya di perangkat ini
                    </label>

                    <button type="submit" class="surma-auth-btn disabled:cursor-not-allowed disabled:opacity-70">
                        <span data-loading-label>Masuk ke panel</span>
                    </button>
                </form>

                <p class="split-auth-sub mt-5 text-center text-sm">
                    Mahasiswa?
                    <a href="{{ route('login') }}" class="surma-auth-link">&larr; Masuk lewat portal mahasiswa</a>
                </p>
            </div>
        </div>

        <div class="border-t px-6 py-4 sm:px-8" style="border-top-color: rgb(59 130 246 / 0.18)">
            <p class="split-auth-sub text-center text-[11px] leading-relaxed">
                Sesi admin tercatat demi keamanan. Jangan bagikan kredensial Anda kepada siapa pun.
            </p>
        </div>
    </main>

    <footer class="split-auth-sub mt-6 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-[11px]">
        <span>&copy; {{ date('Y') }} Surma — Portal internal</span>
        <span aria-hidden="true">&middot;</span>
        <a href="{{ route('beranda') }}" class="hover:underline">Beranda</a>
    </footer>
    </section>
</div>

@push('scripts')
<script>
    function toggleAdminPw(btn) {
        const input = document.getElementById('password');
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.setAttribute('aria-pressed', String(isHidden));
        btn.querySelector('.pw-eye-open').classList.toggle('hidden', isHidden);
        btn.querySelector('.pw-eye-closed').classList.toggle('hidden', !isHidden);
        input.focus();
    }
    @if (old('email') || $errors->any())
        document.getElementById('password')?.focus();
    @endif
</script>
@endpush
@endsection
