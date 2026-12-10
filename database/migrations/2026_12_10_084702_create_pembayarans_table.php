<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaksi_id')
                ->constrained('transaksis')
                ->cascadeOnDelete();

            $table->decimal('jumlah_bayar', 12, 2);

            $table->enum('metode_pembayaran', [
                'tunai',
                'transfer',
                'qris'
            ]);

            $table->enum('status_pembayaran', [
                'belum_bayar',
                'dp',
                'lunas'
            ])->default('belum_bayar');

            $table->dateTime('tanggal_bayar')->nullable();
            $table->string('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
