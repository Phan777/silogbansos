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
    Schema::create('penerimas', function (Blueprint $table) {
        $table->id();
        $table->string('nik')->unique();
        $table->string('nama');
        $table->text('alamat');
        $table->string('no_telp')->nullable();
        $table->string('kategori_penerima'); // Lansia, Keluarga Prasejahtera, dll
        $table->decimal('lat', 10, 7)->nullable();
        $table->decimal('lng', 10, 7)->nullable();
        $table->string('lokasi_ket')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerimas');
    }
};
