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
    Schema::create('stok_masuks', function (Blueprint $table) {
        $table->id();
        $table->string('no_masuk')->unique(); // SM-2026-001
        $table->foreignId('supplier_id')->constrained('suppliers');
        $table->date('tanggal_masuk');
        $table->foreignId('created_by')->constrained('users');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_masuks');
    }
};
