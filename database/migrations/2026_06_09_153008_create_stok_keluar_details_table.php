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
    Schema::create('stok_keluar_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('stok_keluar_id')->constrained('stok_keluars')->cascadeOnDelete();
        $table->foreignId('barang_id')->constrained('barangs');
        $table->integer('qty');
        $table->string('batch'); // referensi dari batch mana diambil
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_keluar_details');
    }
};
