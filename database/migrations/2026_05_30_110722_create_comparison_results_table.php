<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('comparison_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('kos_1_id')->constrained('kos')->onDelete('cascade');
            $table->foreignId('kos_2_id')->constrained('kos')->onDelete('cascade');
            $table->string('title')->nullable();
            $table->json('kos_1_data')->nullable();
            $table->json('kos_2_data')->nullable();
            $table->decimal('kos_1_waspas', 10, 6)->nullable();
            $table->decimal('kos_2_waspas', 10, 6)->nullable();
            $table->foreignId('winner_id')->nullable()->constrained('kos')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('comparison_results');
    }
};