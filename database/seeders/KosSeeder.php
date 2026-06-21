<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kos;

class KosSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama' => 'Kos Putra H. Shibi',
                'alamat' => 'Gg. H. Shibi No. 12, Srengseng Sawah, Jagakarsa',
                'harga_sewa' => 850000,
                'jarak_kampus' => 0.3, // Sangat dekat dengan Kampus B
                'ukuran_kamar' => 9, // Standar 3x3 meter
                'fasilitas_score' => 7,
                'keamanan_score' => 8,
                'wifi_score' => 8,
                'fleksibilitas_score' => 7,
                'kontak_pemilik' => '0812-1111-2222',
                'deskripsi' => 'Bisa jalan kaki ke Kampus B STT NF, lingkungan mahasiswa, banyak warung makan.',
            ],
            [
                'nama' => 'Kos Muslimah Gardu',
                'alamat' => 'Jl. Gardu No. 45, Srengseng Sawah, Jagakarsa',
                'harga_sewa' => 900000,
                'jarak_kampus' => 0.6,
                'ukuran_kamar' => 12, // 3x4 meter
                'fasilitas_score' => 8,
                'keamanan_score' => 9, // Kos putri biasanya butuh keamanan lebih tinggi
                'wifi_score' => 9,
                'fleksibilitas_score' => 6, // Ada jam malam
                'kontak_pemilik' => '0813-2222-3333',
                'deskripsi' => 'Khusus muslimah, dekat stasiun Pancasila dan Kampus B, aman dan tenang.',
            ],
            [
                'nama' => 'Kos Eksklusif Lenteng Agung',
                'alamat' => 'Jl. Raya Lenteng Agung Barat No. 88, Jagakarsa',
                'harga_sewa' => 1500000,
                'jarak_kampus' => 1.5,
                'ukuran_kamar' => 16, // 4x4 meter
                'fasilitas_score' => 10, // AC, Kamar Mandi Dalam
                'keamanan_score' => 9,
                'wifi_score' => 10,
                'fleksibilitas_score' => 9, // Kunci bawa masing-masing (bebas)
                'kontak_pemilik' => '0814-3333-4444',
                'deskripsi' => 'Fasilitas lengkap (AC, KM Dalam), persis di pinggir jalan raya Lenteng Agung, akses angkot/KRL mudah.',
            ],
            [
                'nama' => 'Kos Setu Babakan Asri',
                'alamat' => 'Area Perkampungan Budaya Betawi Setu Babakan, Srengseng Sawah',
                'harga_sewa' => 700000,
                'jarak_kampus' => 2.0,
                'ukuran_kamar' => 9,
                'fasilitas_score' => 6,
                'keamanan_score' => 8,
                'wifi_score' => 7,
                'fleksibilitas_score' => 8,
                'kontak_pemilik' => '0857-9999-8888',
                'deskripsi' => 'Harga bersahabat, suasana asri khas Setu Babakan, cocok untuk yang bawa motor.',
            ],
            [
                'nama' => 'Kos Srengseng Sawah Residence',
                'alamat' => 'Jl. Srengseng Sawah Raya No. 10',
                'harga_sewa' => 1100000,
                'jarak_kampus' => 0.8,
                'ukuran_kamar' => 12,
                'fasilitas_score' => 8,
                'keamanan_score' => 8,
                'wifi_score' => 9,
                'fleksibilitas_score' => 8,
                'kontak_pemilik' => '0896-5555-4444',
                'deskripsi' => 'Bangunan baru, sirkulasi udara bagus, jarak sedang ke kampus (bisa naik angkot M20/jalan kaki).',
            ],
        ];

        foreach ($data as $item) {
            Kos::create($item);
        }
    }
}