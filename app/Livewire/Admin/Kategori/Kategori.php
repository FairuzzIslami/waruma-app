<?php

namespace App\Livewire\Admin\Kategori;

use App\Models\Kategori as KategoriModel;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Validation\Rule;

#[Layout('layouts.app')]
#[Title('WARUMA - Kelola Kategori Barang')]
class Kategori extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // State Search & Modal
    public $search = '';
    public $showModalKategori = false;
    public $showModalDelete = false;
    public $isEditMode = false;

    // State Checkbox Batch Delete
    public $selectedKategori = [];
    public $selectAll = false;

    // Form Inputs
    public $kategoriId;
    public $nama_kategori;

    public function updatedSearch()
    {
        $this->resetPage();$this->resetSelection();
    }

    public function updatedPage()
    {
        $this->resetSelection();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedKategori =$this->getQuery()
                ->paginate(10)
                ->pluck('id')
                ->map(fn($id) => (string)$id)
                ->toArray();
        } else {
            $this->selectedKategori = [];
        }
    }

    public function updatedSelectedKategori()
    {
        $currentIds =$this->getQuery()
            ->paginate(10)
            ->pluck('id')
            ->map(fn($id) => (string)$id)
            ->toArray();

        $this->selectAll = !empty($currentIds) && count(array_diff($currentIds,$this->selectedKategori)) === 0;
    }

    private function resetSelection()
    {
        $this->selectedKategori = [];$this->selectAll = false;
    }

    public function openModalTambah()
    {
        $this->resetFormKategori();$this->isEditMode = false;
        $this->showModalKategori = true;
    }

    public function openModalEdit($id)
    {
        $this->resetFormKategori();$this->isEditMode = true;

        $item = KategoriModel::findOrFail($id);
        $this->kategoriId    =$item->id;
        $this->nama_kategori =$item->nama_kategori;

        $this->showModalKategori = true;
    }

    public function saveKategori()
    {
        $this->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'nama_kategori')->ignore($this->kategoriId),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah terdaftar.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
        ]);

        $isEdit = !empty($this->kategoriId);

        KategoriModel::updateOrCreate(
            ['id' => $this->kategoriId],
            [
                'nama_kategori' => trim($this->nama_kategori),
            ]
        );

        $this->showModalKategori = false;
        $this->resetFormKategori();

        $pesan =$isEdit ? 'Kategori berhasil diperbarui!' : 'Kategori baru berhasil ditambahkan!';
        $this->dispatch('notif-sukses', message:$pesan);
    }

    public function confirmDeleteBatch()
    {
        if (empty($this->selectedKategori)) {$this->dispatch('notif-error', message: 'Pilih minimal satu kategori yang ingin dihapus!');
            return;
        }

        // Cek apakah ada kategori yang masih dipakai oleh barang
        $dipakai = KategoriModel::withCount('barang')
            ->whereIn('id', $this->selectedKategori)
            ->having('barang_count', '>', 0)
            ->get();

        if ($dipakai->isNotEmpty()) {
            $namaList =$dipakai->pluck('nama_kategori')->implode(', ');
            $this->dispatch('notif-error', message: "Kategori ({$namaList}) tidak bisa dihapus karena masih digunakan oleh produk!");
            return;
        }

        $this->showModalDelete = true;
    }

    public function deleteSelected()
    {
        if (!empty($this->selectedKategori)) {
            $deletedCount = KategoriModel::whereIn('id',$this->selectedKategori)
                ->doesntHave('barang')
                ->delete();

            $this->showModalDelete = false;
            $this->resetSelection();

            if ($deletedCount > 0) {
                $this->dispatch('notif-sukses', message: "{$deletedCount} kategori berhasil dihapus!");
            }
        }
    }

    public function resetFormKategori()
    {
        $this->reset(['kategoriId', 'nama_kategori']);$this->resetValidation();
    }

    private function getQuery()
    {
        return KategoriModel::withCount('barang')
            ->when($this->search, function ($q) {
                $q->where('nama_kategori', 'like', '\%' .$this->search . '%');
            })
            ->orderBy('id', 'desc');
    }

    public function render()
    {
        return view('livewire.admin.kategori.index', [
            'kategoriList' => $this->getQuery()->paginate(5),
        ]);
    }
}
