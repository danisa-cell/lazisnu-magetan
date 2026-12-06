<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            // Urutan tampil (dipakai untuk urutan jabatan pengurus). Kecil = tampil lebih dulu.
            $table->unsignedSmallInteger('sort_order')->default(0)->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};