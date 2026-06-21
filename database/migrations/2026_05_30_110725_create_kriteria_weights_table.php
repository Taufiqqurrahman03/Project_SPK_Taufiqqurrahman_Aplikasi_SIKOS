<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('kriteria_weights', function (Blueprint $table) {
        $table->id();
        $table->foreignId('analysis_id')->constrained('analysis_history')->onDelete('cascade');
        $table->foreignId('kriteria_id')->constrained('kriteria')->onDelete('cascade');  // ← Ini yang diperbaiki
        $table->integer('bobot')->default(0);
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('kriteria_weights');
    }
};