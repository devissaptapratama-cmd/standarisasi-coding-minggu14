@extends('layouts.app')

@section('title', 'Laporan & Hasil IKL Air')
@section('page-title', 'Laporan & Hasil IKL Air')
@section('page-subtitle', 'Kelola laporan warga, penjadwalan, dan rekap inspeksi kualitas air')

@section('content')
<div class="space-y-6 fade-in">

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- SUMMARY CARDS                                                --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach([
            ['label' => 'Total',       'value' => $summary['total'],       'bg' => 'bg-slate-50',   'text' => 'text-slate-600',  'icon' => 'fa-file-alt'],
            ['label' => 'Menunggu',    'value' => $summary['menunggu'],    'bg' => 'bg-yellow-50',  'text' => 'text-yellow-600', 'icon' => 'fa-clock'],
            ['label' => 'Dijadwalkan', 'value' => $summary['dijadwalkan'], 'bg' => 'bg-blue-50',    'text' => 'text-blue-600',   'icon' => 'fa-calendar-check'],
            ['label' => 'Selesai',     'value' => $summary['selesai'],     'bg' => 'bg-green-50',   'text' => 'text-green-600',  'icon' => 'fa-check-circle'],
            ['label' => 'Ditolak',     'value' => $summary['ditolak'],     'bg' => 'bg-red-50',     'text' => 'text-red-600',    'icon' => 'fa-times-circle'],
        ] as $s)
        <div class="card relative overflow-hidden p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 {{ $s['bg'] }} rounded-xl flex items-center justify-center shrink-0">
                    <i class="fas {{ $s['icon'] }} {{ $s['text'] }}"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xl font-bold text-gray-800">{{ $s['value'] }}</p>
                    <p class="text-xs text-gray-400 font-medium truncate">{{ $s['label'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- TAB UI                                                        --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div x-data="{ tab: 'laporan' }">

        {{-- Tab Buttons --}}
        <div class="flex gap-2 border-b border-gray-200 mb-6">
            <button type="button" id="tab-btn-laporan"
                @click="tab = 'laporan'"
                :class="tab === 'laporan'
                    ? 'border-b-2 border-ocean-600 text-ocean-700 font-semibold'
                    : 'text-gray-500 hover:text-gray-700'"
                class="flex cursor-pointer items-center gap-2 pb-3 px-1 text-sm transition-colors">
                <i class="fas fa-inbox"></i>
                Laporan Masuk & Penjadwalan
                @if($summary['menunggu'] > 0)
                <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold bg-yellow-100 text-yellow-700 rounded-full">
                    {{ $summary['menunggu'] }}
                </span>
                @endif
            </button>
            <button type="button" id="tab-btn-rekap"
                @click="tab = 'rekap'"
                :class="tab === 'rekap'
                    ? 'border-b-2 border-ocean-600 text-ocean-700 font-semibold'
                    : 'text-gray-500 hover:text-gray-700'"
                class="flex cursor-pointer items-center gap-2 pb-3 px-1 text-sm transition-colors">
                <i class="fas fa-flask"></i>
                Rekap Hasil Inspeksi IKL Air
                <span class="inline-flex items-center justify-center px-2 h-5 text-xs font-bold bg-green-100 text-green-700 rounded-full">
                    {{ $summary['selesai'] }}
                </span>
            </button>
        </div>

        {{-- ════════════════════════════════════ --}}
        {{-- TAB 1: LAPORAN MASUK & PENJADWALAN  --}}
        {{-- ════════════════════════════════════ --}}
        <div x-show="tab === 'laporan'" x-transition.opacity>
            @include('reports.tab-1.laporan_masuk_dan_penjadwalan')
        </div>

        {{-- ════════════════════════════════════ --}}
        {{-- TAB 2: REKAP HASIL INSPEKSI IKL AIR --}}
        {{-- ════════════════════════════════════ --}}
        <div x-show="tab === 'rekap'" x-transition.opacity x-cloak>
            @include('reports.tab-2.rekap')
        </div>

    </div>{{-- end x-data tab --}}
</div>

{{-- ════════════════════════════════════════ --}}
{{-- MODAL: JADWALKAN KUNJUNGAN              --}}
{{-- ════════════════════════════════════════ --}}
<div id="jadwalModal" data-modal-backdrop aria-hidden="true" role="dialog" aria-modal="true" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm items-center justify-center p-4">
    @include('reports.modal.jadwal_kunjungan')
</div>

{{-- ════════════════════════════════════════ --}}
{{-- MODAL: TOLAK LAPORAN                    --}}
{{-- ════════════════════════════════════════ --}}
<div id="tolakModal" data-modal-backdrop aria-hidden="true" role="dialog" aria-modal="true" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm items-center justify-center p-4">
    @include('reports.modal.tolak_laporan')
</div>

{{-- ════════════════════════════════════════ --}}
{{-- MODAL: DETAIL LAPORAN                   --}}
{{-- ════════════════════════════════════════ --}}
<div id="detailModal" data-modal-backdrop aria-hidden="true" role="dialog" aria-modal="true" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm items-center justify-center p-4">
    @include('reports.modal.detail_laporan')
</div>
@endsection

@section('modals')
    @include('partials.image-viewer')
@endsection

@section('scripts')
<script>
const STATUS_MAP = {
    menunggu:    { label: '⏳ Menunggu',    cls: 'bg-yellow-100 text-yellow-700 border-yellow-200' },
    dibaca:      { label: '👁 Dibaca',      cls: 'bg-blue-100 text-blue-700 border-blue-200' },
    diterima:    { label: '✅ Diterima',    cls: 'bg-green-100 text-green-700 border-green-200' },
    dijadwalkan: { label: '📅 Dijadwalkan', cls: 'bg-indigo-100 text-indigo-700 border-indigo-200' },
    selesai:     { label: '🎉 Selesai',     cls: 'bg-emerald-100 text-emerald-700 border-emerald-200' },
    ditolak:     { label: '❌ Ditolak',     cls: 'bg-red-100 text-red-700 border-red-200' },
};

const reportModalIds = ['jadwalModal', 'tolakModal', 'detailModal'];

function showModal(id) {
    const modal = document.getElementById(id);
    if (!modal) {
        return;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.setAttribute('aria-hidden', 'false');
}

function hideModal(id) {
    const modal = document.getElementById(id);
    if (!modal) {
        return;
    }

    modal.classList.add('hidden');
    modal.classList.remove('flex');
    modal.setAttribute('aria-hidden', 'true');
}

/**
 * Menampilkan atau menyembunyikan foto pada modal detail laporan.
 * @param {{containerId: string, imageId: string, triggerId: string, url?: string, caption: string}} options
 */
function setModalPhoto({ containerId, imageId, triggerId, url, caption }) {
    const container = document.getElementById(containerId);
    const trigger = document.getElementById(triggerId);

    if (!url) {
        container.classList.add('hidden');
        trigger.removeAttribute('data-image-url');
        trigger.removeAttribute('data-image-caption');
        return;
    }

    document.getElementById(imageId).src = url;
    trigger.dataset.imageUrl = url;
    trigger.dataset.imageCaption = caption;
    container.classList.remove('hidden');
}

function showReportDetail(button) {
    const report = button.dataset;
    document.getElementById('detail_kode').textContent = report.ticket || '-';
    document.getElementById('detail_pelapor').textContent = report.reporter || '-';
    document.getElementById('detail_wa').textContent = report.phone || 'Tidak tersedia';
    document.getElementById('detail_lokasi').textContent =
        (report.village || '-') + ' RT ' + (report.rt || '-') + ' / RW ' + (report.rw || '-');
    document.getElementById('detail_deskripsi').textContent = report.description || 'Tidak ada deskripsi.';
    document.getElementById('detail_tanggal').textContent = report.createdAt || '-';

    const statusEl = document.getElementById('detail_status');
    const status = STATUS_MAP[report.status] || {
        label: report.status || '-',
        cls: 'bg-gray-100 text-gray-600 border-gray-200',
    };
    statusEl.textContent = status.label;
    statusEl.className = 'inline-block mt-0.5 text-xs font-semibold px-2 py-1 rounded-full border ' + status.cls;

    setModalPhoto({
        containerId: 'detail_foto_container',
        imageId: 'detail_foto',
        triggerId: 'detail_foto_trigger',
        url: report.photoUrl,
        caption: `Foto bukti laporan ${report.ticket || ''}`,
    });
    setModalPhoto({
        containerId: 'detail_foto_inspeksi_container',
        imageId: 'detail_foto_inspeksi',
        triggerId: 'detail_foto_inspeksi_trigger',
        url: report.inspectionPhotoUrl,
        caption: `Foto bukti kunjungan petugas ${report.ticket || ''}`,
    });

    showModal('detailModal');
}

document.addEventListener('click', event => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const actionButton = event.target.closest('[data-action]');
    if (actionButton) {
        switch (actionButton.dataset.action) {
            case 'report-detail':
                showReportDetail(actionButton);
                break;
            case 'report-schedule': {
                const form = document.getElementById('jadwalForm');
                form.reset();
                form.action = actionButton.dataset.url;
                document.getElementById('jadwal_kode_tiket').textContent = actionButton.dataset.ticket || '';
                showModal('jadwalModal');
                break;
            }
            case 'report-reject': {
                const form = document.getElementById('tolakForm');
                form.action = actionButton.dataset.url;
                form.elements.namedItem('alasan_penolakan').value = '';
                document.getElementById('tolak_kode_tiket').textContent = actionButton.dataset.ticket || '';
                showModal('tolakModal');
                break;
            }
        }
    }

    const clearSearchButton = event.target.closest('[data-clear-search]');
    if (clearSearchButton) {
        const form = clearSearchButton.closest('form');
        const query = form?.elements.namedItem('q');
        if (form && query) {
            query.value = '';
            form.requestSubmit();
        }
    }

    const filterButton = event.target.closest('[data-toggle-advanced-filter]');
    if (filterButton) {
        const panel = document.getElementById(`advanced-panel-${filterButton.dataset.toggleAdvancedFilter}`);
        if (panel) {
            const isOpen = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isOpen);
            filterButton.setAttribute('aria-expanded', String(isOpen));
            filterButton.querySelector('[data-advanced-filter-icon]')?.classList.toggle('rotate-180', isOpen);
        }
    }

    const closeButton = event.target.closest('[data-modal-close]');
    if (closeButton) {
        const modal = closeButton.closest('[data-modal-backdrop]');
        if (modal) {
            hideModal(modal.id);
        }
    }

    if (event.target.matches('[data-modal-backdrop]')) {
        hideModal(event.target.id);
    }
});

window.setupScheduleCalendars();

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        reportModalIds.forEach(hideModal);
    }
});

// ── Buka tab rekap jika dari URL ?tab=rekap ───────────────────────
@if(request('tab') === 'rekap')
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        document.getElementById('tab-btn-rekap')?.click();
    }, 50);
});
@endif
</script>
@endsection
