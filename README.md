<p align="center"> <img src="public/assets/images/logoWaruma.svg" alt="WaruMa Logo" width="200"/> </p>

<h1 align="center">WaruMa</h1> <h3 align="center">Warung Mama — Sistem Kasir (POS) & Manajemen Inventaris</h3>

<p align="center"> Aplikasi web <em>Point of Sale</em> (POS) dan manajemen inventaris yang dirancang untuk mendigitalisasi operasional warung—mulai dari transaksi kasir, pemantauan stok otomatis, pencatatan histori pembelian stok & kedaluwarsa, hingga laporan laba rugi siap ekspor. </p>

<p align="center"> <a href="#-tentang-proyek">Tentang</a> • <a href="#-fitur-utama">Fitur</a> • <a href="#-tech-stack">Teknologi</a> • <a href="#-skema-database">Database</a> • <a href="#-struktur-direktori">Struktur</a> • <a href="#-instalasi-lokal">Instalasi</a> • <a href="#-akses--akun">Akses</a> </p>

---

## 📌 Tentang Proyek

Pengelolaan warung secara manual sering terkendala pada pencatatan stok keluar-masuk, barang kedaluwarsa yang tidak terpantau, serta perhitungan margin keuntungan harian. **WaruMa** hadir sebagai solusi terpadu berbasis web dengan dua ruang lingkup akses:

* **Panel Admin / Kasir (Terautentikasi):** Pusat kendali operasional warung untuk memproses transaksi penjualan, mengelola stok & histori pembelian barang, mencatat biaya operasional, hingga mengunduh laporan keuangan.
* **Etalase Katalog Publik (Tanpa Login):** Halaman terbuka bagi pelanggan atau pengunjung untuk melihat ketersediaan produk dan mencari barang berdasarkan kategori secara mandiri.

---

## 🚀 Fitur Utama

### 1. Operasional Kasir & Penjualan

* **Kasir / POS Interaktif:** Pencarian cepat dan filter barang per kategori, pengelolaan keranjang belanja, kalkulasi otomatis total & uang kembalian, pemotongan stok *real-time*, serta tampilan struk siap cetak.
* **Katalog Publik:** Akses daftar barang dan filter kategori bagi pengunjung tanpa perlu masuk ke sistem.

### 2. Manajemen Stok & Inventaris

* **Data Master Barang:** Tambah, perbarui, dan hapus produk lengkap dengan foto, kode barang, harga beli/jual, batas stok minimum, serta tanggal kedaluwarsa.
* **Penyesuaian Stok:** Owner/admin dapat mengubah stok langsung melalui formulir edit, termasuk untuk stock opname. Perubahan ini tidak menambah catatan pembelian di `riwayat_barang`; gunakan proses restok untuk mencatat stok masuk hasil pembelian.
* **Kategori Bertingkat & Satuan:** Pengelompokan produk menggunakan struktur kategori induk-subkategori (`parent_id`) serta referensi satuan barang.
* **Histori Pembelian Barang:** Pencatatan otomatis setiap penambahan stok awal produk baru (`stok_awal`) maupun kulakan ulang (`restok`) ke dalam log riwayat barang masuk tanpa membebani pengeluaran operasional harian.
* **Deteksi Barang Kedaluwarsa:** Saat inventaris atau laporan diproses, sistem mengunci barang kedaluwarsa, meng-nol-kan stoknya, dan mencatat nilai modal sebagai biaya operasional dalam transaksi database.

### 3. Keuangan, Laporan & Akun

* **Dashboard Ringkasan:** Pemantauan omzet hari ini, HPP, biaya operasional, laba bersih, persentase margin, peringatan stok kritis, transaksi terbaru, serta 3 produk terlaris.
* **Laporan Laba Rugi & Grafik:** Analisis keuangan berdasarkan rentang waktu (hari ini, minggu ini, bulan ini, semua data, atau tanggal kustom), visualisasi grafik laba per kategori utama, dan pencarian riwayat struk.
* **Ekspor Laporan Excel:** Unduh rincian transaksi sesuai periode terpilih dalam format `.xlsx` melalui library Laravel Excel.
* **Pengaturan Profil:** Pembaruan username, foto profil, dan kata sandi pengguna.

---

## ⚙️ Tech Stack

Aplikasi ini dibangun menggunakan ekosistem full-stack Laravel dengan komponen antarmuka reaktif:

| Lapisan | Teknologi | Persyaratan Manifest / Versi Lock | Peran dalam Sistem |
| :--- | :--- | :---: | :--- |
| **Backend** | PHP | `^8.2` (runtime lokal: `8.2.29`) | Menjalankan aplikasi Laravel |
| **Backend** | Laravel Framework | `^11.0` / `v11.56.1` | Logika bisnis, autentikasi, routing, dan manajemen data |
| **Frontend Reaktif** | Livewire | `^4.4` / `v4.4.6` | Interaktivitas halaman kasir, filter katalog, dan modal tanpa reload |
| **Styling & Build** | Tailwind CSS | `^3.4.19` / `3.4.19` | Antarmuka responsif |
| **Styling & Build** | Vite | `^5.0` / `5.4.21` | Bundling aset statis |
| **Database** | MySQL | Konfigurasi Laravel | Penyimpanan data relasional utama |
| **Library Pendukung** | `maatwebsite/excel` | `^3.1` / `3.1.70` | Ekspor rincian transaksi ke file `.xlsx` |
| **Library Pendukung** | `chart.js` | `^4.6.1` / `4.6.1` | Visualisasi grafik laba per kategori pada halaman laporan |

Versi lock mengacu pada `composer.lock` dan `package-lock.json`; versi PHP pada tabel adalah persyaratan Composer dan versi runtime CLI yang digunakan saat pengecekan.

---

## 🗄️ Skema Database

Seluruh struktur tabel dikelola melalui migrasi Laravel:

* **`users`** — Akun pengelola/kasir (`username`, `password`, dan `foto`).
* **`kategori`** — Kategori produk dengan relasi induk opsional melalui `parent_id`.
* **`satuan`** — Referensi satuan barang (`nama_satuan`).
* **`barang`** — Master produk, termasuk foto, kode/nama barang, kategori, satuan, harga beli/jual, stok, batas minimum, dan tanggal kedaluwarsa.
* **`riwayat_barang`** — Log stok awal dan restok. Menyimpan `barang_id` nullable, `nama_barang`, `jenis`, `jumlah`, `harga_beli_satuan`, `total_biaya`, dan `catatan`; nama tetap tercatat jika barang dihapus.
* **`transaksi`** — Header penjualan dengan kasir (`users_id`), kode transaksi, total, pembayaran, kembalian, dan waktu transaksi.
* **`detail_transaksi`** — Rincian barang terjual dengan jumlah serta snapshot `harga_beli`, `harga_satuan`, dan `subtotal`.
* **`operasional`** — Pengeluaran toko dengan pengguna (`users_id`), keperluan, nominal, waktu, dan catatan; termasuk kerugian barang kedaluwarsa.

---

## 📂 Struktur Direktori

```text
waruma-app/
├── app/
│   ├── Exports/              # Kelas ekspor laporan ke Excel
│   ├── Livewire/
│   │   ├── Admin/            # Komponen halaman & logika panel admin/kasir
│   │   └── Auth/             # Komponen autentikasi pengguna
│   ├── Models/               # Model Eloquent & relasi database
│   └── Services/             # Logika bisnis khusus (penanganan kedaluwarsa)
├── database/
│   ├── migrations/           # Skema tabel database
│   └── seeders/              # Data awal & akun bawaan
├── public/
│   └── assets/               # Gambar barang, ikon SVG lokal, & aset publik
├── resources/
│   ├── css/                  # Konfigurasi styling Tailwind CSS
│   ├── js/                   # Skrip utama & visualisasi grafik Chart.js
│   └── views/
│       ├── components/       # Komponen Blade reusable (modal, alert, dll.)
│       ├── errors/           # Halaman penanganan error (404)
│       ├── home/             # Tampilan beranda & katalog publik
│       ├── layouts/          # Kerangka layout utama (app & guest)
│       ├── livewire/         # Tampilan antarmuka komponen Livewire
│       └── partials/         # Elemen navigasi (navbar, sidebar, footer)
├── routes/
│   └── web.php               # Definisi rute halaman publik & admin
└── vite.config.js            # Konfigurasi build tool Vite
```

---

## 💻 Instalasi Lokal

### Kebutuhan Sistem

Pastikan perangkat Anda telah terpasang **PHP `^8.2`**, **Composer**, **Node.js & npm**, **MySQL**, serta **Git**.

### Langkah Setup

1. **Unduh repositori dan masuk ke direktori proyek:**

   ```bash
   git clone https://github.com/FairuzzIslami/waruma-app.git
   cd waruma-app
   ```

2. **Instal dependensi PHP dan JavaScript:**

   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file environment (`.env`):**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Buat database MySQL baru (misalnya `waruma_db`), lalu sesuaikan konfigurasi berikut di dalam file `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=waruma_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Migrasi database, seeder, dan tautan storage:**

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Jalankan server pengembangan (gunakan 2 terminal terpisah):**

   ```bash
   # Terminal 1 — Build aset frontend
   npm run dev
   
   # Terminal 2 — Jalankan server Laravel
   php artisan serve
   ```

---

## 🔐 Akses & Akun

Setelah server berjalan, buka browser dan akses **`http://127.0.0.1:8000`**. Gunakan akun bawaan hasil seeder berikut untuk masuk ke halaman admin/kasir:

* **Username:** `ani`
* **Password:** `admin123`

> *Catatan: Kredensial di atas hanya diperuntukkan bagi pengujian lokal. Segera ubah kata sandi setelah login pertama kali.*

---

## 👥 Tim Pengembang

* **Fairuz Aqila Islami** — *Backend Developer & Database Architecture*
* **Muhammad Hanif Irsyad** — *Project Manager, Architecture Coordinator & Use Case Designer*
* **Taufiq Agustian** — *System Requirements Analyst & Frontend Developer*
* **Asyfa Rainy** — *Business Analyst & Requirements Identification*
* **Rizky** — *Backend Support & Initial Layout Designer*

---

## 📜 Lisensi

Proyek ini dikembangkan untuk keperluan **edukasi dan Project Based Learning (PBL)**.
