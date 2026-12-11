<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class RincianTransaksiLabaExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithCustomStartCell,
    WithStyles,
    WithEvents,
    ShouldAutoSize,
    WithTitle
{
    protected string $periode;
    protected string $startDate;
    protected string $endDate;
    protected int $rowNumber = 0;
    protected int $totalRows = 0;
    protected int $sumJumlah = 0;
    protected int $sumOmzet = 0;

    public function __construct(string $periode, string $startDate, string $endDate)
    {
        $this->periode   = $periode;
        $this->startDate = $startDate;
        $this->endDate   = $endDate;
    }

    public function title(): string
    {
        return 'Rincian Transaksi';
    }

    public function startCell(): string
    {
        return 'A5';
    }

    public function collection()
    {
        $isAllTime = $this->periode === 'semua';
        $start     = Carbon::parse($this->startDate)->startOfDay();
        $end       = Carbon::parse($this->endDate)->endOfDay();

        $rows = DetailTransaksi::query()
            ->join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->leftJoin('barang', 'detail_transaksi.barang_id', '=', 'barang.id')
            ->leftJoin('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->leftJoin('kategori as induk', 'kategori.parent_id', '=', 'induk.id')
            ->when(!$isAllTime, function ($q) use ($start, $end) {
                $q->whereBetween('transaksi.tanggal_transaksi', [$start, $end]);
            })
            ->select(
                'transaksi.kode_transaksi',
                'transaksi.tanggal_transaksi',
                DB::raw("COALESCE(induk.nama_kategori, kategori.nama_kategori, 'Tanpa Kategori') as kategori_utama"),
                DB::raw("COALESCE(barang.nama_barang, 'Barang Dihapus') as nama_barang"),
                'detail_transaksi.jumlah',
                'detail_transaksi.subtotal',
                DB::raw('COALESCE(detail_transaksi.harga_beli, 0) as harga_beli')
            )
            ->orderBy('transaksi.tanggal_transaksi', 'desc')
            ->orderBy('transaksi.id', 'desc')
            ->orderBy('detail_transaksi.id', 'asc')
            ->get();

        $this->totalRows = $rows->count();
        $this->sumJumlah = (int) $rows->sum('jumlah');
        $this->sumOmzet  = (int) $rows->sum('subtotal');

        return $rows;
    }

    public function headings(): array
    {
        return [
            'No.',
            'Kode Struk',
            'Waktu Transaksi',
            'Kategori Utama',
            'Nama Barang',
            'Jumlah',
            'Harga Jual',
            'Harga Beli',
            'Omzet',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;

        $jumlah    = (int) $row->jumlah;
        $omzet     = (int) $row->subtotal;
        $hargaJual = $jumlah > 0 ? (int) round($omzet / $jumlah) : 0;
        $hargaBeli = (int) $row->harga_beli;

        return [
            $this->rowNumber,
            '#' . $row->kode_transaksi,
            Carbon::parse($row->tanggal_transaksi)->format('d/m/Y H:i'),
            $row->kategori_utama,
            $row->nama_barang,
            $jumlah,
            $hargaJual,
            $hargaBeli,
            $omzet,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            5 => [
                'font' => ['bold' => true, 'color' => ['rgb' => '232323']],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F6B90E'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $labelPeriode = match ($this->periode) {
                    'hari_ini'   => 'Hari Ini',
                    'minggu_ini' => 'Minggu Ini',
                    'bulan_ini'  => 'Bulan Ini',
                    'semua'      => 'Semua Data',
                    default      => 'Periode Kustom',
                };

                $rentang = Carbon::parse($this->startDate)->translatedFormat('d M Y')
                    . ' s/d '
                    . Carbon::parse($this->endDate)->translatedFormat('d M Y');

                // Header Judul Laporan (Baris 1 - 3)
                $sheet->setCellValue('A1', 'RINCIAN TRANSAKSI PENJUALAN - WARUMA');
                $sheet->setCellValue('A2', "Periode: {$labelPeriode} ({$rentang})");
                $sheet->setCellValue('A3', 'Dicetak pada: ' . Carbon::now()->translatedFormat('d M Y, H:i') . ' WIB');

                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('A2:I2');
                $sheet->mergeCells('A3:I3');

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(10);
                $sheet->getStyle('A3')->getFont()->setItalic(true)->setSize(9);

                $sheet->getRowDimension(5)->setRowHeight(24);

                if ($this->totalRows > 0) {
                    $firstDataRow = 6;
                    $lastDataRow  = 5 + $this->totalRows;
                    $footerRow    = $lastDataRow + 1;

                    // Baris TOTAL (angka langsung dari PHP agar tidak 0 saat dibuka)
                    $sheet->setCellValue("A{$footerRow}", 'TOTAL');
                    $sheet->mergeCells("A{$footerRow}:E{$footerRow}");
                    $sheet->setCellValue("F{$footerRow}", $this->sumJumlah);
                    $sheet->setCellValue("I{$footerRow}", $this->sumOmzet);

                    // Format Mata Uang Rupiah & Angka Jumlah
                    $currencyFormat = '"Rp "#,##0';
                    $sheet->getStyle("G{$firstDataRow}:I{$footerRow}")
                        ->getNumberFormat()
                        ->setFormatCode($currencyFormat);

                    $sheet->getStyle("F{$firstDataRow}:F{$footerRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    // Alignment
                    $sheet->getStyle("A{$firstDataRow}:C{$lastDataRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("F{$firstDataRow}:F{$footerRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Styling Footer TOTAL
                    $sheet->getStyle("A{$footerRow}:I{$footerRow}")->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => '232323']],
                        'fill' => [
                            'fillType'   => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'FBF1CF'],
                        ],
                    ]);
                    $sheet->getRowDimension($footerRow)->setRowHeight(22);

                    // Border seluruh tabel (A5 sampai I)
                    $sheet->getStyle("A5:I{$footerRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color'       => ['rgb' => '232323'],
                            ],
                        ],
                    ]);
                }

                // Freeze header & AutoFilter A5:I5
                $sheet->freezePane('A6');
                $sheet->setAutoFilter('A5:I5');
            },
        ];
    }
}