<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stok_masuk_details', function (Blueprint $table) {
            $table->string('status')->default('aktif')->after('batch');
        });
    }

    public function down(): void
    {
        Schema::table('stok_masuk_details', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
