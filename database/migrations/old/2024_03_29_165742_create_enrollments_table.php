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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('course_id')->constrained()->onDelete('cascade');

            $table->datetime('expiry_date')->nullable();
            $table->string('enrolment_method')->comment('abonnement, discount')->default("abonnement");

            $table->foreignUuid('discount_id')->nullable()->constrained()->onDelete('set null');
            $table->UnsignedBigInteger('activation_by')->nullable();
            $table->foreign('activation_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');


            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_enroll_courses');
    }
};
