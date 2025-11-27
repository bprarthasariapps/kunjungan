<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permohonan;

class PermohonanSeeder extends Seeder
{
    public function run(): void
    {
        $permohonans = [
            ['nama' => 'Ani', 'akun_sosmed' => 'Tik tok', 'nomor_hp' => '081215273002', 'alamat' => 'Wonokarto', 'pekerjaan' => 'Naturindo', 'status' => 'belum diverifikasi', 'event_id' => 2, 'created_at' => '2025-10-24 08:13:10', 'updated_at' => '2025-10-24 08:13:10'],

        ];

        foreach ($permohonans as $data) {
            Permohonan::create([
                'nama' => $data['nama'],
                'akun_sosmed' => $data['akun_sosmed'],
                'nomor_hp' => $data['nomor_hp'],
                'alamat' => $data['alamat'],
                'pekerjaan' => $data['pekerjaan'],
                'status' => strtolower($data['status']),
                'event_id' => $data['event_id'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]);
        }
    }
}
