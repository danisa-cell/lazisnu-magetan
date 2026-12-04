<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_image')->nullable();
            $table->string('logo_image')->nullable();
            $table->string('qr_image')->nullable();
            $table->string('bri_account')->default('0049-01-016226-53-3');
            $table->string('bri_holder')->default('LAZISNU MAGETAN');
            $table->string('bsi_account')->default('7776555651');
            $table->string('bsi_holder')->default('UPZIS LAZISNU KABUPATEN MAGETAN');
            $table->string('cp_hanif')->default('0813-3369-3523');
            $table->string('cp_kholis')->default('0857-3266-6747');
            $table->text('secretariat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};