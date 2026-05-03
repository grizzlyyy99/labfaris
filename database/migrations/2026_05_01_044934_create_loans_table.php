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
    Schema::create('loans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('asset_id')->constrained()->onDelete('cascade');
        $table->integer('loan_quantity');
        $table->date('loan_date');
        $table->date('return_date')->nullable(); // Tanggal pengembalian aktual
        $table->enum('status', ['pending', 'approved', 'rejected', 'returned'])->default('pending');
        $table->text('note')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
