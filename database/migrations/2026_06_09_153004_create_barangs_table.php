<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ====================================================================================================
 * APA ITU FILE MIGRASI (MIGRATION)? (Penjelasan Bahasa Mudah untuk Pemula / SMP)
 * ====================================================================================================
 * File ini adalah "Arsitek / Resep Pembuat Tabel" di phpMyAdmin Anda.
 * Ketika Anda mengetik perintah `php artisan migrate` di terminal VS Code, Laravel akan membaca file ini
 * dan langsung membangunkan tabel berjenis `barangs` di dalam phpMyAdmin secara otomatis!
 *
 * Di dalam fungsi `up()` di bawah ini, kita mendefinisikan kolom apa saja yang harus ada di tabel `barangs`:
 * - `$table->id()`           : Nomor urut ID barang otomatis (1, 2, 3...)
 * - `$table->foreignId(...)` : Kolom penghubung ke tabel `kategoris` (Relasi database)
 * - `$table->string(...)`    : Kolom untuk menyimpan teks pendek (Kode Barang, Nama Barang, Satuan)
 * - `$table->integer(...)`   : Kolom angka bilangan bulat (Batas minimum stok untuk memicu peringatan)
 * - `$table->timestamps()`   : Otomatis membuat 2 kolom (`created_at` & `updated_at`) mencatat waktu diinput!
 * ====================================================================================================
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('barangs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
        $table->string('kode_barang')->unique();
        $table->string('nama_barang');
        $table->string('satuan'); // kg, liter, pcs, dll
        $table->integer('stok_minimum')->default(50);
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
