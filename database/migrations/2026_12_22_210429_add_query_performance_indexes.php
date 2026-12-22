<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasIndex('transaksi', ['tanggal_transaksi'])) {
            Schema::table('transaksi', function (Blueprint $table) {
                $table->index('tanggal_transaksi', 'transaksi_tanggal_transaksi_performance_index');
            });
        }

        if (!Schema::hasIndex('operasional', ['tanggal_operasional'])) {
            Schema::table('operasional', function (Blueprint $table) {
                $table->index('tanggal_operasional', 'operasional_tanggal_operasional_performance_index');
            });
        }

        if (!Schema::hasIndex('barang', ['tanggal_kadaluarsa'])) {
            Schema::table('barang', function (Blueprint $table) {
                $table->index('tanggal_kadaluarsa', 'barang_tanggal_kadaluarsa_performance_index');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasIndex('transaksi', 'transaksi_tanggal_transaksi_performance_index')) {
            Schema::table('transaksi', function (Blueprint $table) {
                $table->dropIndex('transaksi_tanggal_transaksi_performance_index');
            });
        }

        if (Schema::hasIndex('operasional', 'operasional_tanggal_operasional_performance_index')) {
            Schema::table('operasional', function (Blueprint $table) {
                $table->dropIndex('operasional_tanggal_operasional_performance_index');
            });
        }

        if (Schema::hasIndex('barang', 'barang_tanggal_kadaluarsa_performance_index')) {
            Schema::table('barang', function (Blueprint $table) {
                $table->dropIndex('barang_tanggal_kadaluarsa_performance_index');
            });
        }
    }
};
