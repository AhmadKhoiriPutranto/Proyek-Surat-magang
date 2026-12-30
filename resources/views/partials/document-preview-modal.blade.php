<!-- Reusable Inline Document Preview Modal -->
<div id="doc-preview-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/75 p-3 backdrop-blur-xs sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-labelledby="doc-preview-title"
     onclick="if (event.target === this) window.closeDocPreview()">
    <div class="flex h-[88vh] w-full max-w-5xl flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl">
        <!-- Modal Header -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-50 px-4 py-3 sm:px-5">
            <div class="min-w-0 flex-1">
                <h3 id="doc-preview-title" class="truncate text-sm font-bold text-slate-900">Pratinjau Dokumen</h3>
                <p id="doc-preview-meta" class="truncate text-xs text-slate-500"></p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <a id="doc-preview-newtab" href="#" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    <span class="hidden sm:inline">Tab Baru</span>
                </a>
                <a id="doc-preview-download" href="#"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span class="hidden sm:inline">Unduh</span>
                </a>
                <button type="button" onclick="window.closeDocPreview()"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-600 hover:bg-rose-50 hover:border-rose-200 hover:text-rose-700"
                        aria-label="Tutup">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <div id="doc-preview-body" class="relative flex flex-1 items-center justify-center overflow-auto bg-slate-100 p-2 sm:p-4"></div>
    </div>
</div>

@once
@push('scripts')
<script>
    window.openDocPreview = function (btn) {
        const title = btn.getAttribute('data-title') || 'Pratinjau Dokumen';
        const fileName = btn.getAttribute('data-filename') || '';
        const size = btn.getAttribute('data-size') || '';
        const previewUrl = btn.getAttribute('data-preview-url');
        const downloadUrl = btn.getAttribute('data-download-url');
        const ext = (fileName.split('.').pop() || '').toLowerCase();

        const modal = document.getElementById('doc-preview-modal');
        const titleEl = document.getElementById('doc-preview-title');
        const metaEl = document.getElementById('doc-preview-meta');
        const newTabEl = document.getElementById('doc-preview-newtab');
        const downloadEl = document.getElementById('doc-preview-download');
        const bodyEl = document.getElementById('doc-preview-body');

        titleEl.textContent = title;
        metaEl.textContent = fileName + (size ? ' · ' + size : '');
        newTabEl.href = previewUrl;
        downloadEl.href = downloadUrl;
        bodyEl.innerHTML = '';

        const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(ext);
        const isInlineDoc = ['pdf', 'txt'].includes(ext);

        if (isImage) {
            const img = document.createElement('img');
            img.src = previewUrl;
            img.alt = title;
            img.className = 'max-h-full max-w-full rounded-lg border border-slate-200 bg-white object-contain shadow-sm';
            bodyEl.appendChild(img);
        } else if (isInlineDoc) {
            const iframe = document.createElement('iframe');
            iframe.src = previewUrl;
            iframe.title = title;
            iframe.className = 'h-full w-full rounded-lg border border-slate-200 bg-white';
            bodyEl.appendChild(iframe);
        } else {
            const box = document.createElement('div');
            box.className = 'max-w-md rounded-xl border border-slate-200 bg-white p-6 text-center shadow-sm';
            box.innerHTML = `
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-900">Format .${ext.toUpperCase() || 'FILE'} tidak dapat dipratinjau langsung</p>
                <p class="mt-1 text-xs text-slate-500">Silakan unduh file ini untuk membukanya menggunakan Microsoft Word atau aplikasi terkait.</p>
                <a href="${downloadUrl}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-[#206bc4] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1a569d]">
                    Unduh Dokumen
                </a>
            `;
            bodyEl.appendChild(box);
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    window.closeDocPreview = function () {
        const modal = document.getElementById('doc-preview-modal');
        const bodyEl = document.getElementById('doc-preview-body');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        bodyEl.innerHTML = '';
        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.closeDocPreview();
        }
    });
</script>
@endpush
@endonce
