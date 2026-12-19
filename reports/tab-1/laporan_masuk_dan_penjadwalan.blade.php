{{-- Filter Toolbar Tab 1 --}}
@php
    $hasAdvancedLap = collect(['date_from', 'date_to', 'kategori', 'sort'])
        ->contains(fn ($filter) => filled(request($filter)));
    $hasAnyLap = collect(['q', 'status', 'status_laporan', 'id_desa', 'date_from', 'date_to', 'kategori', 'sort'])
        ->contains(fn ($filter) => filled(request($filter)));
@endphp
<form method="GET" action="{{ route('reports.index') }}" id="filter-form-laporan" class="w-full">
    <input type="hidden" name="per_page" value="{{ request('per_page', 20) }}">
    <input type="hidden" name="tab" value="laporan">
    <div class="w-full rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm mb-5">
        <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
            {{-- Search --}}
            <div class="relative min-w-0 flex-1">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Cari kode tiket, pelapor, No WA, deskripsi..."
                    maxlength="100" data-search-safe
                    title="Gunakan huruf, angka, spasi, dan tanda hubung (-) saja"
                    class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 py-2 pl-9 pr-9 text-sm outline-none transition focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-500/20">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fas fa-search text-xs"></i></span>
                @if(request('q'))
                    <button type="button" data-clear-search aria-label="Hapus pencarian" class="absolute right-2 top-1/2 -translate-y-1/2 cursor-pointer text-slate-400 hover:text-slate-600 text-lg leading-none">×</button>
                @endif
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <button type="button" data-toggle-advanced-filter="laporan" data-advanced-open="{{ $hasAdvancedLap ? 'true' : 'false' }}" aria-expanded="{{ $hasAdvancedLap ? 'true' : 'false' }}"
                    class="inline-flex cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                    <i class="fas fa-sliders text-[11px]"></i> Filter Lanjutan
                    @if($hasAdvancedLap)<span class="rounded-full bg-blue-100 px-1.5 text-blue-700">{{ collect(['date_from', 'date_to', 'kategori', 'sort'])->filter(fn ($filter) => filled(request($filter)))->count() }}</span>@endif
                    <i class="fas fa-chevron-down transition-transform duration-200" data-advanced-filter-icon aria-hidden="true"></i>
                </button>
                <button type="submit" class="cursor-pointer rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">Terapkan</button>
                @if($hasAnyLap)
                    <a href="{{ route('reports.index') }}" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </div>
        </div>

        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <select name="status" class="w-full truncate rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20">
                <option value="">Semua Status</option>
                @foreach(['menunggu' => 'Menunggu', 'dibaca' => 'Dibaca', 'dijadwalkan' => 'Dijadwalkan', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $statusValue => $statusLabel)
                    <option value="{{ $statusValue }}" {{ (request('status') ?? request('status_laporan')) === $statusValue ? 'selected' : '' }}>{{ $statusLabel }}</option>
                @endforeach
            </select>
            <select name="id_desa" class="w-full truncate rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20">
                <option value="">Semua Desa</option>
                @foreach($desaList as $desa)
                    <option value="{{ $desa->id_desa }}" {{ request('id_desa') == $desa->id_desa ? 'selected' : '' }}>{{ $desa->nama_desa }}</option>
                @endforeach
            </select>
        </div>

        {{-- Filter Lanjutan --}}
        <div id="advanced-panel-laporan" data-advanced-filter-panel="laporan" class="{{ $hasAdvancedLap ? 'block' : 'hidden' }} mt-3 pt-3 border-t border-slate-100">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Kategori Laporan</label>
                    <select name="kategori" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                        <option value="">Semua Kategori</option>
                        <option value="air_sumur_keruh_berbau" {{ request('kategori') === 'air_sumur_keruh_berbau' ? 'selected' : '' }}>Air Sumur Keruh / Berbau</option>
                        <option value="sarang_nyamuk_dbd"      {{ request('kategori') === 'sarang_nyamuk_dbd'      ? 'selected' : '' }}>Sarang Nyamuk / DBD</option>
                        <option value="jamban_limbah_stbm"     {{ request('kategori') === 'jamban_limbah_stbm'     ? 'selected' : '' }}>Jamban & Limbah (STBM)</option>
                        <option value="tumpukan_sampah"        {{ request('kategori') === 'tumpukan_sampah'        ? 'selected' : '' }}>Tumpukan Sampah</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Urutkan</label>
                    <select name="sort" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                        <option value="">Terbaru (default)</option>
                        <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Terlama</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Dari Tanggal Lapor</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Sampai Tanggal Lapor</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                </div>
            </div>
        </div>
    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
        <div class="flex flex-wrap items-center gap-1.5 text-xs">
@if($hasAnyLap)
    <span class="text-slate-500 font-medium">Filter aktif:</span>
    @if(request('q'))
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-medium">
            Cari: "{{ request('q') }}"
            <a href="{{ request()->fullUrlWithQuery(['q' => null]) }}" class="hover:text-red-600 ml-0.5">×</a>
        </span>
    @endif
    @if(request('status') || request('status_laporan'))
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 font-medium">
            Status: {{ ucfirst(request('status', request('status_laporan'))) }}
            <a href="{{ request()->fullUrlWithQuery(['status' => null, 'status_laporan' => null, 'page_aktif' => null]) }}" class="hover:text-red-600 ml-0.5">×</a>
        </span>
    @endif
    @if(request('id_desa'))
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 font-medium">
            Desa: {{ $desaList->firstWhere('id_desa', request('id_desa'))?->nama_desa ?? request('id_desa') }}
            <a href="{{ request()->fullUrlWithQuery(['id_desa' => null]) }}" class="hover:text-red-600 ml-0.5">×</a>
        </span>
    @endif
    @if(request('kategori'))
        @php $kategoriLabels = ['air_sumur_keruh_berbau'=>'Air Sumur Keruh / Berbau','sarang_nyamuk_dbd'=>'Sarang Nyamuk / DBD','jamban_limbah_stbm'=>'Jamban & Limbah (STBM)','tumpukan_sampah'=>'Tumpukan Sampah']; @endphp
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 font-medium">
            Kategori: {{ $kategoriLabels[request('kategori')] ?? request('kategori') }}
            <a href="{{ request()->fullUrlWithQuery(['kategori' => null]) }}" class="hover:text-red-600 ml-0.5">×</a>
        </span>
    @endif
    @if(request('date_from'))
        <a href="{{ request()->fullUrlWithQuery(['date_from' => null, 'page_aktif' => null]) }}" class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-700">Dari: {{ request('date_from') }} <span aria-hidden="true">×</span></a>
    @endif
    @if(request('date_to'))
        <a href="{{ request()->fullUrlWithQuery(['date_to' => null, 'page_aktif' => null]) }}" class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-700">Sampai: {{ request('date_to') }} <span aria-hidden="true">×</span></a>
    @endif
    @if(request('sort'))
        <a href="{{ request()->fullUrlWithQuery(['sort' => null, 'page_aktif' => null]) }}" class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-700">Urutan: Terlama <span aria-hidden="true">×</span></a>
    @endif
@else
    <span class="text-slate-400">Tidak ada filter aktif</span>
@endif
        </div>
        <span class="text-xs font-medium text-slate-500">Ditemukan {{ $laporanAktif->total() }} laporan</span>
    </div>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="font-bold text-gray-800">Laporan Masuk</h3>
            <p class="text-xs text-gray-400 mt-0.5">Laporan berstatus menunggu verifikasi dan dijadwalkan</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Pelapor</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Jadwal Kunjungan</th>
                    <th>Tanggal Lapor</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanAktif as $laporan)
                <tr>
                    {{-- Kode Tiket --}}
                    <td>
                        <span class="font-mono text-xs font-bold text-gray-600 bg-gray-100 px-2 py-1 rounded">
                            {{ $laporan->kode_tiket }}
                        </span>
                    </td>

                    {{-- Pelapor --}}
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 medical-gradient rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0">
                                {{ strtoupper(substr($laporan->nama_pelapor, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-700 truncate">{{ $laporan->nama_pelapor }}</p>
                                @if($laporan->no_wa)
                                <p class="text-xs text-gray-400">{{ $laporan->no_wa }}</p>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- Lokasi --}}
                    <td>
                        <p class="text-sm text-gray-600">{{ $laporan->desa?->nama_desa ?? '-' }}</p>
                        <p class="text-xs text-gray-400">RT {{ $laporan->rt }} / RW {{ $laporan->rw }}</p>
                    </td>

                    {{-- Status --}}
                    <td>
                        @php
                            $statusMap = [
                                'menunggu'    => ['badge-pending',  'Menunggu'],
                                'dibaca'      => ['badge-progress', 'Dibaca'],
                                'diterima'    => ['badge-progress', 'Diterima'],
                                'dijadwalkan' => ['badge-assigned', 'Dijadwalkan'],
                            ];
                            [$badgeClass, $statusLabel] = $statusMap[$laporan->status_laporan] ?? ['badge-pending', $laporan->status_laporan];
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                    </td>

                    {{-- Jadwal Kunjungan --}}
                    <td>
                        @if($laporan->jadwal)
                            <div class="text-xs">
                                <p class="font-semibold text-blue-600">
                                    {{ $laporan->jadwal->tanggal_kunjungan?->format('d M Y') }}
                                    @if($laporan->jadwal->jam_mulai)
                                        <br><span class="text-[10px] bg-blue-100 text-blue-800 px-1.5 py-0.5 rounded">{{ \Carbon\Carbon::parse($laporan->jadwal->jam_mulai)->format('H:i') }}</span>
                                    @endif
                                </p>
                                <p class="text-gray-400">{{ $laporan->jadwal->operator?->nama_lengkap ?? '-' }}</p>
                            </div>
                        @else
                            <span class="text-xs text-gray-400 italic">Belum dijadwalkan</span>
                        @endif
                    </td>

                    {{-- Tanggal Lapor --}}
                    <td>
                        <span class="text-xs text-gray-400">
                            {{ $laporan->created_at ? \Carbon\Carbon::parse($laporan->created_at)->format('d M Y') : '-' }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="text-center">
                        <div class="flex items-center justify-center gap-2 flex-wrap">
                            {{-- Tombol Detail --}}
                            <button type="button"
                                data-action="report-detail"
                                data-ticket="{{ $laporan->kode_tiket }}"
                                data-reporter="{{ $laporan->nama_pelapor }}"
                                data-phone="{{ $laporan->no_wa }}"
                                data-village="{{ $laporan->desa?->nama_desa ?? '' }}"
                                data-rt="{{ $laporan->rt }}"
                                data-rw="{{ $laporan->rw }}"
                                data-description="{{ $laporan->deskripsi }}"
                                data-status="{{ $laporan->status_laporan }}"
                                data-created-at="{{ $laporan->created_at ? \Carbon\Carbon::parse($laporan->created_at)->format('d M Y') : '-' }}"
                                data-photo-url="{{ $laporan->foto_bukti_url ?? '' }}"
                                data-inspection-photo-url="{{ $laporan->jadwal?->inspeksiIkl?->foto_bukti_url ?? '' }}"
                                class="btn-secondary btn-sm cursor-pointer" title="Lihat Detail">
                                <i class="fas fa-eye text-gray-500"></i>
                            </button>

                            {{-- Tombol Jadwalkan (hanya jika belum dijadwalkan) --}}
                            @if(in_array($laporan->status_laporan, ['menunggu', 'dibaca', 'diterima']))
                            <button type="button"
                                data-action="report-schedule"
                                data-url="{{ route('reports.jadwalkan', $laporan->id_laporan) }}"
                                data-ticket="{{ $laporan->kode_tiket }}"
                                class="btn-secondary btn-sm cursor-pointer text-blue-600" title="Jadwalkan Kunjungan">
                                <i class="fas fa-calendar-plus"></i>
                            </button>
                            @endif

                            {{-- Tombol Tolak --}}
                            @if(in_array($laporan->status_laporan, ['menunggu', 'dibaca', 'diterima']))
                            <button type="button"
                                data-action="report-reject"
                                data-url="{{ route('reports.tolak', $laporan->id_laporan) }}"
                                data-ticket="{{ $laporan->kode_tiket }}"
                                class="btn-secondary btn-sm cursor-pointer text-red-600" title="Tolak Laporan">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-12">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-inbox text-2xl text-gray-300"></i>
                            </div>
                            <p class="text-gray-400 font-medium">Tidak ada laporan aktif</p>
                            <p class="text-xs text-gray-300">Semua laporan sudah diproses atau belum ada laporan masuk</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex flex-col gap-3 border-t border-gray-100 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        @include('partials.pagination-circles', ['paginator' => $laporanAktif, 'showPerPage' => true])
    </div>
</div>

