@php
    $alertClose = '<button type="button" data-alert-dismiss aria-label="Tutup pesan" class="ml-2 shrink-0 rounded-full p-1 opacity-70 transition hover:opacity-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-current"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" d="M6 18 18 6M6 6l12 12"/></svg></button>';
@endphp

@if (session('success'))
    <div data-alert-auto class="mb-4 flex items-start gap-3 rounded-xl border border-emerald-500/30 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-800 [.neo-body_&]:text-emerald-200" role="alert">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <div class="flex-1">{{ session('success') }}</div>
        {!! $alertClose !!}
    </div>
@endif

@if (session('warning'))
    <div class="mb-4 flex items-start gap-3 rounded-xl border border-amber-500/30 bg-amber-500/15 px-4 py-3 text-sm text-amber-800 [.neo-body_&]:text-amber-200" role="alert">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <div class="flex-1">{{ session('warning') }}</div>
        {!! $alertClose !!}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 flex items-start gap-3 rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-3 text-sm text-rose-800 [.neo-body_&]:text-rose-200" role="alert">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <div class="flex-1">{{ session('error') }}</div>
        {!! $alertClose !!}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-3 text-sm text-rose-800 [.neo-body_&]:text-rose-200" role="alert">
        <div class="flex items-start gap-3">
            <div class="flex-1">
                <div class="font-semibold">Mohon periksa kembali isian berikut:</div>
                <ul class="mt-1 list-disc space-y-0.5 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            {!! $alertClose !!}
        </div>
    </div>
@endif
