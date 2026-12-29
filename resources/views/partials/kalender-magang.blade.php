@php
    $calId = $id ?? 'surma-cal';
    $isCompact = $compact ?? false;
@endphp

<div id="{{ $calId }}" class="{{ $isCompact ? '' : 'neo-card p-5 sm:p-6' }}">
    <!-- Calendar Header -->
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h{{ $isCompact ? '3' : '2' }} class="{{ $isCompact ? 'text-sm' : 'text-base' }} font-bold text-white">
                Kalender Jadwal Magang
            </h{{ $isCompact ? '3' : '2' }}>
            @unless ($isCompact)
                <p class="mt-0.5 text-xs text-slate-400">Pilih tanggal untuk melihat jadwal mulai, aktif, selesai magang, dan interview.</p>
            @endunless
        </div>

        <div class="flex items-center gap-1.5">
            <button type="button" data-cal-prev class="rounded-lg border border-[#363a56] bg-[#272a3e] px-2.5 py-1 text-xs font-semibold text-slate-200 transition hover:bg-[#323650]" aria-label="Bulan sebelumnya">
                &lsaquo;
            </button>
            <div data-cal-title class="min-w-[125px] text-center text-xs font-bold text-white sm:min-w-[140px]"></div>
            <button type="button" data-cal-next class="rounded-lg border border-[#363a56] bg-[#272a3e] px-2.5 py-1 text-xs font-semibold text-slate-200 transition hover:bg-[#323650]" aria-label="Bulan berikutnya">
                &rsaquo;
            </button>
            <button type="button" data-cal-today class="ml-1 rounded-lg bg-[#7c3aed] px-2.5 py-1 text-xs font-semibold text-white transition hover:bg-[#6d28d9]">
                Hari Ini
            </button>
        </div>
    </div>

    <!-- Legend -->
    <div class="mb-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-slate-400">
        <span class="inline-flex items-center gap-1.5">
            <span class="h-2 w-2 rounded-full bg-[#4f7cff]"></span> Interview
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Mulai Magang
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-2 w-2 rounded-full bg-amber-400"></span> Selesai Magang
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-xs border border-[#3c56a8] bg-[#223266]"></span> Periode Aktif
        </span>
    </div>

    <div class="{{ $isCompact ? 'space-y-3' : 'grid gap-5 lg:grid-cols-12' }}">
        <!-- Calendar Grid -->
        <div class="{{ $isCompact ? '' : 'lg:col-span-8' }}">
            <div class="grid grid-cols-7 overflow-hidden rounded-t-lg border border-[#323650] bg-[#191b28] text-center text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                <div class="border-r border-[#2b2e45] py-1.5">Sen</div>
                <div class="border-r border-[#2b2e45] py-1.5">Sel</div>
                <div class="border-r border-[#2b2e45] py-1.5">Rab</div>
                <div class="border-r border-[#2b2e45] py-1.5">Kam</div>
                <div class="border-r border-[#2b2e45] py-1.5">Jum</div>
                <div class="border-r border-[#2b2e45] py-1.5 text-rose-400">Sab</div>
                <div class="py-1.5 text-rose-400">Min</div>
            </div>
            <div data-cal-grid class="grid grid-cols-7 overflow-hidden rounded-b-lg border-b border-l border-[#323650]"></div>
        </div>

        <!-- Selected Date Details -->
        <div class="{{ $isCompact ? 'rounded-xl border border-[#323650] bg-[#191b28] p-3' : 'flex flex-col rounded-xl border border-[#323650] bg-[#191b28] p-4 lg:col-span-4' }}">
            <div class="flex items-center justify-between gap-2 border-b border-[#2b2e45] pb-2">
                <div data-cal-selected-label class="text-xs font-bold text-white"></div>
                <span data-cal-selected-count class="rounded-md border border-[#363a56] bg-[#24273b] px-2 py-0.5 text-[10px] font-semibold text-slate-300"></span>
            </div>
            <div data-cal-details class="mt-2.5 {{ $isCompact ? 'max-h-36' : 'max-h-72 flex-1' }} space-y-2 overflow-y-auto pr-1 text-xs"></div>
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

        function renderDetails() {
            const [y, m, d] = selectedDate.split('-').map(Number);
            const dt = new Date(y, m - 1, d);
            selectedLabelEl.textContent = `${dayNames[dt.getDay()]}, ${d} ${monthNames[m - 1]} ${y}`;

            const dayEvents = eventsByDate[selectedDate] || [];
            const active = activeOn(selectedDate);
            selectedCountEl.textContent = `${dayEvents.length} agenda · ${active.length} aktif`;

            if (dayEvents.length === 0 && active.length === 0) {
                detailsEl.innerHTML = `<div class="py-4 text-center text-xs text-slate-500">Tidak ada agenda pada tanggal ini.</div>`;
                return;
            }

            let html = '';

            dayEvents.forEach(ev => {
                const badgeClass = ev.type === 'interview'
                    ? 'bg-[#2753c7]/25 text-[#93b4ff] border-[#4f7cff]/30'
                    : (ev.type === 'mulai' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30' : 'bg-amber-500/20 text-amber-300 border-amber-500/30');
                html += `
                    <div class="rounded-lg border border-[#323650] bg-[#24273b] p-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded border px-1.5 py-0.5 text-[10px] font-bold ${badgeClass}">${escapeHtml(ev.label)}</span>
                            ${ev.time ? `<span class="text-[10px] font-semibold text-[#93b4ff]">${escapeHtml(ev.time)}</span>` : ''}
                        </div>
                        <div class="mt-1 font-semibold text-white">${escapeHtml(ev.name)}</div>
                        <div class="text-[11px] text-slate-400">${escapeHtml(ev.subtitle)}</div>
                    </div>
                `;
            });

            if (active.length > 0) {
                html += `<div class="pt-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Periode Magang Aktif (${active.length})</div>`;
                active.forEach(r => {
                    html += `
                        <div class="rounded-lg border border-[#364d94] bg-[#1e2b55] px-2.5 py-2">
                            <div class="font-semibold text-white">${escapeHtml(r.name)}</div>
                            <div class="text-[11px] text-slate-300">${escapeHtml(r.subtitle)}</div>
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

                const iso = toIso(y, m, dayNum);
                const dayEvents = eventsByDate[iso] || [];
                const hasActive = activeOn(iso).length > 0;
                const isToday = iso === todayStr;
                const isSelected = iso === selectedDate;

                const hasInterview = dayEvents.some(e => e.type === 'interview');
                const hasMulai = dayEvents.some(e => e.type === 'mulai');
                const hasSelesai = dayEvents.some(e => e.type === 'selesai');

                const cellHeight = compact ? 'h-9 sm:h-10' : 'h-12 sm:h-14';
                let bg = inMonth
                    ? (hasActive ? 'bg-[#1f2d59] hover:bg-[#27386e]' : 'bg-[#212334] hover:bg-[#2a2d43]')
                    : 'bg-[#181a27]';

                if (isSelected) {
                    bg = 'bg-[#3468e8] text-white';
                } else if (isToday && inMonth) {
                    bg = (hasActive ? 'bg-[#223266]' : 'bg-[#272a3e]') + ' ring-1 ring-inset ring-[#7c3aed]';
                }

                const textColor = isSelected ? 'text-white' : (inMonth ? 'text-slate-100' : 'text-slate-600');

                let dots = '';
                if (hasInterview) dots += `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-white' : 'bg-[#4f7cff]'}"></span>`;
                if (hasMulai) dots += `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-emerald-200' : 'bg-emerald-400'}"></span>`;
                if (hasSelesai) dots += `<span class="h-1.5 w-1.5 rounded-full ${isSelected ? 'bg-amber-200' : 'bg-amber-400'}"></span>`;

                html += `
                    <button type="button" data-date="${iso}"
                        class="flex ${cellHeight} flex-col items-center justify-between border-r border-t border-[#2d3147] p-1 text-center transition ${bg}">
                        <span class="text-xs font-semibold leading-none ${textColor}">${dayNum}</span>
                        <span class="flex min-h-[6px] items-center justify-center gap-0.5">${dots}</span>
                    </button>
                `;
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
