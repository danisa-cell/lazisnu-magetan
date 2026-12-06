<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('site_settings', 'gold_price')) {
                $table->unsignedBigInteger('gold_price')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'silver_price')) {
                $table->unsignedBigInteger('silver_price')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'nisab_gold_gram')) {
                $table->unsignedInteger('nisab_gold_gram')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'nisab_silver_gram')) {
                $table->unsignedInteger('nisab_silver_gram')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach (['gold_price', 'silver_price', 'nisab_gold_gram', 'nisab_silver_gram'] as $kolom) {
                if (Schema::hasColumn('site_settings', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};