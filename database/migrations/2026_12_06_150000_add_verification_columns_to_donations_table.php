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
            if (!Schema::hasColumn('donations', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('donations', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at');
            }
            if (!Schema::hasColumn('donations', 'rejection_note')) {
                $table->string('rejection_note')->nullable()->after('verified_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            if (Schema::hasColumn('donations', 'program_id')) {
                $table->dropConstrainedForeignId('program_id');
            }
            $columns = array_filter([
                Schema::hasColumn('donations', 'donation_code') ? 'donation_code' : null,
                Schema::hasColumn('donations', 'verified_at') ? 'verified_at' : null,
                Schema::hasColumn('donations', 'verified_by') ? 'verified_by' : null,
                Schema::hasColumn('donations', 'rejection_note') ? 'rejection_note' : null,
            ]);
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};