@if($showModalRestock)
<div class="wr-unified fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 font-body">
    <div class="w-full max-w-md bg-white border-2 border-secondary rounded-2xl shadow-[6px_6px_0px_#232323] overflow-hidden">
        <!-- HEADER MODAL -->
        <div class="flex items-center justify-between px-5 py-3.5 bg-primary border-b-2 border-secondary">
            <h3 class="text-sm sm:text-base font-black text-secondary uppercase font-headline">
                 Restok Cepat Barang
            </h3>
            <button type="button" wire:click="$set('showModalRestock', false)" class="w-7 h-7 bg-white border-2 border-secondary rounded-lg font-black text-xs flex items-center justify-center cursor-pointer shadow-[2px_2px_0px_#232323]">
                ✕
            </button>
        </div>

        <!-- FORM BODY -->
        <form wire:submit.prevent="submitRestock" class="p-5 space-y-4">
            <!-- Info Barang -->
            <div class="p-3 bg-gray-100 border-2 border-secondary rounded-xl">
                <p class="text-[10px] font-extrabold text-gray-500 uppercase font-headline">NAMA BARANG</p>
                <p class="text-xs sm:text-sm font-black text-secondary mt-0.5">{{ $restockNama }}</p>
                <p class="text-[11px] font-bold text-gray-600 mt-1">
                    Harga Beli Satuan: <span class="text-secondary font-black">Rp {{ number_format($restockHargaBeli, 0, ',', '.') }}</span> / {{ $restockSatuan }}
                </p>
            </div>

            <!-- Input Jumlah Restock -->
            <div>
                <label class="block text-xs font-extrabold text-secondary uppercase mb-1 font-headline">
                    Jumlah Tambahan Stok ({{ $restockSatuan }}) <span class="text-red-600">*</span>
                </label>
                <input type="number" wire:model.live="jumlahRestock" min="1" placeholder="Contoh: 10"
                    class="w-full px-3.5 py-2.5 border-2 border-secondary rounded-xl text-xs font-bold bg-white outline-none shadow-[2px_2px_0px_#232323] focus:bg-amber-50/40" />
                @error('jumlahRestock')
                    <p class="text-[11px] font-bold text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Catatan Opsional -->
            <div>
                <label class="block text-xs font-extrabold text-secondary uppercase mb-1 font-headline">
                    Catatan Kulakan (Opsional)
                </label>
                <input type="text" wire:model="catatanRestock" placeholder="Keterangan tambahan..."
                    class="w-full px-3.5 py-2.5 border-2 border-secondary rounded-xl text-xs font-bold bg-white outline-none shadow-[2px_2px_0px_#232323] focus:bg-amber-50/40" />
                @error('catatanRestock')
                    <p class="text-[11px] font-bold text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Preview Info Nilai Belanja Stok -->
            @php
                $estimasiBiaya = ((int) $jumlahRestock > 0) ? ((int) $jumlahRestock * (int) $restockHargaBeli) : 0;
            @endphp
            <div class="p-3 bg-amber-50 border-2 border-secondary rounded-xl flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-black text-amber-800 uppercase font-headline">TOTAL NILAI BELANJA</p>
                    <p class="text-[10px] font-semibold text-gray-600">Tercatat di riwayat pembelian stok</p>
                </div>
                <p class="text-sm sm:text-base font-black text-secondary">
                    Rp {{ number_format($estimasiBiaya, 0, ',', '.') }}
                </p>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-200">
                <button type="button" wire:click="$set('showModalRestock', false)"
                    class="px-4 py-2 bg-white border-2 border-secondary rounded-xl text-xs font-extrabold text-secondary shadow-[2px_2px_0px_#232323] cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-primary border-2 border-secondary rounded-xl text-xs font-black text-secondary shadow-[2px_2px_0px_#232323] cursor-pointer">
                    Simpan Restok
                </button>
            </div>
        </form>
    </div>
</div>
@endif
