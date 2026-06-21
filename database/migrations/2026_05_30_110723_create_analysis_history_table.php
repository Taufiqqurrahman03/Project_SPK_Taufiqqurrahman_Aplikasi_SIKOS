<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('analysis_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('nama_analisis')->nullable();
            $table->text('deskripsi')->nullable();
            $table->integer('total_bobot')->default(100);
            $table->foreignId('best_kos_id')->nullable()->constrained('kos')->onDelete('set null');
            $table->string('best_kos_name')->nullable();
            $table->decimal('best_score', 10, 6)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('analysis_history');
    }
};