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
        Schema::create('keranjang_details', function (Blueprint $table) {
            $table->id();

            // relasi ke keranjang
            $table->foreignId('keranjang_id')
                  ->constrained('keranjangs')
                  ->onDelete('cascade');

            // relasi ke produk
            $table->foreignId('produk_id')
                  ->constrained('products')
                  ->onDelete('cascade');

            // jumlah barang
            $table->integer('jumlah')->default(1);

            // biar produk tidak dobel dalam 1 keranjang
            $table->unique(['keranjang_id', 'produk_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keranjang_details');
    }
};