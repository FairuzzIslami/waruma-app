<?php

namespace App\Livewire\Admin\Barang;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Barang as BarangModel;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\RiwayatBarang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\BarangKadaluarsaService;
use Carbon\Carbon;
use DomainException;

#[Layout('layouts.app')]
#[Title('WARUMA - Kelola Stok & Inventaris')]
class Barang extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'tailwind';

    // Filter & Search
    public $search = '';
    public $filterKategori = 'semua';
    public $filterSubKategori = 'semua';
    public $filterStatus = 'semua';

    // Form Inputs
    public $barangId;
    public $foto;
    public $oldFoto;
    public $kode_barang;
    public $nama_barang;
    public $kategori_id;
    public $satuan_id;
    public $harga_beli;
    public $harga_jual;
    public $stok;
    public $min_stok;
    public $tanggal_kadaluarsa;

    // Checkbox Hapus Masal
    public $selectedBarang = [];
    public $selectAll = false;

    // Restock Cepat Input
    public $restockBarangId;
    public $restockNama;
    public $restockHargaBeli = 0;
    public $restockSatuan = '';
    public $jumlahRestock;
    public $catatanRestock;

    // Modal States
    public $showModalForm = false;
    public $showModalDelete = false;
    public $showModalRestock = false;
    public $isEditMode = false;

    public function updatedSearch() { $this->resetPage(); }
    public function updatedFilterStatus() { $this->resetPage(); }

    public function pilihKategoriInduk($id)
    {
        $this->filterKategori = $id;
        $this->filterSubKategori = 'semua';
        $this->resetPage();
    }

    public function pilihSubKategori($id)
    {
        $this->filterSubKategori = $id;
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedBarang = $this->getBarangQuery()->pluck('id')->map(fn($id) => (string)$id)->toArray();
        } else {
            $this->selectedBarang = [];
        }
    }

    public function generateKodeBarang()
    {
        $lastBarang = BarangModel::orderBy('id', 'desc')->first();

        if (!$lastBarang) {
            return 'BRG-001';
        }

        $number = (int) preg_replace('/[^0-9]/', '', $lastBarang->kode_barang);

        return 'BRG-' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
    }

    public function openModalTambah()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->kode_barang = $this->generateKodeBarang();
        $this->showModalForm = true;
    }

    public function openModalEdit($id)
    {
        $this->resetForm();
        $this->isEditMode = true;
        $barang = BarangModel::findOrFail($id);

        $this->barangId = $barang->id;
        $this->kode_barang = $barang->kode_barang;
        $this->nama_barang = $barang->nama_barang;
        $this->kategori_id = $barang->kategori_id;
        $this->satuan_id = $barang->satuan_id;
        $this->harga_beli = number_format($barang->harga_beli, 0, '', '.');
        $this->harga_jual = number_format($barang->harga_jual, 0, '', '.');
        $this->stok = $barang->stok;
        $this->min_stok = $barang->min_stok;
        $this->tanggal_kadaluarsa = $barang->tanggal_kadaluarsa
            ? Carbon::parse($barang->tanggal_kadaluarsa)->format('Y-m-d')
            : null;
        $this->oldFoto = $barang->foto;

        $this->showModalForm = true;
    }

    public function saveBarang()
    {
        $hargaBeli = (int) preg_replace('/[^0-9-]/', '', (string)$this->harga_beli);
        $hargaJual = (int) preg_replace('/[^0-9-]/', '', (string)$this->harga_jual);

        $rules = [
            'nama_barang'        => 'required|string|max:255',
            'kategori_id'        => [
                'required',
                Rule::exists('kategori', 'id')->whereNotNull('parent_id'),
            ],
            'satuan_id'          => 'required|exists:satuan,id',
            'harga_beli'         => 'required',
            'harga_jual'         => 'required',
            'min_stok'           => 'required|integer|min:1',
            'stok'               => $this->isEditMode ? 'required|integer|min:0' : 'required|integer|min:1',
            'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:today',
            'foto'               => $this->isEditMode ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ];

        $messages = [
            'nama_barang.required'              => 'Nama barang wajib diisi.',
            'kategori_id.required'              => 'Pilih sub-kategori barang.',
            'kategori_id.exists'                => 'Kategori yang dipilih harus berupa sub-kategori yang valid.',
            'satuan_id.required'                => 'Pilih satuan barang.',
            'harga_beli.required'               => 'Harga beli tidak boleh kosong.',
            'harga_jual.required'               => 'Harga jual tidak boleh kosong.',
            'min_stok.required'                 => 'Batas minimum stok wajib diisi.',
            'min_stok.min'                      => 'Batas minimum stok minimal 1 (tidak boleh 0 atau minus).',
            'stok.required'                     => 'Jumlah stok wajib diisi.',
            'stok.min'                          => $this->isEditMode
                ? 'Jumlah stok tidak boleh kurang dari 0.'
                : 'Jumlah stok minimal 1 (tidak boleh 0 atau minus).',
            'tanggal_kadaluarsa.after_or_equal' => 'Tanggal kadaluarsa tidak boleh lewat dari hari ini.',
            'foto.required'                     => 'Foto barang wajib diunggah.',
            'foto.image'                        => 'File foto harus berupa gambar.',
            'foto.max'                          => 'Ukuran foto maksimal 2MB.',
        ];

        $this->withValidator(function ($validator) use ($hargaBeli, $hargaJual) {
            $validator->after(function ($validator) use ($hargaBeli, $hargaJual) {
                if ($this->harga_beli !== '' && $hargaBeli <= 0) {
                    $validator->errors()->add('harga_beli', 'Harga beli harus lebih besar dari Rp 0.');
                }

                if ($this->harga_jual !== '' && $hargaJual <= 0) {
                    $validator->errors()->add('harga_jual', 'Harga jual harus lebih besar dari Rp 0.');
                }

                if ($hargaBeli > 0 && $hargaJual > 0 && $hargaJual <= $hargaBeli) {
                    $validator->errors()->add('harga_jual', 'Harga jual harus lebih besar dari harga beli (modal)!');
                }

                if (!$this->isEditMode && (int) $this->stok >= 1 && (int) $this->min_stok >= 1 && (int)$this->stok < (int) $this->min_stok) {
                    $validator->errors()->add('stok', 'Stok tidak boleh lebih kecil dari batas minimum stok!');
                }
            });
        })->validate($rules, $messages);

        $fotoPath = $this->oldFoto;
        if ($this->foto) {
            if ($this->oldFoto && Storage::disk('public')->exists($this->oldFoto)) {
                Storage::disk('public')->delete($this->oldFoto);
            }
            $fotoPath = $this->foto->store('barang', 'public');
        }

        DB::transaction(function () use ($hargaBeli, $hargaJual, $fotoPath) {
            $isNew = !$this->isEditMode;
            $existingBarang = $isNew
                ? null
                : BarangModel::lockForUpdate()->findOrFail($this->barangId);

            $barang = BarangModel::updateOrCreate(
                ['id' => $this->barangId],
                [
                    'kode_barang'        => $this->kode_barang,
                    'nama_barang'        => trim($this->nama_barang),
                    'kategori_id'        => $this->kategori_id,
                    'satuan_id'          => $this->satuan_id,
                    'harga_beli'         => $hargaBeli,
                    'harga_jual'         => $hargaJual,
                    'stok'               => (int) $this->stok,
                    'min_stok'           => (int) $this->min_stok,
                    'tanggal_kadaluarsa' => $this->tanggal_kadaluarsa ?: null,
                    'foto'               => $fotoPath,
                ]
            );

            if ($isNew) {
                $qty = (int) $this->stok;
                RiwayatBarang::create([
                    'barang_id'            => $barang->id,
                    'nama_barang'          => $barang->nama_barang,
                    'jenis'                => 'stok_awal',
                    'jumlah'               => $qty,
                    'harga_beli_satuan'    => $hargaBeli,
                    'total_biaya'          => $hargaBeli * $qty,
                    'catatan'              => 'Stok awal pendaftaran barang baru',
                ]);
            }
        });

        $msgText = $this->isEditMode ? 'Data barang berhasil diperbarui!' : 'Data barang berhasil disimpan!';

        $this->showModalForm = false;
        $this->resetForm();
        $this->dispatch('notif-sukses', message: $msgText);
    }

    public function openModalRestock($id)
    {
        $barang = BarangModel::with('satuan')->findOrFail($id);
        $this->restockBarangId  = $barang->id;
        $this->restockNama      = $barang->nama_barang . ' (' . $barang->kode_barang . ')';
        $this->restockHargaBeli = $barang->harga_beli;
        $this->restockSatuan    = $barang->satuan->nama_satuan ?? 'PCS';
        $this->jumlahRestock    = null;
        $this->catatanRestock   = null;
        $this->resetValidation();
        $this->showModalRestock = true;
    }

    public function submitRestock()
    {
        $this->validate(
            [
                'jumlahRestock'  => 'required|numeric|integer|min:1',
                'catatanRestock' => 'nullable|string|max:255',
            ],
            [
                'jumlahRestock.required' => 'Jumlah stok wajib diisi!',
                'jumlahRestock.numeric'  => 'Jumlah stok harus berupa angka!',
                'jumlahRestock.min'      => 'Jumlah restock minimal 1.',
                'catatanRestock.max'     => 'Catatan maksimal 255 karakter.',
            ]
        );

        DB::transaction(function () {
            $barang     = BarangModel::lockForUpdate()->findOrFail($this->restockBarangId);
            $qty        = (int) $this->jumlahRestock;
            $hargaBeli  = (int) $barang->harga_beli;
            $totalBiaya = $hargaBeli * $qty;

            RiwayatBarang::create([
                'barang_id'            => $barang->id,
                'nama_barang'          => $barang->nama_barang,
                'jenis'                => 'restok',
                'jumlah'               => $qty,
                'harga_beli_satuan'    => $hargaBeli,
                'total_biaya'          => $totalBiaya,
                'catatan'              => $this->catatanRestock ? trim($this->catatanRestock) : null,
            ]);

            $barang->increment('stok', $qty);
        });

        $this->showModalRestock = false;
        $this->reset(['restockBarangId', 'restockNama', 'restockHargaBeli', 'restockSatuan', 'jumlahRestock', 'catatanRestock']);
        $this->dispatch('notif-sukses', message: 'Stok berhasil ditambahkan & tercatat di histori pembelian!');
    }

    public function confirmDeleteSingle($id)
    {
        $this->selectedBarang = [(string)$id];
        $this->showModalDelete = true;
    }

    public function confirmDeleteBatch()
    {
        if (count($this->selectedBarang) === 0) {
            $this->dispatch('notif-error', message: 'Pilih minimal satu barang yang ingin dihapus!');
            return;
        }
        $this->showModalDelete = true;
    }

    public function deleteSelected()
    {
        if (empty($this->selectedBarang)) {
            $this->showModalDelete = false;
            return;
        }

        try {
            $fotoPaths = DB::transaction(function () {
                $items = BarangModel::whereIn('id', $this->selectedBarang)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($items->isEmpty()) {
                    throw new DomainException('Barang yang dipilih sudah tidak tersedia.');
                }

                foreach ($items as $item) {
                    if ($item->detailTransaksi()->exists()) {
                        throw new DomainException('Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi penjualan.');
                    }
                }

                $fotoPaths = [];
                foreach ($items as $item) {
                    $fotoPath = $item->foto;
                    if (!$item->delete()) {
                        throw new \RuntimeException('Data barang gagal dihapus.');
                    }

                    if ($fotoPath) {
                        $fotoPaths[] = $fotoPath;
                    }
                }

                return $fotoPaths;
            });
        } catch (DomainException $e) {
            $this->showModalDelete = false;
            $this->dispatch('notif-error', message: $e->getMessage());
            return;
        }

        $this->showModalDelete = false;
        $fotoCleanupFailed = false;
        foreach ($fotoPaths as $fotoPath) {
            if (
                Storage::disk('public')->exists($fotoPath)
                && !Storage::disk('public')->delete($fotoPath)
            ) {
                $fotoCleanupFailed = true;
            }
        }

        $this->selectedBarang = [];
        $this->selectAll = false;

        if ($fotoCleanupFailed) {
            $this->dispatch('notif-warning', message: 'Data barang berhasil dihapus, tetapi sebagian foto gagal dihapus.');
        } else {
            $this->dispatch('notif-sukses', message: 'Data barang berhasil dihapus!');
        }
    }

    public function resetForm()
    {
        $this->reset([
            'barangId', 'foto', 'oldFoto', 'kode_barang', 'nama_barang',
            'kategori_id', 'satuan_id', 'harga_beli', 'harga_jual',
            'stok', 'min_stok', 'tanggal_kadaluarsa',
        ]);
        $this->resetValidation();
    }

    private function getBarangQuery()
    {
        $query = BarangModel::query()
            ->select([
                'id',
                'nama_barang',
                'kode_barang',
                'foto',
                'kategori_id',
                'satuan_id',
                'harga_beli',
                'harga_jual',
                'stok',
                'min_stok',
                'tanggal_kadaluarsa',
            ])
            ->with([
                'kategori:id,nama_kategori',
                'satuan:id,nama_satuan',
            ]);

        if ($this->search) {
            $query->whereAny(['nama_barang', 'kode_barang'], 'like', '%' . $this->search . '%');
        }

        if ($this->filterKategori !== 'semua') {
            if ($this->filterSubKategori !== 'semua') {
                $query->where('kategori_id', $this->filterSubKategori);
            } else {
                $query->whereHas('kategori', function ($q) {
                    $q->where('parent_id', $this->filterKategori)
                      ->orWhere('id', $this->filterKategori);
                });
            }
        }

        if ($this->filterStatus === 'habis') {
            $query->where('stok', 0);
        } elseif ($this->filterStatus === 'menipis') {
            $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'min_stok');
        } elseif ($this->filterStatus === 'tersedia') {
            $query->whereColumn('stok', '>', 'min_stok');
        }

        return $query;
    }

    public function render(BarangKadaluarsaService $kadaluarsaService)
    {
        $jumlahKadaluarsa = $kadaluarsaService->prosesOtomatis();
        if ($jumlahKadaluarsa > 0) {
            $this->dispatch('notif-warning', message: "{$jumlahKadaluarsa} barang kadaluarsa otomatis di-nol-kan & dicatat ke beban operasional!");
        }

        $stats = BarangModel::query()
            ->selectRaw('
                COUNT(*) as total,
                COALESCE(SUM(CASE WHEN stok > min_stok THEN 1 ELSE 0 END), 0) as aman,
                COALESCE(SUM(CASE WHEN stok <= min_stok THEN 1 ELSE 0 END), 0) as restock,
                COALESCE(SUM(harga_beli * stok), 0) as hpp
            ')
            ->first();

        $kategoris = Kategori::query()
            ->select('id', 'nama_kategori')
            ->with(['children' => fn($q) => $q
                ->select('id', 'parent_id', 'nama_kategori')
                ->orderBy('nama_kategori')])
            ->whereNull('parent_id')
            ->orderBy('nama_kategori')
            ->get();

        $activeParentKategori = $this->filterKategori !== 'semua'
            ? $kategoris->firstWhere('id', $this->filterKategori)
            : null;

        return view('livewire.admin.barang.index', [
            'barangList'           => $this->getBarangQuery()->latest()->paginate(10),
            'kategoris'            => $kategoris,
            'activeParentKategori' => $activeParentKategori,
            'satuans'              => Satuan::query()->select('id', 'nama_satuan')->get(),
            'statTotal'            => (int) $stats->total,
            'statAman'             => (int) $stats->aman,
            'statRestock'          => (int) $stats->restock,
            'statHpp'              => (int) $stats->hpp,
        ]);
    }
}
