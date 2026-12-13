<?php

namespace App\Livewire\Admin\RiwayatBarang;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use App\Models\RiwayatBarang as RiwayatBarangModel;

#[Layout('layouts.app')]
#[Title('WARUMA - Histori Pembelian Barang')]
class RiwayatBarang extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $filterJenis = 'semua'; // 'semua', 'restok', 'stok_awal'

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterJenis()
    {
        $this->resetPage();
    }

    public function render()
    {
        $riwayatList = RiwayatBarangModel::with(['barang.satuan'])
            ->when($this->filterJenis !== 'semua', fn($q) => $q->where('jenis', $this->filterJenis))
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('nama_barang_snapshot', 'like', '%' . $this->search . '%')
                        ->orWhere('catatan', 'like', '%' . $this->search . '%')
                        ->orWhereHas('barang', function ($b) {
                            $b->where('kode_barang', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->latest('created_at')
            ->paginate(10);

        return view('livewire.admin.riwayatBarang.index', [
            'riwayatList' => $riwayatList,
        ]);
    }
}
