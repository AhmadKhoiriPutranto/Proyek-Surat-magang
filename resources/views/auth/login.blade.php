@extends('layouts.guest')

@section('title', 'Masuk — Surma')
@section('body_class', 'surma-auth-body')

@section('content')
<div class="grid min-h-screen w-full lg:grid-cols-12">
    {{-- Kiri: panel biru flat berisi alur website (desktop saja; mobile memakai ringkasan di bawah kartu) --}}
    <aside aria-label="Alur magang di Surma" class="surma-login-blue hidden lg:col-span-5 lg:flex lg:flex-col">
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
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-blue-200">Belum login? Begini alurnya</p>
            <h2 class="mt-2 text-2xl font-extrabold leading-snug text-white">Dari login sampai penilaian, semua dalam satu alur</h2>

            <ol class="relative mt-8 space-y-6 before:absolute before:bottom-2 before:left-[15px] before:top-2 before:w-px before:bg-white/25">
                @php
                    $alurPengunjung = [
                        ['Login / daftar', 'Masuk dengan email mahasiswa atau Google. Tanpa login, beranda & form pengajuan tertutup.'],
                        ['Ajukan surat magang', 'Isi tempat & periode magang, lalu unggah dokumen pendukungnya.'],
                        ['Verifikasi berkas', 'Admin memeriksa berkas; bila kurang, kamu diminta revisi dari detail pengajuan.'],
                        ['Interview & keputusan', 'Lihat jadwal interview, lalu hasil lulus beserta info tindak lanjut seperti pengambilan kartu nama.'],
                        ['Magang & penilaian', 'Selama magang aktif, nilai kinerja & catatan mentor tampil di dashboard-mu.'],
                    ];
                @endphp
                @foreach ($alurPengunjung as $i => $langkah)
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
                Sudah login? Kamu bisa langsung mulai dari <strong class="text-white">form pengajuan</strong> bila belum pernah mengajukan, atau lanjutkan dari dashboard bila sudah punya pengajuan.
            </p>
        </div>
        </div>
    </aside>

    {{-- Kanan: form login --}}
    <section class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6 lg:col-span-7">
    <div class="absolute right-4 top-4 sm:right-6 sm:top-6">
        @include('partials.theme-toggle', ['variant' => 'neo', 'compact' => false])
    </div>

    {{-- Kolom form: logo di kiri atas form, digeser menimpa batas panel biru di desktop --}}
    <div class="w-full max-w-[430px] lg:-translate-x-14 xl:-translate-x-20">
    {{-- Kartu masuk --}}
    {{-- Kartu sedikit menimpa batas panel biru di desktop agar layoutnya tidak sekaku split 50/50 --}}
    <main class="surma-auth-card relative z-10 w-full overflow-hidden rounded-2xl">
        <div class="surma-auth-accent h-1.5 w-full" aria-hidden="true"></div>
        <div class="px-6 py-7 sm:px-8 sm:py-8">
            <h1 class="surma-auth-title text-[26px] font-extrabold leading-tight">Masuk ke akunmu</h1>
            <p class="split-auth-sub mt-1.5 text-sm leading-relaxed">
                Lanjutkan pengajuan, pantau status berkas, dan lihat jadwal interview-mu semua dari satu tempat.
            </p>

            <div class="mt-6">
                @include('partials.alerts')

                @include('partials.mahasiswa-login-form')

                {{-- Alternatif masuk: kartu aksi ringkas di bawah form --}}
                <div class="my-5 flex items-center gap-3" aria-hidden="true">
                    <div class="split-auth-divider-line"></div>
                    <span class="split-auth-sub text-[11px] font-medium">Belum punya akun Surma?</span>
                    <div class="split-auth-divider-line"></div>
                </div>

                <div class="space-y-2.5">
                    <a href="{{ route('auth.google') }}" class="surma-auth-action-card">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.36.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1 text-left">
                            <span class="action-title block truncate text-sm font-bold">Masuk dengan Google</span>
                            <span class="split-auth-sub block truncate text-xs">Terhubung langsung ke akun Google Anda</span>
                        </span>
                        <span class="split-auth-sub shrink-0" aria-hidden="true">&rarr;</span>
                    </a>

                    <a href="{{ route('register') }}" class="surma-auth-action-card">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-600/10 text-blue-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1 text-left">
                            <span class="action-title block truncate text-sm font-bold">Daftar Akun Mahasiswa Baru</span>
                            <span class="split-auth-sub block truncate text-xs">Buat akun Surma pertamamu</span>
                        </span>
                        <span class="split-auth-sub shrink-0" aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                @unless ($googleConfigured)
                    <p class="mt-3 rounded-lg border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-[11px] text-amber-600" role="status">
                        Tombol Google belum aktif — isi <code>GOOGLE_CLIENT_ID</code> &amp; <code>GOOGLE_CLIENT_SECRET</code> di <code>.env</code>.
                    </p>
                @endunless
            </div>
        </div>

        {{-- Alur singkat Surma --}}
        <div class="border-t border-blue-900/40 px-6 py-4 sm:px-8" style="border-top-color: rgb(59 130 246 / 0.18)">
            <ol class="flex items-center justify-between gap-2 text-center text-[11px] font-medium">
                <li class="flex flex-1 flex-col items-center gap-1.5"><span class="surma-auth-step-dot">1</span><span class="split-auth-sub">Ajukan berkas</span></li>
                <li aria-hidden="true" class="mb-5 h-px flex-1 bg-blue-500/30"></li>
                <li class="flex flex-1 flex-col items-center gap-1.5"><span class="surma-auth-step-dot">2</span><span class="split-auth-sub">Verifikasi admin</span></li>
                <li aria-hidden="true" class="mb-5 h-px flex-1 bg-blue-500/30"></li>
                <li class="flex flex-1 flex-col items-center gap-1.5"><span class="surma-auth-step-dot">3</span><span class="split-auth-sub">Interview &amp; magang</span></li>
            </ol>
        </div>
    </main>

    <footer class="split-auth-sub mt-6 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-[11px]">
        <span>&copy; {{ date('Y') }} Surma</span>
        <span aria-hidden="true">&middot;</span>
        <a href="{{ route('beranda') }}" class="hover:underline">Beranda</a>
        <span aria-hidden="true">&middot;</span>
        <a href="{{ route('jadwal.magang') }}" class="hover:underline">Jadwal magang</a>
        <span aria-hidden="true">&middot;</span>
        <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1 font-semibold">
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
            Portal admin / staf
        </a>
    </footer>
    </div>
    </section>
</div>

@push('scripts')
<script>
    // Setelah gagal login, email sudah terisi: langsung fokus ke kata sandi.
    @if (old('email') || $errors->any())
        document.getElementById('password')?.focus();
    @endif
</script>
@endpush
@endsection
