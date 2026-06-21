<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kriteria;

class KriteriaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama' => 'Harga Sewa', 'tipe' => 'cost', 'satuan' => 'Rp', 'bobot_default' => 20, 'urutan' => 1],
            ['nama' => 'Jarak Kampus', 'tipe' => 'cost', 'satuan' => 'km', 'bobot_default' => 18, 'urutan' => 2],
            ['nama' => 'Ukuran Kamar', 'tipe' => 'benefit', 'satuan' => 'm²', 'bobot_default' => 15, 'urutan' => 3],
            ['nama' => 'Fasilitas', 'tipe' => 'benefit', 'satuan' => 'skor 1-10', 'bobot_default' => 15, 'urutan' => 4],
            ['nama' => 'Keamanan', 'tipe' => 'benefit', 'satuan' => 'skor 1-10', 'bobot_default' => 15, 'urutan' => 5],
            ['nama' => 'WiFi', 'tipe' => 'benefit', 'satuan' => 'skor 1-10', 'bobot_default' => 10, 'urutan' => 6],
            ['nama' => 'Fleksibilitas', 'tipe' => 'benefit', 'satuan' => 'skor 1-10', 'bobot_default' => 7, 'urutan' => 7],
        ];

        foreach ($data as $item) {
            Kriteria::create($item);
        }
    }
}