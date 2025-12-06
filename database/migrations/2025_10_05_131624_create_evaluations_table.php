<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('evaluations', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('applicant_id');
    $table->unsignedBigInteger('user_id');
    $table->integer('education_score')->default(0);
    $table->integer('experience_score')->default(0);
    $table->integer('skills_score')->default(0);
    $table->integer('other_score')->default(0);
    $table->decimal('total', 8, 2);
    $table->text('comments')->nullable();
    $table->timestamps();

    $table->foreign('applicant_id')->references('id')->on('applicants')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users');
});

    }

    public function down(): void {
        Schema::dropIfExists('evaluations');
    }
};
