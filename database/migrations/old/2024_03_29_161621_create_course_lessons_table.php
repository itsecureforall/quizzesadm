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
        Schema::create('course_lessons', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('course_id')->constrained();
            $table->foreignUuid('course_section_id')->constrained();

            $table->string('title');
            $table->integer('position')->nullable();
            $table->string('learner_accessibility', 50)->comment('PAID, FREE')->default('PAID');
            $table->string('lesson_type', 50)->comment('UPLOAD_VIDEO, YOUTUBE, TEXT, IMAGE, PDF, AUDIO, RESSOURCE')->default('TEXT');

            $table->string('video_file_path')->nullable();
            $table->string('image_file_path')->nullable();
            $table->string('pdf_file_path')->nullable();
            $table->string('audio_file_path')->nullable();
            $table->string('youtube_video_id')->nullable();

            $table->integer('after_day')->nullable();
            $table->date('unlock_date')->nullable();

            $table->integer('number')->default(1);
            $table->longText('content')->nullable();
            $table->text('ressource')->nullable();
            $table->time('duration')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_sections');
    }
};
