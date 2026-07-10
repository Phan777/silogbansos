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
    Schema::create('stok_keluars', function (Blueprint $table) {
        $table->id();
        $table->string('no_keluar')->unique(); // SK-2026-001
        $table->foreignId('penerima_id')->constrained('penerimas');
        $table->date('tanggal_keluar');
        $table->text('keterangan')->nullable();
        $table->foreignId('created_by')->constrained('users');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_keluars');
    }
};
