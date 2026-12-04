<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('pilar_code'); // kemanusiaan, cerdas, sehat, berdaya, hijau
            $table->string('title');
            $table->text('description');
            $table->string('indicator');
            $table->bigInteger('target_amount')->default(50000000);
            $table->bigInteger('collected_amount')->default(0);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};