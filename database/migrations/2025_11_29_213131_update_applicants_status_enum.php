<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ensure "status" column exists with correct ENUM values
        if (!Schema::hasColumn('applicants', 'status')) {
            Schema::table('applicants', function (Blueprint $table) {
                $table->enum('status', [
                    'pending', 'approved', 'shortlisted', 'rejected', 'hired'
                ])->default('pending')->after('total_score');
            });
        } else {
            // Modify ENUM values (MYSQL ONLY)
            Schema::table('applicants', function (Blueprint $table) {
                $table->enum('status', [
                    'pending', 'approved', 'shortlisted', 'rejected', 'hired'
                ])->default('pending')->change();
            });
        }

        // 2. Add "department" column if missing
        if (!Schema::hasColumn('applicants', 'department')) {
            Schema::table('applicants', function (Blueprint $table) {
                $table->string('department')->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        // Remove department if exists
        if (Schema::hasColumn('applicants', 'department')) {
            Schema::table('applicants', function (Blueprint $table) {
                $table->dropColumn('department');
            });
        }

        // Revert ENUM to older values
        if (Schema::hasColumn('applicants', 'status')) {
            Schema::table('applicants', function (Blueprint $table) {
                $table->enum('status', [
                    'pending', 'shortlisted', 'rejected', 'hired'
                ])->default('pending')->change();
            });
        }
    }
};
