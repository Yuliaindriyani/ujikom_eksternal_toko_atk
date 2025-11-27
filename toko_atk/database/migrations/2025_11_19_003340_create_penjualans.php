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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();

            $table->string('no_nota')->unique();

            // Relasi dengan pelanggan (WAJIB)
            $table->foreignId('id_pelanggan')
                ->constrained('pelanggans')
                ->cascadeOnDelete();

            // Relasi dengan kasir (WAJIB)
            $table->foreignId('id_kasir')
                ->constrained('kasirs')
                ->cascadeOnDelete();

            $table->date('tgl');

            // Relasi dengan produk (WAJIB)
            $table->foreignId('id_produk')
                ->constrained('produks')
                ->cascadeOnDelete();

            $table->integer('jumlah')->default(1);

            $table->decimal('harga', 15, 2);         // harga satuan
            $table->decimal('diskon', 5, 2)->default(0); // diskon (%)
            $table->decimal('total', 15, 2)->default(0); // total = harga*jumlah - diskon
            $table->decimal('bayar', 15, 2)->default(0);
            $table->decimal('kembalian', 15, 2)->default(0);

            $table->string('status')->default('Belum Lunas');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
