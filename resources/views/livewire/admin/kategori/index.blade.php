<div class="wr-unified">
    <div class="space-y-4 font-body">

        <!-- HEADER HALAMAN -->
        <header class="kartu p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border-2 border-secondary rounded-2xl shadow-[4px_4px_0px_#232323]">
            <div class="space-y-1">
                <h1 class="text-lg sm:text-2xl font-bold flex items-center gap-2 font-headline text-secondary">
                    <span class="inline-flex shrink-0">
                        <img src="{{ asset('assets/images/logoWaruma.svg') }}" alt="Logo WARUMA" class="w-8 h-8 sm:w-10 sm:h-10 object-contain" />
                    </span>
                    Kelola Kategori Barang
                </h1>
                <p class="text-xs sm:text-sm text-gray-600">Atur kategori utama dan sub-kategori produk warung agar kasir dan etalase lebih rapi.</p>
            </div>
            <button wire:click="openModalTambah" class="btn-brutal rounded-xl bg-primary px-4 py-2.5 text-xs sm:text-sm font-black text-secondary inline-flex items-center justify-center gap-2 shrink-0 self-start sm:self-auto cursor-pointer border-2 border-secondary shadow-[2px_2px_0px_#232323] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] transition-all">
                + Tambah Kategori Baru
            </button>
        </header>

        <!-- KOMPONEN ALERT -->
        <x-alert type="success" :timeout="4000" />

        <!-- PENCARIAN -->
        <section class="kartu p-3.5 bg-white border-2 border-secondary rounded-2xl shadow-[4px_4px_0px_#232323]">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5">
                <label class="wr-search-wrap relative flex-1 w-full flex items-center gap-2 border-2 border-secondary rounded-xl px-3 bg-white cursor-text">
                    <img src="{{ asset('assets/icons/search.svg') }}" alt="Cari" class="w-4 h-4 object-contain shrink-0" />
                    <input type="text"
                        id="inputCari"
                        data-search-input
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama kategori atau sub-kategori..."
                        class="wr-search-field w-full py-2.5 pr-2 text-xs bg-transparent border-0 focus:ring-0 outline-none font-semibold text-secondary placeholder-gray-400" />
                </label>

                <div class="text-xs font-bold text-gray-600 shrink-0 px-2">
                    Total: <span class="font-black text-secondary">{{ $totalKategori }}</span> Kategori
                </div>
            </div>
        </section>

        <!-- TABEL DATA -->
        <section class="kartu bg-white border-2 border-secondary rounded-2xl shadow-[4px_4px_0px_#232323] overflow-hidden">
            <!-- BAR ATAS TABEL (CHECKBOX & HAPUS BATCH) -->
            <div class="flex items-center gap-3.5 p-3 bg-tertiary border-b-2 border-secondary text-xs">
                <label class="flex items-center gap-2 cursor-pointer font-bold text-secondary">
                    <input type="checkbox" wire:model.live="selectAll" class="w-4 h-4 accent-primary cursor-pointer" />
                    <span>Pilih Semua Baris</span>
                </label>
                <span class="flex-1 text-gray-600 pl-3 border-l border-gray-300 font-semibold">{{ count($selectedKategori) }} kategori dipilih</span>

                <button type="button" wire:click="confirmDeleteBatch" class="border-2 border-red-600 rounded-lg text-red-600 bg-white px-3 py-1 text-xs font-bold shadow-[2px_2px_0px_#dc2626] hover:bg-red-50 inline-flex items-center gap-1.5 cursor-pointer active:translate-x-[1px] active:translate-y-[1px] transition-all">
                    <img src="{{ asset('assets/icons/sampah.svg') }}" alt="Hapus" class="w-3.5 h-3.5 object-contain shrink-0" />
                    Hapus
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-gray-100 border-b-2 border-secondary text-[10px] font-extrabold tracking-wider text-secondary uppercase text-left font-headline">
                            <th class="p-3 w-10">#</th>
                            <th class="p-3 w-14 text-center">NO</th>
                            <th class="p-3">NAMA KATEGORI</th>
                            <th class="p-3 text-center w-44">SUB-KATEGORI / PRODUK</th>
                            <th class="p-3 text-center w-24">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($kategoriList as $index => $parent)
                            @php($isExpanded = in_array($parent->id, $expandedParents, true))
                            <tr wire:key="kategori-parent-{{ $parent->id }}" class="hover:bg-amber-50/40 transition">
                                <td class="p-3 whitespace-nowrap">
                                    <input type="checkbox" wire:model.live="selectedKategori" value="{{ $parent->id }}" class="w-4 h-4 accent-primary cursor-pointer" />
                                </td>
                                <td class="p-3 text-center font-bold text-gray-500 whitespace-nowrap">
                                    {{ $kategoriList->firstItem() + $index }}
                                </td>
                                <td class="p-3 text-xs sm:text-sm whitespace-nowrap">
                                    <button type="button"
                                        wire:click="toggleExpand({{ $parent->id }})"
                                        aria-expanded="{{ $isExpanded ? 'true' : 'false' }}"
                                        class="inline-flex items-center gap-2 text-left font-extrabold text-secondary cursor-pointer">
                                        <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt=""
                                            class="w-3.5 h-3.5 object-contain transition-transform {{ $isExpanded ? 'rotate-180' : '' }}" />
                                        <span>{{ $parent->nama_kategori }}</span>
                                    </button>
                                </td>
                                <td class="p-3 text-center whitespace-nowrap">
                                    <span class="border-[1.5px] border-secondary rounded-full {{ $parent->children->count() > 0 ? 'bg-amber-100 text-secondary' : 'bg-gray-100 text-gray-500' }} text-[10px] font-bold px-3 py-0.5 whitespace-nowrap inline-block">
                                        {{ $parent->children->count() }} Sub-kategori
                                    </span>
                                </td>
                                <td class="p-3 text-center whitespace-nowrap">
                                    <button type="button" wire:click="openModalEdit({{ $parent->id }})" title="Edit Kategori" class="w-7 h-7 bg-white border-2 border-secondary rounded-md text-xs font-bold shadow-[1.5px_1.5px_0px_#232323] inline-flex items-center justify-center cursor-pointer whitespace-nowrap hover:bg-amber-50 active:translate-x-[1px] active:translate-y-[1px]">
                                        <img src="{{ asset('assets/icons/pencil.svg') }}" alt="Edit" class="w-3.5 h-3.5 object-contain" />
                                    </button>
                                </td>
                            </tr>
                            @if($isExpanded)
                                @foreach($parent->children as $child)
                                    <tr wire:key="kategori-child-{{ $child->id }}" class="bg-amber-50/30 hover:bg-amber-50/60 transition">
                                        <td class="p-3 whitespace-nowrap">
                                            <input type="checkbox" wire:model.live="selectedKategori" value="{{ $child->id }}" class="w-4 h-4 accent-primary cursor-pointer" />
                                        </td>
                                        <td class="p-3 text-center font-bold text-gray-400 whitespace-nowrap">↳</td>
                                        <td class="p-3 text-xs sm:text-sm whitespace-nowrap">
                                            <div class="flex items-center gap-2 pl-5 font-semibold text-gray-700">
                                                <span class="text-gray-400 font-mono select-none">↳</span>
                                                <span>{{ $child->nama_kategori }}</span>
                                            </div>
                                        </td>
                                        <td class="p-3 text-center whitespace-nowrap">
                                            <span class="border-[1.5px] border-secondary rounded-full {{ $child->barang_count > 0 ? 'bg-amber-100 text-secondary' : 'bg-gray-100 text-gray-500' }} text-[10px] font-bold px-3 py-0.5 whitespace-nowrap inline-block">
                                                {{ $child->barang_count }} Barang
                                            </span>
                                        </td>
                                        <td class="p-3 text-center whitespace-nowrap">
                                            <button type="button" wire:click="openModalEdit({{ $child->id }})" title="Edit Kategori" class="w-7 h-7 bg-white border-2 border-secondary rounded-md text-xs font-bold shadow-[1.5px_1.5px_0px_#232323] inline-flex items-center justify-center cursor-pointer whitespace-nowrap hover:bg-amber-50 active:translate-x-[1px] active:translate-y-[1px]">
                                                <img src="{{ asset('assets/icons/pencil.svg') }}" alt="Edit" class="w-3.5 h-3.5 object-contain" />
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500 font-bold">Tidak ada data kategori ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- FOOTER TABLE DENGAN PAGINATION COMPONENT -->
            <div class="p-3.5 border-t-2 border-secondary bg-white">
                {{ $kategoriList->links('components.pagination') }}
            </div>
        </section>

    </div>

    <!-- KOMPONEN MODAL -->
    @include('livewire.admin.kategori.modal-kategori')
    @include('livewire.admin.kategori.modal-delete')
</div>
