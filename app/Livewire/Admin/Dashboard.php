<?php

namespace App\Livewire\Admin;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\RiwayatBarang;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

#[Layout('layouts.app')]
#[Title('WARUMA - Dashboard Kasir')]
class Dashboard extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // State Restock Modal
    public $showModalRestock = false;
    public $selectedBarangId;
    public $restockNama;
    public $jumlahRestock;
    public $catatanRestock;

    // Open Modal Restock
    public function openRestockModal($barangId)
    {
        $this->resetValidation();$this->resetErrorBag();

        $barang = Barang::select('id', 'nama_barang')->findOrFail($barangId);
        $this->selectedBarangId =$barang->id;
        $this->restockNama      =$barang->nama_barang;
        $this->jumlahRestock    = '';$this->catatanRestock   = '';

        $this->showModalRestock = true;
    }

    // Close Modal Restock & Reset State Validasi
    public function closeRestockModal()
    {
        $this->showModalRestock = false;
        $this->reset(['selectedBarangId', 'restockNama', 'jumlahRestock', 'catatanRestock']);
        $this->resetValidation();$this->resetErrorBag();
    }

    public function submitRestock()
    {
        $this->validate([
            'jumlahRestock'  => 'required|numeric|integer|min:1',
            'catatanRestock' => 'nullable|string|max:255',
        ], [
            'jumlahRestock.required' => 'Jumlah restock wajib diisi.',
            'jumlahRestock.numeric'  => 'Jumlah restock harus berupa angka.',
            'jumlahRestock.integer'  => 'Jumlah restock harus berupa bilangan bulat.',
            'jumlahRestock.min'      => 'Jumlah restock minimal 1.',
            'catatanRestock.max'     => 'Catatan maksimal 255 karakter.',
        ]);

        $namaBarang = '';

        DB::transaction(function () use (&$namaBarang) {
            $barang     = Barang::lockForUpdate()->findOrFail($this->selectedBarangId);
            $qty        = (int)$this->jumlahRestock;
            $hargaBeli  = (int)$barang->harga_beli;
            $totalBiaya = $hargaBeli * $qty;
            $namaBarang =$barang->nama_barang;

            RiwayatBarang::create([
                'barang_id'            => $barang->id,
                'nama_barang'          => $barang->nama_barang,
                'jenis'                => 'restok',
                'jumlah'               => $qty,
                'harga_beli_satuan'    => $hargaBeli,
                'total_biaya'          => $totalBiaya,
                'catatan'              => $this->catatanRestock
                    ? trim($this->catatanRestock)
                    : 'Restok cepat dari Dashboard',
            ]);

            $barang->increment('stok',$qty);
        });

        $this->closeRestockModal();

        $this->dispatch('notif-sukses', message: "Stok {$namaBarang} berhasil ditambahkan & tercatat di histori pembelian!");
    }

    public function render()
    {
        $today = Carbon::now();
        $todayStart = $today->copy()->startOfDay();
        $todayEnd   = $today->copy()->endOfDay();
        $todayDate  = $today->format('Y-m-d');

        // 1. QUERY GABUNGAN FINANSIAL
        $trxSummary = DB::table('transaksi')
            ->whereBetween('tanggal_transaksi', [$todayStart,$todayEnd])
            ->selectRaw('COUNT(id) as total_struk, COALESCE(SUM(total_harga), 0) as omzet')
            ->first();

        $hppSummary = DB::table('detail_transaksi')
            ->join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->whereBetween('transaksi.tanggal_transaksi', [$todayStart,$todayEnd])
            ->selectRaw('COALESCE(SUM(detail_transaksi.harga_beli * detail_transaksi.jumlah), 0) as total_hpp')
            ->value('total_hpp');

        $operasional = DB::table('operasional')
            ->where('tanggal_operasional', $todayDate)
            ->sum('nominal') ?? 0;

        $omzet      =$trxSummary->omzet;
        $totalStruk =$trxSummary->total_struk;
        $hpp        =$hppSummary;
        $labaKotor  = $omzet -$hpp;
        $labaBersih = $labaKotor -$operasional;
        $avgMargin  =$omzet > 0 ? round(($labaKotor / $omzet) * 100) : 0;

        $summary = [
            'omzet'       => $omzet,
            'totalStruk'  => $totalStruk,
            'hpp'         => $hpp,
            'operasional' => $operasional,
            'labaBersih'  => $labaBersih,
            'avgMargin'   => $avgMargin,
        ];

        // 2. DATA KATALOG & KRITIS (PAGINATED DENGAN NAMED PAGE)
        $totalProduk   = Barang::count();$totalKategori = Kategori::count();

        $barangKritis = Barang::with(['kategori:id,nama_kategori', 'satuan:id,nama_satuan'])
            ->where('stok', '>', 0)
            ->whereColumn('stok', '<=', 'min_stok')
            ->orderBy('stok', 'asc')
            ->paginate(3, ['id', 'nama_barang', 'kategori_id', 'satuan_id', 'stok', 'min_stok', 'foto'], 'kritisPage');

        // 3. TRANSAKSI HARI INI
        $transaksiPage = Paginator::resolveCurrentPage('page');
        $transaksiItems = Transaksi::with(['detailTransaksi:id,transaksi_id,barang_id,jumlah', 'detailTransaksi.barang:id,nama_barang'])
            ->whereBetween('tanggal_transaksi', [$todayStart,$todayEnd])
            ->orderBy('tanggal_transaksi', 'desc')
            ->forPage($transaksiPage, 3)
            ->get(['id', 'kode_transaksi', 'tanggal_transaksi', 'total_harga']);

        $transaksiHariIni = new LengthAwarePaginator(
            $transaksiItems,
            (int) $totalStruk,
            3,
            $transaksiPage,
            ['path' => Paginator::resolveCurrentPath(), 'pageName' => 'page']
        );

        // 4. PRODUK TERLARIS HARI INI (TOP 3)
        $produkTerlaris = DB::table('detail_transaksi')
            ->join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->join('barang', 'detail_transaksi.barang_id', '=', 'barang.id')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->leftJoin('satuan', 'barang.satuan_id', '=', 'satuan.id')
            ->whereBetween('transaksi.tanggal_transaksi', [$todayStart,$todayEnd])
            ->select(
                'barang.id',
                'barang.nama_barang',
                'barang.foto',
                'kategori.nama_kategori',
                'satuan.nama_satuan',
                DB::raw('SUM(detail_transaksi.jumlah) as total_terjual'),
                DB::raw('SUM(detail_transaksi.jumlah * COALESCE(detail_transaksi.harga_satuan, barang.harga_jual, 0)) as total_kontribusi')
            )
            ->groupBy('barang.id', 'barang.nama_barang', 'barang.foto', 'kategori.nama_kategori', 'satuan.nama_satuan')
            ->orderByDesc('total_terjual')
            ->limit(3)
            ->get();

        return view('livewire.admin.dashboard', [
            'summary'          => $summary,
            'totalProduk'      => $totalProduk,
            'totalKategori'    => $totalKategori,
            'barangKritis'     => $barangKritis,
            'transaksiHariIni' => $transaksiHariIni,
            'produkTerlaris'   => $produkTerlaris,
        ]);
    }
}
