<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration "aman": hanya membuat tabel / kolom yang BELUM ada,
 * jadi tidak akan bentrok dengan migration site_settings yang sudah ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }

        // Kolom teks / path gambar
        $kolomTeks = [
            'hero_image', 'logo_image', 'qr_image',
            'bri_account', 'bri_holder', 'bsi_account', 'bsi_holder',
            'cp_hanif', 'cp_kholis', 'secretariat',
        ];

        foreach ($kolomTeks as $kolom) {
            if (! Schema::hasColumn('site_settings', $kolom)) {
                Schema::table('site_settings', function (Blueprint $table) use ($kolom) {
                    $table->string($kolom, 255)->nullable();
                });
            }
        }

        // Kolom angka untuk kalkulator zakat
        $kolomAngka = ['gold_price', 'silver_price', 'nisab_gold_gram', 'nisab_silver_gram'];

        foreach ($kolomAngka as $kolom) {
            if (! Schema::hasColumn('site_settings', $kolom)) {
                Schema::table('site_settings', function (Blueprint $table) use ($kolom) {
                    $table->unsignedBigInteger($kolom)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        // Sengaja dikosongkan supaya data pengaturan tidak terhapus tanpa sengaja.
    }
};