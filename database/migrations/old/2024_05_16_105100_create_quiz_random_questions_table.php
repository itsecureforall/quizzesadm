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
        Schema::create('quiz_random_questions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('quizze_id')->constrained();
            $table->foreignUuid('course_section_id')->nullable();
            $table->integer('number_questions_to_draw');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_random_questions');
    }
};
