<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjangs', function (Blueprint $table) {
            $table->id();

            // relasi ke users
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // 🔥 FIX: product_id
            $table->foreignId('product_id')
                  ->constrained()
                  ->onDelete('cascade');

            // 🔥 FIX: qty
            $table->integer('qty')->default(1);

            // biar tidak duplicate produk di cart user
            $table->unique(['user_id', 'product_id']); 

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjangs');
    }
};