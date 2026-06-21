<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('analysis_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('analysis_id')->constrained('analysis_history')->onDelete('cascade');
            $table->foreignId('kos_id')->constrained()->onDelete('cascade');
            $table->decimal('normalized_value_1', 10, 6)->nullable();
            $table->decimal('normalized_value_2', 10, 6)->nullable();
            $table->decimal('normalized_value_3', 10, 6)->nullable();
            $table->decimal('normalized_value_4', 10, 6)->nullable();
            $table->decimal('normalized_value_5', 10, 6)->nullable();
            $table->decimal('normalized_value_6', 10, 6)->nullable();
            $table->decimal('normalized_value_7', 10, 6)->nullable();
            $table->decimal('q1_weighted_sum', 10, 6)->nullable();
            $table->decimal('q2_weighted_product', 10, 6)->nullable();
            $table->decimal('waspas_score', 10, 6)->nullable();
            $table->integer('ranking')->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('analysis_details');
    }
};