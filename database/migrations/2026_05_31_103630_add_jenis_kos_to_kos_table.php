<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kos', function (Blueprint $table) {
            // Cek apakah kolom sudah ada (jika pernah ditambahkan manual)
            if (!Schema::hasColumn('kos', 'jenis_kos')) {
                $table->enum('jenis_kos', ['putra', 'putri', 'campur'])->default('campur')->after('alamat');
            }
        });
    }

    public function down()
    {
        Schema::table('kos', function (Blueprint $table) {
            $table->dropColumn('jenis_kos');
        });
    }
};
