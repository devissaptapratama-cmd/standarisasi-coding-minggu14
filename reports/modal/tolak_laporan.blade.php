<div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
    <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
        <h3 class="font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-times-circle text-red-500"></i> Tolak Laporan
        </h3>
        <button type="button" data-modal-close aria-label="Tutup" class="cursor-pointer text-gray-400 hover:text-gray-600 text-xl">&times;</button>
    </div>

    <p class="text-xs text-gray-500 mb-4">
        Laporan: <span id="tolak_kode_tiket" class="font-mono font-bold text-gray-700"></span>
    </p>

    <form id="tolakForm" method="POST" action="" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Alasan Penolakan <span class="text-red-500">*</span></label>
            <textarea name="alasan_penolakan" rows="3" required minlength="5"
                placeholder="Jelaskan alasan penolakan laporan ini..."
                class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-red-300 resize-none"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close class="btn-secondary btn-sm cursor-pointer">Batal</button>
            <button type="submit" class="cursor-pointer px-4 py-2 text-xs font-semibold text-white bg-red-500 hover:bg-red-600 rounded-lg transition-colors">
                <i class="fas fa-times"></i> Tolak Laporan
            </button>
        </div>
    </form>
</div>
