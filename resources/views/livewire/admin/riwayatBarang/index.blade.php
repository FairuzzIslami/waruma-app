<div class="wr-unified font-body">
    <main class="flex-1 min-w-0 p-3 sm:p-5 md:p-6 space-y-4">

      <!-- HEADER SIMPEL -->
      <header class="kartu p-4 sm:p-5 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <h1 class="text-xl sm:text-2xl font-black tracking-tight text-secondary font-headline uppercase">
            RIWAYAT PEMBELIAN BARANG
          </h1>
          <p class="text-xs sm:text-sm text-gray-600 font-semibold mt-0.5">
            Catatan riwayat barang masuk dari tambah produk baru dan restok.
          </p>
        </div>

        <a href="{{ route('barang.index') }}" wire:navigate
           class="self-start sm:self-center inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-amber-400 border-2 border-secondary rounded-xl text-xs font-black uppercase text-secondary shadow-[2px_2px_0px_#232323] transition-all font-headline shrink-0">
          <span>+ Tambah / Restok</span>
        </a>
      </header>

      <!-- KARTU TABEL UTAMA -->
      <section class="kartu p-4 sm:p-5 bg-white space-y-4">

        <!-- FILTER JENIS & SEARCH -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
            <button wire:click="$set('filterJenis', 'semua')"
              class="px-3 py-1.5 border-2 border-secondary rounded-xl cursor-pointer font-headline transition-all {{ $filterJenis === 'semua' ? 'bg-primary text-secondary shadow-[2px_2px_0px_#232323]' : 'bg-white text-secondary hover:bg-amber-50' }}">
              Semua
            </button>
            <button wire:click="$set('filterJenis', 'restok')"
              class="px-3 py-1.5 border-2 border-secondary rounded-xl cursor-pointer font-headline transition-all {{ $filterJenis === 'restok' ? 'bg-primary text-secondary shadow-[2px_2px_0px_#232323]' : 'bg-white text-secondary hover:bg-amber-50' }}">
              Restok
            </button>
            <button wire:click="$set('filterJenis', 'stok_awal')"
              class="px-3 py-1.5 border-2 border-secondary rounded-xl cursor-pointer font-headline transition-all {{ $filterJenis === 'stok_awal' ? 'bg-primary text-secondary shadow-[2px_2px_0px_#232323]' : 'bg-white text-secondary hover:bg-amber-50' }}">
              Barang Baru
            </button>
          </div>

          <label class="wr-search-wrap relative flex items-center gap-2 w-full sm:w-64 border-2 border-secondary rounded-xl bg-white px-3">
            <img src="{{ asset('assets/icons/search.svg') }}" alt="Cari" class="w-3.5 h-3.5 object-contain shrink-0" />
            <input type="text" data-search-input wire:model.live.debounce.300ms="search" placeholder="Cari barang atau catatan..."
              class="wr-search-field w-full py-2 pr-16 border-0 bg-transparent text-xs font-bold outline-none focus:ring-0">
            <kbd class="hidden md:inline-flex items-center absolute right-2.5 top-1/2 -translate-y-1/2 px-2 py-0.5 text-[10px] font-extrabold font-mono text-secondary bg-amber-100 border border-secondary/40 rounded-lg pointer-events-none">Ctrl + K</kbd>
          </label>
        </div>

        <!-- TABEL 7 KOLOM -->
        <div class="overflow-x-auto border-2 border-secondary rounded-xl shadow-[3px_3px_0px_#232323]">
          <table class="w-full text-left text-xs min-w-[700px]">
            <thead>
              <tr class="bg-[#FBF1CF] border-b-2 border-secondary text-secondary font-black uppercase text-[10px] font-headline tracking-wider">
                <th class="py-3 px-3.5">TANGGAL</th>
                <th class="py-3 px-3.5">NAMA BARANG</th>
                <th class="py-3 px-3.5 text-center">JENIS</th>
                <th class="py-3 px-3.5 text-center">JUMLAH</th>
                <th class="py-3 px-3.5 text-right">HARGA BELI</th>
                <th class="py-3 px-3.5 text-right">TOTAL</th>
                <th class="py-3 px-3.5">CATATAN</th>
              </tr>
            </thead>
            <tbody class="divide-y-2 divide-gray-200 bg-white">
              @forelse($riwayatList as $item)
                @php
                  $satuan = $item->barang->satuan->nama_satuan ?? 'PCS';
                @endphp
                <tr class="hover:bg-amber-50/40 transition-colors">
                  <!-- TANGGAL -->
                  <td class="py-3 px-3.5 whitespace-nowrap">
                    <div class="font-black text-secondary font-headline">
                      {{ $item->created_at->translatedFormat('d M Y') }}
                    </div>
                    <div class="text-[10px] font-bold text-gray-500">
                      {{ $item->created_at->format('H:i') }} WIB
                    </div>
                  </td>

                  <!-- NAMA BARANG -->
                  <td class="py-3 px-3.5">
                    <div class="font-black text-secondary text-xs sm:text-[13px]">
                      {{ $item->nama_barang }}
                    </div>
                  </td>

                  <!-- JENIS -->
                  <td class="py-3 px-3.5 text-center whitespace-nowrap">
                    @if($item->jenis === 'stok_awal')
                      <span class="inline-block px-2 py-0.5 bg-emerald-200 text-secondary border border-secondary rounded-md text-[10px] font-black uppercase font-headline">
                        Barang Baru
                      </span>
                    @else
                      <span class="inline-block px-2 py-0.5 bg-primary text-secondary border border-secondary rounded-md text-[10px] font-black uppercase font-headline">
                        Restok
                      </span>
                    @endif
                  </td>

                  <!-- JUMLAH -->
                  <td class="py-3 px-3.5 text-center whitespace-nowrap font-black text-secondary">
                    {{ number_format($item->jumlah, 0, ',', '.') }} <span class="text-[10px] font-bold text-gray-500 uppercase">{{ $satuan }}</span>
                  </td>

                  <!-- HARGA BELI -->
                  <td class="py-3 px-3.5 text-right whitespace-nowrap font-bold text-gray-600">
                    Rp {{ number_format($item->harga_beli_satuan, 0, ',', '.') }}
                  </td>

                  <!-- TOTAL -->
                  <td class="py-3 px-3.5 text-right whitespace-nowrap font-black text-secondary">
                    Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                  </td>

                  <!-- CATATAN -->
                  <td class="py-3 px-3.5 max-w-[220px]">
                    <p class="text-xs font-semibold text-gray-600 truncate" title="{{ $item->catatan ?? '-' }}">
                      {{ $item->catatan ?: '-' }}
                    </p>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="py-8 text-center text-xs font-bold text-gray-400">
                    Belum ada histori pembelian barang.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- PAGINASI -->
        <div class="pt-1">
          {{ $riwayatList->links('components.pagination') }}
        </div>

      </section>
    </main>
</div>
