<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubKriteria;

class SubKriteriaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Fasilitas
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'AC', 'poin' => 2.5],
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'Kamar Mandi Dalam', 'poin' => 2.0],
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'Dapur Bersama', 'poin' => 1.5],
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'Ruang Tamu', 'poin' => 1.0],
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'Parkir Motor', 'poin' => 1.5],
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'Tempat Jemur', 'poin' => 0.5],
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'Listrik Token', 'poin' => 1.0],
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'Air Bersih 24 Jam', 'poin' => 2.0],
            ['kriteria_nama' => 'Fasilitas', 'nama' => 'Kloset Duduk', 'poin' => 1.0],

            // Keamanan
            ['kriteria_nama' => 'Keamanan', 'nama' => 'Pagar Rumah', 'poin' => 2.0],
            ['kriteria_nama' => 'Keamanan', 'nama' => 'Satpam/Penjaga', 'poin' => 3.0],
            ['kriteria_nama' => 'Keamanan', 'nama' => 'CCTV', 'poin' => 2.5],
            ['kriteria_nama' => 'Keamanan', 'nama' => 'Kunci Kamar Mandiri', 'poin' => 1.5],
            ['kriteria_nama' => 'Keamanan', 'nama' => 'Penerangan Jalan', 'poin' => 1.0],

            // WiFi
            ['kriteria_nama' => 'WiFi', 'nama' => 'WiFi Included', 'poin' => 3.0],
            ['kriteria_nama' => 'WiFi', 'nama' => 'Kecepatan > 10 Mbps', 'poin' => 2.5],
            ['kriteria_nama' => 'WiFi', 'nama' => 'Router per Lantai', 'poin' => 2.0],
            ['kriteria_nama' => 'WiFi', 'nama' => 'Tanpa Kuota', 'poin' => 2.0],
            ['kriteria_nama' => 'WiFi', 'nama' => 'Bisa LAN', 'poin' => 0.5],

            // Fleksibilitas
            ['kriteria_nama' => 'Fleksibilitas', 'nama' => 'Boleh Bawa Tamu', 'poin' => 2.0],
            ['kriteria_nama' => 'Fleksibilitas', 'nama' => 'Jam Malam Longgar', 'poin' => 3.0],
            ['kriteria_nama' => 'Fleksibilitas', 'nama' => 'Boleh Masak', 'poin' => 2.0],
            ['kriteria_nama' => 'Fleksibilitas', 'nama' => 'Boleh Pasang Alat', 'poin' => 1.5],
            ['kriteria_nama' => 'Fleksibilitas', 'nama' => 'Bulanan Tanpa Kontrak', 'poin' => 1.5],
        ];

        foreach ($data as $item) {
            SubKriteria::create($item);
        }
    }
}