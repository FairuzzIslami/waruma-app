<!-- BACKDROP MOBILE SIDEBAR (Z-40) -->
<div id="backdrop" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden"></div>

<!-- SIDEBAR NAVIGATION -->
<aside id="sidebar" class="sidebar-transition fixed md:sticky top-0 md:top-[57px] h-screen md:h-[calc(100vh-57px)] z-50 bg-white border-r-2 border-secondary flex flex-col justify-between p-3 overflow-y-auto -translate-x-full md:translate-x-0 w-60 shrink-0 font-body">
    <div class="space-y-4">
        <!-- HEADER SIDEBAR BRAND -->
        <div class="flex items-center gap-2.5 px-1 py-1">
            <button id="closeBtn" class="md:hidden w-8 h-8 bg-primary rounded-lg border-2 border-secondary shadow-[2px_2px_0px_0px_rgba(35,35,35,1)] flex items-center justify-center shrink-0 cursor-pointer" aria-label="Tutup Menu">
                <img src="{{ asset('assets/icons/icon-close.svg') }}" alt="Tutup" class="w-4 h-4 object-contain">
            </button>

            <img src="{{ asset('assets/images/logoWaruma.svg') }}" alt="Logo WARUMA" class="hidden md:block w-8 h-8 object-contain shrink-0">

            <div class="sb-text overflow-hidden whitespace-nowrap">
                <h1 class="font-black font-headline text-base leading-none text-secondary">WARU<span class="text-amber-500">MA</span></h1>
                <p class="text-[9px] text-gray-500 font-bold font-body">Catatan &amp; Kasir Warung</p>
            </div>
        </div>

        <hr class="border-gray-200" />

        <!-- NAVIGASI UTAMA -->
        <nav class="space-y-2">

            <p class="text-[10px] font-extrabold uppercase text-gray-400 px-2 tracking-wider font-headline">Menu Warung</p>

            {{-- 1. Ringkasan Warung (Dashboard) --}}
            <a href="{{ route('dashboard') }}"
               class="nav-link flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('dashboard') ? 'bg-primary font-black border-2 border-secondary shadow-[2px_2px_0px_0px_rgba(35,35,35,1)]' : 'font-bold text-gray-700 hover:bg-amber-50' }} rounded-xl text-xs font-headline transition-all">
                <img src="{{ asset('assets/icons/balok.svg') }}" alt="Ringkasan Warung" class="w-4 h-4 object-contain shrink-0">
                <span class="sb-text whitespace-nowrap">Dashboard</span>
            </a>

            {{-- 2. Dropdown Kelola Barang (Barang, Kategori, Satuan, Histori Pembelian) --}}
            @php
                $isBarangMenuActive = request()->routeIs('barang.*')
                    || request()->routeIs('kategori.*')
                    || request()->routeIs('satuan.*')
                    || request()->routeIs('riwayat.barang');
            @endphp

            <div x-data="{ open: {{ $isBarangMenuActive ? 'true' : 'false' }} }" class="space-y-1.5">
                <button type="button"
                        @click="open = !open"
                        class="w-full nav-link flex items-center justify-between px-3 py-2.5 {{ $isBarangMenuActive ? 'bg-primary font-black border-2 border-secondary shadow-[2px_2px_0px_0px_rgba(35,35,35,1)]' : 'font-bold text-gray-700 hover:bg-amber-50' }} rounded-xl text-xs font-headline transition-all cursor-pointer">

                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <img src="{{ asset('assets/icons/arsip.svg') }}" alt="Kelola Barang" class="w-4 h-4 object-contain shrink-0">
                        <span class="sb-text whitespace-nowrap">Data Barang</span>
                    </div>

                    <svg :class="{ 'rotate-180': open }" class="sb-text w-3.5 h-3.5 text-secondary transition-transform duration-200 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                {{-- Sub-Menu Dropdown --}}
                <div x-show="open"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="sb-text pl-3 pr-1 space-y-1 border-l-2 border-secondary/30 ml-4">

                    {{-- Sub 1: Daftar Barang --}}
                    <a href="{{ route('barang.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-headline transition-all {{ request()->routeIs('barang.*') ? 'bg-amber-200/80 font-black text-secondary border border-secondary' : 'font-bold text-gray-600 hover:bg-amber-50 hover:text-secondary' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('barang.*') ? 'bg-secondary' : 'bg-gray-400' }}"></span>
                        <span>Daftar Barang</span>
                    </a>

                    {{-- Sub 2: Kategori Barang --}}
                    <a href="{{ route('kategori.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-headline transition-all {{ request()->routeIs('kategori.*') ? 'bg-amber-200/80 font-black text-secondary border border-secondary' : 'font-bold text-gray-600 hover:bg-amber-50 hover:text-secondary' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('kategori.*') ? 'bg-secondary' : 'bg-gray-400' }}"></span>
                        <span>Kategori</span>
                    </a>

                    {{-- Sub 3: Satuan Barang --}}
                    <a href="{{ route('satuan.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-headline transition-all {{ request()->routeIs('satuan.*') ? 'bg-amber-200/80 font-black text-secondary border border-secondary' : 'font-bold text-gray-600 hover:bg-amber-50 hover:text-secondary' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('satuan.*') ? 'bg-secondary' : 'bg-gray-400' }}"></span>
                        <span>Satuan</span>
                    </a>

                    {{-- Sub 4: Histori Pembelian --}}
                    <a href="{{ route('riwayat.barang') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-headline transition-all {{ request()->routeIs('riwayat.barang') ? 'bg-amber-200/80 font-black text-secondary border border-secondary' : 'font-bold text-gray-600 hover:bg-amber-50 hover:text-secondary' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('riwayat.barang') ? 'bg-secondary' : 'bg-gray-400' }}"></span>
                        <span>Riwayat Pembelian</span>
                    </a>
                </div>
            </div>

            {{-- 3. Kasir (Jualan) --}}
            <a href="{{ Route::has('transaksi.index') ? route('transaksi.index') : '#' }}"
               class="nav-link flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('transaksi.*') ? 'bg-primary font-black border-2 border-secondary shadow-[2px_2px_0px_0px_rgba(35,35,35,1)]' : 'font-bold text-gray-700 hover:bg-amber-50' }} rounded-xl text-xs font-headline transition-all">
                <img src="{{ asset('assets/icons/timbangan.svg') }}" alt="Kasir Jualan" class="w-4 h-4 object-contain shrink-0">
                <span class="sb-text whitespace-nowrap">Transaksi</span>
            </a>

            {{-- 4. Catatan Untung Rugi --}}
            <a href="{{ Route::has('laporan.laba.rugi') ? route('laporan.laba.rugi') : '#' }}"
               class="nav-link flex items-center gap-2.5 px-3 py-2.5 {{ request()->routeIs('laporan.*') ? 'bg-primary font-black border-2 border-secondary shadow-[2px_2px_0px_0px_rgba(35,35,35,1)]' : 'font-bold text-gray-700 hover:bg-amber-50' }} rounded-xl text-xs font-headline transition-all">
                <img src="{{ asset('assets/icons/grafikNaikPenelusuran.svg') }}" alt="Catatan Untung Rugi" class="w-4 h-4 object-contain shrink-0">
                <span class="sb-text whitespace-nowrap">Laporan Keuangan</span>
            </a>
        </nav>
    </div>

    <!-- FOOTER SIDEBAR -->
    <div class="space-y-2 pt-3 border-t border-gray-100">
        {{-- Etalase Toko Publik --}}
        <a href="{{ route('katalog.publik') }}" target="_blank"
           class="flex items-center justify-between px-2.5 py-2 bg-amber-50/60 hover:bg-amber-100 rounded-xl font-extrabold border-2 border-secondary shadow-[2px_2px_0px_0px_rgba(35,35,35,1)] text-xs font-headline transition-all"
           title="Lihat Tampilan Toko untuk Pembeli">
            <div class="flex items-center gap-2 overflow-hidden">
                <img src="{{ asset('assets/icons/toko.svg') }}" alt="Etalase Toko" class="w-4 h-4 object-contain shrink-0">
                <span class="sb-text whitespace-nowrap text-secondary">Lihat Etalase Toko</span>
            </div>
            <img src="{{ asset('assets/icons/external.svg') }}" alt="Link Luar" class="sb-text w-3.5 h-3.5 object-contain shrink-0">
        </a>

        {{-- Profil Owner --}}
        <a href="{{ route('profile') }}"
           class="flex items-center gap-2.5 p-1.5 bg-white hover:bg-amber-50 rounded-xl border-2 border-secondary shadow-[2px_2px_0px_0px_rgba(35,35,35,1)] transition-all overflow-hidden"
           title="Pengaturan Akun & Warung">
            @if (Auth::user() && Auth::user()->foto)
                <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Foto Profile" class="w-7 h-7 rounded-full border border-secondary object-cover shrink-0">
            @else
                <div class="w-7 h-7 rounded-full bg-primary border-[1.5px] border-secondary flex items-center justify-center font-black text-xs shrink-0 text-secondary">
                    {{ strtoupper(substr(Auth::user()->username ?? 'A', 0, 1)) }}
                </div>
            @endif

            {{-- Info Profil Text (Otomatis Sembunyi Saat Collapsed) --}}
            <div class="sb-text overflow-hidden whitespace-nowrap">
                <p class="text-[11px] font-black font-headline leading-tight text-secondary truncate">
                    {{ ucfirst(Auth::user()->username ?? 'Admin Warung') }}
                </p>
                <p class="text-[9px] font-body text-gray-500 font-bold">
                    Pemilik Warung
                </p>
            </div>
        </a>
    </div>
</aside>
