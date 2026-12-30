@php
    $variant = $variant ?? 'neo';
    $compact = $compact ?? false;
    $btnClass = $variant === 'admin'
        ? 'inline-flex h-8 items-center gap-1.5 rounded-md border border-slate-200 bg-white px-2.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 theme-toggle-btn'
        : 'inline-flex h-9 items-center gap-1.5 rounded-full border border-[#323650] bg-[#232639] px-3 text-xs font-semibold text-slate-200 transition hover:bg-[#2d314a] hover:text-white theme-toggle-btn';
@endphp

<button type="button"
        onclick="window.toggleSurmaTheme()"
        class="{{ $btnClass }}"
        title="Ganti Mode Terang / Gelap"
        aria-label="Ganti Mode Terang / Gelap">
    <!-- Sun Icon (visible in dark mode -> switch to light) -->
    <svg class="theme-icon-sun h-4 w-4 text-amber-300" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
    </svg>
    <!-- Moon Icon (visible in light mode -> switch to dark) -->
    <svg class="theme-icon-moon h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
    </svg>
    @unless ($compact)
        <span class="theme-label-light hidden sm:inline">Light</span>
        <span class="theme-label-dark hidden sm:inline">Dark</span>
    @endunless
</button>

@once
<script>
    window.toggleSurmaTheme = function () {
        const html = document.documentElement;
        const current = html.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
        const next = current === 'light' ? 'dark' : 'light';
        html.setAttribute('data-theme', next);
        try {
            localStorage.setItem('surma-theme', next);
        } catch (e) {}
    };
</script>
@endonce
