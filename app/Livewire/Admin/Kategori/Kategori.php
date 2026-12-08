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
    public $parent_id = null;

    public function updatedSearch()
    {
        $this->resetPage();
        $this->resetSelection();
    }

    public function updatedPage()
    {
        $this->resetSelection();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedKategori = $this->getQuery()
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
        $currentIds = $this->getQuery()
            ->paginate(10)
            ->pluck('id')
            ->map(fn($id) => (string)$id)
            ->toArray();

        $this->selectAll = !empty($currentIds) && count(array_diff($currentIds, $this->selectedKategori)) === 0;
    }

    private function resetSelection()
    {
        $this->selectedKategori = [];
        $this->selectAll = false;
    }

    public function openModalTambah()
    {
        $this->resetFormKategori();
        $this->isEditMode = false;
        $this->showModalKategori = true;
    }

    public function openModalEdit($id)
    {
        $this->resetFormKategori();
        $this->isEditMode = true;

        $item = KategoriModel::findOrFail($id);
        $this->kategoriId    = $item->id;
        $this->nama_kategori = $item->nama_kategori;
        $this->parent_id     = $item->parent_id;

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
            'parent_id' => [
                'nullable',
                // Pastikan parent_id yang dipilih adalah kategori induk (parent_id-nya null)
                Rule::exists('kategori', 'id')->whereNull('parent_id'),
                function ($attribute, $value, $fail) {
                    if ($this->kategoriId && $value == $this->kategoriId) {
                        $fail('Kategori tidak boleh menjadi induk bagi dirinya sendiri.');
                        return;
                    }

                    // Cegah kategori induk yang sudah punya anak diubah jadi sub-kategori (agar tidak jadi 3 tingkat)
                    if ($this->kategoriId && !empty($value)) {
                        $punyaAnak = KategoriModel::where('parent_id', $this->kategoriId)->exists();
                        if ($punyaAnak) {
                            $fail('Kategori ini sudah memiliki sub-kategori sehingga tidak bisa dijadikan sub-kategori.');
                        }
                    }
                },
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah terdaftar.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
            'parent_id.exists'       => 'Kategori induk harus berasal dari kategori utama.',
        ]);

        $isEdit = !empty($this->kategoriId);

        KategoriModel::updateOrCreate(
            ['id' => $this->kategoriId],
            [
                'nama_kategori' => trim($this->nama_kategori),
                'parent_id'     => $this->parent_id ?: null,
            ]
        );

        $this->showModalKategori = false;
        $this->resetFormKategori();

        $pesan = $isEdit ? 'Kategori berhasil diperbarui!' : 'Kategori baru berhasil ditambahkan!';
        $this->dispatch('notif-sukses', message: $pesan);
    }

    public function confirmDeleteBatch()
    {
        if (empty($this->selectedKategori)) {
            $this->dispatch('notif-error', message: 'Pilih minimal satu kategori yang ingin dihapus!');
            return;
        }

        $bermasalah = KategoriModel::withCount(['barang', 'children'])
            ->whereIn('id', $this->selectedKategori)
            ->get()
            ->filter(fn($item) => $item->barang_count > 0 || $item->children_count > 0);

        if ($bermasalah->isNotEmpty()) {
            $namaList = $bermasalah->pluck('nama_kategori')->implode(', ');
            $this->dispatch('notif-error', message: "Kategori ({$namaList}) tidak bisa dihapus karena masih digunakan oleh produk atau memiliki sub-kategori!");
            return;
        }

        $this->showModalDelete = true;
    }

    public function deleteSelected()
    {
        if (!empty($this->selectedKategori)) {
            $deletedCount = KategoriModel::whereIn('id', $this->selectedKategori)
                ->doesntHave('barang')
                ->doesntHave('children')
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
        $this->reset(['kategoriId', 'nama_kategori', 'parent_id']);
        $this->resetValidation();
    }

    private function getQuery()
    {
        return KategoriModel::with('parent')
            ->withCount('barang')
            ->when($this->search, function ($q) {
                $q->where('nama_kategori', 'like', '%' . $this->search . '%');
            })
            ->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, id ASC');
    }

    public function render()
    {
        // Hanya ambil kategori induk saja (parent_id IS NULL)
        $parentOptions = KategoriModel::whereNull('parent_id')
            ->when($this->kategoriId, function ($q) {
                $q->where('id', '!=', $this->kategoriId);
            })
            ->orderBy('nama_kategori')
            ->get();

        return view('livewire.admin.kategori.index', [
            'kategoriList'  => $this->getQuery()->paginate(10),
            'parentOptions' => $parentOptions,
        ]);
    }
}
