<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug');
            $table->string('reference')->nullable();
            $table->string('acronym')->nullable();
            $table->string('version')->default('1')->nullable();
            $table->string('type')->default('COURS')->comment('CERTIFICATE, CURSUS, COURS')->nullable();

            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->mediumtext('description');
            $table->longText('short_description')->nullable();
            $table->longText('course_content')->nullable();

            //Objectifs
            $table->longText('operational_objectives')->nullable();
            $table->longText('learning_objectives')->nullable();
            $table->longText('target_audience')->nullable();
            $table->longText('requirement')->nullable();

            $table->integer('duration_days')->nullable(); //duree en jours
            $table->integer('duration_hours')->nullable(); //duree en heures

            $table->string('difficulty_level')->comment('BEGINNER, ADVANCED, INTERMEDIATE, CONFIRMED, EXPERT')->nullable();

            //ecourses
            $table->string('learner_accessibility', 50)->comment('PAID,FREE')->default('PAID');

            $table->boolean('price_with_exam')->default(0);
            $table->boolean('show_price')->default(0);

            $table->decimal('price_classroom')->default(0.00)->comment('price accessibility_remote_classroom and accessibility_classroom');
            $table->decimal('old_price_classroom')->nullable()->comment('price accessibility_remote_classroom and accessibility_classroom');

            $table->decimal('price_e_learning')->default(0.00)->comment('price accessibility_remote_classroom and accessibility_classroom');
            $table->decimal('old_price_e_learning')->nullable()->comment('price accessibility_remote_classroom and accessibility_classroom');

            //$table->integer('access_period')->nullable();
            $table->boolean('accessibility_remote_classroom')->default(true);
            $table->boolean('accessibility_classroom')->default(true);
            $table->boolean('accessibility_on_company_premises')->default(true);
            $table->boolean('accessibility_e_learning')->default(false);

            $table->tinyInteger('intro_video_check')->default(0)->comment('0=no video, 1=normal video, 2=youtube_video');
            $table->string('video', 50)->nullable();
            $table->string('youtube_video_id', 50)->nullable();

            //Exam
            $table->decimal('exam_price')->nullable();
            $table->string('exam_name')->nullable();
            $table->longText('exam_description')->nullable();
            $table->string('exam_code')->nullable();
            $table->integer('exam_number_question')->nullable();
            $table->integer('exam_duration')->nullable();
            $table->integer('exam_availability')->nullable();// en heure
            $table->string('exam_option')->nullable();

            $table->text('brochure')->nullable();

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            $table->tinyInteger('drip_content')->default(0)->comment('0=lock All, 1=Show All, 2=sequence, 3=unlock after x day, 4=unlock by date, 5=unlock after finish pre-requisite ');

            $table->datetime('date_created')->nullable();
            $table->UnsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->datetime('date_published')->nullable();
            $table->UnsignedBigInteger('published_by')->nullable();
            $table->foreign('published_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->datetime('date_unpublished')->nullable();
            $table->UnsignedBigInteger('unpublished_by')->nullable();
            $table->foreign('unpublished_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->integer('status')->default(3)->comment('0=pending, 1=published, 2=waiting_for_review, 3=hold, 4=draft, 5=unpublished');

            $table->foreignId('category_id')->constrained(); //categorie formation
            $table->foreignId('vendor_id')->constrained(); //vendor formation
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trainings');
    }
};
