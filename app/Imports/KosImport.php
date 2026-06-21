<?php

namespace App\Imports;

use App\Models\Kos;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class KosImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Kos([
            'nama'               => $row['nama_kos'],
            'alamat'             => $row['alamat'] ?? '',
            'harga_sewa'         => $row['harga_sewa'],
            'jarak_kampus'       => $row['jarak_kampus'],
            'ukuran_kamar'       => $row['ukuran_kamar'],
            'fasilitas_score'    => $row['fasilitas'],
            'keamanan_score'     => $row['keamanan'],
            'wifi_score'         => $row['wifi'],
            'fleksibilitas_score'=> $row['fleksibilitas'],
            'kontak_pemilik'     => $row['kontak_pemilik'] ?? null,
            'latitude'           => $row['latitude'] ?? null,
            'longitude'          => $row['longitude'] ?? null,
            'jenis_kos'          => $row['jenis_kos'] ?? 'campur',
            'kampus_tujuan'      => $row['kampus_tujuan'] ?? null,
            'status'             => 'active',
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_kos'     => 'required|unique:kos,nama',
            'harga_sewa'   => 'required|numeric',
            'jarak_kampus' => 'required|numeric',
            'ukuran_kamar' => 'required|numeric',
            'fasilitas'    => 'required|integer|between:1,10',
            'keamanan'     => 'required|integer|between:1,10',
            'wifi'         => 'required|integer|between:1,10',
            'fleksibilitas'=> 'required|integer|between:1,10',
            'alamat'       => 'nullable',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nama_kos.required' => 'Nama kos wajib diisi.',
            'nama_kos.unique'   => 'Nama kos sudah ada di database.',
            // ... lainnya
        ];
    }
}