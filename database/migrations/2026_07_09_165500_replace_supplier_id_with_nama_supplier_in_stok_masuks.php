<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ganti kolom supplier_id (foreign key) menjadi nama_supplier (string bebas).
     * Data supplier lama dicopy terlebih dahulu sebelum kolom lama dihapus.
     */
    public function up(): void
    {
        // Langkah 1: Tambah kolom nama_supplier (nullable dulu agar aman untuk data lama)
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->string('nama_supplier')->nullable()->after('no_masuk');
        });

        // Langkah 2: Isi nama_supplier dari relasi ke tabel suppliers (copy data lama)
        DB::statement('
            UPDATE stok_masuks
            INNER JOIN suppliers ON stok_masuks.supplier_id = suppliers.id
            SET stok_masuks.nama_supplier = suppliers.nama_supplier
        ');

        // Langkah 3: Buat kolom jadi NOT NULL setelah data terisi
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->string('nama_supplier')->nullable(false)->change();
        });

        // Langkah 4: Hapus foreign key dan kolom supplier_id
        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
    }

    /**
     * Rollback: kembalikan supplier_id dan hapus nama_supplier.
     * Catatan: data mapping supplier lama TIDAK bisa dikembalikan secara otomatis.
     */
    public function down(): void
    {
        Schema::table('stok_masuks', function (Blueprint $table) {
            // Tambah kembali kolom supplier_id dengan nilai default 0 sementara
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers');
        });

        Schema::table('stok_masuks', function (Blueprint $table) {
            $table->dropColumn('nama_supplier');
        });
    }
};
