<div class="wr-unified fixed inset-0 z-50 {{ $this->showModalKategori ? 'flex' : 'hidden' }} items-center justify-center bg-black/40 p-3 sm:p-4 font-body">
    <div class="border-2.5 border-secondary rounded-2xl bg-white shadow-[6px_6px_0px_#232323] max-w-[95vw] w-[440px] max-h-[90vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-150">

        <!-- HEADER MODAL -->
        <div class="bg-primary border-b-2 border-secondary p-3.5 sm:p-4 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-secondary inline-block"></span>
                <h3 class="font-extrabold text-sm sm:text-base text-secondary font-headline">
                    {{ $this->isEditMode ? 'Edit Data Kategori' : 'Tambah Kategori Baru' }}
                </h3>
            </div>
            <button type="button" wire:click="$set('showModalKategori', false)" class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl border-2 border-secondary bg-white grid place-items-center font-black text-secondary shadow-[2px_2px_0px_#232323] text-xs hover:bg-red-100 cursor-pointer transition-colors">✕</button>
        </div>

        <!-- FORM BODY -->
        <form wire:submit.prevent="saveKategori" class="flex flex-col min-h-0 flex-1">
            <div class="p-4 sm:p-5 space-y-4 overflow-y-auto flex-1 custom-scrollbar">

                <!-- INPUT NAMA KATEGORI -->
                <div>
                    <label class="block text-[10px] font-extrabold text-secondary uppercase tracking-wider mb-1 font-headline">NAMA KATEGORI</label>
                    <input type="text"
                           wire:model="nama_kategori"
                           placeholder="Contoh: Alat Mandi, Sampo, Sabun..."
                           class="w-full p-2.5 text-xs bg-white border-2 @error('nama_kategori') border-red-600 text-red-600 @else border-secondary text-secondary @enderror rounded-2xl font-bold outline-none shadow-[3px_3px_0px_#232323] focus:bg-amber-50/50" />
                    @error('nama_kategori')
                        <p class="text-[11px] font-extrabold text-red-600 mt-1.5 leading-tight">{{ $message }}</p>
                    @enderror
                </div>

                <!-- DROPDOWN KATEGORI INDUK (HANYA INDUK) -->
                <div>
                    <label class="block text-[10px] font-extrabold text-secondary uppercase tracking-wider mb-1 font-headline">
                        KATEGORI INDUK <span class="text-gray-400 font-normal">(OPSIONAL)</span>
                    </label>
                    <select wire:model="parent_id"
                            class="w-full p-2.5 text-xs bg-white border-2 @error('parent_id') border-red-600 text-red-600 @else border-secondary text-secondary @enderror rounded-2xl font-bold outline-none shadow-[3px_3px_0px_#232323] focus:bg-amber-50/50 cursor-pointer">
                        <option value="">-- Jadikan Kategori Utama (Induk) --</option>
                        @foreach($parentOptions as $parent)
                            <option value="{{ $parent->id }}">
                                {{ $parent->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-gray-500 font-semibold mt-1">
                        Biarkan kosong jika ingin membuat kategori utama.
                    </p>
                    @error('parent_id')
                        <p class="text-[11px] font-extrabold text-red-600 mt-1 leading-tight">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- FOOTER MODAL -->
            <div class="p-3.5 sm:p-4 bg-gray-50 border-t-2 border-secondary flex items-center justify-end gap-2 shrink-0">
                <button type="button" wire:click="$set('showModalKategori', false)" class="border-2 border-secondary bg-white px-4 py-2 rounded-xl text-xs font-bold text-secondary shadow-[2px_2px_0px_#232323] cursor-pointer hover:bg-gray-100">Batal</button>
                <button type="submit" wire:loading.attr="disabled" class="border-2 border-secondary bg-primary px-5 py-2 rounded-xl text-xs font-black text-secondary shadow-[2px_2px_0px_#232323] cursor-pointer hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] transition-all inline-flex items-center gap-1.5">
                    Simpan Data
                </button>
            </div>
        </form>

    </div>
</div>
