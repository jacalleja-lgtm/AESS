<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            // Only add columns if they don't exist
            if (!Schema::hasColumn('applicants', 'department')) {
                $table->string('department')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('applicants', 'position_applied')) {
                $table->string('position_applied')->nullable()->after('department');
            }

            if (!Schema::hasColumn('applicants', 'total_score')) {
                $table->integer('total_score')->default(0)->after('notes');
            }

            if (!Schema::hasColumn('applicants', 'status')) {
                $table->string('status')->default('pending')->after('total_score');
            }

            if (!Schema::hasColumn('applicants', 'resume_path')) {
                $table->string('resume_path')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            if (Schema::hasColumn('applicants', 'department')) {
                $table->dropColumn('department');
            }
            if (Schema::hasColumn('applicants', 'position_applied')) {
                $table->dropColumn('position_applied');
            }
            if (Schema::hasColumn('applicants', 'total_score')) {
                $table->dropColumn('total_score');
            }
            if (Schema::hasColumn('applicants', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('applicants', 'resume_path')) {
                $table->dropColumn('resume_path');
            }
        });
    }
};
