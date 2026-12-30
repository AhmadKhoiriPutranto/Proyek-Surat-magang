@php
    $calId = $id ?? 'surma-cal';
    $isCompact = $compact ?? false;
@endphp

<div id="{{ $calId }}" class="surma-cal {{ $isCompact ? '' : 'surma-cal-card' }}">
    <!-- Calendar Toolbar Header -->
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h{{ $isCompact ? '3' : '2' }} class="{{ $isCompact ? 'text-sm' : 'text-base sm:text-lg' }} font-bold" style="color: var(--cal-heading)">
                Kalender Jadwal Magang
            </h{{ $isCompact ? '3' : '2' }}>
            @unless ($isCompact)
                <p class="mt-0.5 text-xs" style="color: var(--cal-muted)">
                    Klik tanggal untuk melihat detail mahasiswa yang mulai, aktif, selesai magang, atau dijadwalkan interview.
                </p>
            @endunless
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="surma-cal-nav-group">
                <button type="button" data-cal-prev class="surma-cal-nav-btn" aria-label="Bulan sebelumnya">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <div data-cal-title class="min-w-[128px] px-2 text-center text-xs font-bold sm:min-w-[144px] sm:text-sm" style="color: var(--cal-heading)"></div>
                <button type="button" data-cal-next class="surma-cal-nav-btn" aria-label="Bulan berikutnya">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
            <button type="button" data-cal-today class="surma-cal-today-btn">
                Hari Ini
            </button>
        </div>
    </div>

    <!-- Legend -->
    <div class="mb-3.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-[11px] font-medium" style="color: var(--cal-muted)">
        <span class="inline-flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span> Jadwal Interview
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Mulai Magang
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span> Selesai Magang
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-xs" style="background-color: var(--cal-active-bg); border: 1px solid var(--cal-active-border)"></span> Periode Aktif
        </span>
    </div>

    <div class="{{ $isCompact ? 'space-y-3.5' : 'grid gap-5 lg:grid-cols-12' }}">
        <!-- Calendar Month Grid -->
        <div class="min-w-0 {{ $isCompact ? '' : 'lg:col-span-8' }}">
            <div class="surma-cal-weekdays">
                <div class="surma-cal-weekday">Sen</div>
                <div class="surma-cal-weekday">Sel</div>
                <div class="surma-cal-weekday">Rab</div>
                <div class="surma-cal-weekday">Kam</div>
                <div class="surma-cal-weekday">Jum</div>
                <div class="surma-cal-weekday is-weekend">Sab</div>
                <div class="surma-cal-weekday is-weekend">Min</div>
            </div>
            <div data-cal-grid class="surma-cal-grid"></div>
        </div>

        <!-- Selected Date Detail Panel -->
        <div class="surma-cal-panel flex min-w-0 flex-col {{ $isCompact ? '' : 'lg:col-span-4' }}">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5" style="border-bottom: 1px solid var(--cal-border)">
                <div data-cal-selected-label class="text-xs font-bold sm:text-[13px]" style="color: var(--cal-heading)"></div>
                <span data-cal-selected-count class="rounded-full px-2 py-0.5 text-[10px] font-semibold" style="background-color: var(--cal-surface); border: 1px solid var(--cal-border); color: var(--cal-muted)"></span>
            </div>
            <div data-cal-details class="mt-3 {{ $isCompact ? 'max-h-44' : 'max-h-[420px] flex-1' }} space-y-2 overflow-y-auto pr-1 text-xs"></div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
    window.initSurmaCalendar = function (containerId, data, compact) {
        const root = document.getElementById(containerId);
        if (!root) return;

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        const eventsByDate = {};
        (data.events || []).forEach(ev => {
            if (!eventsByDate[ev.date]) eventsByDate[ev.date] = [];
            eventsByDate[ev.date].push(ev);
        });

        const ranges = data.ranges || [];
        const todayStr = data.today;

        const [tY, tM] = todayStr.split('-').map(Number);
        let viewYear = tY;
        let viewMonth = tM - 1;
        let selectedDate = todayStr;

        const titleEl = root.querySelector('[data-cal-title]');
        const gridEl = root.querySelector('[data-cal-grid]');
        const selectedLabelEl = root.querySelector('[data-cal-selected-label]');
        const selectedCountEl = root.querySelector('[data-cal-selected-count]');
        const detailsEl = root.querySelector('[data-cal-details]');

        function pad(n) { return String(n).padStart(2, '0'); }
        function toIso(y, m, d) { return `${y}-${pad(m + 1)}-${pad(d)}`; }
        function escapeHtml(str) {
            const div = document.createElement('div');
            div.textContent = str ?? '';
            return div.innerHTML;
        }
        function activeOn(dateStr) {
            return ranges.filter(r => r.start <= dateStr && dateStr <= r.end);
        }
        function shortFirstName(name) {
            return String(name || 'Mhs').trim().split(/\s+/)[0];
        }

        function renderDetails() {
            const [y, m, d] = selectedDate.split('-').map(Number);
            const dt = new Date(y, m - 1, d);
            selectedLabelEl.textContent = `${dayNames[dt.getDay()]}, ${d} ${monthNames[m - 1]} ${y}`;

            const dayEvents = eventsByDate[selectedDate] || [];
            const active = activeOn(selectedDate);
            selectedCountEl.textContent = `${dayEvents.length} agenda · ${active.length} aktif`;

            if (dayEvents.length === 0 && active.length === 0) {
                detailsEl.innerHTML = `<div class="rounded-lg px-3 py-6 text-center text-xs" style="border: 1px dashed var(--cal-border); color: var(--cal-muted)">Tidak ada agenda magang atau interview pada tanggal ini.</div>`;
                return;
            }

            let html = '';

            dayEvents.forEach(ev => {
                const chipClass = ev.type === 'interview'
                    ? 'is-interview'
                    : (ev.type === 'mulai' ? 'is-mulai' : 'is-selesai');
                html += `
                    <div class="surma-cal-event-card">
                        <div class="flex flex-wrap items-center justify-between gap-1.5">
                            <span class="surma-cal-chip ${chipClass}" style="width:auto; display:inline-block;">${escapeHtml(ev.label)}</span>
                            ${ev.time ? `<span class="text-[10px] font-semibold" style="color: var(--cal-muted)">${escapeHtml(ev.time)}</span>` : ''}
                        </div>
                        <div class="mt-1.5 font-bold" style="color: var(--cal-heading)">${escapeHtml(ev.name)}</div>
                        <div class="text-[11px]" style="color: var(--cal-muted)">${escapeHtml(ev.subtitle)}</div>
                    </div>
                `;
            });

            if (active.length > 0) {
                html += `<div class="pt-1.5 text-[10px] font-bold uppercase tracking-wider" style="color: var(--cal-muted)">Periode Magang Aktif (${active.length})</div>`;
                active.forEach(r => {
                    html += `
                        <div class="surma-cal-active-card">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate font-semibold" style="color: var(--cal-heading)">${escapeHtml(r.name)}</span>
                                <span class="shrink-0 text-[10px] font-medium" style="color: var(--cal-muted)">${escapeHtml(r.status || 'Aktif')}</span>
                            </div>
                            <div class="truncate text-[11px]" style="color: var(--cal-muted)">${escapeHtml(r.subtitle)}</div>
                        </div>
                    `;
                });
            }

            detailsEl.innerHTML = html;
        }

        function renderGrid() {
            titleEl.textContent = `${monthNames[viewMonth]} ${viewYear}`;
            const firstDay = new Date(viewYear, viewMonth, 1);
            const startOffset = (firstDay.getDay() + 6) % 7;
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
            const daysInPrev = new Date(viewYear, viewMonth, 0).getDate();

            const totalCells = Math.ceil((startOffset + daysInMonth) / 7) * 7;
            let html = '';

            for (let i = 0; i < totalCells; i++) {
                let y = viewYear;
                let m = viewMonth;
                let dayNum;
                let inMonth = true;

                if (i < startOffset) {
                    dayNum = daysInPrev - startOffset + i + 1;
                    m = viewMonth - 1;
                    if (m < 0) { m = 11; y--; }
                    inMonth = false;
                } else if (i >= startOffset + daysInMonth) {
                    dayNum = i - (startOffset + daysInMonth) + 1;
                    m = viewMonth + 1;
                    if (m > 11) { m = 0; y++; }
                    inMonth = false;
                } else {
                    dayNum = i - startOffset + 1;
                }

                const colIndex = i % 7;
                const isWeekend = colIndex >= 5;
                const iso = toIso(y, m, dayNum);
                const dayEvents = eventsByDate[iso] || [];
                const activeCount = activeOn(iso).length;
                const isToday = iso === todayStr;
                const isSelected = iso === selectedDate;

                const classes = [
                    'surma-cal-cell',
                    compact ? 'is-compact' : 'is-full',
                    inMonth ? '' : 'is-outside',
                    isWeekend ? 'is-weekend' : '',
                    activeCount > 0 ? 'is-active-range' : '',
                    isToday ? 'is-today' : '',
                    isSelected ? 'is-selected' : '',
                ].filter(Boolean).join(' ');

                if (compact) {
                    const hasInterview = dayEvents.some(e => e.type === 'interview');
                    const hasMulai = dayEvents.some(e => e.type === 'mulai');
                    const hasSelesai = dayEvents.some(e => e.type === 'selesai');

                    let dots = '';
                    if (hasInterview) dots += `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-white' : 'bg-blue-500'}"></span>`;
                    if (hasMulai) dots += `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-emerald-200' : 'bg-emerald-500'}"></span>`;
                    if (hasSelesai) dots += `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-amber-200' : 'bg-amber-500'}"></span>`;

                    html += `
                        <button type="button" data-date="${iso}" class="${classes}" title="${dayEvents.length} agenda · ${activeCount} aktif">
                            <span class="surma-cal-daynum">${dayNum}</span>
                            <span class="mt-0.5 flex min-h-[6px] items-center justify-center gap-0.5">${dots}</span>
                        </button>
                    `;
                } else {
                    const maxChips = 2;
                    let chipsHtml = '';
                    dayEvents.slice(0, maxChips).forEach(ev => {
                        const chipType = ev.type === 'interview'
                            ? 'is-interview'
                            : (ev.type === 'mulai' ? 'is-mulai' : 'is-selesai');
                        const prefix = ev.type === 'interview' ? 'IV' : (ev.type === 'mulai' ? 'Mulai' : 'Selesai');
                        chipsHtml += `<span class="surma-cal-chip ${chipType}" title="${escapeHtml(ev.label + ' — ' + ev.name)}">${prefix}: ${escapeHtml(shortFirstName(ev.name))}</span>`;
                    });

                    if (dayEvents.length > maxChips) {
                        chipsHtml += `<span class="block px-1 text-[10px] font-semibold" style="color:${isSelected ? 'rgba(255,255,255,0.85)' : 'var(--cal-muted)'}">+${dayEvents.length - maxChips} lagi</span>`;
                    }

                    const activeBadge = activeCount > 0
                        ? `<span class="hidden rounded px-1 text-[9px] font-bold sm:inline" style="background:${isSelected ? 'rgba(255,255,255,0.2)' : 'transparent'}; color:${isSelected ? '#fff' : 'var(--cal-muted)'}">${activeCount}</span>`
                        : '';

                    // Mobile compact dots fallback
                    let mobileDots = '';
                    if (dayEvents.length > 0) {
                        const hasIv = dayEvents.some(e => e.type === 'interview');
                        const hasM = dayEvents.some(e => e.type === 'mulai');
                        const hasS = dayEvents.some(e => e.type === 'selesai');
                        mobileDots = `<div class="mt-auto flex items-center justify-center gap-0.5 pt-1 sm:hidden">
                            ${hasIv ? `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-white' : 'bg-blue-500'}"></span>` : ''}
                            ${hasM ? `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-emerald-200' : 'bg-emerald-500'}"></span>` : ''}
                            ${hasS ? `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-amber-200' : 'bg-amber-500'}"></span>` : ''}
                        </div>`;
                    }

                    html += `
                        <button type="button" data-date="${iso}" class="${classes}">
                            <div class="mb-1 flex items-center justify-between gap-1">
                                <span class="surma-cal-daynum">${dayNum}</span>
                                ${activeBadge}
                            </div>
                            <div class="hidden w-full flex-col gap-1 sm:flex">
                                ${chipsHtml}
                            </div>
                            ${mobileDots}
                        </button>
                    `;
                }
            }

            gridEl.innerHTML = html;

            gridEl.querySelectorAll('button[data-date]').forEach(btn => {
                btn.addEventListener('click', () => {
                    selectedDate = btn.getAttribute('data-date');
                    const [sy, sm] = selectedDate.split('-').map(Number);
                    viewYear = sy;
                    viewMonth = sm - 1;
                    renderGrid();
                    renderDetails();
                });
            });
        }

        root.querySelector('[data-cal-prev]').addEventListener('click', () => {
            viewMonth--;
            if (viewMonth < 0) { viewMonth = 11; viewYear--; }
            renderGrid();
        });

        root.querySelector('[data-cal-next]').addEventListener('click', () => {
            viewMonth++;
            if (viewMonth > 11) { viewMonth = 0; viewYear++; }
            renderGrid();
        });

        root.querySelector('[data-cal-today]').addEventListener('click', () => {
            viewYear = tY;
            viewMonth = tM - 1;
            selectedDate = todayStr;
            renderGrid();
            renderDetails();
        });

        renderGrid();
        renderDetails();
    };
</script>
@endpush
@endonce

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.initSurmaCalendar(@json($calId), @json($calendarData), @json($isCompact));
    });
</script>
@endpush
