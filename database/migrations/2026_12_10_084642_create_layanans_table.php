<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();

            // Nama layanan laundry
            $table->string('nama_layanan');

            // Jenis layanan: kiloan atau satuan
            $table->enum('jenis_layanan', [
                'kiloan',
                'satuan'
            ]);

            // Harga layanan
            $table->decimal('harga', 12, 2);

            // Satuan harga, misalnya kg, pcs, pasang
            $table->string('satuan', 30);

            // Estimasi waktu pengerjaan
            $table->integer('estimasi_hari')->default(2);

            // Status layanan aktif atau tidak
            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
