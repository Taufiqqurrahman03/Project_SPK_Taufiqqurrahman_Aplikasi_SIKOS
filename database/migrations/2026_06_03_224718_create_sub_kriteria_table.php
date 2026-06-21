<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kos_sub_kriteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kos_id')->constrained()->onDelete('cascade');
            $table->foreignId('sub_kriteria_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kos_sub_kriteria');
    }
};