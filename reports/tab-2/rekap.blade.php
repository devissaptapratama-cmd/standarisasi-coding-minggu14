{{-- Filter Toolbar Tab 2 --}}
@php
    $hasAdvancedRekap = collect(['date_from', 'date_to', 'dari_tanggal', 'sampai_tanggal', 'kategori_ikl', 'intervensi', 'id_desa'])
        ->contains(fn ($filter) => filled(request($filter)));
    $hasAnyRekap = collect(['q', 'risiko', 'kategori_risiko', 'date_from', 'date_to', 'dari_tanggal', 'sampai_tanggal', 'kategori_ikl', 'intervensi', 'id_desa', 'id_operator'])
        ->contains(fn ($filter) => filled(request($filter)));
@endphp
<form method="GET" action="{{ route('reports.index') }}" id="filter-form-rekap" class="w-full">
    <input type="hidden" name="tab" value="rekap">
    <input type="hidden" name="per_page" value="{{ request('per_page', 20) }}">
    <div class="w-full rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm mb-5">
        <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
            {{-- Search --}}
            <div class="relative min-w-0 flex-1">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Cari kode tiket, pelapor, rekomendasi..."
                    maxlength="100" data-search-safe
                    title="Gunakan huruf, angka, spasi, dan tanda hubung (-) saja"
                    class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 py-2 pl-9 pr-9 text-sm outline-none transition focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-500/20">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><i class="fas fa-search text-xs"></i></span>
                @if(request('q'))
                    <button type="button" data-clear-search aria-label="Hapus pencarian" class="absolute right-2 top-1/2 -translate-y-1/2 cursor-pointer text-slate-400 hover:text-slate-600 text-lg leading-none">×</button>
                @endif
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <button type="button" data-toggle-advanced-filter="rekap" data-advanced-open="{{ $hasAdvancedRekap ? 'true' : 'false' }}" aria-expanded="{{ $hasAdvancedRekap ? 'true' : 'false' }}"
                    class="inline-flex cursor-pointer items-center gap-1.5 whitespace-nowrap rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                    <i class="fas fa-sliders text-[11px]"></i> Filter Lanjutan
                    @if($hasAdvancedRekap)<span class="rounded-full bg-blue-100 px-1.5 text-blue-700">{{ collect(['date_from', 'date_to', 'dari_tanggal', 'sampai_tanggal', 'kategori_ikl', 'intervensi', 'id_desa'])->filter(fn ($filter) => filled(request($filter)))->count() }}</span>@endif
                    <i class="fas fa-chevron-down transition-transform duration-200" data-advanced-filter-icon aria-hidden="true"></i>
                </button>
                <button type="submit" class="cursor-pointer rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">Terapkan</button>
                <a href="{{ route('reports.export', request()->query()) }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700" title="Ekspor CSV">
                    <i class="fas fa-file-csv mr-1"></i> Ekspor
                </a>
                @if($hasAnyRekap)
                    <a href="{{ route('reports.index') }}?tab=rekap" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </div>
            @error('q')
                <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <select name="risiko" class="w-full truncate rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20">
                <option value="">Semua Risiko</option>
                <option value="aman" {{ (request('risiko') ?? request('kategori_risiko')) === 'aman' ? 'selected' : '' }}>Aman / Rendah</option>
                <option value="risiko_sedang" {{ (request('risiko') ?? request('kategori_risiko')) === 'risiko_sedang' ? 'selected' : '' }}>Risiko Sedang</option>
                <option value="risiko_tinggi" {{ (request('risiko') ?? request('kategori_risiko')) === 'risiko_tinggi' ? 'selected' : '' }}>Risiko Tinggi</option>
                <option value="risiko_amat_tinggi" {{ (request('risiko') ?? request('kategori_risiko')) === 'risiko_amat_tinggi' ? 'selected' : '' }}>Risiko Amat Tinggi</option>
            </select>
            <select name="id_operator" class="w-full truncate rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500/20">
                <option value="">Semua Petugas</option>
                @foreach($sanitarians as $sanitarian)
                    <option value="{{ $sanitarian->id_user }}" {{ request('id_operator') == $sanitarian->id_user ? 'selected' : '' }}>{{ $sanitarian->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>

        {{-- Filter Lanjutan --}}
        <div id="advanced-panel-rekap" data-advanced-filter-panel="rekap" class="{{ $hasAdvancedRekap ? 'block' : 'hidden' }} mt-3 pt-3 border-t border-slate-100">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Desa</label>
                    <select name="id_desa" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                        <option value="">Semua Desa</option>
                        @foreach($desaList as $desa)
                            <option value="{{ $desa->id_desa }}" {{ request('id_desa') == $desa->id_desa ? 'selected' : '' }}>{{ $desa->nama_desa }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Kategori IKL</label>
                    <select name="kategori_ikl" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                        <option value="">Semua Instrumen</option>
                        <option value="sumur_gali" {{ request('kategori_ikl') === 'sumur_gali' ? 'selected' : '' }}>Sumur Gali</option>
                        <option value="sumur_bor" {{ request('kategori_ikl') === 'sumur_bor' ? 'selected' : '' }}>Sumur Bor</option>
                        <option value="sarang_nyamuk_dbd"      {{ request('kategori_ikl') === 'sarang_nyamuk_dbd'      ? 'selected' : '' }}>Sarang Nyamuk / DBD</option>
                        <option value="jamban_limbah_stbm"     {{ request('kategori_ikl') === 'jamban_limbah_stbm'     ? 'selected' : '' }}>Jamban & Limbah</option>
                        <option value="tumpukan_sampah"        {{ request('kategori_ikl') === 'tumpukan_sampah'        ? 'selected' : '' }}>Tumpukan Sampah</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Dari Tanggal IKL</label>
                    <input type="date" name="date_from" value="{{ request('date_from', request('dari_tanggal')) }}"
                        class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Sampai Tanggal IKL</label>
                    <input type="date" name="date_to" value="{{ request('date_to', request('sampai_tanggal')) }}"
                        class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-600 mb-1 block">Intervensi Fisik</label>
                    <select name="intervensi" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 focus:bg-white focus:ring-2 focus:ring-blue-500/20 outline-none">
                        <option value="">Semua</option>
                        <option value="ada" {{ request('intervensi') === 'ada' ? 'selected' : '' }}>Ada Intervensi</option>
                        <option value="tidak" {{ request('intervensi') === 'tidak' ? 'selected' : '' }}>Tanpa Intervensi</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
            <div class="flex flex-wrap items-center gap-1.5 text-xs">
@if($hasAnyRekap)
    <span class="text-slate-500 font-medium">Filter aktif:</span>
    @if(request('q'))
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-medium">
            Cari: "{{ request('q') }}"
            <a href="{{ request()->fullUrlWithQuery(['q' => null, 'tab' => 'rekap']) }}" class="hover:text-red-600 ml-0.5">×</a>
        </span>
    @endif
    @if(request('risiko') ?? request('kategori_risiko'))
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 font-medium">
            Risiko: {{ ucwords(str_replace('_', ' ', request('risiko') ?? request('kategori_risiko'))) }}
            <a href="{{ request()->fullUrlWithQuery(['risiko' => null, 'kategori_risiko' => null, 'page_rekap' => null, 'tab' => 'rekap']) }}" class="hover:text-red-600 ml-0.5">×</a>
        </span>
    @endif
    @foreach(['date_from' => 'Dari', 'dari_tanggal' => 'Dari', 'date_to' => 'Sampai', 'sampai_tanggal' => 'Sampai'] as $dateFilter => $dateLabel)
        @if(request($dateFilter))
            <a href="{{ request()->fullUrlWithQuery([$dateFilter => null, 'page_rekap' => null, 'tab' => 'rekap']) }}" class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-700">{{ $dateLabel }}: {{ request($dateFilter) }} <span aria-hidden="true">×</span></a>
        @endif
    @endforeach
    @if(request('id_desa'))
        <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-700">Desa: {{ $desaList->firstWhere('id_desa', request('id_desa'))?->nama_desa ?? request('id_desa') }} <a href="{{ request()->fullUrlWithQuery(['id_desa' => null, 'page_rekap' => null, 'tab' => 'rekap']) }}" aria-label="Hapus filter desa">×</a></span>
    @endif
    @if(request('kategori_ikl'))
        <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-700">Instrumen: {{ ucwords(str_replace('_', ' ', request('kategori_ikl'))) }} <a href="{{ request()->fullUrlWithQuery(['kategori_ikl' => null, 'page_rekap' => null, 'tab' => 'rekap']) }}" aria-label="Hapus filter instrumen">×</a></span>
    @endif
    @if(request('intervensi'))
        <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-700">Intervensi: {{ request('intervensi') === 'ada' ? 'Ada' : 'Tidak ada' }} <a href="{{ request()->fullUrlWithQuery(['intervensi' => null, 'page_rekap' => null, 'tab' => 'rekap']) }}" aria-label="Hapus filter intervensi">×</a></span>
    @endif
    @if(request('id_operator'))
        <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-700">Petugas: {{ $sanitarians->firstWhere('id_user', request('id_operator'))?->nama_lengkap ?? request('id_operator') }} <a href="{{ request()->fullUrlWithQuery(['id_operator' => null, 'page_rekap' => null, 'tab' => 'rekap']) }}" aria-label="Hapus filter petugas">×</a></span>
    @endif
@else
    <span class="text-slate-400">Tidak ada filter aktif</span>
@endif
            </div>
            <span class="text-xs font-medium text-slate-500">Ditemukan {{ $rekapIkl->total() }} inspeksi</span>
        </div>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-800">Rekap Hasil Inspeksi IKL Air</h3>
        <p class="text-xs text-gray-400 mt-0.5">Data inspeksi kualitas sarana air yang telah selesai diverifikasi</p>
    </div>

    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tiket / Pelapor</th>
                    <th>Lokasi</th>
                    <th>Petugas</th>
                    <th>Tanggal IKL</th>
                    <th>Sarana Air</th>
                    <th>Skor</th>
                    <th>Risiko</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapIkl as $row)
                @php
                    $risikoMap = [
                        'aman'          => ['bg-green-100 text-green-700 border-green-200', '✅ Aman'],
                        'risiko_sedang' => ['bg-yellow-100 text-yellow-700 border-yellow-200', '⚠️ Sedang'],
                        'risiko_tinggi' => ['bg-red-100 text-red-700 border-red-200', '🔴 Tinggi'],
                    ];
                    [$risikoClass, $risikoLabel] = $risikoMap[$row->kategori_risiko] ?? ['bg-gray-100 text-gray-600 border-gray-200', $row->kategori_risiko];
                @endphp
                <tr>
                    {{-- Tiket --}}
                    <td>
                        <span class="font-mono text-xs font-bold text-gray-600 bg-gray-100 px-2 py-1 rounded block mb-1">
                            {{ $row->kode_tiket }}
                        </span>
                        <p class="text-sm font-medium text-gray-700">{{ $row->nama_pelapor }}</p>
                    </td>

                    {{-- Lokasi --}}
                    <td>
                        <p class="text-sm text-gray-600">{{ $row->nama_desa ?? '-' }}</p>
                        <p class="text-xs text-gray-400">RT {{ $row->rt }} / RW {{ $row->rw }}</p>
                    </td>

                    {{-- Petugas --}}
                    <td>
                        <p class="text-sm font-medium text-gray-700">{{ $row->nama_petugas }}</p>
                        <p class="text-xs text-gray-400">{{ $row->wilayah_kerja }}</p>
                    </td>

                    {{-- Tanggal IKL --}}
                    <td>
                        <p class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($row->tanggal_kunjungan)->format('d M Y') }}</p>
                    </td>

                    {{-- Jenis Sarana --}}
                    <td>
                        <span class="text-xs font-medium text-gray-600 bg-gray-100 px-2 py-1 rounded capitalize">
                            {{ str_replace('_', ' ', $row->jenis_sarana_air) }}
                        </span>
                        <p class="text-xs text-gray-400 mt-1">Jarak: {{ $row->jarak_sumber_pencemar }}m</p>
                    </td>

                    {{-- Skor --}}
                    <td class="text-center">
                        <span class="text-lg font-bold {{ $row->total_skor_ya >= 3 ? 'text-red-600' : ($row->total_skor_ya >= 1 ? 'text-yellow-600' : 'text-green-600') }}">
                            {{ $row->total_skor_ya }}
                        </span>
                        <span class="text-xs text-gray-400">/5</span>
                    </td>

                    {{-- Risiko --}}
                    <td>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $risikoClass }}">
                            {{ $risikoLabel }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="text-center">
                        <a href="{{ route('inspeksi.show', $row->id_inspeksi) }}"
                            class="btn-secondary btn-sm" title="Lihat Detail Inspeksi">
                            <i class="fas fa-eye text-gray-500"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-12">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-flask text-2xl text-gray-300"></i>
                            </div>
                            <p class="text-gray-400 font-medium">Belum ada data inspeksi</p>
                            <p class="text-xs text-gray-300">Data akan muncul setelah petugas mengisi form IKL</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex flex-col gap-3 border-t border-gray-100 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        @include('partials.pagination-circles', ['paginator' => $rekapIkl, 'showPerPage' => true])
    </div>
</div>
