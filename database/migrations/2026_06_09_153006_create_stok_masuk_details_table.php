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
    Schema::create('stok_masuk_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('stok_masuk_id')->constrained('stok_masuks')->cascadeOnDelete();
        $table->foreignId('barang_id')->constrained('barangs');
        $table->integer('qty');
        $table->integer('qty_sisa'); // ← KUNCI FIFO
        $table->decimal('harga', 15, 2)->default(0);
        $table->date('expire_date')->nullable();
        $table->string('batch'); // B-A1, B-A2, dst
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_masuk_details');
    }
};
