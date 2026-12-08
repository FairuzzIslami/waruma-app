<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $strukturKategori = [
            'Makanan Ringan & Snack' => [
                'Biskuit & Wafer',
                'Keripik & Snack Gurih',
                'Permen & Cokelat',
            ],
            'Minuman Kemasan' => [
                'Air Mineral',
                'Teh & Minuman Rasa',
                'Minuman Bersoda & Isotonik',
                'Kopi & Minuman Sachet',
                'Susu Kemasan',
            ],
            'Sembako & Bumbu Dapur' => [
                'Beras, Tepung & Gula',
                'Minyak Goreng & Santan',
                'Bumbu Masak & Penyedap',
                'Kecap & Saus',
                'Telur & Kacang-Kacangan',
            ],
            'Kebutuhan Mandi & Cuci' => [
                'Sabun & Sampo',
                'Perawatan Gigi & Mulut',
                'Deterjen & Pelembut Pakaian',
                'Sabun Cuci Piring & Tisu',
            ],
            'Mie Instant & Makanan Cepat Saji' => [
                'Mie Instan Goreng & Kuah',
                'Mie Cup Instan',
                'Makanan Kaleng',
            ],
            'Rokok & Korek' => [
                'Rokok Filter & Kretek',
                'Korek Api',
            ],
            'Obat-Obatan & P3K' => [
                'Obat Umum & Herbal',
                'Perlengkapan Luka & Minyak Gosok',
            ],
            'Alat Tulis Kantor (ATK)' => [
                'Buku & Kertas',
                'Alat Tulis',
            ],
            'Lain-Lain' => [
                'Baterai & Elektronik Kecil',
            ],
        ];

        foreach ($strukturKategori as $indukNama => $subList) {
            // 1. Buat atau ambil Kategori Utama (parent_id = null)
            $parent = Kategori::firstOrCreate([
                'nama_kategori' => $indukNama,
                'parent_id'     => null,
            ]);

            // 2. Buat Sub-Kategori dengan merujuk ke id induknya
            foreach ($subList as $subNama) {
                Kategori::firstOrCreate([
                    'nama_kategori' => $subNama,
                    'parent_id'     => $parent->id,
                ]);
            }
        }
    }
}
