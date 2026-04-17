<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title')->nullable();
            $table->string('level')->comment('EASY, MEDIUM, DIFFICULT, EXPERT, MIXTE')->default("EASY");
            $table->string('type')->comment('TEST, EVALUATION, EXAM')->default('TEST');
            $table->string('description')->nullable();
            $table->string('visibility')->comment('PUBLIC, PRIVATE')->default('PUBLIC');
            $table->integer('max_grade');
            $table->integer('passing_grade');
            $table->string('unit')->comment('PERCENT, POINT')->default('PERCENT');
            $table->integer('max_number_questions')->nullable();
            $table->time('length_of_quiz')->nullable();
            $table->string('config')->comment('AUTO, FIXED, MANUAL')->default('FIXED');

            $table->foreignUuid('course_id')->constrained();
            $table->foreignUuid('course_section_id')->nullable();
            $table->foreignUuid('course_lesson_id')->nullable();

            $table->string('language')->default('EN');
            $table->integer('status')->default(4)->comment('0=pending, 1=published, 2=waiting_for_review, 3=hold, 4=draft, 5=unpublished');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
