<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade'); // Relasi dengan tabel orders
            $table->decimal('total_price', 10, 2); // Jumlah total yang harus dibayar
            $table->enum('status', ['belum dibayar', 'dibayar di tempat', 'diterima', 'selesai'])->default('diterima'); // Status invoice
            $table->string('invoice_number')->unique(); // Nomor invoice unik
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
