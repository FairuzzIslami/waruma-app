<?php

namespace App\Livewire\Admin\Transaksi;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Transaksi as TransaksiModel;
use App\Models\DetailTransaksi;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

#[Layout('layouts.app')]
#[Title('WARUMA - Kasir & Transaksi POS')]
class Transaksi extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // Filter Katalog & Keranjang Belanja (Session/State sementara di sisi kasir)
    public $search = '';
    public $kategoriAktif = 'semua';
    public $subKategoriAktif = 'semua';
    public $keranjang = [];

    // Input Pembayaran & Data Struk Setelah Transaksi Berhasil
    public $bayar = null;
    public $transaksiSelesai = null;

    // Mengosongkan keranjang dan nominal bayar saat halaman kasir pertama kali dibuka
    public function mount()
    {
        $this->keranjang = [];
        $this->bayar = null;
    }

    // Reset pagination ke halaman 1 setiap kali kasir mengetik pencarian
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // Mengubah filter kategori induk di katalog kasir dan reset sub-kategori ke 'semua'
    public function setKategori($kategoriId)
    {
        $this->kategoriAktif = $kategoriId;
        $this->subKategoriAktif = 'semua';
        $this->resetPage();
    }

    // Mengubah filter sub-kategori produk di katalog kasir dan reset ke halaman 1
    public function setSubKategori($subKategoriId)
    {
        $this->subKategoriAktif = $subKategoriId;
        $this->resetPage();
    }

    // Menambahkan barang ke keranjang belanja & mengecek ketersediaan stok
    public function tambahKeKeranjang($barangId)
    {
        // 1. Cari data barang berdasarkan ID yang diklik
        $barang = Barang::find($barangId);

        // 2. Tolak jika barang tidak ditemukan atau stoknya sudah 0
        if (!$barang || $barang->stok <= 0) {
            $this->dispatch('notif-error', message: 'Stok barang habis!');
            return;
        }

        // 3. Jika barang sudah ada di keranjang, tambahkan jumlahnya (qty) selama tidak melebihi stok
        if (isset($this->keranjang[$barangId])) {
            if ($this->keranjang[$barangId]['qty'] + 1 > $barang->stok) {
                $this->dispatch('notif-error', message: 'Jumlah melebihi stok yang tersedia!');
                return;
            }
            $this->keranjang[$barangId]['qty'] += 1;
            $this->keranjang[$barangId]['subtotal'] = $this->keranjang[$barangId]['qty'] * $this->keranjang[$barangId]['harga_jual'];
        } else {
            // 4. Jika barang belum ada di keranjang, masukkan sebagai item baru dengan qty = 1
            $this->keranjang[$barangId] = [
                'barang_id'   => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nama_barang' => $barang->nama_barang,
                'harga_jual'  => (int) $barang->harga_jual,
                'harga_beli'  => (int) $barang->harga_beli, // Disimpan untuk mencatat modal (HPP) saat transaksi terjadi
                'qty'         => 1,
                'subtotal'    => (int) $barang->harga_jual,
                'stok'        => $barang->stok,
            ];
        }
    }

    // Mengubah jumlah (qty) item di keranjang melalui tombol (+) atau (-)
    public function updateQty($barangId, $action)
    {
        if (!isset($this->keranjang[$barangId])) return;

        if ($action === 'tambah') {
            // Cegah penambahan jika qty akan melebihi stok fisik di database
            if ($this->keranjang[$barangId]['qty'] + 1 > $this->keranjang[$barangId]['stok']) {
                $this->dispatch('notif-error', message: 'Stok tidak mencukupi!');
                return;
            }
            $this->keranjang[$barangId]['qty'] += 1;
        } elseif ($action === 'kurang') {
            $this->keranjang[$barangId]['qty'] -= 1;
            // Jika qty dikurangi hingga 0, otomatis hapus barang tersebut dari keranjang
            if ($this->keranjang[$barangId]['qty'] <= 0) {
                unset($this->keranjang[$barangId]);
                return;
            }
        }

        // Hitung ulang subtotal item setelah qty berubah
        if (isset($this->keranjang[$barangId])) {
            $this->keranjang[$barangId]['subtotal'] = $this->keranjang[$barangId]['qty'] * $this->keranjang[$barangId]['harga_jual'];
        }
    }

    // Menghapus satu item tertentu dari keranjang belanja
    public function hapusItem($barangId)
    {
        unset($this->keranjang[$barangId]);
    }

    // Mengosongkan seluruh keranjang dan input uang bayar (tombol Reset/Batal)
    public function resetKeranjang()
    {
        $this->keranjang = [];
        $this->bayar = null;
    }

    // Mengisi nominal bayar secara cepat (misal dari tombol pecahan uang: Rp 10.000, Rp 50.000, dst.)
    public function setBayar($nominal)
    {
        $this->bayar = (int) $nominal;
    }

    // Mengisi nominal bayar otomatis sama persis dengan total belanja (tombol "Uang Pas")
    public function setUangPas()
    {
        $this->bayar = $this->totalHarga > 0 ? $this->totalHarga : null;
    }

    // Computed Property: Menghitung total tagihan belanja dari seluruh subtotal di keranjang
    public function getTotalHargaProperty()
    {
        return array_sum(array_column($this->keranjang, 'subtotal'));
    }

    // Computed Property: Menghitung total modal (HPP) dari seluruh barang yang dibeli
    public function getTotalHppProperty()
    {
        $totalHpp = 0;
        foreach ($this->keranjang as $item) {
            $totalHpp += ($item['harga_beli'] * $item['qty']);
        }
        return $totalHpp;
    }

    // Computed Property: Menghitung total kuantitas/jumlah fisik barang di keranjang
    public function getTotalItemProperty()
    {
        return array_sum(array_column($this->keranjang, 'qty'));
    }

    // Computed Property: Menghitung kembalian otomatis (minimal 0 agar tidak minus jika uang kurang)
    public function getKembaliProperty()
    {
        $cleanBayar = (int) str_replace('.', '', (string) $this->bayar);
        return max(0, $cleanBayar - $this->totalHarga);
    }

    // Computed Property: Membuat nomor struk otomatis per hari (Format: TRX-YYYYMMDD-0001)
    public function getKodeTransaksiBerikutnyaProperty()
    {
        $todayStr = Carbon::now()->format('Ymd');
        // Hitung jumlah transaksi hari ini lalu tambah 1 untuk nomor urut berikutnya
        $countToday = TransaksiModel::whereDate('tanggal_transaksi', Carbon::today())->count() + 1;
        return 'TRX-' . $todayStr . '-' . str_pad($countToday, 4, '0', STR_PAD_LEFT);
    }

    // Proses utama checkout: Validasi pembayaran, simpan transaksi, simpan detail, & potong stok barang
    public function simpanTransaksi()
    {
        // Bersihkan format titik pada input uang bayar agar menjadi integer murni
        $cleanBayar = (int) str_replace('.', '', (string) $this->bayar);

        // 1. Validasi sebelum menyimpan ke database
        if (empty($this->keranjang)) {
            $this->dispatch('notif-error', message: 'Keranjang masih kosong!');
            return;
        }

        if ($cleanBayar <= 0) {
            $this->dispatch('notif-error', message: 'Masukkan nominal uang terlebih dahulu!');
            return;
        }

        if ($cleanBayar < $this->totalHarga) {
            $this->dispatch('notif-error', message: 'Nominal uang tunai kurang dari total tagihan!');
            return;
        }

        // 2. Gunakan Database Transaction (DB::beginTransaction) agar semua proses bersifat atomik:
        // Jika salah satu gagal (misal gagal potong stok), seluruh data transaksi dibatalkan (rollback)
        DB::beginTransaction();
        try {
            $kodeTrx = $this->kodeTransaksiBerikutnya;

            // 3. Simpan data header/induk transaksi ke tabel `transaksi`
            $transaksi = TransaksiModel::create([
                'kode_transaksi'    => $kodeTrx,
                'users_id'          => Auth::id() ?? 1, // Mencatat kasir yang sedang login
                'total_harga'       => $this->totalHarga,
                'bayar'             => $cleanBayar,
                'kembali'           => $this->kembali,
                'tanggal_transaksi' => Carbon::now(),
            ]);

            // 4. Looping setiap barang di keranjang untuk disimpan ke `detail_transaksi` & dikurangi stoknya
            foreach ($this->keranjang as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id'    => $item['barang_id'],
                    'jumlah'       => $item['qty'],
                    'harga_beli'   => $item['harga_beli'],   // Snapshot harga modal saat transaksi (untuk laporan laba)
                    'harga_satuan' => $item['harga_jual'],   // Snapshot harga jual saat transaksi
                    'subtotal'     => $item['subtotal'],
                ]);

                // Kurangi stok barang di tabel `barang` sesuai jumlah yang dibeli
                $barang = Barang::find($item['barang_id']);
                if ($barang) {
                    $barang->decrement('stok', $item['qty']);
                }
            }

            // 5. Permanenkan semua perubahan ke database jika tidak ada error
            DB::commit();

            // 6. Muat relasi detail barang untuk ditampilkan di struk, lalu buka modal sukses
            $this->transaksiSelesai = $transaksi->load('detailTransaksi.barang');
            $this->dispatch('buka-modal-sukses');

        } catch (\Exception $e) {
            // Batalkan semua query jika terjadi error di tengah jalan agar data tidak korup
            DB::rollBack();
            $this->dispatch('notif-error', message: 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    // Menutup modal struk dan mereset layar kasir agar siap melayani pembeli berikutnya
    public function transaksiBaru()
    {
        $this->resetKeranjang();
        $this->transaksiSelesai = null;
        $this->dispatch('tutup-modal-sukses');
    }

    // Menyaring katalog barang di halaman kasir berdasarkan kategori 2 tingkat dan kata kunci pencarian
    private function getBarangQuery()
    {
        return Barang::with(['kategori', 'satuan'])
            ->when($this->kategoriAktif !== 'semua', function ($q) {
                if ($this->subKategoriAktif !== 'semua') {
                    $q->where('kategori_id', $this->subKategoriAktif);
                } else {
                    $q->whereHas('kategori', function ($sub) {
                        $sub->where('parent_id', $this->kategoriAktif)
                            ->orWhere('id', $this->kategoriAktif);
                    });
                }
            })
            ->when(!empty($this->search), function ($q) {
                $q->where(function ($sub) {
                    $sub->where('nama_barang', 'like', '%' . $this->search . '%')
                        ->orWhere('kode_barang', 'like', '%' . $this->search . '%');
                });
            });
    }

    // Mengirim daftar katalog barang (9 per halaman) dan daftar kategori 2 tingkat ke tampilan kasir
    public function render()
    {
        $kategoris = Kategori::with(['children' => fn($q) => $q->orderBy('nama_kategori')])
            ->whereNull('parent_id')
            ->orderBy('nama_kategori')
            ->get();

        $activeParentKategori = $this->kategoriAktif !== 'semua'
            ? $kategoris->firstWhere('id', $this->kategoriAktif)
            : null;

        return view('livewire.admin.transaksi.index', [
            'barangs'              => $this->getBarangQuery()->paginate(9),
            'kategoris'            => $kategoris,
            'activeParentKategori' => $activeParentKategori,
        ]);
    }
}
