<div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
    <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
        <h3 class="font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-calendar-plus text-blue-600"></i> Jadwalkan Kunjungan
        </h3>
        <button type="button" data-modal-close aria-label="Tutup" class="cursor-pointer text-gray-400 hover:text-gray-600 text-xl">&times;</button>
    </div>

    <p class="text-xs text-gray-500 mb-4">
        Laporan: <span id="jadwal_kode_tiket" class="font-mono font-bold text-gray-700"></span>
    </p>

    <form id="jadwalForm" method="POST" action="" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Petugas Sanitarian <span class="text-red-500">*</span></label>
            <select name="id_operator" required class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-300">
                <option value="" disabled selected>— Pilih Petugas —</option>
                @foreach($sanitarians as $san)
                <option value="{{ $san->id_user }}">
                    {{ $san->nama_lengkap }}{{ $san->wilayah_kerja ? ' — ' . $san->wilayah_kerja : '' }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Kunjungan <span class="text-red-500">*</span></label>
            @include('schedules._date-picker')
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
            <input type="time" name="jam_mulai" required
                class="w-full text-sm rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-300 @error('jam_mulai') border border-red-500 @else border border-gray-200 @enderror">
            @error('jam_mulai')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Kunjungan</label>
            <select name="jenis_kunjungan" class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-300">
                <option value="ikl_laporan_warga" selected>IKL Laporan Warga</option>
                <option value="ikl_rutin_rt">IKL Rutin RT</option>
            </select>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close class="btn-secondary btn-sm cursor-pointer">Batal</button>
            <button type="submit" class="btn-primary btn-sm cursor-pointer">
                <i class="fas fa-calendar-check"></i> Jadwalkan
            </button>
        </div>
    </form>
</div>
