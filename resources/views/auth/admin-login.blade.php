@extends('layouts.guest')

@section('title', 'Login Admin & Administrasi — Surma')

@section('content')
<div class="relative flex min-h-screen items-center justify-center px-4 pb-10 pt-16 sm:pt-10">
    <div class="fixed left-4 right-4 top-4 z-30 flex items-center justify-between">
        <a href="{{ route('home') }}" class="neo-btn-ghost rounded-full py-2 text-xs">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Beranda
        </a>
        @include('partials.theme-toggle', ['variant' => 'neo', 'compact' => false])
    </div>
    <div class="w-full max-w-sm overflow-hidden rounded-2xl border border-[#2e3248] bg-[#212334] shadow-2xl">
        <div class="border-b border-[#2e3248] bg-[#181a28] px-6 py-5 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                @include('partials.brand-logo', ['size' => 'h-9 w-9'])
                <div class="text-left leading-none">
                    <div class="text-lg font-black italic tracking-tight">
                        <span class="text-[#facc15]">SUR</span><span class="text-white">MA</span>
                    </div>
                    <div class="mt-0.5 text-[9px] font-semibold uppercase tracking-[0.18em] text-slate-400">Admin &amp; Administrasi</div>
                </div>
            </a>
        </div>

        <div class="p-6">
            <h1 class="text-base font-bold text-white">Portal Login Internal</h1>
            <p class="mt-0.5 mb-5 text-xs text-slate-400">Khusus Administrator dan Staf Bagian Administrasi.</p>

            @include('partials.alerts')

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-300">Email Admin / Staf</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@surma.id" class="neo-input">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-semibold text-slate-300">Kata Sandi</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••" class="neo-input">
                </div>

                <label class="flex items-center gap-2 text-xs text-slate-400">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#393e5c] bg-[#191b28] text-[#7c3aed]">
                    Ingat sesi admin
                </label>

                <button type="submit" class="neo-btn-purple w-full py-2.5 text-sm">Masuk Panel Backend</button>
            </form>

            <div class="mt-5 flex items-center justify-between border-t border-[#2e3248] pt-4 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-white">&larr; Beranda</a>
                <a href="{{ route('login') }}" class="font-medium text-[#7da2ff] hover:underline">Login Mahasiswa &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
