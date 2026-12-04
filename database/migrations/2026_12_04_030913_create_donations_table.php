<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name');
            $table->string('address')->nullable();
            $table->string('whatsapp');
            $table->string('donation_types'); // [Zakat Mal], [Infak], dll.
            $table->string('program_name')->nullable();
            $table->bigInteger('amount');
            $table->string('status')->default('pending'); // pending, verified
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};