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
        Schema::create('discounts', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('name')->nullable();
            $table->string('code');
            $table->tinyInteger('type')->default(1)->comment('1=Global,2=Course');
            $table->integer('period_validity')->nullable();

            $table->datetime('expiry_date')->nullable();

            $table->decimal('percentage')->default(0.00)->nullable();
            $table->integer('minimum_amount')->nullable();
            $table->integer('maximum_use_limit')->nullable();

            $table->datetime('date_activation')->nullable();
            $table->UnsignedBigInteger('activation_by')->nullable();
            $table->foreign('activation_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->datetime('date_deactivation')->nullable();
            $table->UnsignedBigInteger('deactivation_by')->nullable();
            $table->foreign('deactivation_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->UnsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->boolean('status')->comment('1=activate, 0=deactivated ')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_codes');
    }
};
