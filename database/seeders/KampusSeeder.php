<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KampusSeeder extends Seeder
{
    public function run()
    {
        DB::table('kampus')->insert([
            [
                'nama' => 'STT Terpadu Nurul Fikri (Kampus A)',
                'alamat' => 'Jl. Lenteng Agung No.20, Jakarta Selatan',
                'latitude' => -6.337311,
                'longitude' => 106.836555,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'STT Terpadu Nurul Fikri (Kampus B)',
                'alamat' => 'Jl. Raya Cimanggis No.28, Depok',
                'latitude' => -6.372081,
                'longitude' => 106.831034,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Universitas Indonesia',
                'alamat' => 'Jl. Margonda Raya, Depok',
                'latitude' => -6.360817,
                'longitude' => 106.826445,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Universitas Gunadarma (Kampus D)',
                'alamat' => 'Jl. Margonda Raya No.100, Depok',
                'latitude' => -6.370235,
                'longitude' => 106.825622,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}