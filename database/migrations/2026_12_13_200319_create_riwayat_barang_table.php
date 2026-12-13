<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')
                ->nullable()
                ->constrained('barang')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->string('nama_barang_snapshot', 255);
            $table->enum('jenis', ['stok_awal', 'restok'])->default('restok');
            $table->integer('jumlah');
            $table->integer('harga_beli_satuan');
            $table->integer('total_biaya');
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_barang');
    }
};
