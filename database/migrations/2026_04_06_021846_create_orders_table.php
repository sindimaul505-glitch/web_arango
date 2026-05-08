<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // RELASI USER
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // DATA CUSTOMER
            $table->string('customer_name')->nullable();
            $table->string('table_number');

            // OPTIONAL
            $table->text('note')->nullable();

            // PAYMENT
            $table->enum('payment_method', ['cod', 'transfer']);

            // TOTAL HARGA
            $table->bigInteger('total_price')->default(0);

            // BUKTI TRANSFER (KALO ADA)
            $table->string('bukti_pembayaran')->nullable();

            // STATUS ORDER
            $table->enum('status', ['pending', 'processing', 'success', 'cancelled'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};