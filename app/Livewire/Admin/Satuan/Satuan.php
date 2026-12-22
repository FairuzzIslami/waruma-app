<?php

namespace App\Livewire\Admin\Satuan;

use App\Models\Satuan as SatuanModel;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Validation\Rule;

#[Layout('layouts.app')]
#[Title('WARUMA - Kelola Satuan Barang')]
class Satuan extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // State Search & Modal
    public $search = '';
    public $showModalSatuan = false;
    public $showModalDelete = false;
    public $isEditMode = false;

    // State Checkbox Batch Delete
    public $selectedSatuan = [];
    public $selectAll = false;

    // Form Inputs
    public $satuanId;
    public $nama_satuan;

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
            $this->selectedSatuan = $this->getQuery(false)
                ->forPage($this->getPage(), 10)
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->toArray();
        } else {
            $this->selectedSatuan = [];
        }
    }

    public function updatedSelectedSatuan()
    {
        $currentIds = $this->getQuery(false)
            ->forPage($this->getPage(), 10)
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->toArray();

        $this->selectAll = !empty($currentIds) && count(array_diff($currentIds, $this->selectedSatuan)) === 0;
    }

    private function resetSelection()
    {
        $this->selectedSatuan = [];
        $this->selectAll = false;
    }

    public function openModalTambah()
    {
        $this->resetFormSatuan();
        $this->isEditMode = false;
        $this->showModalSatuan = true;
    }

    public function openModalEdit($id)
    {
        $this->resetFormSatuan();
        $this->isEditMode = true;

        $item = SatuanModel::findOrFail($id);
        $this->satuanId    = $item->id;
        $this->nama_satuan = $item->nama_satuan;

        $this->showModalSatuan = true;
    }

    public function saveSatuan()
    {
        $this->validate([
            'nama_satuan' => [
                'required',
                'string',
                'max:50',
                Rule::unique('satuan', 'nama_satuan')->ignore($this->satuanId),
            ],
        ], [
            'nama_satuan.required' => 'Nama satuan wajib diisi.',
            'nama_satuan.unique'   => 'Nama satuan sudah terdaftar.',
            'nama_satuan.max'      => 'Nama satuan maksimal 50 karakter.',
        ]);

        $isEdit = !empty($this->satuanId);

        SatuanModel::updateOrCreate(
            ['id' => $this->satuanId],
            [
                'nama_satuan' => trim($this->nama_satuan),
            ]
        );

        $this->showModalSatuan = false;
        $this->resetFormSatuan();

        $pesan = $isEdit ? 'Satuan berhasil diperbarui!' : 'Satuan baru berhasil ditambahkan!';
        $this->dispatch('notif-sukses', message: $pesan);
    }

    public function confirmDeleteBatch()
    {
        if (empty($this->selectedSatuan)) {
            $this->dispatch('notif-error', message: 'Pilih minimal satu satuan yang ingin dihapus!');
            return;
        }

        // Cek apakah ada satuan yang masih dipakai oleh barang
        $dipakai = SatuanModel::withCount('barang')
            ->whereIn('id', $this->selectedSatuan)
            ->having('barang_count', '>', 0)
            ->get();

        if ($dipakai->isNotEmpty()) {
            $namaList = $dipakai->pluck('nama_satuan')->implode(', ');
            $this->dispatch('notif-error', message: "Satuan ({$namaList}) tidak bisa dihapus karena masih digunakan oleh produk!");
            return;
        }

        $this->showModalDelete = true;
    }

    public function deleteSelected()
    {
        if (!empty($this->selectedSatuan)) {
            $deletedCount = SatuanModel::whereIn('id', $this->selectedSatuan)
                ->doesntHave('barang')
                ->delete();

            $this->showModalDelete = false;
            $this->resetSelection();

            if ($deletedCount > 0) {
                $this->dispatch('notif-sukses', message: "{$deletedCount} satuan berhasil dihapus!");
            }
        }
    }

    public function resetFormSatuan()
    {
        $this->reset(['satuanId', 'nama_satuan']);
        $this->resetValidation();
    }

    private function getQuery(bool $withCount = true)
    {
        $query = SatuanModel::query()
            ->when($this->search, function ($q) {
                $q->where('nama_satuan', 'like', '%' . $this->search . '%');
            })
            ->orderBy('id', 'desc');

        return $withCount ? $query->withCount('barang') : $query;
    }

    public function render()
    {
        return view('livewire.admin.satuan.index', [
            'satuanList' => $this->getQuery()->paginate(5),
        ]);
    }
}
