{{-- ============================================================
     WELCOME — VARIAN A · "Soft Modern"
     Bayangan lembut berlapis, sudut membulat besar, bento grid,
     stok ditampilkan dengan meter. Data & copy sama dengan aslinya.
     Butuh: welcome-modern.css (ditempel di resources/css/app.css)
     ============================================================ --}}
<div class="bg-neutral-custom text-secondary overflow-x-clip">

    {{-- HERO — komposisi foto asli, bentuk organik (lengkung, lingkaran, blob) --}}
    <section class="wr-glow overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-14 lg:pt-16 pb-28 sm:pb-36">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-6 items-center">

                <div class="lg:col-span-6 space-y-6 text-center lg:text-left lg:pr-6">

                    <h1 class="wr-display font-headline font-extrabold">
                        Selamat Datang di
                        <span class="wr-marker">Waruma</span>
                    </h1>

                    <div class="space-y-3 max-w-xl mx-auto lg:mx-0">
                        <p class="wr-lead font-headline font-semibold">
                            Temukan berbagai kebutuhan sehari-hari dengan mudah dan praktis di Waruma.
                        </p>
                        <p class="font-body text-slate-600 text-sm sm:text-base wr-prose mx-auto lg:mx-0">
                            Waruma menyediakan informasi produk, harga, dan ketersediaan stok sehingga Anda dapat
                            menemukan kebutuhan dengan lebih mudah dari rumah.
                        </p>
                    </div>

                    <div
                        class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3 pt-2">
                        <a href="#produk" class="wr-btn wr-btn-primary">Lihat Produk &amp; Stok Real-time</a>
                        <a href="#tentang" class="wr-btn wr-btn-ghost">Tentang Waruma</a>
                    </div>

                    <p
                        class="flex items-center justify-center lg:justify-start gap-2 text-xs sm:text-sm font-label font-medium text-slate-700">
                        <img src="{{ asset('assets/icons/bener.svg') }}" alt="" class="h-5 w-5 shrink-0">
                        Tidak perlu registrasi untuk cek ketersediaan sembako!
                    </p>
                </div>

                {{-- Komposisi visual (mengikuti referensi desain): satu bingkai bertingkat
                     berisi foto landscape + foto portrait yang menyatu, dengan ilustrasi kios
                     Waruma di belakangnya. Semua sudut persegi panjang, bingkai putih + krem. --}}
                <div class="lg:col-span-6">
                    <div class="relative mx-auto w-full max-w-lg lg:max-w-none" style="aspect-ratio: 452 / 400;">

                        {{-- hiasan di belakang: blok kuning, bingkai garis, dan titik-titik --}}
                        <div class="absolute z-0 rounded-[2rem] bg-primary"
                            style="left:7%;top:30%;width:44%;height:52%;" aria-hidden="true"></div>
                        <div class="absolute z-0 rounded-[2rem] border-2 border-secondary/15"
                            style="left:1%;top:22%;width:44%;height:52%;" aria-hidden="true"></div>
                        <div class="wr-dots absolute z-0 rounded-2xl opacity-70"
                            style="right:-1%;top:-3%;width:22%;height:20%;" aria-hidden="true"></div>

                        {{-- bingkai bertingkat: path sama dengan Frame_21.svg --}}
                        <svg viewBox="610 90 452 400" class="absolute inset-0 z-10 h-full w-full overflow-visible"
                            role="img" aria-label="Foto warung Waruma"
                            style="filter: drop-shadow(-4px 4px 3px rgb(0 0 0 / .22));">
                            <defs>
                                <path id="wr-step"
                                    d="M629 126C629 112.745 639.745 102 653 102H932.5C945.755 102 956.5 112.745 956.5 126V215C956.5 228.255 967.245 239 980.5 239H1019C1032.25 239 1043 249.745 1043 263V453C1043 466.255 1032.25 477 1019 477H880C866.745 477 856 466.255 856 453V358.266C856 344.908 845.093 334.12 831.736 334.267L653.264 336.233C639.907 336.38 629 325.592 629 312.234V126Z" />
                                <clipPath id="wr-photo-clip">
                                    <path
                                        d="M928.557 121.5C934.079 121.5 938.557 125.977 938.557 131.5V221.26C938.557 242.247 955.57 259.26 976.557 259.26H1014.99C1020.51 259.26 1024.99 263.737 1024.99 269.26V448.5C1024.99 454.023 1020.51 458.5 1014.99 458.5H884.703C879.18 458.5 874.703 454.023 874.703 448.5V355.215C874.703 334.228 857.69 317.215 836.703 317.215H657C651.477 317.215 647 312.738 647 307.215V131.5C647 125.977 651.477 121.5 657 121.5H928.557Z" />
                                </clipPath>
                            </defs>
                            <use href="#wr-step" fill="#FBF1CF" stroke="#fff" stroke-width="16" paint-order="stroke" />
                            <use href="#wr-step" fill="#FBF1CF" />
                            <g clip-path="url(#wr-photo-clip)">
                                <image href="{{ asset('assets/images/warung1.webp') }}" x="642" y="115" width="310" height="206"
                                    preserveAspectRatio="xMidYMid slice" />
                                <image href="{{ asset('assets/images/warung2.jpeg') }}" x="866" y="246" width="166" height="218"
                                    preserveAspectRatio="xMidYMid slice" />
                            </g>
                        </svg>

                        {{-- catatan kecil --}}
                        <div
                            class="wr-floaty absolute left-[2%] bottom-[4%] z-20 flex max-w-[46%] items-center gap-2.5 rounded-2xl bg-white p-2.5 sm:px-4 sm:py-3 ring-1 ring-secondary/5 wr-shadow-md">
                            <span
                                class="grid h-8 w-8 sm:h-9 sm:w-9 shrink-0 place-items-center rounded-full bg-emerald-100">
                                <img src="{{ asset('assets/icons/bener.svg') }}" alt=""
                                    class="h-4 w-4 sm:h-5 sm:w-5">
                            </span>
                            <span class="text-[10px] sm:text-xs font-label font-semibold leading-snug">Tidak perlu
                                registrasi untuk cek ketersediaan sembako!</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- STATS — kartu melayang yang menimpa hero --}}
    <section class="relative z-10 -mt-16 sm:-mt-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <dl
                class="wr-reveal grid grid-cols-3 divide-x divide-secondary/10 rounded-3xl bg-white py-5 sm:py-8 text-center ring-1 ring-secondary/5 wr-shadow-lg">
                <div class="flex flex-col-reverse px-2">
                    <dt
                        class="mt-1 text-[10px] sm:text-xs font-label font-semibold uppercase tracking-wider text-slate-500">
                        Produk Sembako Aktif</dt>
                    <dd class="wr-num font-headline font-extrabold text-2xl sm:text-4xl">{{ $totalProduk ?? 0 }}</dd>
                </div>
                <div class="flex flex-col-reverse px-2">
                    <dt
                        class="mt-1 text-[10px] sm:text-xs font-label font-semibold uppercase tracking-wider text-slate-500">
                        Stok Sesuai Fisik</dt>
                    <dd class="wr-num font-headline font-extrabold text-2xl sm:text-4xl text-emerald-600">100%</dd>
                </div>
                <div class="flex flex-col-reverse px-2">
                    <dt
                        class="mt-1 text-[10px] sm:text-xs font-label font-semibold uppercase tracking-wider text-slate-500">
                        Buka Pagi Hari</dt>
                    <dd class="wr-num font-headline font-extrabold text-2xl sm:text-4xl">07.00</dd>
                </div>
            </dl>
        </div>
    </section>

    {{-- FITUR — bento grid --}}
    <section id="beranda" class="py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="wr-reveal max-w-2xl mb-10 sm:mb-14 text-center sm:text-left">
                <span
                    class="inline-block rounded-full bg-primary px-3 py-1 text-[11px] font-headline font-bold uppercase tracking-wider">Kelebihan
                    Belanja</span>
                <h2 class="wr-title font-headline font-extrabold mt-3">Mengapa Memilih Waruma?</h2>
                <p class="wr-prose font-body text-slate-600 mt-3 mx-auto sm:mx-0">
                    Kemudahan dalam menemukan informasi kebutuhan sehari-hari warga sekitar secara transparan dan tanpa
                    ribet.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-6 gap-4 sm:gap-5">

                <article
                    class="wr-reveal wr-lift sm:col-span-4 relative overflow-hidden rounded-3xl bg-primary p-6 sm:p-8 wr-shadow-sm">
                    <div class="absolute inset-0 wr-dots-ink opacity-70" aria-hidden="true"></div>
                    <div class="relative">
                        <span
                            class="grid h-14 w-14 place-items-center rounded-2xl bg-white/70 ring-1 ring-secondary/10">
                            <img src="{{ asset('assets/icons/grafikNaikPenelusuran.svg') }}" alt=""
                                class="h-8 w-8 object-contain">
                        </span>
                        <h3 class="font-headline font-extrabold text-xl sm:text-2xl mt-5">Stok Terpantau Real-time</h3>
                        <p class="font-body text-sm sm:text-base leading-relaxed mt-2 max-w-md text-secondary/80">
                            Informasi ketersediaan ter-update langsung dari sistem kasir POS toko setiap kali barang
                            dibeli.
                        </p>
                    </div>
                </article>

                <article
                    class="wr-reveal wr-lift sm:col-span-2 rounded-3xl bg-white p-6 ring-1 ring-secondary/10 wr-shadow-sm">
                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-tertiary">
                        <img src="{{ asset('assets/icons/petir.svg') }}" alt="" class="h-7 w-7 object-contain">
                    </span>
                    <h3 class="font-headline font-bold text-lg mt-4">Transaksi Cepat</h3>
                    <p class="font-body text-sm text-slate-600 leading-relaxed mt-1.5">
                        Proses transaksi yang praktis membantu menghemat waktu saat melakukan pembelian di kasir.
                    </p>
                </article>

                <article
                    class="wr-reveal wr-lift sm:col-span-2 rounded-3xl bg-white p-6 ring-1 ring-secondary/10 wr-shadow-sm">
                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-tertiary">
                        <img src="{{ asset('assets/icons/arsip.svg') }}" alt=""
                            class="h-7 w-7 object-contain">
                    </span>
                    <h3 class="font-headline font-bold text-lg mt-4">Beragam Produk</h3>
                    <p class="font-body text-sm text-slate-600 leading-relaxed mt-1.5">
                        Kebutuhan pokok beras, minyak, mie instan, hingga bumbu dapur lengkap tersedia dalam satu
                        tempat.
                    </p>
                </article>

                <article
                    class="wr-reveal wr-lift sm:col-span-4 rounded-3xl bg-tertiary p-6 sm:p-8 ring-1 ring-secondary/5 wr-shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-6">
                        <div class="flex-1">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white">
                                <img src="{{ asset('assets/icons/tunjuk.svg') }}" alt=""
                                    class="h-7 w-7 object-contain">
                            </span>
                            <h3 class="font-headline font-bold text-lg sm:text-xl mt-4">Mudah &amp; Praktis</h3>
                            <p class="font-body text-sm text-secondary/75 leading-relaxed mt-1.5">
                                Akses informasi produk dan stok dengan instan dari HP atau komputer tanpa perlu download
                                aplikasi atau login.
                            </p>
                        </div>
                        <figure class="sm:w-64 rounded-2xl bg-white p-4 wr-shadow-sm">
                            <blockquote class="text-sm font-body font-semibold italic leading-snug">
                                "Nggak perlu takut kehabisan beras atau telur pas udah jalan ke warung."
                            </blockquote>
                            <figcaption class="mt-2 text-xs font-label font-semibold text-slate-600">— Bu Siti, Warga
                                RT 03</figcaption>
                        </figure>
                    </div>
                </article>

            </div>
        </div>
    </section>

    {{-- KATEGORI — chip yang bisa digeser di HP --}}
    <section id="kategori" class="pb-16 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="wr-reveal mb-6 sm:mb-8">
                <span
                    class="inline-block rounded-full bg-tertiary px-3 py-1 text-[11px] font-headline font-bold uppercase tracking-wider ring-1 ring-secondary/10">Kategori</span>
                <h2 class="wr-title font-headline font-extrabold mt-3">Jelajahi Kategori Produk</h2>
                <p class="font-body text-slate-600 mt-2 text-sm sm:text-base">Temukan berbagai kebutuhan pokok
                    berdasarkan kelompok belanja.</p>
            </div>

            @php
                $iconMap = [
                    'Sembako' => 'sembako.svg',
                    'Mie Instan' => 'mieInstan.svg',
                    'Minuman' => 'minuman.svg',
                    'Makanan Ringan' => 'makananRingan.svg',
                    'Rumah Tangga' => 'rumahTangga.svg',
                    'Perawatan Diri' => 'perawatanDiri.svg',
                    'Bumbu Dapur' => 'bumbuDapur.svg',
                ];
            @endphp

            <ul
                class="chip-scroll flex gap-3 overflow-x-auto snap-x -mx-4 px-4 pb-3 sm:mx-0 sm:px-0 sm:pb-0 sm:grid sm:grid-cols-3 lg:grid-cols-4 sm:overflow-visible">
                @foreach (($kategoris ?? collect()) as $index => $kategori)
                    @php
                        $namaKat = $kategori->nama_kategori ?? ($kategori->nama ?? 'Kategori');
                        $isBumbuDapur = str_contains(strtolower($namaKat), 'bumbu dapur');
                        $iconFile = $iconMap[$namaKat] ?? ($isBumbuDapur ? 'bumbuDapur.svg' : 'sembako.svg');
                        $iconBg = $index % 2 === 0 ? 'bg-primary' : 'bg-tertiary';
                    @endphp
                    <li class="snap-start shrink-0 sm:shrink">
                        <div
                            class="wr-lift flex h-full items-center gap-3 rounded-full bg-white py-2 pl-2 pr-6 ring-1 ring-secondary/10 wr-shadow-sm">
                            <span class="grid h-12 w-12 place-items-center rounded-full {{ $iconBg }}">
                                <img src="{{ asset('assets/icons/' . $iconFile) }}" alt="" loading="lazy"
                                    class="h-6 w-6 object-contain">
                            </span>
                            <span>
                                <span class="block font-headline font-bold text-sm">{{ $namaKat }}</span>
                                <span
                                    class="block text-[11px] font-body text-slate-500">{{ $kategori->jumlah_produk }}
                                    Produk</span>
                            </span>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- PRODUK & STOK TERKINI --}}
    <section id="produk" class="bg-white py-16 sm:py-24 border-y border-secondary/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="wr-reveal mb-8 sm:mb-12">
                <h2 class="wr-title font-headline font-extrabold">Produk &amp; Stok Terkini</h2>
                <p class="font-body text-slate-600 mt-2 text-sm sm:text-base">Update otomatis setiap kali ada transaksi
                    kasir di toko.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 mb-12">
                @forelse (($produkTerkini ?? collect()) as $index => $item)
                    @php
                        $stok = (int) ($item->stok ?? 0);
                        $minStok = (int) ($item->min_stok ?? 0);
                        $isHabis = $stok <= 0;
                        $isMenipis = $stok > 0 && $stok <= $minStok;
                        $namaKategori = optional($item->kategori)->nama_kategori ?? (optional($item->kategori)->nama ?? 'UMUM');
                        $namaSatuan = optional($item->satuan)->nama_satuan ?? (optional($item->satuan)->nama ?? 'pcs');

                        // Panjang meter: stok dibanding 4x batas minimum (tampilan saja)
                        $batas = max($minStok * 4, 1);
                        $pct = $isHabis ? 0 : max(8, min(100, round(($stok / $batas) * 100)));
                        $meter = $isHabis ? 'text-rose-500' : ($isMenipis ? 'text-amber-500' : 'text-emerald-500');

                        $fotoBarang = $item->foto ?? null;
                        if (!$fotoBarang) {
                            $fotoUrl = asset('assets/barang/beras.jpe');
                        } elseif (str_starts_with($fotoBarang, 'http://') || str_starts_with($fotoBarang, 'https://')) {
                            $fotoUrl = $fotoBarang;
                        } elseif (str_starts_with($fotoBarang, 'assets/')) {
                            $fotoUrl = asset($fotoBarang);
                        } else {
                            $fotoUrl = asset('storage/' . ltrim($fotoBarang, '/'));
                        }
                    @endphp

                    <div class="wr-pwrap wr-reveal">
                        <article
                            class="wr-lift group flex h-full flex-col overflow-hidden rounded-3xl bg-neutral-custom ring-1 ring-secondary/10 wr-shadow-sm">
                            <div class="relative aspect-[4/3] bg-tertiary overflow-hidden">
                                <img src="{{ $fotoUrl }}"
                                    alt="{{ $item->nama_barang ?? 'Produk' }}" loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/barang/beras.jpe') }}'"
                                    class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <span
                                    class="absolute left-3 top-3 max-w-[55%] truncate rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-headline font-bold uppercase backdrop-blur">
                                    {{ $namaKategori }}
                                </span>
                                @if ($isHabis)
                                    <span
                                        class="absolute right-3 top-3 rounded-full bg-rose-100 px-2.5 py-1 text-[10px] font-headline font-bold text-rose-700">Stok
                                        Habis</span>
                                @elseif ($isMenipis)
                                    <span
                                        class="absolute right-3 top-3 rounded-full bg-primary px-2.5 py-1 text-[10px] font-headline font-bold">Sisa
                                        Sedikit</span>
                                @else
                                    <span
                                        class="absolute right-3 top-3 rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-headline font-bold text-emerald-700">Tersedia</span>
                                @endif
                            </div>

                            <div class="wr-pbody flex flex-1 flex-col p-4 sm:p-5">
                                <h3 class="font-headline font-bold text-base line-clamp-1"
                                    title="{{ $item->nama_barang ?? 'Produk' }}">{{ $item->nama_barang ?? 'Produk' }}</h3>
                                <p
                                    class="mt-1 min-h-[2.5rem] text-xs font-body text-slate-600 leading-relaxed line-clamp-2">
                                    {{ $item->deskripsi ?? ('Kode Produk: ' . ($item->kode_barang ?? '-') . ' — Kebutuhan harian berkualitas di WaruMa.') }}
                                </p>

                                <div class="mt-auto pt-4">
                                    <div class="flex items-end justify-between gap-3">
                                        <div>
                                            <span
                                                class="block text-[10px] font-label font-semibold uppercase text-slate-400">Harga</span>
                                            <p class="wr-price wr-num font-headline font-extrabold">Rp
                                                {{ number_format((float) ($item->harga_jual ?? 0), 0, ',', '.') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <span
                                                class="block text-[10px] font-label font-semibold uppercase text-slate-400">Stok
                                                Toko</span>
                                            @if ($isHabis)
                                                <p class="font-headline font-bold text-xs text-rose-600">0
                                                    {{ $namaSatuan }}</p>
                                            @elseif ($isMenipis)
                                                <p class="font-headline font-bold text-xs text-amber-700">Sisa
                                                    {{ $stok }} {{ $namaSatuan }}</p>
                                            @else
                                                <p class="font-headline font-bold text-xs text-emerald-700">
                                                    {{ $stok }} {{ $namaSatuan }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="wr-meter mt-3 {{ $meter }}" style="--p: {{ $pct }}%"
                                        role="img" aria-label="Level stok {{ $pct }} persen"></div>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-span-full rounded-3xl bg-neutral-custom p-10 text-center ring-1 ring-secondary/10">
                        <p class="font-headline font-bold">Belum ada produk yang ditambahkan ke etalase.</p>
                    </div>
                @endforelse
            </div>

            {{-- Banner katalog lengkap --}}
            <div
                class="wr-reveal relative overflow-hidden rounded-[2rem] bg-tertiary p-6 sm:p-10 text-secondary ring-1 ring-secondary/10">
                <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-primary/25 blur-3xl"
                    aria-hidden="true"></div>
                <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="space-y-2 max-w-2xl">
                        <span
                            class="inline-block rounded-full bg-white px-3 py-1 text-[11px] font-headline font-bold uppercase tracking-wider text-secondary ring-1 ring-secondary/10">Katalog
                            Lengkap Warung</span>
                        <h3 class="wr-title font-headline font-extrabold">Cek Semua Barang &amp; Stok</h3>
                        <p class="text-sm sm:text-base font-body text-secondary/70 wr-prose">
                            Buka katalog publik WaruMa untuk melihat seluruh {{ $totalProduk ?? 0 }} produk, harga
                            satuan/grosir, dan ketersediaan stok fisik — bebas cek tanpa login.
                        </p>
                    </div>
                    <a href="{{ route('katalog.publik') }}" class="wr-btn wr-btn-primary shrink-0">
                        Buka Katalog Publik Lengkap ({{ $totalProduk ?? 0 }} Produk)
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- TENTANG WARUMA --}}
    <section id="tentang" class="py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

                <div class="wr-reveal lg:col-span-5">
                    <div class="rounded-[2rem] bg-white p-3 ring-1 ring-secondary/5 wr-shadow-lg">
                        <div class="rounded-3xl bg-tertiary p-6 sm:p-7 text-secondary space-y-5 ring-1 ring-secondary/10">
                            <div class="flex items-center justify-between border-b border-secondary/10 pb-4">
                                <h4 class="font-headline font-bold text-secondary">Catatan Warung Ibu Ani</h4>
                                <span class="text-[11px] font-label text-secondary/60">Sejak 2020</span>
                            </div>
                            <p class="text-sm font-body italic leading-relaxed text-secondary/80">
                                "Dulu warga sering tanya lewat SMS &amp; WA: 'Beras pandan wangi ada bu? Telur masih
                                ada?'. Sekarang tinggal buka link WaruMa, langsung kelihatan stoknya!"
                            </p>
                            <div class="flex items-center gap-3">
                                <span
                                    class="grid h-11 w-11 place-items-center rounded-full bg-primary font-headline font-extrabold text-sm text-secondary">IA</span>
                                <div>
                                    <h5 class="font-headline font-bold text-sm">Ibu Ani S.</h5>
                                    <p class="text-[11px] font-body text-secondary/70">Pemilik &amp; Pengelola WaruMa</p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-between px-3 pt-3 pb-1 text-[11px] font-label font-semibold text-slate-500">
                            <span>RT 03 Sukamaju</span>
                            <span>Kasir POS Terkoneksi</span>
                        </div>
                    </div>
                </div>

                <div class="wr-reveal lg:col-span-7 space-y-6">
                    <div>
                        <span
                            class="inline-block rounded-full bg-tertiary px-3 py-1 text-[11px] font-headline font-bold uppercase tracking-wider ring-1 ring-secondary/10">Kisah
                            Kami</span>
                        <h2 class="wr-title font-headline font-extrabold mt-3">Tentang WaruMa</h2>
                    </div>

                    <div class="wr-prose space-y-3 text-sm sm:text-base font-body text-slate-600">
                        <p><strong class="font-semibold text-secondary">WaruMa didirikan sejak tahun 2020</strong>
                            sebagai warung kecil di sudut perumahan yang menjual berbagai kebutuhan pokok sehari-hari.
                        </p>
                        <p>Seiring berjalannya waktu, WaruMa berkembang dan telah memiliki banyak pelanggan setia di
                            lingkungan RT/RW sekitar. Karena itulah dibuat platform berbasis web ini — agar pelanggan
                            bisa melihat daftar stok barang tanpa harus datang langsung ke warung, sekaligus membantu
                            pengelola warung mencatat penjualan secara transparan dan terorganisir.</p>
                    </div>

                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach (['Cek harga & produk kapan saja', 'Cek stok tanpa harus ke warung', 'Bantu pemilik kelola penjualan', 'Akses ringan tanpa login/registrasi'] as $poin)
                            <li
                                class="flex items-center gap-3 rounded-2xl bg-white px-4 py-3 ring-1 ring-secondary/10 wr-shadow-sm">
                                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-primary"
                                    aria-hidden="true">
                                    <svg viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none"
                                        stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M4 10.5l4 4 8-9" />
                                    </svg>
                                </span>
                                <span
                                    class="font-headline font-semibold text-xs sm:text-[13px]">{{ $poin }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="pb-16 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="wr-reveal relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] bg-primary p-7 sm:p-12 lg:p-16 wr-shadow-md">
                <div class="absolute inset-0 wr-dots-ink" aria-hidden="true"></div>
                <div class="relative max-w-3xl space-y-5">
                    <span
                        class="inline-block rounded-full bg-white px-3 py-1 text-[11px] font-headline font-bold uppercase tracking-wider">Bebas
                        Ribet • Selalu Update</span>
                    <h2 class="wr-display-md font-headline font-extrabold">Temukan Kebutuhanmu Sekarang di Waruma!</h2>
                    <p class="wr-lead font-body font-medium text-secondary/80">
                        Jelajahi harga sembako terbaru hari ini dan pastikan stok tersedia sebelum keluar rumah.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <a href="#produk" class="wr-btn wr-btn-ink">Cek Stok Produk Sekarang <span
                                aria-hidden="true">&rarr;</span></a>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
                            class="wr-btn wr-btn-ghost">
                            <img src="{{ asset('assets/icons/telepon.svg') }}" alt=""
                                class="h-4 w-4 object-contain">
                            Hubungi Pengelola
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KONTAK --}}
    <section id="kontak" class="bg-tertiary py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

                <div class="lg:col-span-6 space-y-6">
                    <div class="wr-reveal">
                        <h2 class="wr-title font-headline font-extrabold">Kunjungi Warung Kami</h2>
                        <p class="wr-prose font-body text-slate-700 mt-2 text-sm sm:text-base">
                            Sudah cek ketersediaan barang yang dicari di website? Datang langsung ke kios kami, kami
                            siap melayani dengan ramah!
                        </p>
                    </div>

                    <ul class="space-y-3">
                        <li
                            class="wr-reveal flex items-start gap-4 rounded-2xl bg-white p-4 ring-1 ring-secondary/10 wr-shadow-sm">
                            <img src="{{ asset('assets/icons/mapKuning.svg') }}" alt=""
                                class="h-11 w-11 object-contain">
                            <div>
                                <h3 class="font-headline font-bold text-sm">Alamat Warung</h3>
                                <p class="text-xs sm:text-sm font-body text-slate-600 mt-0.5 leading-relaxed">Jl.
                                    Melati Raya No. 12, RT 03/RW 07, Sukamaju, Depok (Dekat Gang Masjid Al-Barokah)</p>
                            </div>
                        </li>
                        <li
                            class="wr-reveal flex items-start gap-4 rounded-2xl bg-white p-4 ring-1 ring-secondary/10 wr-shadow-sm">
                            <img src="{{ asset('assets/icons/waktu.svg') }}" alt=""
                                class="h-11 w-11 object-contain">
                            <div>
                                <h3 class="font-headline font-bold text-sm">Jam Operasional</h3>
                                <p class="text-xs sm:text-sm font-body text-slate-600 mt-0.5">Buka Setiap Hari: 07.00 –
                                    21.00 WIB (Tetap buka saat tanggal merah)</p>
                            </div>
                        </li>
                        <li
                            class="wr-reveal flex items-start gap-4 rounded-2xl bg-white p-4 ring-1 ring-secondary/10 wr-shadow-sm">
                            <img src="{{ asset('assets/icons/pesanKuning.svg') }}" alt=""
                                class="h-11 w-11 object-contain">
                            <div>
                                <h3 class="font-headline font-bold text-sm">Kontak &amp; Titip Pesan</h3>
                                <p class="text-xs sm:text-sm font-body text-slate-600 mt-0.5">0812-3456-7890 (WhatsApp
                                    Bu Ani / Karyawan Kios)</p>
                            </div>
                        </li>
                    </ul>

                    <div class="flex flex-wrap gap-3">
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
                            class="wr-btn wr-btn-ink">
                            <img src="{{ asset('assets/icons/pesan.svg') }}" alt=""
                                class="h-4 w-4 object-contain">Chat via WhatsApp
                        </a>
                        <a href="https://maps.google.com" target="_blank" rel="noopener"
                            class="wr-btn wr-btn-ghost">
                            <img src="{{ asset('assets/icons/map.svg') }}" alt=""
                                class="h-4 w-4 object-contain">Petunjuk Google Maps
                        </a>
                    </div>
                </div>

                <div class="wr-reveal lg:col-span-6">
                    <div class="rounded-[2rem] bg-white p-3 ring-1 ring-secondary/5 wr-shadow-lg">
                        <div class="relative h-72 sm:h-96 overflow-hidden rounded-3xl bg-slate-100">
                            <iframe title="Peta lokasi kios WaruMa" class="h-full w-full border-0"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.1328905844445!2d106.84000000000002!3d-6.377800000000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMjInNDAuMSJTIDEwNsKwNTAnMjQuMCJF!5e0!3m2!1sid!2sid!4v1600000000000!5m2!1sid!2sid"
                                allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div
                            class="flex items-center justify-between px-3 pt-3 pb-1 text-[11px] font-label font-semibold text-slate-500">
                            <span>Akses motor &amp; mobil nyaman</span>
                            <span>Parkir depan kios luas</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>
