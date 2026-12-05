<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\Operasional;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BarangKadaluarsaService
{
    /**
     * Mengecek barang yang tanggal kadaluarsanya <= hari ini dan masih memiliki stok > 0.
     * Kerugian modal (HPP x stok) dicatat ke beban operasional, stok di-nol-kan,
     * dan tanggal kadaluarsa di-reset ke null.
     */
    public function prosesOtomatis(): int
    {
        $expiredItems = Barang::whereNotNull('tanggal_kadaluarsa')
            ->whereDate('tanggal_kadaluarsa', '<=', Carbon::today())
            ->where('stok', '>', 0)
            ->get();

        if ($expiredItems->isEmpty()) {
            return 0;
        }

        DB::transaction(function () use ($expiredItems) {
            foreach ($expiredItems as $item) {
                $qtyBuang      = $item->stok;
                $totalKerugian = $item->harga_beli * $qtyBuang;
                $tglExp        = Carbon::parse($item->tanggal_kadaluarsa)->format('d/m/Y');

                Operasional::create([
                    'users_id'            => Auth::id() ?? 1,
                    'keperluan'           => 'Kerugian Kadaluarsa: ' . $item->nama_barang,
                    'tanggal_operasional' => Carbon::today()->format('Y-m-d'),
                    'nominal'             => $totalKerugian,
                    'catatan'             => "{$item->kode_barang} • Exp {$tglExp} ({$qtyBuang} unit x Rp " . number_format($item->harga_beli, 0, ',', '.') . ")",
                ]);

                $item->update([
                    'stok'               => 0,
                    'tanggal_kadaluarsa' => null,
                ]);
            }
        });

        return $expiredItems->count();
    }
}
