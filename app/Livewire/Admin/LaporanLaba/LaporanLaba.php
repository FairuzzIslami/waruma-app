<?php

namespace App\Livewire\Admin\LaporanLaba;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Transaksi;
use App\Models\Operasional;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Models\DetailTransaksi;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\BarangKadaluarsaService;
use App\Exports\RincianTransaksiLabaExport;

#[Layout('layouts.app')]
#[Title('WARUMA - Laporan Laba Rugi & Finansial')]
class LaporanLaba extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // State Filter Periode
    public $periode = 'minggu_ini'; // 'hari_ini', 'minggu_ini', 'bulan_ini', 'semua', 'custom'
    public $startDate;
    public $endDate;

    // Search & State Modal Operasional
    public $searchStruk = '';
    public $showModalOperasional = false;
    public $showModalDeleteOperasional = false;
    public $isEditMode = false;

    // Form Inputs Operasional
    public $operasionalId;
    public $keperluan;
    public $tanggal_operasional;
    public $nominal;
    public $catatan;

    public function mount()
    {
        $this->setPeriode('minggu_ini');
    }

    public function updatedSearchStruk()
    {
        $this->resetPage();
    }

    public function setPeriode($mode)
    {
        $this->periode = $mode;
        $now = Carbon::now();

        if ($mode === 'hari_ini') {
            $this->startDate = $now->format('Y-m-d');
            $this->endDate   = $now->format('Y-m-d');
        } elseif ($mode === 'minggu_ini') {
            $this->startDate = $now->copy()->startOfWeek()->format('Y-m-d');
            $this->endDate   = $now->copy()->endOfWeek()->format('Y-m-d');
        } elseif ($mode === 'bulan_ini') {
            $this->startDate = $now->copy()->startOfMonth()->format('Y-m-d');
            $this->endDate   = $now->copy()->endOfMonth()->format('Y-m-d');
        } elseif ($mode === 'semua') {
            $earliestTrx = Transaksi::min('tanggal_transaksi');
            $earliestOps = Operasional::min('tanggal_operasional');

            $dates = array_filter([$earliestTrx, $earliestOps]);
            $this->startDate = !empty($dates)
                ? Carbon::parse(min($dates))->format('Y-m-d')
                : $now->format('Y-m-d');
            $this->endDate = $now->format('Y-m-d');
        }

        $this->resetPage();
        $this->resetPage('opsPage');
    }

    public function applyCustomDate()
    {
        if (!$this->startDate || !$this->endDate) {
            $this->dispatch('notif-error', message: 'Pilih tanggal awal dan tanggal akhir terlebih dahulu!');
            return;
        }

        if (Carbon::parse($this->startDate)->gt(Carbon::parse($this->endDate))) {
            $this->dispatch('notif-error', message: 'Tanggal awal tidak boleh melebihi tanggal akhir!');
            return;
        }

        $this->periode = 'custom';
        $this->resetPage();
        $this->resetPage('opsPage');
    }

    public function exportExcel(BarangKadaluarsaService $kadaluarsaService)
    {
        $kadaluarsaService->prosesOtomatis();

        $labelFile = match ($this->periode) {
            'hari_ini'   => 'Hari_Ini',
            'minggu_ini' => 'Minggu_Ini',
            'bulan_ini'  => 'Bulan_Ini',
            'semua'      => 'Semua_Data',
            default      => $this->startDate . '_sd_' . $this->endDate,
        };

        $fileName = 'Laporan_Transaksi_' . $labelFile . '.xlsx';

        return Excel::download(
            new RincianTransaksiLabaExport($this->periode, $this->startDate, $this->endDate),
            $fileName
        );
    }

    // CRUD Operasional
    public function openModalTambah()
    {
        $this->resetFormOperasional();
        $this->isEditMode = false;
        $this->tanggal_operasional = Carbon::now()->format('Y-m-d');
        $this->showModalOperasional = true;
    }

    public function openModalEdit($id)
    {
        $item = Operasional::findOrFail($id);

        $this->resetFormOperasional();
        $this->isEditMode = true;

        $this->operasionalId       = $item->id;
        $this->keperluan           = $item->keperluan;
        $this->tanggal_operasional = Carbon::parse($item->tanggal_operasional)->format('Y-m-d');
        $this->nominal             = number_format($item->nominal, 0, '', '.');
        $this->catatan             = $item->catatan;

        $this->showModalOperasional = true;
    }

    public function saveOperasional()
    {
        $cleanNominal = (int) str_replace('.', '', (string) $this->nominal);

        $this->validate([
            'keperluan'           => 'required|string|max:255',
            'tanggal_operasional' => 'required|date',
            'nominal'             => 'required',
        ], [
            'keperluan.required'           => 'Nama keperluan/biaya wajib diisi.',
            'tanggal_operasional.required' => 'Tanggal operasional wajib diisi.',
            'nominal.required'             => 'Nominal biaya wajib diisi.',
        ]);

        if ($cleanNominal <= 0) {
            $this->addError('nominal', 'Nominal biaya harus lebih besar dari 0.');
            return;
        }

        $isEdit = !empty($this->operasionalId);

        Operasional::updateOrCreate(
            ['id' => $this->operasionalId],
            [
                'users_id'            => Auth::id() ?? 1,
                'keperluan'           => $this->keperluan,
                'tanggal_operasional' => $this->tanggal_operasional,
                'nominal'             => $cleanNominal,
                'catatan'             => $this->catatan,
            ]
        );

        $this->showModalOperasional = false;
        $this->resetFormOperasional();

        if (!$isEdit) {
            $this->resetPage('opsPage');
        }

        $pesan = $isEdit ? 'Biaya operasional berhasil diperbarui!' : 'Biaya operasional berhasil dicatat!';
        $this->dispatch('notif-sukses', message: $pesan);
    }

    public function confirmDeleteOperasional($id)
    {
        $this->operasionalId = $id;
        $this->showModalDeleteOperasional = true;
    }

    public function deleteOperasional()
    {
        if ($this->operasionalId) {
            Operasional::where('id', $this->operasionalId)->delete();
            $this->resetFormOperasional();

            $this->showModalDeleteOperasional = false;
            $this->showModalOperasional = false;
            $this->resetPage('opsPage');

            $this->dispatch('notif-sukses', message: 'Biaya operasional berhasil dihapus!');
        }
    }

    public function resetFormOperasional()
    {
        $this->reset(['operasionalId', 'keperluan', 'tanggal_operasional', 'nominal', 'catatan']);
        $this->resetValidation();
    }

    // Perhitungan Ringkasan Finansial
    private function getFinancialSummary()
    {
        $isAllTime = $this->periode === 'semua';
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end   = Carbon::parse($this->endDate)->endOfDay();

        $trxSummary = Transaksi::when(!$isAllTime, fn($q) => $q->whereBetween('tanggal_transaksi', [$start, $end]))
            ->selectRaw('COUNT(*) as total_struk, COALESCE(SUM(total_harga), 0) as omzet')
            ->first();
        $omzet = $trxSummary->omzet;
        $totalStruk = $trxSummary->total_struk;

        $hpp = DetailTransaksi::whereHas('transaksi', function ($q) use ($isAllTime, $start, $end) {
            $q->when(!$isAllTime, fn($sub) => $sub->whereBetween('tanggal_transaksi', [$start, $end]));
        })->sum(DB::raw('harga_beli * jumlah')) ?? 0;

        $operasional = Operasional::when(!$isAllTime, fn($q) => $q->whereBetween('tanggal_operasional', [$start, $end]))
            ->sum('nominal') ?? 0;

        $labaKotor  = $omzet - $hpp;
        $labaBersih = $labaKotor - $operasional;

        return [
            'omzet'       => $omzet,
            'totalStruk'  => $totalStruk,
            'hpp'         => $hpp,
            'operasional' => $operasional,
            'labaKotor'   => $labaKotor,
            'labaBersih'  => $labaBersih,
        ];
    }

    // Grafik keuntungan dikelompokkan berdasarkan Kategori Utama (Induk)
    private function getCategoryChartData()
    {
        $isAllTime = $this->periode === 'semua';
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end   = Carbon::parse($this->endDate)->endOfDay();

        $rows = DetailTransaksi::query()
            ->join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->leftJoin('barang', 'detail_transaksi.barang_id', '=', 'barang.id')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->leftJoin('kategori as induk', 'kategori.parent_id', '=', 'induk.id')
            ->when(!$isAllTime, function ($q) use ($start, $end) {
                $q->whereBetween('transaksi.tanggal_transaksi', [$start, $end]);
            })
            ->select(
                DB::raw("COALESCE(induk.id, kategori.id) as kategori_utama_id"),
                DB::raw("COALESCE(induk.nama_kategori, kategori.nama_kategori, 'Tanpa Kategori') as nama_kategori"),
                DB::raw('SUM(detail_transaksi.subtotal) as total_omzet'),
                DB::raw('SUM(detail_transaksi.subtotal - (COALESCE(detail_transaksi.harga_beli, 0) * detail_transaksi.jumlah)) as total_laba'),
                DB::raw('SUM(detail_transaksi.jumlah) as total_qty')
            )
            ->groupBy('kategori_utama_id', 'nama_kategori')
            ->orderByDesc('total_laba')
            ->get();

        $margins = $rows->map(function ($row) {
            $omzet = (float) $row->total_omzet;
            $laba  = (float) $row->total_laba;
            return $omzet > 0 ? round(($laba / $omzet) * 100, 1) : 0;
        })->toArray();

        return [
            'labels'  => $rows->pluck('nama_kategori')->toArray(),
            'laba'    => $rows->pluck('total_laba')->map(fn($v) => (int) $v)->toArray(),
            'omzet'   => $rows->pluck('total_omzet')->map(fn($v) => (int) $v)->toArray(),
            'qty'     => $rows->pluck('total_qty')->map(fn($v) => (int) $v)->toArray(),
            'margins' => $margins,
        ];
    }

    public function render(BarangKadaluarsaService $kadaluarsaService)
    {
        // Sinkronisasi otomatis barang kadaluarsa ke beban operasional
        $kadaluarsaService->prosesOtomatis();

        $summary   = $this->getFinancialSummary();
        $chartData = $this->getCategoryChartData();
        $isAllTime = $this->periode === 'semua';
        $start     = Carbon::parse($this->startDate)->startOfDay();
        $end       = Carbon::parse($this->endDate)->endOfDay();

        $this->dispatch('update-category-chart', chartData: $chartData);

        $transaksiList = Transaksi::query()
            ->select('id', 'kode_transaksi', 'tanggal_transaksi', 'total_harga')
            ->withSum('detailTransaksi as total_hpp', DB::raw('harga_beli * jumlah'))
            ->with([
                'detailTransaksi:id,transaksi_id,barang_id,jumlah',
                'detailTransaksi.barang:id,nama_barang',
            ])
            ->when($this->searchStruk, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('kode_transaksi', 'like', '%' . $this->searchStruk . '%')
                        ->orWhereHas('detailTransaksi.barang', function ($b) {
                            $b->where('nama_barang', 'like', '%' . $this->searchStruk . '%');
                        });
                });
            })
            ->when(!$isAllTime, function ($q) use ($start, $end) {
                $q->whereBetween('tanggal_transaksi', [$start, $end]);
            })
            ->orderBy('tanggal_transaksi', 'desc')
            ->paginate(5, ['id', 'kode_transaksi', 'tanggal_transaksi', 'total_harga']);

        $operasionalList = Operasional::when(!$isAllTime, function ($q) use ($start, $end) {
                $q->whereBetween('tanggal_operasional', [$start, $end]);
            })
            ->select('id', 'keperluan', 'nominal', 'tanggal_operasional', 'catatan')
            ->orderBy('tanggal_operasional', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(5, ['*'], 'opsPage');

        return view('livewire.admin.laporanLaba.index', [
            'summary'         => $summary,
            'chartData'       => $chartData,
            'transaksiList'   => $transaksiList,
            'operasionalList' => $operasionalList,
        ]);
    }
}
