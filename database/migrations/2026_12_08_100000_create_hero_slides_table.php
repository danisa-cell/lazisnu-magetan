<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $t) {
            $t->id();
            $t->string('theme', 20)->default('zakat');
            $t->string('tag', 40)->nullable();
            $t->string('title', 60);
            $t->string('headline_1', 60);
            $t->string('headline_2', 60)->nullable();
            $t->text('description');
            $t->string('badge', 80)->nullable();
            $t->text('arabic')->nullable();
            $t->text('translation')->nullable();
            $t->string('source', 80)->nullable();
            $t->string('image')->nullable();
            $t->string('btn1_text', 30);
            $t->string('btn2_text', 30)->nullable();
            $t->string('btn2_link', 150)->nullable();
            $t->string('chips', 200)->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};