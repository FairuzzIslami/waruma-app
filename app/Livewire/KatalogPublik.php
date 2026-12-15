<?php

namespace App\Livewire;

use App\Models\Barang;
use App\Models\Kategori;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.guest')]
#[Title('WaruMa – Cek Stok & Harga')]
class KatalogPublik extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $kategoriAktif = 'semua';
    public $subKategoriAktif = 'semua';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    // Saat chip kategori induk diklik, reset pilihan sub-kategori ke 'semua'
    public function setKategori($kategoriId)
    {
        $this->kategoriAktif =$kategoriId;
        $this->subKategoriAktif = 'semua';$this->resetPage();
    }

    // Saat chip sub-kategori diklik
    public function setSubKategori($subKategoriId)
    {
        $this->subKategoriAktif =$subKategoriId;
        $this->resetPage();
    }

    public function clearSearch()
    {
        $this->search = '';$this->resetPage();
    }

    public function render()
    {
        $search = trim((string) $this->search);
        $escapedSearch = addcslashes($search, '\\%_');
        $searchPattern = '%' . $escapedSearch . '%';

        $barangs = Barang::with(['kategori', 'satuan'])
            ->when($this->kategoriAktif !== 'semua', function ($q) {
                if ($this->subKategoriAktif !== 'semua') {
                    // Filter berdasarkan sub-kategori spesifik
                    $q->where('kategori_id',$this->subKategoriAktif);
                } else {
                    // Filter berdasarkan kategori induk (gabungan semua sub-kategorinya)
                    $q->whereHas('kategori', function ($sub) {
                        $sub->where('parent_id',$this->kategoriAktif)
                            ->orWhere('id', $this->kategoriAktif);
                    });
                }
            })
            ->when($search !== '', function ($q) use ($searchPattern) {
                $q->where(function ($sub) use ($searchPattern) {
                    $sub->where('nama_barang', 'like', $searchPattern)
                        ->orWhere('kode_barang', 'like', $searchPattern);
                });
            })
            ->latest()
            ->paginate(12);

        // Ambil kategori induk beserta sub-kategorinya + hitung jumlah barang di setiap sub-kategori
        $kategoris = Kategori::with(['children' => function ($q) {$q->withCount('barang')->orderBy('nama_kategori');
            }])
            ->whereNull('parent_id')
            ->orderBy('nama_kategori')
            ->get()
            ->map(function ($induk) {
                // Total barang pada induk adalah jumlah barang dari seluruh sub-kategorinya
                $induk->total_barang_induk =$induk->children->sum('barang_count');
                return $induk;
            });

        $activeParentKategori =$this->kategoriAktif !== 'semua'
            ? $kategoris->firstWhere('id',$this->kategoriAktif)
            : null;

        $totalSemuaBarang = Barang::count();

        return view('home.katalog-publik', [
            'barangs'              => $barangs,
            'kategoris'            => $kategoris,
            'activeParentKategori' => $activeParentKategori,
            'totalSemuaBarang'     => $totalSemuaBarang,
        ]);
    }
}
