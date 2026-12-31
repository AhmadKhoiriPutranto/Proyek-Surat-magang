{{-- Form login mahasiswa bersama: dipakai halaman login (/) dan panel teratas beranda. --}}
<form method="POST" action="{{ route('login.post') }}" class="space-y-4" data-loading data-loading-text="Memproses masuk…">
    @csrf
    <div>
        <label for="email" class="split-auth-label mb-1.5 block text-xs font-semibold">Email mahasiswa</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
               autocomplete="email" inputmode="email" aria-describedby="email-error"
               placeholder="nama@universitas.ac.id" class="split-auth-input rounded-xl @error('email') border-rose-500 ring-2 ring-rose-500/20 @enderror">
        @error('email')
            <p id="email-error" class="mt-1.5 text-xs font-medium text-rose-400" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="split-auth-label mb-1.5 block text-xs font-semibold">Kata sandi</label>
        <div class="relative">
            <input id="password" type="password" name="password" required
                   autocomplete="current-password" aria-describedby="password-error caps-hint"
                   placeholder="Masukkan kata sandi" class="split-auth-input rounded-xl pr-11 @error('password') border-rose-500 ring-2 ring-rose-500/20 @enderror">
            <button type="button" onclick="togglePasswordVisibility('password', this)"
                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 transition hover:text-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 rounded-r-xl"
                    aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false">
                <svg class="pw-eye-open h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007 9.963-7.178Z" />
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

    <div class="flex items-center justify-between text-xs">
        <label class="split-auth-sub flex cursor-pointer items-center gap-2">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-slate-300 accent-blue-600">
            Ingat saya di perangkat ini
        </label>
        <a href="{{ route('jadwal.magang') }}" class="surma-auth-link">Jadwal magang</a>
    </div>

    <button type="submit" class="surma-auth-btn disabled:cursor-not-allowed disabled:opacity-70">
        <span data-loading-label>Masuk</span>
    </button>
</form>
<script>
    window.togglePasswordVisibility = window.togglePasswordVisibility || function (inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.setAttribute('aria-pressed', String(isHidden));
        btn.querySelector('.pw-eye-open').classList.toggle('hidden', isHidden);
        btn.querySelector('.pw-eye-closed').classList.toggle('hidden', !isHidden);
        input.focus();
    };
</script>
