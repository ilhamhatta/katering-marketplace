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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relasi ke tabel users (merchant)
            $table->string('catering_name'); // Nama bisnis (atau nama katering)
            $table->text('catering_description')->nullable(); // Deskripsi bisnis
            $table->text('catering_address'); // Alamat bisnis
            $table->string('phone_number')->nullable(); // Nomor telepon
            $table->string('photo_url')->nullable(); // URL foto profil merchant
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
