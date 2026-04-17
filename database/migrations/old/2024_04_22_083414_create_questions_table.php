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
        Schema::create('questions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('quizze_id')->constrained();
            $table->longText('question');
            $table->longText('justifications');
            $table->integer('point')->default(1);
            $table->string('level')->comment('EASY, MEDIUM, DIFFICULT, EXPERT')->default("EASY");
            $table->string('type_answer')->comment('SHORT ANSWER, PARAGRAPH, MULTIPLE CHOICE, CHECK BOX')->default('SHORT ANSWER');

            $table->foreignUuid('course_section_id')->nullable();
            $table->foreignUuid('course_lesson_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
