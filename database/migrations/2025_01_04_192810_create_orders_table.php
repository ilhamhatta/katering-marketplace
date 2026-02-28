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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relasi dengan tabel users (customer)
            $table->foreignId('merchant_id')->constrained('users')->onDelete('cascade'); // Relasi ke merchant
            $table->enum('status', ['received', 'processing', 'in_delivery', 'completed']);
            $table->decimal('total_price', 10, 2);
            $table->text('address')->nullable(); // Alamat pengiriman
            $table->text('order_note')->nullable(); // Catatan tambahan dari pelanggan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
