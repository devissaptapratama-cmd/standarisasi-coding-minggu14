<div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl max-h-[90vh] overflow-y-auto">
    <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
        <h3 class="font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-file-alt text-blue-600"></i>
            Detail Laporan <span id="detail_kode" class="font-mono text-blue-600 text-sm"></span>
        </h3>
        <button type="button" data-modal-close aria-label="Tutup" class="cursor-pointer text-gray-400 hover:text-gray-600 text-xl">&times;</button>
    </div>

    <div class="space-y-3 text-sm">
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                <p class="text-xs text-gray-400 font-medium">Pelapor</p>
                <p id="detail_pelapor" class="font-semibold text-gray-700 mt-0.5">-</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                <p class="text-xs text-gray-400 font-medium">No. WhatsApp</p>
                <p id="detail_wa" class="font-semibold text-gray-700 mt-0.5">-</p>
            </div>
        </div>
        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
            <p class="text-xs text-gray-400 font-medium">Lokasi</p>
            <p id="detail_lokasi" class="font-semibold text-gray-700 mt-0.5">-</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
            <p class="text-xs text-gray-400 font-medium mb-1">Deskripsi Masalah</p>
            <p id="detail_deskripsi" class="text-gray-600 text-xs leading-relaxed">-</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                <p class="text-xs text-gray-400 font-medium">Status</p>
                <span id="detail_status" class="inline-block mt-0.5 text-xs font-semibold px-2 py-1 rounded-full border">-</span>
            </div>
            <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                <p class="text-xs text-gray-400 font-medium">Tanggal Lapor</p>
                <p id="detail_tanggal" class="font-semibold text-gray-700 mt-0.5">-</p>
            </div>
        </div>
        <div id="detail_foto_container" class="hidden">
            <p class="text-xs text-gray-400 font-medium mb-2">Foto Bukti</p>
            <button id="detail_foto_trigger" type="button" data-image-viewer-trigger
                class="relative group cursor-pointer overflow-hidden rounded-xl block focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                aria-label="Lihat foto bukti">
                <img id="detail_foto" src="" alt="Foto Bukti" class="rounded-xl max-h-48 object-cover border border-gray-200">
                <span class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-black/40 text-white opacity-0 transition-opacity duration-200 group-hover:opacity-100 group-focus-visible:opacity-100">
                    <span class="rounded-full bg-white/20 p-3 backdrop-blur-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-6.75 9.75-6.75S21.75 12 21.75 12s-3.5 6.75-9.75 6.75S2.25 12 2.25 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </span>
                    <span class="text-xs font-semibold">Lihat Foto</span>
                </span>
            </button>
        </div>
        <div id="detail_foto_inspeksi_container" class="hidden border-t border-gray-100 pt-3">
            <p class="text-xs text-gray-400 font-medium mb-2">Foto Bukti Kunjungan Petugas</p>
            <button id="detail_foto_inspeksi_trigger" type="button" data-image-viewer-trigger
                class="relative group cursor-pointer overflow-hidden rounded-xl block focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                aria-label="Lihat foto bukti kunjungan petugas">
                <img id="detail_foto_inspeksi" src="" alt="Foto Bukti Kunjungan Petugas" class="w-full rounded-xl max-h-48 object-cover border border-gray-200">
                <span class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-black/40 text-white opacity-0 transition-opacity duration-200 group-hover:opacity-100 group-focus-visible:opacity-100">
                    <i class="fas fa-eye text-lg" aria-hidden="true"></i>
                    <span class="text-xs font-semibold">Lihat Foto Kunjungan</span>
                </span>
            </button>
        </div>
    </div>

    <div class="flex justify-end mt-4">
        <button type="button" data-modal-close class="btn-secondary btn-sm cursor-pointer">Tutup</button>
    </div>
</div>
