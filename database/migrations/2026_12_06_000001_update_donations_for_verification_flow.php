<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            if (!Schema::hasColumn('donations', 'donation_code')) {
                $table->string('donation_code', 30)->unique()->nullable()->after('id');
            }
            if (!Schema::hasColumn('donations', 'program_id')) {
                $table->foreignId('program_id')->nullable()->after('donation_types')->constrained('programs')->nullOnDelete();
            }
            if (!Schema::hasColumn('donations', 'reject_reason')) {
                $table->string('reject_reason')->nullable()->after('status');
            }
            if (!Schema::hasColumn('donations', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('reject_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('program_id');
            $table->dropColumn(['donation_code', 'reject_reason', 'verified_at']);
        });
    }
};