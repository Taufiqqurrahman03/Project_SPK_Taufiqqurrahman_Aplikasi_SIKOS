<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->text('alamat');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('harga_sewa', 12, 2);
            $table->decimal('jarak_kampus', 5, 2);
            $table->decimal('ukuran_kamar', 5, 2);
            $table->integer('fasilitas_score')->default(0);
            $table->integer('keamanan_score')->default(0);
            $table->integer('wifi_score')->default(0);
            $table->integer('fleksibilitas_score')->default(0);
            $table->string('image_path')->nullable();
            $table->string('kontak_pemilik', 20)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kos');
    }
};