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
    Schema::create('assets', function (Blueprint $table) {
        $table->id();
        $table->string('asset_code')->unique();
        $table->string('name');
        $table->foreignId('category_id')->constrained();
        $table->foreignId('room_id')->constrained();
        $table->integer('quantity');
        
        // Pakai string tanpa limit biar aman, atau ENUM yang lengkap
        $table->string('status')->default('Tersedia'); 
        // ATAU kalau mau pakai ENUM:
        // $table->enum('status', ['Tersedia', 'Dipinjam', 'Rusak'])->default('Tersedia');
        
        $table->string('image')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
