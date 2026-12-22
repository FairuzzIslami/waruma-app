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
    public array $expandedParents = [];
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

        $search = trim((string) $this->search);
        $this->expandedParents = $search === ''
            ? []
            : $this->getParentQuery()->pluck('id')->map(fn($id) => (int) $id)->all();
    }

    public function updatedPage()
    {
        $this->resetSelection();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedKategori = $this->getDisplayedKategoriIds();
        } else {
            $this->selectedKategori = [];
        }
    }

    public function updatedSelectedKategori()
    {
        $this->syncSelectAll();
    }

    private function getDisplayedKategoriIds(): array
    {
        return $this->kategoriPage
            ->getCollection()
            ->flatMap(function ($parent) {
                $ids = [(string) $parent->id];

                if (in_array((int) $parent->id, array_map('intval', $this->expandedParents), true)) {
                    $ids = array_merge(
                        $ids,
                        $parent->children->pluck('id')->map(fn($id) => (string) $id)->all()
                    );
                }

                return $ids;
            })
            ->values()
            ->all();
    }

    private function syncSelectAll(): void
    {
        $currentIds = $this->getDisplayedKategoriIds();
        $selectedIds = array_map('strval', $this->selectedKategori);

        $this->selectAll = !empty($currentIds)
            && count(array_diff($currentIds, $selectedIds)) === 0;
    }

    public function toggleExpand(int $parentId): void
    {
        if (in_array($parentId, array_map('intval', $this->expandedParents), true)) {
            $this->expandedParents = array_values(array_filter(
                $this->expandedParents,
                fn($id) => (int) $id !== $parentId
            ));
        } else {
            $this->expandedParents[] = $parentId;
        }

        $this->syncSelectAll();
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
        $selectedIds = $this->getSelectedKategoriIds();
        if (empty($selectedIds)) {
            $this->dispatch('notif-error', message: 'Pilih minimal satu kategori yang ingin dihapus!');
            return;
        }

        $bermasalah = KategoriModel::withCount(['barang', 'children'])
            ->whereIn('id', $selectedIds)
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
        $selectedIds = $this->getSelectedKategoriIds();
        if (!empty($selectedIds)) {
            $deletedCount = KategoriModel::whereIn('id', $selectedIds)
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

    private function getSelectedKategoriIds(): array
    {
        return array_values(array_unique(array_filter(
            array_map('intval', (array) $this->selectedKategori),
            fn($id) => $id > 0
        )));
    }

    public function resetFormKategori()
    {
        $this->reset(['kategoriId', 'nama_kategori', 'parent_id']);
        $this->resetValidation();
    }

    private function getParentQuery()
    {
        $search = trim((string) $this->search);

        return KategoriModel::query()
            ->whereNull('parent_id')
            ->withCount(['barang', 'children'])
            ->with([
                'children' => function ($query) use ($search) {
                    $query->withCount('barang')
                        ->when($search !== '', function ($query) use ($search) {
                            $query->where('nama_kategori', 'like', '%' . $search . '%');
                        })
                        ->orderBy('nama_kategori');
                },
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_kategori', 'like', '%' . $search . '%')
                        ->orWhereHas('children', function ($query) use ($search) {
                            $query->where('nama_kategori', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy('nama_kategori');
    }

    public function getKategoriPageProperty()
    {
        return $this->getParentQuery()->paginate(10);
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
            'kategoriList'  => $this->kategoriPage,
            'parentOptions' => $parentOptions,
            'totalKategori' => KategoriModel::count(),
        ]);
    }
}
